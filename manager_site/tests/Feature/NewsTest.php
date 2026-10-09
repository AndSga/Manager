<?php

use App\Http\Controllers\NewsController;
use App\Models\Player;

beforeEach(function () {
    NewsController::clearMockEvents();
});

test('if the player is not register send 401 code on events page', function () {
    $response = $this->get('/api/v1/events');

    $response->assertStatus(401);
    $response->assertHeader('Location', '/');
});

test('registered player can access events page and receive 200 code', function () {
    $player = Player::create([
        'name' => 'MarioRossi',
        'capital' => 1250000,
    ]);

    $response = $this->withSession(['player_id' => $player->id])
        ->get('/api/v1/events');

    $response->assertStatus(200);
    $response->assertSee('Notizie ed Eventi');
    $response->assertSee('MarioRossi');
});

test('each news card is divided into two sections: title and description', function () {
    $player = Player::create([
        'name' => 'MarioRossi',
        'capital' => 1250000,
    ]);

    NewsController::addMockEvent([
        'id' => 101,
        'title' => 'Accordo Commerciale Storico tra Apple e Tesla',
        'description' => 'I due giganti industriali hanno siglato una partnership strategica pluriennale per la fornitura di componenti software.',
        'category' => 'Mercato',
    ]);

    $response = $this->withSession(['player_id' => $player->id])
        ->get('/api/v1/events');

    $response->assertStatus(200);

    // Section 1: Title
    $response->assertSee('Accordo Commerciale Storico tra Apple e Tesla');
    $response->assertSee('Mercato');

    // Section 2: Description
    $response->assertSee('I due giganti industriali hanno siglato una partnership strategica');
});

test('when a new event arrives it is shown as first (last arrived, first shown)', function () {
    $player = Player::create([
        'name' => 'MarioRossi',
        'capital' => 1250000,
    ]);

    // First event
    NewsController::addMockEvent([
        'id' => 1,
        'title' => 'PRIMA NOTIZIA: Avvio delle contrattazioni',
        'description' => 'Le contrattazioni sono iniziate regolarmente.',
        'timestamp' => '2026-10-09 10:00:00',
    ]);

    // Second event (arrived later)
    NewsController::addMockEvent([
        'id' => 2,
        'title' => 'SECONDA NOTIZIA: Fluttuazione dei mercati',
        'description' => 'I mercati registrano una forte volatilità.',
        'timestamp' => '2026-10-09 11:00:00',
    ]);

    // Third event (latest arrived)
    NewsController::addMockEvent([
        'id' => 3,
        'title' => 'TERZA NOTIZIA: Annuncio straordinario',
        'description' => 'Nuovo annuncio rilasciato pochi istanti fa.',
        'timestamp' => '2026-10-09 12:00:00',
    ]);

    $response = $this->withSession(['player_id' => $player->id])
        ->get('/api/v1/events');

    $response->assertStatus(200);

    $content = $response->getContent();
    $posThird = strpos($content, 'TERZA NOTIZIA: Annuncio straordinario');
    $posSecond = strpos($content, 'SECONDA NOTIZIA: Fluttuazione dei mercati');
    $posFirst = strpos($content, 'PRIMA NOTIZIA: Avvio delle contrattazioni');

    expect($posThird)->not->toBeFalse();
    expect($posSecond)->not->toBeFalse();
    expect($posFirst)->not->toBeFalse();

    // Verify ordering: Third (latest) < Second < First (oldest)
    expect($posThird)->toBeLessThan($posSecond);
    expect($posSecond)->toBeLessThan($posFirst);
});
