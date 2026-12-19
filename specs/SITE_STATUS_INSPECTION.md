# Manager Live - Site/Backend Inspection (2026-12-18)

## Scope inspected

Documentation reviewed:
- `docs/PRD.md`
- `docs/Requirements.md`
- `docs/Manager_Live_Regolamento_v2.0.md`
- `docs/openAPI.yaml`

Additional specifications reviewed:
- `specs/db.md`
- `specs/database.md`
- `specs/prompts_manager.md`

Implementation reviewed:
- Laravel routes, controllers, models, migrations, factories and seeders
- Blade views and public assets
- Dockerfile and compose configuration
- Feature and unit tests
- README and application configuration

The earlier report incorrectly stated that the detailed documents were missing. They are present under `docs/`; this report supersedes the previous version.

## Short answer

The project is an incomplete but substantial MVP implementation. It has working read flows and partial CRUD/persistence for lobby, registration, dashboard, market, portfolio, holdings, news, ranking and basic trading.

The implementation does not yet satisfy the authoritative game backend described by the PRD and ruleset:
- No conductor dashboard or role-validated conductor controls
- No complete turn/phase engine
- No authoritative market-price or ownership engine
- No rents, inactivity penalties, owner ideas/AI, NOVA, minigame engine or player-history archive
- No versioned API contract
- No WebSocket/SSE/Reverb realtime state
- No complete authentication, game membership or route authorization
- Existing economic mutations need locking, idempotency and stronger atomicity

## 1. Implemented areas

### Persistence

The migrations and Eloquent models cover:
- `games`
- `players`
- `holdings`
- `holding_members`
- `companies`
- `company_shares`
- `company_growth_history`
- `game_events`
- `notifications`
- `transactions`

The migration layer includes game-scoped companies and cascade deletion. `CompanySeeder`/`CompaniSeeder` provides the 30-company baseline, and `LobbyController` plus `CompanySeeder::seedForGame()` attempt to clone the market into a game.

### Player flows

The application implements most of the first MVP screens:
- Registration and game-code validation
- Lobby display/status polling and start/end actions
- Player lobby
- Player dashboard
- Company market and company detail
- Player portfolio
- Holdings list/detail
- Holding creation/proposal workflows
- News and notification feeds
- Player ranking and final ranking
- System buy/sell
- Private buy requests and sell proposals
- Basic transaction recording

### Transactions and notifications

System trades update capital and share quantities and can create transaction/game-event records. Private trades create notifications; acceptance/denial paths can transfer cash and shares and create a transaction.

Holding partnerships create notifications and, after positive responses, create holdings and pivot membership rows. The news and notification UI includes filtering and polling.

### Realtime behavior

The application currently uses polling for:
- Lobby status
- Player lobby status
- News feed
- Notification overlay

There is no WebSocket, Reverb, SSE or broadcast event configuration.

## 2. Requirements coverage

### Covered by the implementation

- REQ-F00 lobby and game code
- REQ-F01 player lobby
- REQ-F02 player registration and initial capital
- REQ-F03 dashboard sections
- REQ-F04 portfolio, market, holding, news and ranking navigation
- REQ-F05 basic news and notification filtering
- REQ-F06 holding-versus-player operation UI
- REQ-F07/REQ-F08 system/private trade UI and basic validations
- REQ-F09 holding creation form and partnership notifications
- REQ-F10 trade and holding response handlers
- REQ-F11 game/news/notification filtering in many current-game paths
- REQ-F12 game-scoped company rows and seeding

### Missing or materially incomplete

The PRD and ruleset require substantially more than the current MVP:
- Conduttore creation/configuration/start/pause/resume/phase/minigame/end controls
- A distinct conductor dashboard and diagnostic log view
- Mobile-first realtime state for phase, market, portfolio, offers and leaderboard
- Explicit connection and last-sync UI
- Server-confirmed operation state and stale-price handling
- Phase-gated actions
- Server-calculated net worth, NOVA, holding value and net ranking
- Private-offer lifecycle, cancellation and expiry
- Owner/controlled-company idea submission and AI validation
- Minigame catalog, result entry, coefficient/reward/penalty application
- Market events and structured effects
- Full transaction and historical reconstruction
- Rich notification read/unread state and lifecycle

## 3. Validation status

