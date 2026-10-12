<?php

use App\Models\Game;
use App\Models\Player;

test('apertura della lobby crea una nuova istanza di Game con stato LOBBY e codice a 6 cifre', function () {
    $initialGamesCount = Game::count();

    $response = $this->get('/lobby');

    $response->assertOk();
    $response->assertHeader('Content-Type', 'text/html; charset=UTF-8');

    expect(Game::count())->toBe($initialGamesCount + 1);

    $game = Game::latest()->first();
    expect($game)->not->toBeNull();
    expect($game->status)->toBe('LOBBY');
    expect((string) $game->code)->toMatch('/^\d{6}$/');
});

test('la vista della lobby visualizza il nome del gioco Manager Live e il codice della partita', function () {
    $response = $this->get('/lobby');

    $response->assertOk();
    $game = Game::latest()->first();

    $response->assertSee('Manager Live');
    $response->assertSee((string) $game->code);
});

test('la vista della lobby visualizza le card di tutti i giocatori registrati contemporaneamente', function () {
    $player1 = Player::create(['name' => 'MarioRossi', 'capital' => 1250000]);
    $player2 = Player::create(['name' => 'LuigiVerdi', 'capital' => 1250000]);
    $player3 = Player::create(['name' => 'PeachPrincess', 'capital' => 1250000]);

    $response = $this->get('/lobby');

    $response->assertOk();
    $response->assertSee('MarioRossi');
    $response->assertSee('LuigiVerdi');
    $response->assertSee('PeachPrincess');
    $response->assertSee('player-card');
});

test('la lobby contiene un bottone che invia la richiesta POST a /lobby/start', function () {
    $response = $this->get('/lobby');

    $response->assertOk();
    $response->assertSee('action="'.route('lobby.start').'"', false);
    $response->assertSee('method="POST"', false);
    $response->assertSee('Avvia Partita');
});

test('POST a /lobby/start aggiorna lo stato del gioco a RUNNING e reindirizza a /mainPage con status 303', function () {
    $this->get('/lobby');
    $game = Game::latest()->first();
    expect($game->status)->toBe('LOBBY');

    $response = $this->post('/lobby/start', [
        'game_id' => $game->id,
    ]);

    $response->assertStatus(303);
    $response->assertRedirect('/mainPage');

    $game->refresh();
    expect($game->status)->toBe('RUNNING');
});

test('GET a /mainPage restituisce 200 con la schermata principale del gioco', function () {
    $this->get('/lobby');
    $this->post('/lobby/start');

    $response = $this->get('/mainPage');

    $response->assertOk();
    $response->assertHeader('Content-Type', 'text/html; charset=UTF-8');
    $response->assertSee('Manager Live');
    $response->assertSee('Partita avviata con successo');
});

test('GET a /lobby/status restituisce lo stato del gioco e i giocatori in JSON per il polling', function () {
    $this->get('/lobby');
    $game = Game::latest()->first();
    Player::create(['name' => 'ToadPlayer', 'game_id' => $game->id]);

    $response = $this->getJson('/lobby/status?game_id='.$game->id);

    $response->assertOk();
    $response->assertJson([
        'status' => 'LOBBY',
        'code' => (string) $game->code,
        'players' => ['ToadPlayer'],
    ]);
});
