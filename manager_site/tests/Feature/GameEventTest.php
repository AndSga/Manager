<?php

use App\Models\Game;
use App\Models\GameEvent;

test('game_events record can be created and persisted based on Table 8 in database.md', function () {
    $game = Game::create([
        'name' => 'Test Game',
        'status' => 'RUNNING',
        'code' => 123456,
        'current_turn' => 2,
    ]);

    $event = GameEvent::create([
        'game_id' => $game->id,
        'turn_number' => 2,
        'title' => 'Crollo di mercato tech',
        'body' => 'Il settore tecnologico subisce un ribasso del 5% a causa di tensioni globali.',
    ]);

    $this->assertDatabaseHas('game_events', [
        'id' => $event->id,
        'game_id' => $game->id,
        'turn_number' => 2,
        'title' => 'Crollo di mercato tech',
    ]);

    expect($event->turn_number)->toBe(2);
    expect($event->title)->toBe('Crollo di mercato tech');
    expect($event->body)->toContain('settore tecnologico');
    expect($event->game)->not->toBeNull();
    expect($event->game->id)->toBe($game->id);
});

test('game_events defaults turn_number to 1', function () {
    $event = GameEvent::create([
        'title' => 'Inizio partita',
        'body' => 'Benvenuti alla prima sessione di gioco.',
    ]);

    expect($event->turn_number)->toBe(1);
});

test('game relationships with game_events works as expected', function () {
    $game = Game::create([
        'name' => 'Event Game',
        'status' => 'RUNNING',
        'code' => 987654,
    ]);

    $event1 = GameEvent::create([
        'game_id' => $game->id,
        'turn_number' => 1,
        'title' => 'Evento 1',
        'body' => 'Dettaglio 1',
    ]);

    $event2 = GameEvent::create([
        'game_id' => $game->id,
        'turn_number' => 2,
        'title' => 'Evento 2',
        'body' => 'Dettaglio 2',
    ]);

    expect($game->gameEvents)->toHaveCount(2);
    expect($game->gameEvents->pluck('title')->all())->toBe(['Evento 1', 'Evento 2']);
});

test('game_events are deleted when game is deleted (cascade)', function () {
    $game = Game::create([
        'name' => 'Cascade Game',
        'status' => 'FINISHED',
        'code' => 456789,
    ]);

    $event = GameEvent::create([
        'game_id' => $game->id,
        'turn_number' => 1,
        'title' => 'Evento da eliminare',
        'body' => 'Test eliminazione a cascata',
    ]);

    $this->assertDatabaseHas('game_events', ['id' => $event->id]);

    $game->delete();

    $this->assertDatabaseMissing('game_events', ['id' => $event->id]);
});

test('game_events factory creates valid instances', function () {
    $event = GameEvent::factory()->create();

    expect($event)->toBeInstanceOf(GameEvent::class);
    expect($event->game)->toBeInstanceOf(Game::class);
    expect($event->title)->not->toBeEmpty();
    expect($event->body)->not->toBeEmpty();
});

