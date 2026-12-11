# Manager Live — Multiplayer Stock Trading & Corporate Simulation

**Manager Live** is a real-time, local-network multiplayer web application designed for 9–15 players. Players act as stock brokers and corporate raiders on a shared internal market of 30 companies, buying and selling shares, negotiating private OTC deals, forming multi-partner Holdings, and competing in live minigames to achieve the highest net worth.

> **Project Status:** Active Development (MVP Core & Backend Architecture)

---

## Core Architecture & Design Principles

The system is built around a **deterministic backend engine** running locally on the host machine, serving mobile-first web clients over a local Wi-Fi network without relying on external cloud infrastructure.

```text
Host Machine (Local Network)
 ├── Web App & REST API (OpenAPI 3.0)
 ├── Deterministic Game Engine (Authority on balances, prices & ownership)
 ├── Relational Database (Match-isolated state via game_id)
 └── Local LLM + RAG Layer (Bounded narrative generation & idea scoring)
        │
        └── Mobile Clients (9–15 Players via Smartphone Browser)
```

### Key Architectural Highlights
* **Match-Scoped Data Isolation (`game_id`):** Every match clones the baseline 30-company market, player states, notifications, and event feeds under a dedicated `game_id`. Concurrent or sequential matches remain completely isolated without mutating baseline market templates.
* **Deterministic Engine vs. Bounded AI:** The backend acts as the single source of truth for all financial transactions, share ownership, and price fluctuations. When integrated, the local LLM is strictly constrained via JSON schema validation and predefined engine tiers—it cannot invent balances, alter share counts, or apply arbitrary percentage modifiers.
* **Asynchronous Negotiation & Governance:** Over-the-counter (OTC) trades and Holding formations follow a stateful notification workflow (`PENDING` $\rightarrow$ `ACCEPTED` / `REJECTED`), enforcing majority/equal-partner voting rules before committing atomic ledger updates.

---

## Key Features

* **Dynamic Internal Market:** 30 companies (1,000 shares each) with real-time price adjustments ($\pm 0.2\%$ per share traded against the System) and majority-control mechanics ($>50\%$ ownership required to control a company and collect periodic rent).
* **Multi-Partner Holdings:** 2 to 4 players can pool capital into a Holding entity. Equity stakes are calculated proportionally to capital contributions, governing voting rights (majority/equal partners can execute trades; minority partners have read-only visibility).
* **Private Player-to-Player Trading:** Players can broadcast sell proposals to the market feed or send targeted buy requests to specific players/Holdings without directly altering the System's public share price.
* **Net Worth & Leaderboard:** Real-time calculation of total net worth combining liquid cash, share valuations, digital assets (`NOVA`), and proportional Holding equity.
* **Host Control Dashboard:** Dedicated interface for the game host to initialize lobbies via 6-digit game codes, advance turn phases, input physical minigame rankings, and monitor system logs.

---

## API & Documentation Structure

The repository includes the full functional specification and API contract:

* `openAPI.yaml` — OpenAPI 3.0 specification covering lobby lifecycle, market orders (`/operations/buying`, `/operations/selling`), Holding creation, and notification workflows (`/news/accept`, `/news/deny`).
* `docs/PRD.md` — Product Requirements Document detailing user roles, turn phases, consistency rules, and offline-first local network deployment.
* `docs/Requirements.md` — Detailed functional requirements, database isolation rules (`game_id`), and partner authorization logic.
* `docs/Manager_Live_Regolamento_v2.0.md` — Complete game ruleset, mathematical formulas for price impact, minigame position coefficients, and baseline company parameters.

---

## Implementation Roadmap

* [x] **Game Ruleset & Mathematical Model** (Market pricing formulas, Holding equity rules, minigame reward distribution)
* [x] **REST API Specification (`openAPI.yaml`)** & Functional Requirements
* [x] **Core Backend & Match Isolation (`game_id`)** (Lobby registration, player initialization, market cloning, and trade validation)
* [ ] **Notification & Holding Governance Persistence** (Persisting operation notifications in DB and finalizing `players_history` archival upon match completion)
* [ ] **Local LLM & RAG Integration** (JSON-validated market event narration and owner idea evaluation)
* [ ] **UI Polish & Playtest Balancing** (Mobile UX refinements and 9–15 player stress testing)