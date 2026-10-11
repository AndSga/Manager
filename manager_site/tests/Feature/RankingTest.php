<?php

use App\Models\Company;
use App\Models\CompanyShare;
use App\Models\Player;

test('if the player is not register send 401 code', function () {
    $response = $this->get('/api/v1/ranking');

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
        ->get('/api/v1/ranking/invalid');

    $responseInvalid->assertStatus(400);
    $responseInvalid->assertHeader('Location', '/dashboard');

    // Valore zero o negativo passato come parametro
    $responseZero = $this->withSession(['player_id' => $player->id])
        ->get('/api/v1/ranking/0');

    $responseZero->assertStatus(400);
    $responseZero->assertHeader('Location', '/dashboard');

    // Query parameter con valore non valido
    $responseQuery = $this->withSession(['player_id' => $player->id])
        ->get('/api/v1/ranking?turn=-1');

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
        ->get('/api/v1/ranking/999999');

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
        ->get('/api/v1/ranking');

    $response->assertStatus(200);
    $response->assertViewIs('ranking');
    $response->assertViewHas('ranking');

    // Verifica presenza dei giocatori
    $response->assertSee('PlayerBeta');
    $response->assertSee('PlayerGamma');
    $response->assertSee('PlayerAlfa');

    // Verifica ordinamento per capitale decrescente:
    // #1 PlayerBeta (€3.000.000), #2 PlayerGamma (€2.000.000), #3 PlayerAlfa (€1.000.000)
    $content = $response->getContent();
    expect($content)->not->toBeEmpty();

    $posBeta = strpos($content, 'PlayerBeta');
    $posGamma = strpos($content, 'PlayerGamma');
    $posAlfa = strpos($content, 'PlayerAlfa');

    expect($posBeta)->toBeLessThan($posGamma);
    expect($posGamma)->toBeLessThan($posAlfa);

    // Verifica campi di ogni card: posizione, nome, capitale, totale azioni possedute
    $response->assertSee('Posizione');
    $response->assertSee('Giocatore');
    $response->assertSee('Capitale Totale');
    $response->assertSee('Azioni Possedute');

    $response->assertSee('€3.000.000');
    $response->assertSee('50 quote');
    $response->assertSee('€2.000.000');
    $response->assertSee('25 quote');
    $response->assertSee('€1.000.000');
    $response->assertSee('10 quote');

    // Verifica indicatore giocatore attivo
    $response->assertSee('Tu');
});
