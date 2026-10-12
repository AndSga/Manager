<?php

use App\Models\Company;
use App\Models\CompanyShare;
use App\Models\Player;
use Database\Seeders\CompaniSeeder;

test('if the player is not register send 401 code', function () {
    $player = Player::create([
        'name' => 'MarioRossi',
        'capital' => 1250000,
    ]);

    $response = $this->get('/players/'.$player->id);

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
        ->get('/players/invalid');

    $responseInvalid->assertStatus(400);
    $responseInvalid->assertHeader('Location', '/dashboard');

    // ID non positivo (zero o negativo)
    $responseZero = $this->withSession(['player_id' => $player->id])
        ->get('/players/0');

    $responseZero->assertStatus(400);
    $responseZero->assertHeader('Location', '/dashboard');

    $responseNegative = $this->withSession(['player_id' => $player->id])
        ->get('/players/-10');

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
        ->get('/players/999999');

    $response->assertStatus(404);
    $response->assertHeader('Location', '/dashboard');
});

test('if data are received correctly send a 200 code', function () {
    $this->seed(CompaniSeeder::class);

    $player = Player::create([
        'name' => 'MarioRossi',
        'capital' => 1250000,
    ]);

    $apple = Company::where('ticker', 'AAPL')->first();
    $msft = Company::where('ticker', 'MSFT')->first();

    if ($apple) {
        CompanyShare::create([
            'player_id' => $player->id,
            'company_id' => $apple->id,
            'holder_type' => 'PLAYER',
            'quantity' => 50,
        ]);
    }

    if ($msft) {
        CompanyShare::create([
            'player_id' => $player->id,
            'company_id' => $msft->id,
            'holder_type' => 'PLAYER',
            'quantity' => 100,
        ]);
    }

    $response = $this->withSession(['player_id' => $player->id])
        ->get('/players/'.$player->id);

    $response->assertOk();
    $response->assertHeader('Content-Type', 'text/html; charset=UTF-8');

    // 1. Prima card: Capitale
    $response->assertSee('Capitale Disponibile');
    $response->assertSee('€1.250.000');

    // 2. Seconda card: Ultimi dieci movimenti (scrollabile)
    $response->assertSee('Ultimi Movimenti');
    $response->assertSee('Acquisto 50 azioni Apple');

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
    ]);

    $apple = Company::where('ticker', 'AAPL')->first();
    $apple->update([
        'owner_type' => 'PLAYER',
        'owner_id' => $player->id,
    ]);

    CompanyShare::create([
        'player_id' => $player->id,
        'company_id' => $apple->id,
        'holder_type' => 'PLAYER',
        'quantity' => 600,
    ]);

    $response = $this->withSession(['player_id' => $player->id])
        ->get('/players/'.$player->id);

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
    $response->assertSee('/CompaniesDashboard/'.$apple->id);
});