The suite was executed from the Docker container with:

`docker compose run --rm --no-deps server php artisan test`

Result:
- **164 passed**
- **55 failed**
- **1057 assertions**

Most failures are mutation POST routes receiving HTTP 419, preventing lobby, registration, holding, trade, notification and transaction assertions from reaching their intended application logic.

Additional findings:
- PostgreSQL rejects a test company's 31-character name in the 30-character `name` column.
- Lobby and end-game tests can be blocked by the same POST/CSRF failure.
- One company-dashboard presentation assertion fails.
- Game seeding/isolation tests cannot complete when lobby start is blocked.
- The test suite passes more than 160 read and model assertions.

The Docker test environment uses PostgreSQL, while `phpunit.xml` explicitly configures SQLite `:memory:`. This is a database-driver and environment parity risk.

## 4. Critical engine and security gaps

### 4.1 Authentication and authorization

- Player identity is mainly stored in session.
- Controllers also fall back to player IDs from URLs, headers or query parameters.
- A URL `player_id` is not consistently verified against the session player.
- No middleware exists for authenticated player, game member or host/conductor role.
- Private and holding actions need stronger role, ownership and game-membership enforcement.
- No production-facing route protection was identified for conductor-only operations.

### 4.2 Lobby and game lifecycle

`LobbyController@index` creates a new `Game` and re-seeds 30 companies on every lobby open. It does not reliably reuse an existing lobby.

Additional lifecycle problems:
- Registered-player queries combine game-bound rows with `game_id = null`.
- No validated phase transition state machine
- No host-only start/pause/resume/phase controls
- No turn advancement
- No persisted final standings/archive
- No reset or match-history workflow

### 4.3 Market and ownership

The ruleset requires a system trade formula of `0.2%` per share, i.e. `(quantity / 10) * 2%`.

System trades now update `companies.shares_value` using the ruleset's per-share rate, and qualifying movements create `company_growth_history` records. Player sells use the inverse multiplier so price declines proportionally. Market events with a target and percentage effect also update price and history. Movements under €1 are ignored.

Still missing:
- Recalculate >50% ownership/control
- Create owner-change events
- Apply net company effects
- Implement row-lock concurrency
- Implement duplicate-operation protection

Private company-to-company/player transfers do not alter market price, as required, but acceptance and reservation logic needs stronger integrity.

### 4.4 Rents, inactivity and turn phases

Missing implementations:
- Rent distribution during `RENTS`
- Inactivity penalties during owner management
- Phase permissions for `TURN_OPEN`, `RENTS`, `EVENTS`, `MARKET`, `OWNER_MANAGEMENT`, `MINIGAME`, `RESULTS`, `RANKING` and `TURN_CLOSE`
- Deterministic effect aggregation
- Turn-close and ranking snapshots

### 4.5 Net worth and NOVA

Ranking is based on cash plus directly owned share value. It omits:
- NOVA
- Holding participation
- Holding-owned assets
- Any authoritative net-worth service

NOVA is absent from the implementation: no NOVA market, valuation, supply, transaction or portfolio integration exists.

### 4.6 Minigames and AI

Missing:
- `minigames` catalog
- `game_minigame_history`
- Conductor result entry and publication
- Position coefficient and reward/penalty calculation
- Owner idea submission and history
- AI JSON validation
- Schema-constrained AI fallback behavior

The AI must be optional; all critical calculations must remain deterministic and database-backed. No such engine is present.

## 5. API and realtime gaps

`routes/api.php` is empty. The implementation exposes web routes and HTML responses rather than a versioned API contract.

The OpenAPI document is partial and older than the full PRD. It does not cover the MVP backend surfaces required for:
- Phase/turn control
- Private offers
- Ideas
- Minigames
- NOVA
- Realtime events
- Structured error and server-confirmation state

Missing realtime events include:
- `game.phase_changed`
- `market.price_changed`
- `portfolio.updated`
- `private_offer.created/updated`
- `company.owner_changed`
- `rent.paid`
- `market_event.published`
- `minigame.started/results_published`
- `leaderboard.updated`
- `notification.created`
- `game.paused/resumed/finished`

## 6. Schema and model findings

