<?php

use App\Models\Company;
use App\Models\CompanyShare;
use App\Models\Player;

test('if the player is not register send 401 code', function () {
    $response = $this->get('/ranking');

    $response->assertStatus(401);
    $response->assertHeader('Location', '/');
});

test('if data are not correct send a 400 code', function () {
    $player = Player::create([
        'name' => 'MarioRossi',
        'capital' => 1250000,
    ]);

    // Stringa 'invalid' passata come parametro di route
    $responseInvalid = $this->withSession(['player_id' => $player->id])
        ->get('/ranking/invalid');

    $responseInvalid->assertStatus(400);
    $responseInvalid->assertHeader('Location', '/dashboard');

    // Valore zero o negativo passato come parametro
    $responseZero = $this->withSession(['player_id' => $player->id])
        ->get('/ranking/0');

    $responseZero->assertStatus(400);
    $responseZero->assertHeader('Location', '/dashboard');

    // Query parameter con valore non valido
    $responseQuery = $this->withSession(['player_id' => $player->id])
        ->get('/ranking?turn=-1');

    $responseQuery->assertStatus(400);
    $responseQuery->assertHeader('Location', '/dashboard');
});

test('if the page not exists send 404 code', function () {
    $player = Player::create([
        'name' => 'MarioRossi',
        'capital' => 1250000,
    ]);

    // Richiesta di pagina o turno inesistente
    $response = $this->withSession(['player_id' => $player->id])
        ->get('/ranking/999999');

    $response->assertStatus(404);
    $response->assertHeader('Location', '/dashboard');
});

test('if data are received correctly send a 200 code', function () {
    $company = Company::create([
        'name' => 'Market Index',
        'ticker' => 'MIDX',
        'description' => 'Index',
        'shares_value' => 100,
        'rent' => 100,
        'risk' => 10,
    ]);

    $player1 = Player::create([
        'name' => 'PlayerAlfa',
        'capital' => 1000000,
    ]);
    CompanyShare::create([
        'player_id' => $player1->id,
        'company_id' => $company->id,
        'holder_type' => 'PLAYER',
        'quantity' => 10,
    ]);

    $player2 = Player::create([
        'name' => 'PlayerBeta',
        'capital' => 3000000,
    ]);
    CompanyShare::create([
        'player_id' => $player2->id,
        'company_id' => $company->id,
        'holder_type' => 'PLAYER',
        'quantity' => 50,
    ]);

    $player3 = Player::create([
        'name' => 'PlayerGamma',
        'capital' => 2000000,
    ]);
    CompanyShare::create([
        'player_id' => $player3->id,
        'company_id' => $company->id,
        'holder_type' => 'PLAYER',
        'quantity' => 25,
    ]);

    $response = $this->withSession(['player_id' => $player1->id])
        ->get('/ranking');

    $response->assertStatus(200);
    $response->assertViewIs('ranking');
    $response->assertViewHas('ranking');

    // Verifica presenza dei giocatori
    $response->assertSee('PlayerBeta');
    $response->assertSee('PlayerGamma');
    $response->assertSee('PlayerAlfa');

    // Verifica ordinamento decrescente nei dati di classifica
    $ranking = $response->viewData('ranking');
    expect($ranking[0]['name'])->toBe('PlayerBeta')
        ->and($ranking[1]['name'])->toBe('PlayerGamma')
        ->and($ranking[2]['name'])->toBe('PlayerAlfa');

    $content = $response->getContent();
    expect($content)->not->toBeEmpty();

    $posBeta = strpos($content, 'player-rank-'.$player2->id);
    $posGamma = strpos($content, 'player-rank-'.$player3->id);
    $posAlfa = strpos($content, 'player-rank-'.$player1->id);

    expect($posBeta)->toBeLessThan($posGamma);
    expect($posGamma)->toBeLessThan($posAlfa);

    // Verifica campi di ogni card: posizione, nome, capitale, totale azioni possedute
    $response->assertSee('Posizione');
    $response->assertSee('Giocatore');
    $response->assertSee('Capitale totale');
    $response->assertSee('Azioni Possedute');

    $response->assertSee('€3.005.000');
    $response->assertSee('50 quote');
    $response->assertSee('€2.002.500');
    $response->assertSee('25 quote');
    $response->assertSee('€1.001.000');
    $response->assertSee('10 quote');

    // Verifica indicatore giocatore attivo
    $response->assertSee('Tu');
});

