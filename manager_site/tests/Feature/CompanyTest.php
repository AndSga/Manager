<?php

use App\Models\Company;
use App\Models\CompanyGrowthHistory;
use App\Models\Game;
use App\Models\Player;
use App\Models\Transaction;
use Database\Seeders\CompaniSeeder;

test('if the player is not register send 401 code', function () {
    $this->seed(CompaniSeeder::class);
    $company = Company::first();

    $response = $this->get('/CompaniesDashboard/'.$company->id);

    $response->assertStatus(401);
    $response->assertHeader('Location', '/');
});

test('if data are not correct send a 400 code', function () {
    $player = Player::create([
        'name' => 'MarioRossi',
        'capital' => 1250000,
    ]);

    // Passaggio di dati non corretti (stringa non numerica al posto di integer ID)
    $response = $this->withSession(['player_id' => $player->id])
        ->get('/CompaniesDashboard/invalid');

    $response->assertStatus(400);
    $response->assertHeader('Location', '/CompaniesDashboard');

    // Passaggio di id non valido (zero o negativo)
    $responseZero = $this->withSession(['player_id' => $player->id])
        ->get('/CompaniesDashboard/0');

    $responseZero->assertStatus(400);
});

test('if the page not exists send 404 code', function () {
    $player = Player::create([
        'name' => 'MarioRossi',
        'capital' => 1250000,
    ]);

    // Richiesta di id di azienda inesistente (la pagina non esiste)
    $response = $this->withSession(['player_id' => $player->id])
        ->get('/CompaniesDashboard/999999');

    $response->assertStatus(404);
    $response->assertHeader('Location', '/CompaniesDashboard');
});

test('if data are received correctly send a 200 code and render ID card, movements card, and growth percentages card from database', function () {
    $this->seed(CompaniSeeder::class);

    $game = Game::create([
        'name' => 'Partita Test',
        'code' => '123456',
        'status' => 'RUNNING',
        'current_turn' => 1,
    ]);

    $player = Player::create([
        'name' => 'MarioRossi',
        'capital' => 1250000,
    ]);

    $ownerPlayer = Player::create([
        'name' => 'OwnerGiocatore',
        'capital' => 2000000,
    ]);

    $apple = Company::where('ticker', 'AAPL')->first();
    $apple->update([
        'owner_type' => 'PLAYER',
        'owner_id' => $ownerPlayer->id,
    ]);

    // Seed movements in transactions table:
    // 1. System sells 50 shares (seller_type is null)
    Transaction::create([
        'game_id' => $game->id,
        'turn_number' => 1,
        'seller_type' => null,
        'seller_id' => null,
        'buyer_type' => Player::class,
        'buyer_id' => $player->id,
        'company_id' => $apple->id,
        'shares_price' => 2490.00,
        'shares_number' => 50,
    ]);

    // 2. System purchases 20 shares (buyer_type is null)
    Transaction::create([
        'game_id' => $game->id,
        'turn_number' => 1,
        'seller_type' => Player::class,
        'seller_id' => $ownerPlayer->id,
        'buyer_type' => null,
        'buyer_id' => null,
        'company_id' => $apple->id,
        'shares_price' => 2490.00,
        'shares_number' => 20,
    ]);

    // Seed growth percentages in company_growth_history table:
    CompanyGrowthHistory::create([
        'company_id' => $apple->id,
        'growth_percentage' => 1.5,
        'price_after_growth' => 2490.00,
        'turn_number' => 1,
    ]);
    CompanyGrowthHistory::create([
        'company_id' => $apple->id,
        'growth_percentage' => -0.5,
        'price_after_growth' => 2452.65,
        'turn_number' => 2,
    ]);
    CompanyGrowthHistory::create([
        'company_id' => $apple->id,
        'growth_percentage' => 2.0,
        'price_after_growth' => 2501.70,
        'turn_number' => 3,
    ]);
    CompanyGrowthHistory::create([
        'company_id' => $apple->id,
        'growth_percentage' => 0.8,
        'price_after_growth' => 2521.71,
        'turn_number' => 4,
    ]);
    CompanyGrowthHistory::create([
        'company_id' => $apple->id,
        'growth_percentage' => 1.2,
        'price_after_growth' => 2551.97,
        'turn_number' => 5,
    ]);

    $response = $this->withSession(['player_id' => $player->id])
        ->get('/CompaniesDashboard/'.$apple->id);

    $response->assertOk();
    $response->assertHeader('Content-Type', 'text/html; charset=UTF-8');

    // 1. Verifica ID Card (main info)
    $response->assertSee('Apple');
    $response->assertSee('AAPL');
    $response->assertSee('€2.490'); // Prezzo azioni
    $response->assertSee('1.000'); // Azioni disponibili
    $response->assertSee('55 / 100'); // Rischio
    $response->assertSee('€15.000'); // Rendita
    $response->assertSee('1,0%'); // Penalità inattività
    $response->assertSee('OwnerGiocatore'); // Nome proprietario

    // 2. Verifica Card Movimenti (ultimi 5 movimenti da database, solo Sistema vende/acquista, nessun nome giocatore)
    $response->assertSee('Ultimi 5 Movimenti delle Azioni');
    $response->assertSee('Sistema vende quote sul mercato');
    $response->assertSee('50 azioni');
    $response->assertSee('Sistema acquista quote da riscatto');
    $response->assertSee('20 azioni');
    // Verifica che non sia presente il nome del giocatore nel movimento
    $response->assertDontSee('MarioRossi nel movimento');

    // 3. Verifica Card Percentuali di Crescita (ultime 5 da company_growth_history)
    $response->assertSee('Ultime 5 Percentuali di Crescita');
    $response->assertSee('+1.5%');
    $response->assertSee('-0.5%');
    $response->assertSee('+2.0%');
    $response->assertSee('+0.8%');
    $response->assertSee('+1.2%');
});

