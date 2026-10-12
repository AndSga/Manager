<?php

use App\Models\Player;

test('GET a /playerLobby restituisce 200 con text/html', function () {
    $player = Player::create([
        'name' => 'MarioRossi',
        'capital' => 1250000,
    ]);

    $response = $this->withSession(['player_id' => $player->id])->get('/playerLobby');

    $response->assertOk();
    $response->assertHeader('Content-Type', 'text/html; charset=UTF-8');
});

test('GET a /playerLobby mostra una card con il nome e il capitale ricevuto del giocatore', function () {
    $player = Player::create([
        'name' => 'LuigiVerdi',
        'capital' => 1250000,
    ]);

    $response = $this->withSession(['player_id' => $player->id])->get('/playerLobby');

    $response->assertOk();
    $response->assertSee('LuigiVerdi');
    $response->assertSee('€1.250.000');
    $response->assertSee('Capitale Ricevuto');
    $response->assertSee('player-card');
});

test('GET a /playerLobby non contiene alcun bottone o link per procedere autonomamente', function () {
    $player = Player::create([
        'name' => 'ToadPlayer',
        'capital' => 1250000,
    ]);

    $response = $this->withSession(['player_id' => $player->id])->get('/playerLobby');

    $response->assertOk();
    $response->assertDontSee('<button type="submit"', false);
    $response->assertDontSee('href="/dashboard"', false);
    $response->assertSee("In attesa che l'amministratore avvii la partita", false);
});

test('GET a /playerLobby contiene lo script JS per il redirect a /dashboard all avvio del gioco', function () {
    $player = Player::create([
        'name' => 'PrincessPeach',
        'capital' => 1250000,
    ]);

    $response = $this->withSession(['player_id' => $player->id])->get('/playerLobby');

    $response->assertOk();
    $response->assertSee('window.location.href = \'/dashboard\'', false);
    $response->assertSee('/lobby/status');
});
