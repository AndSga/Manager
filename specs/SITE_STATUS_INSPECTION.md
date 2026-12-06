# Manager Live - Site/Backend Inspection (2026-12-05)

## Scope inspected

Specs reviewed:
- `specs/PRD.md`
- `specs/Requirements.md`
- `specs/Manager_Live_Regolamento_v2.0.md`
- `specs/db.md`
- `specs/database.md`
- `specs/openAPI.yaml`
- `specs/prompts_manager.md`

Code reviewed (Laravel app in `manager_site/`): routes, migrations, models, controllers, seeders, views, Docker/compose, tests.

## Short answer

The site is not frontend-only: it already has a real Laravel backend with migrations, models, controllers and persistence. However, it is mostly a **CRUD/notification backend for the current player-facing screens**, not the full game backend described in the specs.

What exists works for a small vertical slice (registration/lobby/dashboard/market/portfolio/holdings/news/ranking + basic buy/sell + notifications). What is missing is the actual **game engine and conductor backend**: turn/phase orchestration, market price mechanics, ownership/control, rents/events/minigames/AI, NOVA, security/authorization, realtime game state, and a complete API contract.

---

## 1. What already exists

### Data / persistence
- Migrations and Eloquent models for: `games`, `players`, `holdings`, `holding_members`, `companies`, `company_shares`, `company_growth_history`, `game_events`, `notifications`, `transactions`.
- `CompanySeeder` seeds the 30 companies from Regolamento §3.1.

### Implemented player flows
- Registration (`/`, `/registration`) with game-code validation and session player binding.
- Lobby (`/lobby`) creates a game with 6-digit code, shows registered players, starts game (`/lobby/start`) and shows host main screen (`/mainPage`).
- Player lobby (`/playerLobby`) waits and polls game status, then redirects to dashboard when running.
- Dashboard (`/dashboard`) shows cash, total shares, top company preview, holding names, news label, ranking position.
- Market (`/CompaniesDashboard`, `/companies`, company detail pages).
- Portfolio (`/players/{player_id}`).
- Holdings list/detail and holding creation/proposal flow.
- News/notifications feed (`/news`, `/events`) with polling and overlay polling.
- Ranking (`/ranking`).
- Operations (`/operations`, `/operations/buying`, `/operations/selling`): buy from system, sell to system, send buy request / sell proposal to player or holding.

### Implemented business behavior (partial)
- System buy: checks capital and available system shares, moves cash/shares, logs `game_events` and `transactions`.
- System sell: checks owned shares, moves cash/shares back to system, logs event/transaction.
- Buy from player/holding: creates `BUY_REQUEST` notification (no immediate transfer).
- Sell proposal: creates `SELL_PROPOSAL` notification.
- Accept/deny trade: validates pending status and authorization, transfers cash/shares atomically, creates transaction and outcome notification.
- Holding partnership: proposal notifications, accept/deny, holding creation after acceptance (in holding partnership controllers).

### Realtime today
- Polling only (no WebSocket/Reverb/broadcasting configured):
  - Lobby status polled every ~2s.
  - Player lobby polled every ~1.5s.
  - News feed polled every ~1s.
  - Notification overlay polled every ~2s.

---

## 2. Main gaps vs specs

## A. Critical foundations (missing / unsafe)

1. **No real auth/authorization model.**
   - Player identity is taken from session and also accepted from `X-Player-Id` header / query param in controllers.
   - No middleware for authenticated player, game membership, host/conductor role, or route ownership (`player_id` in URL is not enforced against session player).

2. **No proper game scoping / lobby lifecycle bug.**
   - `LobbyController@index` creates a **new Game row every time `/lobby` is opened**.
   - News/notifications/market data are not consistently scoped to the active game.
   - This can leak/corrupt data across games and create orphan games.

3. **No conductor role/dashboard.**
   - Specs require host controls (create/start/pause/resume/advance phase, minigame input/result publish, logs, finish game).
   - Current implementation only has host lobby start + main screen; no admin panel or privileged API.

4. **Economic operations are not concurrency-safe.**
   - Buy/sell perform checks then mutate, but not under row locks / `lockForUpdate`.
   - No idempotency key / duplicate-request protection (PRD §8.3 requires it).

5. **No versioned API contract.**
   - `routes/api.php` is empty. PRD expects versioned `/api/...` endpoints; `openAPI.yaml` is also only a partial contract.

## B. Missing game engine (core domain)

Per PRD and Regolamento, backend should be authoritative. Missing pieces:

1. **Market price movement rule not implemented.**
   - Spec: when System sells/buys shares, price changes by `0.2%` per share (`(qty/10)*2`).
   - Current code never updates `companies.shares_value` and never writes `company_growth_history` on trades.

2. **Ownership/control not implemented.**
   - `companies.owner_type/owner_id` are never recalculated.
   - No >50% control assignment, no owner change events, no rent recipient logic.

3. **Turn/phase state machine missing.**
   - `games.current_phase` exists but there is no transition logic, no phase permissions, no phase-driven effects.
   - Required phases include TURN_OPEN, RENTS, EVENTS, MARKET, OWNER_MANAGEMENT, MINIGAME, RESULTS, RANKING, TURN_CLOSE.

4. **Rents missing.**
   - No periodic rent payout to controlling player/holding.

5. **Inactivity penalty missing.**
   - No penalty application when owner does not perform required management.

6. **Market events engine missing.**
   - `game_events` table is used mostly as activity log.
   - No validated event effects, duration, target company/effect fields, or application to prices/state.

7. **Owner ideas + AI evaluation missing.**
   - No ideas table/endpoints/UI flow backed by AI scoring.
   - No JSON schema validation for AI output, no fallback behavior when AI unavailable.

