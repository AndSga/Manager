<?php

use App\Models\Company;
use App\Models\Player;
use Database\Seeders\CompaniSeeder;

test('if the player is not register send 401 code', function () {
    $player = Player::create([
        'name' => 'MarioRossi',
        'capital' => 1250000,
    ]);

    $response = $this->get('/api/v1/'.$player->id);

    $response->assertStatus(401);
    $response->assertHeader('Location', '/');
});

test('if data are not correct send a 400 code', function () {
    $player = Player::create([
        'name' => 'MarioRossi',
        'capital' => 1250000,
    ]);

    // Stringa non numerica passata come player_id
    $responseInvalid = $this->withSession(['player_id' => $player->id])
        ->get('/api/v1/invalid');

    $responseInvalid->assertStatus(400);
    $responseInvalid->assertHeader('Location', '/dashboard');

    // ID non positivo (zero o negativo)
    $responseZero = $this->withSession(['player_id' => $player->id])
        ->get('/api/v1/0');

    $responseZero->assertStatus(400);
    $responseZero->assertHeader('Location', '/dashboard');

    $responseNegative = $this->withSession(['player_id' => $player->id])
        ->get('/api/v1/-10');

    $responseNegative->assertStatus(400);
    $responseNegative->assertHeader('Location', '/dashboard');
});

test('if the page not exists send 404 code', function () {
    $player = Player::create([
        'name' => 'MarioRossi',
        'capital' => 1250000,
    ]);

    // Richiesta di id di giocatore non esistente
    $response = $this->withSession(['player_id' => $player->id])
        ->get('/api/v1/999999');

    $response->assertStatus(404);
    $response->assertHeader('Location', '/dashboard');
});

test('if data are received correctly send a 200 code', function () {
    $this->seed(CompaniSeeder::class);

    $player = Player::create([
        'name' => 'MarioRossi',
        'capital' => 1250000,
        'shares_count' => 150,
        'society_hold' => 0,
        'movements' => [
            ['description' => 'Acquisto 50 azioni Apple', 'type' => 'buy', 'amount' => 124500, 'shares' => 50, 'date' => '2026-10-09 10:00'],
            ['description' => 'Vendita 20 azioni Microsoft', 'type' => 'sell', 'amount' => 45000, 'shares' => 20, 'date' => '2026-10-09 10:30'],
            ['description' => 'Acquisto 30 azioni Amazon', 'type' => 'buy', 'amount' => 55000, 'shares' => 30, 'date' => '2026-10-09 11:00'],
            ['description' => 'Incasso dividendi', 'type' => 'dividend', 'amount' => 15000, 'date' => '2026-10-09 11:30'],
        ],
        'shares_portfolio' => [
            ['company_name' => 'Apple', 'ticker' => 'AAPL', 'shares' => 50, 'share_value' => '€2.490', 'growth_percentage' => '+0,0%'],
            ['company_name' => 'Microsoft', 'ticker' => 'MSFT', 'shares' => 100, 'share_value' => '€2.190', 'growth_percentage' => '+0,0%'],
        ],
    ]);

    $response = $this->withSession(['player_id' => $player->id])
        ->get('/api/v1/'.$player->id);

    $response->assertOk();
    $response->assertHeader('Content-Type', 'text/html; charset=UTF-8');

    // 1. Prima card: Capitale
    $response->assertSee('Capitale Disponibile');
    $response->assertSee('€1.250.000');

    // 2. Seconda card: Ultimi dieci movimenti (scrollabile)
    $response->assertSee('Ultimi Movimenti');
    $response->assertSee('Acquisto 50 azioni Apple');
    $response->assertSee('Vendita 20 azioni Microsoft');
    $response->assertSee('Acquisto 30 azioni Amazon');
    $response->assertSee('Incasso dividendi');

    // 3. Terza card: Azioni possedute (tabella con campi specificati)
    $response->assertSee('Company');
    $response->assertSee('Shares for that company');
    $response->assertSee('Value of one share');
    $response->assertSee('Growth percentage');
    $response->assertSee('Apple');
    $response->assertSee('AAPL');
    $response->assertSee('€2.490');
    $response->assertSee('Microsoft');
    $response->assertSee('MSFT');

    // 4. Se il giocatore non possiede società, le card delle società possedute devono essere invisibili
    $response->assertDontSee('Società Possedute');
    $response->assertDontSee('Quota di possesso:');
});

test('if player owns companies render owned company cards with all details and link to company page', function () {
    $this->seed(CompaniSeeder::class);

    $player = Player::create([
        'name' => 'GiocatoreProprietario',
        'capital' => 3000000,
        'shares_count' => 600,
        'society_hold' => 1,
    ]);

    $apple = Company::where('ticker', 'AAPL')->first();
    $apple->update([
        'owner_id' => $player->id,
        'owner_name' => $player->name,
        'player_owned_shares' => 600,
        'growth_percentage' => 2.5,
    ]);

    $response = $this->withSession(['player_id' => $player->id])
        ->get('/api/v1/'.$player->id);

    $response->assertOk();

    // Le card delle società possedute devono essere visibili
    $response->assertSee('Società Possedute');
    $response->assertSee('Apple');
    $response->assertSee('AAPL');

    // Percentuale di possesso (600 su 1000 = 60%)
    $response->assertSee('60%');

    // Percentuale di crescita, rendita, rischio e penalità di inattività
    $response->assertSee('+2,5%');
    $response->assertSee('€15.000'); // Apple rent
    $response->assertSee('55 / 100'); // Apple risk
    $response->assertSee('1,0%'); // Apple inactivity penalty

    // Link per andare alla pagina dell'azienda
    $response->assertSee('/api/v1/CompaniesDashboard/'.$apple->id);
});
