<?php

use App\Models\Company;
use App\Models\Holding;
use App\Models\Player;

test('if the player is not register send 401 code on holding detail page', function () {
    $player = Player::create([
        'name' => 'MarioRossi',
        'capital' => 1250000,
    ]);

    $response = $this->get('/api/v1/'.$player->id.'/holdings/1');

    $response->assertStatus(401);
    $response->assertHeader('Location', '/');
});

test('if data are not correct send 400 code on holding detail page', function () {
    $player = Player::create([
        'name' => 'MarioRossi',
        'capital' => 1250000,
    ]);

    // Invalid non-numeric player_id
    $this->withSession(['player_id' => $player->id])
        ->get('/api/v1/invalid/holdings/1')
        ->assertStatus(400)
        ->assertHeader('Location', '/dashboard');

    // Invalid zero or negative player_id
    $this->withSession(['player_id' => $player->id])
        ->get('/api/v1/0/holdings/1')
        ->assertStatus(400)
        ->assertHeader('Location', '/dashboard');

    // Invalid zero or negative holding_id
    $this->withSession(['player_id' => $player->id])
        ->get('/api/v1/'.$player->id.'/holdings/0')
        ->assertStatus(400)
        ->assertHeader('Location', '/dashboard');
});

test('if the page not exists send 404 code on holding detail page', function () {
    $player = Player::create([
        'name' => 'MarioRossi',
        'capital' => 1250000,
    ]);

    // Non-existent player
    $this->withSession(['player_id' => $player->id])
        ->get('/api/v1/999999/holdings/1')
        ->assertStatus(404);

    // Non-existent holding
    $this->withSession(['player_id' => $player->id])
        ->get('/api/v1/'.$player->id.'/holdings/999999')
        ->assertStatus(404);
});

test('if data are received correctly send 200 code on holding detail page', function () {
    $player = Player::create([
        'name' => 'MarioRossi',
        'capital' => 1250000,
    ]);

    $holding = Holding::create([
        'name' => 'Holding_Alpha',
        'capital' => 2500000,
        'partners' => ['MarioRossi', 'LuigiVerdi'],
        'partners_name' => 'MarioRossi, LuigiVerdi',
        'total_shares' => 250,
        'total_nova_tokens' => 30,
        'movements' => [
            ['type' => 'BUY', 'description' => 'Acquisto 100 quote Apple', 'amount' => 249000, 'date' => '2026-10-09'],
            ['type' => 'BUY', 'description' => 'Acquisto 150 quote Tesla', 'amount' => 117000, 'date' => '2026-10-09'],
        ],
        'companies' => [
            [
                'company_name' => 'Apple',
                'ticker' => 'AAPL',
                'shares' => 100,
                'share_value' => '€2.490',
                'growth_percentage' => '+1,5%',
            ],
            [
                'company_name' => 'Tesla',
                'ticker' => 'TSLA',
                'shares' => 150,
                'share_value' => '€780',
                'growth_percentage' => '+0,5%',
            ],
        ],
    ]);

    $response = $this->withSession(['player_id' => $player->id])
        ->get('/api/v1/'.$player->id.'/holdings/'.$holding->id);

    $response->assertStatus(200);

    // 1. Capital Card
    $response->assertSee('Holding_Alpha');
    $response->assertSee('€2.500.000');
    $response->assertSee('MarioRossi, LuigiVerdi');

    // 2. Movements Card
    $response->assertSee('Acquisto 100 quote Apple');
    $response->assertSee('Acquisto 150 quote Tesla');

    // 3. Shares Owned Table
    $response->assertSee('Company');
    $response->assertSee('Shares for that company');
    $response->assertSee('Value of one share');
    $response->assertSee('Growth percentage');
    $response->assertSee('AAPL');
    $response->assertSee('TSLA');
    $response->assertSee('€2.490');
    $response->assertSee('€780');
});

test('if holding owns companies render owned company cards and link to company page', function () {
    $player = Player::create([
        'name' => 'MarioRossi',
        'capital' => 1250000,
    ]);

    $holding = Holding::create([
        'name' => 'Titan Holding Group',
        'capital' => 5000000,
        'partners' => ['MarioRossi'],
        'partners_name' => 'MarioRossi',
        'total_shares' => 600,
        'total_nova_tokens' => 50,
    ]);

    $company = Company::create([
        'name' => 'Holding Subsidiary SpA',
        'ticker' => 'HSS',
        'description' => 'Azienda sussidiaria',
        'shares_value' => 500,
        'share_price' => 500,
        'price' => 500,
        'rent' => 2500,
        'risk' => 30,
        'inactive_penalty' => 1.00,
        'owner_type' => 'HOLDING',
        'owner_id' => $holding->id,
        'owner_name' => $holding->name,
        'player_owned_shares' => 600,
    ]);

    $response = $this->withSession(['player_id' => $player->id])
        ->get('/api/v1/'.$player->id.'/holdings/'.$holding->id);

    $response->assertStatus(200);
    $response->assertSee('Società Controllate');
    $response->assertSee('Holding Subsidiary SpA');
    $response->assertSee('HSS');
    $response->assertSee('/api/v1/CompaniesDashboard/'.$company->id);
});

test('if holding does not own companies owned company section is invisible', function () {
    $player = Player::create([
        'name' => 'MarioRossi',
        'capital' => 1250000,
    ]);

    $holding = Holding::create([
        'name' => 'Empty Holding',
        'capital' => 1000000,
        'partners' => ['MarioRossi'],
        'partners_name' => 'MarioRossi',
    ]);

    $response = $this->withSession(['player_id' => $player->id])
        ->get('/api/v1/'.$player->id.'/holdings/'.$holding->id);

    $response->assertStatus(200);
    $response->assertDontSee('Società Controllate');
});
