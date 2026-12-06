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

test('la pagina principale contiene il bottone End Game per il game master', function () {
    $this->get('/lobby');
    $this->post('/lobby/start');

    $response = $this->get('/mainPage');

    $response->assertOk();
    $response->assertSee('End Game');
    $response->assertSee('action="'.route('lobby.end').'"', false);
});

test('POST a /lobby/end termina la partita e reindirizza alla classifica finale con status 303', function () {
    $this->get('/lobby');
    $game = Game::latest()->first();
    $this->post('/lobby/start', ['game_id' => $game->id]);

    $response = $this->post('/lobby/end', ['game_id' => $game->id]);

    $response->assertStatus(303);
    $response->assertRedirect('/finalRank?source=mainPage');

    $game->refresh();
    expect($game->status)->toBe('FINISHED');
    expect($game->current_phase)->toBe('TURN_CLOSE');
});

test('GET a /mainPage dopo la chiusura della partita reindirizza alla classifica finale', function () {
    $this->get('/lobby');
    $game = Game::latest()->first();
    $this->post('/lobby/start', ['game_id' => $game->id]);
    $this->post('/lobby/end', ['game_id' => $game->id]);

    $response = $this->get('/mainPage');

    $response->assertStatus(303);
    $response->assertRedirect('/finalRank?source=mainPage');
});

test('GET a /finalRank mostra la classifica finale e il bottone Quit verso la home per i giocatori', function () {
    $player = Player::create([
        'name' => 'MarioRossi',
        'capital' => 1250000,
    ]);

    $response = $this->withSession(['player_id' => $player->id])->get('/finalRank');

    $response->assertOk();
    $response->assertViewIs('final_rank');
    $response->assertSee('Classifica Finale');
    $response->assertSee('MarioRossi');
    $response->assertSee('Game ended');
    $response->assertSee('href="/"', false);
    $response->assertSee('Quit');
});

test('GET a /finalRank con source mainPage mostra il bottone Quit verso la lobby', function () {
    $player = Player::create([
        'name' => 'LuigiVerdi',
        'capital' => 1250000,
    ]);

    $response = $this->withSession(['player_id' => $player->id])->get('/finalRank?source=mainPage');

    $response->assertOk();
    $response->assertSee('Classifica Finale');
    $response->assertSee('href="/lobby"', false);
    $response->assertSee('Quit');
});

test('lo script globale mostra il messaggio Game ended e reindirizza i giocatori alla classifica finale', function () {
    $script = file_get_contents(public_path('js/app.js'));

    expect($script)->toContain('Game ended');
    expect($script)->toContain("'/finalRank?source=player'");
    expect($script)->toContain("'/lobby/status'");
});
