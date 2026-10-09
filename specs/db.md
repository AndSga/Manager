Nel workspace sono presenti i documenti di specifica in specs/ (PRD.md e regole.md).
Dobbiamo definire e consolidare l'intero schema del database per il backend Laravel.

Crea o aggiorna le migrazioni e i relativi Model Eloquent seguendo scrupolosamente questa gerarchia di dipendenze (da creare nell'ordine esatto):

1. `games`:
   - id, name, status (LOBBY, RUNNING, PAUSED, FINISHED), current_turn (default 1), current_phase (TURN_OPEN, RENTS, EVENTS, MARKET, OWNER_MANAGEMENT, MINIGAME, RESULTS, RANKING, TURN_CLOSE), code (stringa univoca per l'accesso), timestamps.

2. `players`:
   - id, game_id (FK verso games), name, cash (decimal 15,2 default 1250000.00), nova_balance (integer default 0), timestamps.

3. `holdings`:
   - id, game_id (FK verso games), name, cash (decimal 15,2 default 0.00), timestamps.

4. `holding_members` (Pivot Many-to-Many):
   - id, holding_id (FK verso holdings), player_id (FK verso players), contributed_capital (decimal 15,2), ownership_percentage (decimal 5,2), timestamps.
   - Unique constraint su ['holding_id', 'player_id'].

5. `companies`:
   - id, name, ticker (string 10), description (text), share_price (decimal 10,2), rent (decimal 10,2), risk (integer 0-100), inactivity_penalty (decimal 5,2), total_shares (integer default 1000), available_system_shares (integer default 1000).
   - Proprietario polimorfico: nullableMorphs('owner') per consentire sia Player che Holding come controllore (>500 azioni).
   - timestamps.

6. `company_shares` (Portafoglio polimorfico):
   - id, company_id (FK verso companies).
   - Detentore polimorfico: morphs('holder') per supportare azioni possedute da Player o Holding.
   - quantity (integer default 0).
   - Unique constraint su ['company_id', 'holder_type', 'holder_id'].
   - timestamps.

7. `private_offers`:
   - id, game_id (FK verso games), company_id (FK verso companies).
   - Venditore e compratore polimorfici: morphs('seller') e morphs('buyer').
   - quantity (integer), price (decimal 15,2), status (enum: pending, accepted, rejected, cancelled default pending), timestamps.

8. `minigames` (Catalogo statico):
   - id, name, type (enum: digital, physical), difficulty (enum: easy, medium, hard, very_hard), rules_description (text), timestamps.

9. `game_minigame_history`:
   - id, game_id (FK verso games), minigame_id (FK verso minigames), turn_number (integer), results (json nullable), timestamps.

10. `game_events`:
    - id, game_id (FK verso games), turn_number (integer), category (string: market_event, corporate_control), title (string), narrative (text), target_company (string nullable), price_effect_percentage (decimal 5,2 default 0.00), timestamps.

Assicurati che:
- Tutti i file di migrazione abbiano timestamp ordinati in modo che le tabelle referenziate vengano create prima di quelle con foreign key.
- Nei Model Eloquent (Game, Player, Holding, Company, CompanyShare, PrivateOffer, Minigame, GameEvent) siano impostate le relazioni corrette (hasMany, belongsTo, belongsToMany con pivot, morphTo e morphMany).
- Se esistono vecchie migrazioni con conflitti o colonne orfane, ripuliscile per consentire l'esecuzione pulita di `php artisan migrate:fresh --seed`.