The specifications conflict in several places:
- `specs/database.md` calls the share field `shares_value`; `specs/db.md` calls it `share_price`
- Cash is named `capital` in the first implementation/schema and `cash` in one consolidation prompt
- Holdings are named `capital`/`capital_supplied` in older specs and `cash`/`contributed_capital` in `specs/db.md`
- Nova fields are `nova_tokens` in `database.md` and `nova_balance` in `specs/db.md`

Confirmed missing tables/entities:
- `private_offers`
- `minigames`
- `game_minigame_history`
- Owner ideas
- NOVA/asset history
- `players_history`
- Conductor logs/diagnostics

`company_shares` is not fully polymorphic across all code paths: it retains `player_id` and `holding_id` columns in addition to holder classification.

`game_events` lacks structured:
- category
- narrative/target
- price/effect fields
- duration
- public state

`notifications` lacks a complete:
- read/unread state
- expiry
- richer type set
- server confirmation lifecycle

Economic mutations use `DB::transaction()` in several paths, but the relevant actor, company and share rows are not locked with `lockForUpdate()`. Private offer acceptance, repeated notification response and concurrent trade paths need idempotency protection.

## 7. Concrete code findings

- `LobbyController@index` creates a game on every lobby request and may seed duplicate/orphaned state.
- `LobbyController@status` mixes game-bound and null-game players.
- System buy/sell paths update price and growth history; ownership recalculation remains missing.
- `BuySharesController` and `SellSharesController` do not lock actors, companies or share rows.
- `AcceptTradeController` and notification acceptance paths perform ledger-like updates but need stronger authorization and duplicate-response protection.
- `HoldingController::finalizeHoldingCreation` and `HoldingPartnershipController` contain overlapping holding-finalization logic.
- `NewHoldingController` exposes a legacy direct-creation path that can bypass proposal/acceptance behavior.
- `RankingController` values cash and direct shares, not complete net worth.
- `DashboardController` and `PlayerController` contain hard-coded or incomplete growth/owned-company preview values.
- `NewsController` includes in-memory mock event support.
- `NewsController` and notification/status endpoints rely on polling.
- Web routes contain duplicate legacy aliases and inconsistent naming.
- `routes/api.php` is empty.

## 8. Docker and test configuration

The Docker image installs PostgreSQL support but not `pdo_sqlite`. The test suite configures SQLite in memory. Docker/compose runs PostgreSQL for the application.

Before the next implementation phase:
- Decide on PostgreSQL or SQLite for tests and keep that choice consistent
- Add `pdo_sqlite` if SQLite testing is required
- Ensure migrations and column lengths work consistently across both environments
- Configure valid test CSRF handling or explicitly disable CSRF in test mode
- Re-run the complete suite after test/runtime parity is fixed

## 9. Recommended implementation order

### Phase 0 - Foundation

1. Add player, host and game-membership middleware.
2. Remove unsafe player-ID trust from headers/query parameters.
3. Fix lobby reuse and create one active lobby/game instead of one game per GET.
4. Enforce game scoping for companies, players, holdings, notifications, events and transactions.
5. Reconcile schema naming and add missing constraints, private offers and history tables.
6. Fix test database parity and CSRF test setup.

### Phase 1 - Economic core

1. Lock actors, companies and share rows in transactions.
2. Implement duplicate-operation protection.
3. Recalculate ownership and emit owner-change events.
4. Implement rent and inactivity penalties.
5. Implement authoritative net-worth, NOVA and ranking services.

### Phase 2 - Turn and conductor engine

1. Implement phase/turn state transitions and phase permissions.
2. Add host-only pause/resume/advance/end controls.
3. Implement rent, event, market, ranking and turn-close phases.
4. Add minigame catalog/history and conductor result entry.
5. Add finalization and `players_history` archival.

### Phase 3 - Advanced systems

1. Implement owner ideas and JSON-validated AI scoring.
2. Implement NOVA balances, valuation and transactions.
3. Add private-offer reservations, expiry and cancellation.
4. Add a complete notification lifecycle and read state.

### Phase 4 - API and realtime

1. Implement versioned `/api/v1` endpoints or update a real OpenAPI document.
2. Add Reverb/WebSocket/SSE updates for game, market, portfolio and leaderboard changes.
3. Add connection/sync status and server-confirmed operation state.
4. Add the conductor diagnostic/dashboard interface and game log.