test('ranking is calculated by summing capital and total shares value (total assets)', function () {
    // Companies as in Goal 5 specification:
    // V unit price 1.500
    // MA unit price 1.000
    // AAPL unit price 2.500
    $companyV = Company::create([
        'name' => 'Visa Inc.',
        'ticker' => 'V',
        'description' => 'Payments',
        'shares_value' => 1500,
        'rent' => 50,
        'risk' => 2,
    ]);

    $companyMA = Company::create([
        'name' => 'Mastercard Inc.',
        'ticker' => 'MA',
        'description' => 'Payments',
        'shares_value' => 1000,
        'rent' => 40,
        'risk' => 2,
    ]);

    $companyAAPL = Company::create([
        'name' => 'Apple Inc.',
        'ticker' => 'AAPL',
        'description' => 'Technology',
        'shares_value' => 2500,
        'rent' => 60,
        'risk' => 3,
    ]);

    // Player 1:
    // capital = 1.000.000
    // shares: 10 V (15.000) + 15 MA (15.000) + 20 AAPL (50.000) = 80.000 in shares
    // total assets = 1.000.000 + 80.000 = 1.080.000
    $player1 = Player::create([
        'name' => 'Mario',
        'capital' => 1000000,
    ]);
    CompanyShare::create([
        'player_id' => $player1->id,
        'company_id' => $companyV->id,
        'holder_type' => 'PLAYER',
        'quantity' => 10,
    ]);
    CompanyShare::create([
        'player_id' => $player1->id,
        'company_id' => $companyMA->id,
        'holder_type' => 'PLAYER',
        'quantity' => 15,
    ]);
    CompanyShare::create([
        'player_id' => $player1->id,
        'company_id' => $companyAAPL->id,
        'holder_type' => 'PLAYER',
        'quantity' => 20,
    ]);

    // Player 2:
    // capital = 1.050.000 (higher liquid capital than Mario!)
    // 0 shares
    // total assets = 1.050.000 (< Mario's 1.080.000)
    $player2 = Player::create([
        'name' => 'Luigi',
        'capital' => 1050000,
    ]);

    // Player 3:
    // capital = 500.000
    // shares: 500 AAPL (500 * 2.500 = 1.250.000)
    // total assets = 500.000 + 1.250.000 = 1.750.000 (> Mario and Luigi)
    $player3 = Player::create([
        'name' => 'Peach',
        'capital' => 500000,
    ]);
    CompanyShare::create([
        'player_id' => $player3->id,
        'company_id' => $companyAAPL->id,
        'holder_type' => 'PLAYER',
        'quantity' => 500,
    ]);

    $response = $this->withSession(['player_id' => $player1->id])
        ->get('/ranking');

    $response->assertStatus(200);

    $ranking = $response->viewData('ranking');
    expect($ranking)->toHaveCount(3);

    // Position 1: Peach (total assets: 1.750.000)
    expect($ranking[0]['name'])->toBe('Peach')
        ->and($ranking[0]['position'])->toBe(1)
        ->and($ranking[0]['capital'])->toEqual(500000)
        ->and($ranking[0]['total_shares'])->toBe(500);

    // Position 2: Mario (total assets: 1.080.000)
    expect($ranking[1]['name'])->toBe('Mario')
        ->and($ranking[1]['position'])->toBe(2)
        ->and($ranking[1]['capital'])->toEqual(1000000)
        ->and($ranking[1]['total_shares'])->toBe(45);

    // Position 3: Luigi (total assets: 1.050.000)
    expect($ranking[2]['name'])->toBe('Luigi')
        ->and($ranking[2]['position'])->toBe(3)
        ->and($ranking[2]['capital'])->toEqual(1050000)
        ->and($ranking[2]['total_shares'])->toBe(0);
});

