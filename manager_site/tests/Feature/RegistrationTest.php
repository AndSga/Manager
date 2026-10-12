<?php

use App\Models\Game;
use App\Models\Player;

test('la riuscita della registrazione e del redirect, ricezione codice 303 e record creato correttamente sul db', function () {
    $game = Game::create([
        'name' => 'Manager Live',
        'code' => '123456',
        'status' => 'LOBBY',
    ]);

    $response = $this->post('/registration', [
        'name' => 'MarioRossi',
        'game_code' => '123456',
    ]);

    $response->assertStatus(303);
    $response->assertRedirect('/playerLobby');

    $this->assertDatabaseHas('players', [
        'name' => 'MarioRossi',
        'game_id' => $game->id,
        'capital' => 1250000,
        'nova_tokens' => 0,
    ]);

    $player = Player::where('name', 'MarioRossi')->first();
    expect($player)->not->toBeNull();
    expect((int) $player->capital)->toBe(1250000);
    expect($player->nova_tokens)->toBe(0);
});

test('la riuscita della registrazione con payload JSON, ricezione codice 303 e redirect verso /playerLobby', function () {
    $game = Game::create([
        'name' => 'Manager Live',
        'code' => '654321',
        'status' => 'LOBBY',
    ]);

    $response = $this->postJson('/registration', [
        'name' => 'LuigiVerdi',
        'game_code' => '654321',
    ]);

    $response->assertStatus(303);
    $response->assertRedirect('/playerLobby');

    $this->assertDatabaseHas('players', [
        'name' => 'LuigiVerdi',
        'game_id' => $game->id,
        'capital' => 1250000,
        'nova_tokens' => 0,
    ]);
});

test('il fallimento in caso di mancata conformita dei dati (nome assente) e ricezione codice 400', function () {
    $game = Game::create([
        'name' => 'Manager Live',
        'code' => '123456',
        'status' => 'LOBBY',
    ]);

    $response = $this->post('/registration', [
        'game_code' => '123456',
    ]);

    $response->assertStatus(400);
    $this->assertDatabaseCount('players', 0);
});

test('il fallimento in caso di mancata conformita dei dati (nome inferiore a 3 caratteri) e ricezione codice 400', function () {
    $game = Game::create([
        'name' => 'Manager Live',
        'code' => '123456',
        'status' => 'LOBBY',
    ]);

    $response = $this->post('/registration', [
        'name' => 'ab',
        'game_code' => '123456',
    ]);

    $response->assertStatus(400);
    $this->assertDatabaseCount('players', 0);
});

test('il fallimento in caso di mancata conformita dei dati (nome superiore a 30 caratteri) e ricezione codice 400', function () {
    $game = Game::create([
        'name' => 'Manager Live',
        'code' => '123456',
        'status' => 'LOBBY',
    ]);

    $response = $this->post('/registration', [
        'name' => str_repeat('a', 31),
        'game_code' => '123456',
    ]);

    $response->assertStatus(400);
    $this->assertDatabaseCount('players', 0);
});

test('il fallimento in caso di codice di gioco non valido o inesistente e ricezione codice 400', function () {
    $response = $this->post('/registration', [
        'name' => 'ValidPlayer',
        'game_code' => '999999',
    ]);

    $response->assertStatus(400);
    $this->assertDatabaseCount('players', 0);
});

test('il fallimento in caso di mancata conformita dei dati con richiesta JSON e ricezione codice 400', function () {
    $response = $this->postJson('/registration', [
        'name' => 'x',
    ]);

    $response->assertStatus(400);
    $response->assertJsonStructure([
        'message',
        'errors' => ['name', 'game_code'],
    ]);
    $this->assertDatabaseCount('players', 0);
});

test('la vista iniziale all avvio mostra il form di registrazione del giocatore (REQ-F01)', function () {
    $response = $this->get('/');

    $response->assertOk();
    $response->assertSee('Manager Live');
    $response->assertSee('/registration', false);
    $response->assertSee('name="name"', false);
    $response->assertSee('name="game_code"', false);
});
