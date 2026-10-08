<?php

use App\Models\Player;

test('la riuscita della registrazione e del redirect, ricezione codice 303 e record creato correttamente sul db', function () {
    $response = $this->post('/api/v1/registration', [
        'name' => 'MarioRossi',
    ]);

    $response->assertStatus(303);
    $response->assertRedirect('/dashboard');

    $this->assertDatabaseHas('players', [
        'name' => 'MarioRossi',
        'capital' => 1250000,
        'shares_count' => 0,
        'society_hold' => 0,
        'NOVA_tokens' => 0,
    ]);

    $player = Player::where('name', 'MarioRossi')->first();
    expect($player)->not->toBeNull();
    expect($player->capital)->toBe(1250000);
    expect($player->shares_count)->toBe(0);
    expect($player->society_hold)->toBe(0);
    expect($player->NOVA_tokens)->toBe(0);
});

test('la riuscita della registrazione con payload JSON, ricezione codice 303 e redirect verso /dashboard', function () {
    $response = $this->postJson('/api/v1/registration', [
        'name' => 'LuigiVerdi',
    ]);

    $response->assertStatus(303);
    $response->assertRedirect('/dashboard');

    $this->assertDatabaseHas('players', [
        'name' => 'LuigiVerdi',
        'capital' => 1250000,
        'shares_count' => 0,
        'society_hold' => 0,
        'NOVA_tokens' => 0,
    ]);
});

test('il fallimento in caso di mancata conformita dei dati (nome assente) e ricezione codice 400', function () {
    $response = $this->post('/api/v1/registration', []);

    $response->assertStatus(400);
    $this->assertDatabaseCount('players', 0);
});

test('il fallimento in caso di mancata conformita dei dati (nome inferiore a 3 caratteri) e ricezione codice 400', function () {
    $response = $this->post('/api/v1/registration', [
        'name' => 'ab',
    ]);

    $response->assertStatus(400);
    $this->assertDatabaseCount('players', 0);
});

test('il fallimento in caso di mancata conformita dei dati (nome superiore a 30 caratteri) e ricezione codice 400', function () {
    $response = $this->post('/api/v1/registration', [
        'name' => str_repeat('a', 31),
    ]);

    $response->assertStatus(400);
    $this->assertDatabaseCount('players', 0);
});

test('il fallimento in caso di mancata conformita dei dati con richiesta JSON e ricezione codice 400', function () {
    $response = $this->postJson('/api/v1/registration', [
        'name' => 'x',
    ]);

    $response->assertStatus(400);
    $response->assertJsonStructure([
        'message',
        'errors' => ['name'],
    ]);
    $this->assertDatabaseCount('players', 0);
});

test('la vista iniziale all avvio mostra il form di registrazione del giocatore (REQ-F01)', function () {
    $response = $this->get('/');

    $response->assertOk();
    $response->assertSee('Manager Live');
    $response->assertSee('action="/api/v1/registration"', false);
    $response->assertSee('name="name"', false);
    $response->assertSee('€1.250.000');
});
