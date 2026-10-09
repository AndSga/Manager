<?php

use App\Models\Company;
use App\Models\Player;
use Database\Seeders\CompaniSeeder;

test('if the player is not register send 401 code', function () {
    $this->seed(CompaniSeeder::class);
    $company = Company::first();

    $response = $this->get('/api/v1/CompaniesDashboard/'.$company->id);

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
        ->get('/api/v1/CompaniesDashboard/invalid');

    $response->assertStatus(400);
    $response->assertHeader('Location', '/CompaniesDashboard');

    // Passaggio di id non valido (zero o negativo)
    $responseZero = $this->withSession(['player_id' => $player->id])
        ->get('/api/v1/CompaniesDashboard/0');

    $responseZero->assertStatus(400);
});

test('if the page not exists send 404 code', function () {
    $player = Player::create([
        'name' => 'MarioRossi',
        'capital' => 1250000,
    ]);

    // Richiesta di id di azienda inesistente (la pagina non esiste)
    $response = $this->withSession(['player_id' => $player->id])
        ->get('/api/v1/CompaniesDashboard/999999');

    $response->assertStatus(404);
    $response->assertHeader('Location', '/CompaniesDashboard');
});

test('if data are received correctly send a 200 code and render ID card, movements card, and growth percentages card', function () {
    $this->seed(CompaniSeeder::class);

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
        'owner_id' => $ownerPlayer->id,
        'owner_name' => 'OwnerGiocatore',
        'special_properties' => ['settore' => 'Big Tech', 'sede' => 'Cupertino'],
        'share_movements' => [
            ['type' => 'system_sell', 'description' => 'Sistema vende quote sul mercato', 'shares' => 50],
            ['type' => 'system_gain', 'description' => 'Sistema acquista quote da riscatto', 'shares' => 20],
        ],
        'growth_history' => ['+1.5%', '-0.5%', '+2.0%', '+0.8%', '+1.2%'],
    ]);

    $response = $this->withSession(['player_id' => $player->id])
        ->get('/api/v1/CompaniesDashboard/'.$apple->id);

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
    $response->assertSee('Big Tech'); // Proprietà speciali

    // 2. Verifica Card Movimenti (ultimi 5 movimenti, solo Sistema vende/acquista, nessun nome giocatore)
    $response->assertSee('Ultimi 5 Movimenti delle Azioni');
    $response->assertSee('Sistema vende quote sul mercato');
    $response->assertSee('50 azioni');
    $response->assertSee('Sistema acquista quote da riscatto');
    $response->assertSee('20 azioni');
    // Verifica che non sia presente il nome del giocatore nel movimento
    $response->assertDontSee('MarioRossi nel movimento');

    // 3. Verifica Card Percentuali di Crescita (ultime 5)
    $response->assertSee('Ultime 5 Percentuali di Crescita');
    $response->assertSee('+1.5%');
    $response->assertSee('-0.5%');
    $response->assertSee('+2.0%');
    $response->assertSee('+0.8%');
    $response->assertSee('+1.2%');
});
