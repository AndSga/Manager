# Tables of manager_live SQL database

## Table 1 - games

**Description:** Game status and code to recover the game.

**Attributes:**

* id - integer, auto increment, pk
* name - varchar, not null, max 30
* status - (LOBBY, RUNNING, PAUSED, FINISHED)
* current_turn - integer, not null, default 1
* current_phase - (TURN_OPEN, RENTS, EVENTS, MARKET, OWNER_MANAGEMENT, MINIGAME, RESULTS, RANKING, TURN_CLOSE)
* code - integer, not null, unique, length = 6
* timestamps

## Table 2 - players

**Description:** Details on each player

**Attributes:**

* id - integer, auto increment, pk
* game_id - FK table "games"
* name - varchar, not null, max 30
* capital - decimal(10, 2), not null, default 1250000
* nova_tokens - integer, not null, default 0
* timestamps

## Table 3 - holdings

**Description:** details on holding

**Attributes:**

* id - integer, auto increment, pk
* game_id - FK table "games"
* name - varchar, not null, max 30
* capital - decimal(10, 2), not null, default 1250000
* nova_tokens - integer, not null, default 0
* timestamps

## Table 4 - holding_members

**Description:** details on holding and his members

**Attributes:**

* id - integer, auto increment, pk
* player_id - FK table "players"
* holding_id - FK table "holdings"
* capital_supplied - decimal(10, 2), not null
* own_percentage - decimal(3,2), not null
* timestamps

**Info:** (player_id, holding_id) unique

## Table 5 - companies

**Description:** details on companies

**Attributes:**

* id - pk
* game_id - FK to 'games', nullable, cascade on delete
* name - varchar, not null, max 30, min 3
* ticker - varchar, not null, max 20, min 1
* description - text, not null
* total_shares - integer, not null, default 1000
* shares_value - decimal(5,2), not null, default 100.00
* rent - decimal(5,2), not null
* inactive_penalty - decimal(3,2), not null, default 1.00
* risk - integer, not null
* owner - FK table "players" or "holdings"
* available_system_shares - integer, not null, default 1000
* timestamps

**Info:** attribute owner must be polymorphic so can assume value of players or holdings

## Table 6 - company_shares

**Description:** details on shares of each company

**Attributes:**

* id - pk
* player_id - FK table "players"
* company_id - FK table "companies"
* holder_type - (PLAYER, HOLDING)
* quantity - integer, not null
* timestamps

**Info:** (player_id, company_id, holder_type) unique

## Table 7 - company_growth_history

**Description:** history of the growing of each company

**Attributes:**

* id - pk
* company_id - FK table "companies"
* growth_percentage - decimal(3,2), not null
* price_after_growth - decimal(5,2), not null
* turn_number - integer, not null
* timestamps

**Info:** (company_id, turn_number) unique

## Table 8 - game_events

**Description:** history of game events

**Attributes:**

* id - pk
* game_id - FK to 'games'
* turn_number - integer, not null, default 1
* title - varchar(50), not null
* body - text, not null
* timestamps

## Table 9 - notifications

**Description:** history of notifications

**Attributes:**

* id - pk
* game_id - FK to 'games'
* turn_number - integer, not null, default 1
* type - (BUY_REQUEST, SELL_PROPOSAL, HOLDING_PARTNERSHIP)
* sender - morph, FK from 'players' and 'holders'
* receiver - morph, FK from 'players' and 'holders', nullable
* status - (PENDING, ACCEPTED, REJECTED, CANCELLED)
* title - varchar(50), not null
* details - JSON, not null
* timestamps

## Table 10 - transactions

**Description:** history of each transaction

**Attributes:**

* id - PK
* game_id - FK to 'games', not null
* turn_number - integer, not null, default 1
* seller - morph FK 'players' or 'holdings', nullable for system
* buyer - morph FK 'players' or 'holdings', nullable for system
* company_id - FK to 'companies', not null
* shares_price - decimal(5,2), not null
* shares_number - integer, not null, default 1
* timestamps