test('ranking view displays position, name, capital, and total shares owned, but never displays total assets value', function () {
    $companyV = Company::create([
        'name' => 'Visa Inc.',
        'ticker' => 'V',
        'description' => 'Payments',
        'shares_value' => 1500,
        'rent' => 50,
        'risk' => 2,
    ]);

    $companyMA = Company::create([
        'name' => 'Mastercard Inc.',
        'ticker' => 'MA',
        'description' => 'Payments',
        'shares_value' => 1000,
        'rent' => 40,
        'risk' => 2,
    ]);

    $companyAAPL = Company::create([
        'name' => 'Apple Inc.',
        'ticker' => 'AAPL',
        'description' => 'Technology',
        'shares_value' => 2500,
        'rent' => 60,
        'risk' => 3,
    ]);

    $player1 = Player::create([
        'name' => 'Mario',
        'capital' => 1000000,
    ]);
    CompanyShare::create([
        'player_id' => $player1->id,
        'company_id' => $companyV->id,
        'holder_type' => 'PLAYER',
        'quantity' => 10,
    ]);
    CompanyShare::create([
        'player_id' => $player1->id,
        'company_id' => $companyMA->id,
        'holder_type' => 'PLAYER',
        'quantity' => 15,
    ]);
    CompanyShare::create([
        'player_id' => $player1->id,
        'company_id' => $companyAAPL->id,
        'holder_type' => 'PLAYER',
        'quantity' => 20,
    ]);

    $player2 = Player::create([
        'name' => 'Luigi',
        'capital' => 1050000,
    ]);

    $response = $this->withSession(['player_id' => $player1->id])
        ->get('/ranking');

    $response->assertStatus(200);

    // Shown in view: position, name, total capital, total shares owned
    $response->assertSee('#1');
    $response->assertSee('Mario');
    $response->assertSee('€1.080.000');
    $response->assertSee('45 quote');

    $response->assertSee('#2');
    $response->assertSee('Luigi');
    $response->assertSee('€1.050.000');
    $response->assertSee('0 quote');

    // The partial ranking shows only the total; it must not expand components
    $response->assertDontSee('Valore azioni');
    $response->assertDontSee('Valore NOVA');
    $response->assertDontSee('Holding proporzionali');

    // View data array passed to ranking must not contain total_assets field
    $ranking = $response->viewData('ranking');
    foreach ($ranking as $entry) {
        expect(array_key_exists('total_assets', $entry))->toBeFalse();
    }
});

test('ranking breaks ties in total assets using capital then total shares count', function () {
    $company = Company::create([
        'name' => 'Index Corp',
        'ticker' => 'IDX',
        'description' => 'Test',
        'shares_value' => 100,
        'rent' => 0,
        'risk' => 1,
    ]);

    // Player A: capital 1.000.000 + 10 shares @ 100 = 1.001.000 total assets
    $playerA = Player::create([
        'name' => 'PlayerA',
        'capital' => 1000000,
    ]);
    CompanyShare::create([
        'player_id' => $playerA->id,
        'company_id' => $company->id,
        'holder_type' => 'PLAYER',
        'quantity' => 10,
    ]);

    // Player B: capital 1.001.000 + 0 shares = 1.001.000 total assets (same assets, but higher liquid capital)
    $playerB = Player::create([
        'name' => 'PlayerB',
        'capital' => 1001000,
    ]);

    $response = $this->withSession(['player_id' => $playerA->id])
        ->get('/ranking');

    $response->assertStatus(200);

    $ranking = $response->viewData('ranking');
    // PlayerB should rank higher due to higher capital tie-breaker
    expect($ranking[0]['name'])->toBe('PlayerB')
        ->and($ranking[1]['name'])->toBe('PlayerA');
});