test('movements card displays only transactions where seller_type is null or buyer_type is null, and excludes player-to-player transactions', function () {
    $game = Game::create(['name' => 'Partita Test', 'code' => '998877', 'status' => 'RUNNING', 'current_turn' => 1]);

    $playerA = Player::create(['name' => 'PlayerAlfa', 'capital' => 1000000]);
    $playerB = Player::create(['name' => 'PlayerBeta', 'capital' => 1000000]);

    $company = Company::create([
        'name' => 'Filter Tech',
        'ticker' => 'FLTR',
        'description' => 'Azienda per test filtri movimenti',
        'shares_value' => 500.00,
        'rent' => 600.00,
        'risk' => 20,
    ]);

    // 1. Transaction between two players (seller: PlayerA, buyer: PlayerB) -> MUST BE EXCLUDED
    Transaction::create([
        'game_id' => $game->id,
        'turn_number' => 1,
        'seller_type' => Player::class,
        'seller_id' => $playerA->id,
        'buyer_type' => Player::class,
        'buyer_id' => $playerB->id,
        'company_id' => $company->id,
        'shares_price' => 500.00,
        'shares_number' => 99,
    ]);

    // 2. Transaction where system sells (seller_type is null) -> MUST BE INCLUDED
    Transaction::create([
        'game_id' => $game->id,
        'turn_number' => 1,
        'seller_type' => null,
        'seller_id' => null,
        'buyer_type' => Player::class,
        'buyer_id' => $playerA->id,
        'company_id' => $company->id,
        'shares_price' => 500.00,
        'shares_number' => 33,
    ]);

    // 3. Transaction where system buys (buyer_type is null) -> MUST BE INCLUDED
    Transaction::create([
        'game_id' => $game->id,
        'turn_number' => 1,
        'seller_type' => Player::class,
        'seller_id' => $playerB->id,
        'buyer_type' => null,
        'buyer_id' => null,
        'company_id' => $company->id,
        'shares_price' => 500.00,
        'shares_number' => 44,
    ]);

    $response = $this->withSession(['player_id' => $playerA->id])
        ->get('/CompaniesDashboard/'.$company->id);

    $response->assertOk();
    $response->assertSee('Sistema vende quote sul mercato');
    $response->assertSee('33 azioni');
    $response->assertSee('Sistema acquista quote da riscatto');
    $response->assertSee('44 azioni');

    // Player-to-player transaction (99 shares) must NOT be present
    $response->assertDontSee('99 azioni');
});

test('empty states are rendered when no movements or growth history exist in database', function () {
    $player = Player::create(['name' => 'EmptyPlayer', 'capital' => 1000000]);

    $company = Company::create([
        'name' => 'Empty Corp',
        'ticker' => 'EMPC',
        'description' => 'Azienda senza storico movimenti e crescita',
        'shares_value' => 300.00,
        'rent' => 400.00,
        'risk' => 15,
    ]);

    $response = $this->withSession(['player_id' => $player->id])
        ->get('/CompaniesDashboard/'.$company->id);

    $response->assertOk();
    $response->assertSee('Nessun movimento recente registrato per il Sistema.');
    $response->assertSee('Nessuna percentuale di crescita registrata (0%).');

    // Make sure no mock fallback percentages are rendered
    $response->assertDontSee('+1.5%');
    $response->assertDontSee('-0.5%');
    $response->assertDontSee('+2.0%');
});