8. **Minigames missing.**
   - No `minigames` catalog, no `game_minigame_history`, no host result entry flow, no coefficient/reward/penalty application.

9. **NOVA missing.**
   - Only `nova_tokens` fields exist; no NOVA market/price/history/valuation/transactions.

10. **Net worth/ranking incomplete.**
    - Ranking sums cash + share value only.
    - Dashboard ranking preview is based on cash only.
    - No NOVA value, no holding participation valuation, no single authoritative net-worth service.

11. **Game end/history/reset missing.**
    - No `players_history`/archive flow.
    - No finish-game backend that finalizes state and preserves final standings.

12. **Private trade robustness missing.**
    - No offer expiration, no cash/share reservation/locking, no duplicate-offer/idempotency guard.
    - Sell proposal visibility/rules need tightening to match game rules.

## C. Realtime / UX-state gaps

- No WebSocket/SSE realtime channel; polling only.
- No connection state UI (online/reconnecting/offline/last sync) required by PRD.
- No authoritative "server confirmed" operation state model beyond normal request/response.
- No realtime events like `game.phase_changed`, `market.price_changed`, `portfolio.updated`, `leaderboard.updated`, etc.

## D. Schema/model mismatches to address

Compared with `db.md`/`database.md`/PRD:

- Missing tables: `minigames`, `game_minigame_history` (and reward/penalty config), owner ideas, NOVA-related tables, `players_history`.
- `companies` are global (no `game_id`), but games/prices/ownership should be game-scoped.
- `company_shares` uses `player_id` + `holding_id` + `holder_type` instead of a true polymorphic holder (`holder_type`/`holder_id`) and unique constraint does not fully protect holding rows.
- `game_events` lacks fields needed by PRD (category/target/effect/duration/public state).
- `notifications` only 3 types; PRD expects richer types and read/unread history (`read_at`) and timestamps/expiry semantics.
- `holdings.capital` default is `1250000` in migration/model while holdings should start from contributed capital.
- OpenAPI field naming/shape mismatches exist (`traget_type`, response schema naming, etc.).

---

## 3. Recommended implementation order

### Phase 0 — Stabilize foundation (first)
1. Add auth/scoping middleware (`EnsurePlayer`, `EnsureHost`, `EnsureGameMember`) and remove unsafe player-id trust from headers/query for normal gameplay.
2. Fix lobby/game lifecycle (reuse active lobby game; do not create game on every `/lobby` GET; scope entities by game).
3. Align schema for game scoping and polymorphic shares/events/notifications; add missing constraints/indexes.
4. Make all economic mutations atomic (`DB::transaction` + row locks) and add idempotency/duplicate-request protection.
5. Fix test/runtime parity: Docker image currently lacks SQLite PDO extension while `phpunit.xml` uses SQLite `:memory:` (test run fails in this environment with "could not find driver").

### Phase 1 — Economic core
1. Implement `MarketService`: apply system trade price formula, aggregate net percent effects, update company price, write growth history.
2. Implement `OwnershipService`: recompute >50% controller after trades, emit owner-changed events/logs.
3. Implement authoritative net-worth service (cash + shares + NOVA + holding participation) and use it in dashboard/ranking/portfolio.
4. Harden private offers/notifications (expiry, reservation, permissions, audit/history).
5. Add end-game finalization + `players_history` archival.

### Phase 2 — Game orchestration + conductor panel
1. Implement `TurnManager/GameEngine` phase state machine and phase permissions.
2. Add conductor actions/endpoints/UI: start/pause/resume/advance phase/end game, game inspection, logs.
3. Implement rent distribution and inactivity penalty.
4. Implement market events application with validated effect schema.
5. Add first playable end-to-end slice tests (create game, join 9 players, trade, phase advance, ranking, finish).

### Phase 3 — Advanced game systems
1. Owner ideas: table + endpoints + AI client + strict JSON validation + score/effect mapping + AI-off fallback.
2. Minigames: catalog/history, conductor result input, coefficient/reward/penalty engine.
3. NOVA asset model, pricing/transactions, portfolio/ranking integration.

### Phase 4 — Realtime/API/ops
1. Add broadcasting (Reverb/WebSocket or SSE fallback) for PRD realtime events.
2. Expose versioned `/api/v1` endpoints and update OpenAPI to match actual contract.
3. Add connection/sync status UI, better error payloads, and LAN deployment hardening.

---

## 4. Existing concrete issues noticed during inspection

- `BuySharesController` / `SellSharesController`: no price movement, no ownership update, no locking/idempotency.
- `RankingController`: ranking by cash+shares only; dashboard computes ranking by cash only.
- `DashboardController`: growth preview hardcoded (`+0.0%`), ranking not net worth.
- `NewsController`: contains mock-event support and queries events globally.
- `HoldingController::finalizeHoldingCreation` / partnership flow: duplicated/fragile logic; one path trusts request-provided partner data.
- `NewHoldingController` can create holdings directly (legacy path) which conflicts with "proposal must be accepted by all" rule.
- `LobbyController`: creates a new game on each lobby page load.
- Routes include legacy aliases and inconsistent naming; `api.php` empty.
- Tests cannot run in current container due missing `pdo_sqlite` driver (207 errors, 1 passing test before DB-backed tests).

---

## 5. Suggested immediate next 3 tasks

1. **Foundation fix:** game scoping + auth/role middleware + lobby lifecycle fix.
2. **Market engine:** atomic buy/sell with price formula, growth history, ownership recalculation.
3. **Conductor controls:** real host panel/actions (pause/resume/advance/end), starting with a working "End Game" action and persisted game status.
