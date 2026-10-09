<?php

use App\Models\Player;
use Database\Seeders\CompaniSeeder;

test('unregistered or unauthenticated player cannot access dashboard and receives 401 with location header', function () {
    $apiResponse = $this->get('/api/v1/dashboard');
    $apiResponse->assertStatus(401);
    $apiResponse->assertHeader('Location', '/');

    $webResponse = $this->get('/dashboard');
    $webResponse->assertStatus(401);
    $webResponse->assertHeader('Location', '/');
});

test('registered player can access GET /api/v1/dashboard and receives 200 rendering all elements correctly', function () {
    $this->seed(CompaniSeeder::class);

    $player = Player::create([
        'name' => 'MarioRossi',
        'capital' => 1250000,
        'shares_count' => 0,
        'society_hold' => 0,
        'NOVA_tokens' => 0,
    ]);

    $response = $this->withSession(['player_id' => $player->id])->get('/api/v1/dashboard');

    $response->assertOk();
    $response->assertHeader('Content-Type', 'text/html; charset=UTF-8');

    // Player summary
    $response->assertSee('MarioRossi');
    $response->assertSee('€1.250.000');
    $response->assertSee('Totale azioni possedute');

    // Market preview (Apple has highest price €2.490)
    $response->assertSee('Apple');
    $response->assertSee('€2.490');
    $response->assertSee('+0,0%');

    // Holding preview (non-partner state)
    $response->assertSee('Holding');
    $response->assertSee('Non sei socio di alcuna holding');

    // News preview
    $response->assertSee('Latest News');

    // Ranking preview
    $response->assertSee('Position - 1');

    // Navigation blocks
    $response->assertSee('href="#portafoglio"', false);
    $response->assertSee('href="/api/v1/CompaniesDashboard"', false);
    $response->assertSee('href="#holding"', false);
    $response->assertSee('href="#notizie"', false);
    $response->assertSee('href="#classifica"', false);
});

test('web route /dashboard is accessible by registered player and returns 200', function () {
    $this->seed(CompaniSeeder::class);

    $player = Player::create([
        'name' => 'LuigiVerdi',
        'capital' => 1250000,
        'shares_count' => 0,
        'society_hold' => 0,
        'NOVA_tokens' => 0,
    ]);

    $response = $this->withSession(['player_id' => $player->id])->get('/dashboard');

    $response->assertOk();
    $response->assertSee('LuigiVerdi');
    $response->assertSee('Latest News');
    $response->assertSee('Position - 1');
});

test('ranking preview dynamically computes player ranking position', function () {
    // Player 1 has 1.000.000
    $player1 = Player::create([
        'name' => 'PlayerOne',
        'capital' => 1000000,
        'shares_count' => 0,
    ]);

    // Player 2 has 2.000.000
    $player2 = Player::create([
        'name' => 'PlayerTwo',
        'capital' => 2000000,
        'shares_count' => 0,
    ]);

    // Player 1 should see Position - 2
    $response1 = $this->withSession(['player_id' => $player1->id])->get('/api/v1/dashboard');
    $response1->assertOk();
    $response1->assertSee('Position - 2');

    // Player 2 should see Position - 1
    $response2 = $this->withSession(['player_id' => $player2->id])->get('/api/v1/dashboard');
    $response2->assertOk();
    $response2->assertSee('Position - 1');
});

test('holding preview displays total shares and capital when player is partner of holdings', function () {
    $player = Player::create([
        'name' => 'PartnerPlayer',
        'capital' => 1500000,
        'shares_count' => 150,
        'society_hold' => 1,
    ]);

    $response = $this->withSession(['player_id' => $player->id])->get('/api/v1/dashboard');

    $response->assertOk();
    $response->assertSee('Holding');
    $response->assertSee('150');
    $response->assertSee('€1.500.000');
    $response->assertDontSee('Non sei socio di alcuna holding');
});

test('holding card displays "You are not a partner in any holding" and is disabled when player is not partner', function () {
    $player = Player::create([
        'name' => 'NonPartnerPlayer',
        'capital' => 1250000,
        'society_hold' => 0,
        'holdings' => [],
    ]);

    $response = $this->withSession(['player_id' => $player->id])->get('/api/v1/dashboard');

    $response->assertOk();
    $response->assertSee('You are not a partner in any holding');

    // Card is disabled: contains card-disabled and aria-disabled="true"
    $response->assertSee('card-disabled');
    $response->assertSee('aria-disabled="true"', false);
    $response->assertSee('onclick="event.preventDefault(); return false;"', false);
});

test('holding card contains only names of holdings and links directly to holdings page when player is partner', function () {
    $player = Player::create([
        'name' => 'PartnerPlayerTwo',
        'capital' => 2000000,
        'society_hold' => 2,
        'holdings' => ['Nova Capital Holding', 'Apex Ventures Holding'],
    ]);

    $response = $this->withSession(['player_id' => $player->id])->get('/api/v1/dashboard');

    $response->assertOk();

    // Card contains only names of holdings
    $response->assertSee('Nova Capital Holding');
    $response->assertSee('Apex Ventures Holding');
    $response->assertDontSee('You are not a partner in any holding');

    // Card is enabled and links directly to holdings page without modal
    $response->assertDontSee('id="card-holding" class="nav-block-card card-disabled"', false);
    $response->assertSee('id="card-holding" class="nav-block-card"', false);
    $response->assertSee('href="/api/v1/'.$player->id.'/holdings"', false);
    $response->assertDontSee('openHoldingsModal');
    $response->assertDontSee('id="holdings-modal"', false);
});
