<?php

use App\Models\Player;

test('if the player is not register send 401 code on holdings page', function () {
    $player = Player::create([
        'name' => 'MarioRossi',
        'capital' => 1250000,
    ]);

    $response = $this->get('/api/v1/'.$player->id.'/holdings');

    $response->assertStatus(401);
    $response->assertHeader('Location', '/');
});

test('if data are not correct send 400 code on holdings page', function () {
    $player = Player::create([
        'name' => 'MarioRossi',
        'capital' => 1250000,
    ]);

    // Invalid non-numeric string
    $responseInvalid = $this->withSession(['player_id' => $player->id])
        ->get('/api/v1/invalid/holdings');

    $responseInvalid->assertStatus(400);
    $responseInvalid->assertHeader('Location', '/dashboard');

    // Invalid non-positive integer
    $responseZero = $this->withSession(['player_id' => $player->id])
        ->get('/api/v1/0/holdings');

    $responseZero->assertStatus(400);
    $responseZero->assertHeader('Location', '/dashboard');
});

test('if the page not exists send 404 code on holdings page', function () {
    $player = Player::create([
        'name' => 'MarioRossi',
        'capital' => 1250000,
    ]);

    // Non-existent player
    $response = $this->withSession(['player_id' => $player->id])
        ->get('/api/v1/999999/holdings');

    $response->assertStatus(404);
    $response->assertHeader('Location', '/dashboard');
});

test('registered player can view holdings dashboard with vertical list of cards', function () {
    $player = Player::create([
        'name' => 'MarioRossi',
        'capital' => 1250000,
        'society_hold' => 2,
        'holdings' => [
            [
                'id' => 1,
                'name' => 'Nova Capital Holding',
                'capital' => 3000000,
                'partners_name' => 'MarioRossi, LuigiVerdi',
                'total_shares' => 250,
                'total_nova_tokens' => 45,
            ],
            [
                'id' => 2,
                'name' => 'Apex Ventures Holding',
                'capital' => 7500000,
                'partners_name' => 'MarioRossi, AnnaNeri',
                'total_shares' => 600,
                'total_nova_tokens' => 90,
            ],
        ],
    ]);

    $response = $this->withSession(['player_id' => $player->id])
        ->get('/api/v1/'.$player->id.'/holdings');

    $response->assertOk();
    $response->assertHeader('Content-Type', 'text/html; charset=UTF-8');

    // Check vertical list contains both holdings
    $response->assertSee('Nova Capital Holding');
    $response->assertSee('Apex Ventures Holding');

    // Check capital (first element, bigger)
    $response->assertSee('€3.000.000');
    $response->assertSee('€7.500.000');

    // Check partners name
    $response->assertSee('Partners name');
    $response->assertSee('MarioRossi, LuigiVerdi');
    $response->assertSee('MarioRossi, AnnaNeri');

    // Check total shares owned
    $response->assertSee('Total shares owned');
    $response->assertSee('250');
    $response->assertSee('600');

    // Check total nova tokens owned
    $response->assertSee('Total nova tokens owned');
    $response->assertSee('45');
    $response->assertSee('90');

    // Check link to each holding detail page
    $response->assertSee('/api/v1/'.$player->id.'/holdings/1');
    $response->assertSee('/api/v1/'.$player->id.'/holdings/2');
});

test('clicking holding card opens holding detail page with all details', function () {
    $player = Player::create([
        'name' => 'MarioRossi',
        'capital' => 1250000,
        'society_hold' => 1,
        'holdings' => [
            [
                'id' => 1,
                'name' => 'Titan Holding Group',
                'capital' => 4200000,
                'partners_name' => 'MarioRossi, CarloBianchi',
                'total_shares' => 380,
                'total_nova_tokens' => 55,
            ],
        ],
    ]);

    $response = $this->withSession(['player_id' => $player->id])
        ->get('/api/v1/'.$player->id.'/holdings/1');

    $response->assertOk();
    $response->assertSee('Titan Holding Group');
    $response->assertSee('€4.200.000');
    $response->assertSee('MarioRossi, CarloBianchi');
    $response->assertSee('380');
    $response->assertSee('55');
});
