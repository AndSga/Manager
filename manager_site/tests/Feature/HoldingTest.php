<?php

use App\Models\Company;
use App\Models\CompanyShare;
use App\Models\Holding;
use App\Models\HoldingMember;
use App\Models\Player;

test('if the player is not register send 401 code on holding detail page', function () {
    $player = Player::create([
        'name' => 'MarioRossi',
        'capital' => 1250000,
    ]);

    $response = $this->get('/players/'.$player->id.'/holdings/1');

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
        ->get('/players/invalid/holdings/1')
        ->assertStatus(400)
        ->assertHeader('Location', '/dashboard');

    // Invalid zero or negative player_id
    $this->withSession(['player_id' => $player->id])
        ->get('/players/0/holdings/1')
        ->assertStatus(400)
        ->assertHeader('Location', '/dashboard');

    // Invalid zero or negative holding_id
    $this->withSession(['player_id' => $player->id])
        ->get('/players/'.$player->id.'/holdings/0')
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
        ->get('/players/999999/holdings/1')
        ->assertStatus(404);

    // Non-existent holding
    $this->withSession(['player_id' => $player->id])
        ->get('/players/'.$player->id.'/holdings/999999')
        ->assertStatus(404);
});

test('holding model has valid relationships and attributes', function () {
    $player = Player::create([
        'name' => 'PartnerOne',
        'capital' => 1000000,
    ]);

    $holding = Holding::create([
        'name' => 'Global Ventures',
        'capital' => 3000000,
        'nova_tokens' => 10,
    ]);

    HoldingMember::create([
        'player_id' => $player->id,
        'holding_id' => $holding->id,
        'capital_supplied' => 1000000,
        'own_percentage' => 33.33,
    ]);

    expect($holding->id)->not->toBeNull()
        ->and($holding->name)->toBe('Global Ventures')
        ->and((float) $holding->capital)->toBe(3000000.0)
        ->and($holding->nova_tokens)->toBe(10)
        ->and($holding->members)->toHaveCount(1)
        ->and($holding->members->first()?->name)->toBe('PartnerOne');
});

test('if data are received correctly send 200 code on holding detail page', function () {
    $mario = Player::create([
        'name' => 'MarioRossi',
        'capital' => 1250000,
    ]);

    $luigi = Player::create([
        'name' => 'LuigiVerdi',
        'capital' => 1250000,
    ]);

    $holding = Holding::create([
        'name' => 'Holding_Alpha',
        'capital' => 2500000,
        'nova_tokens' => 30,
    ]);

    HoldingMember::create([
        'player_id' => $mario->id,
        'holding_id' => $holding->id,
        'capital_supplied' => 1250000,
        'own_percentage' => 50.00,
    ]);

    HoldingMember::create([
        'player_id' => $luigi->id,
        'holding_id' => $holding->id,
        'capital_supplied' => 1250000,
        'own_percentage' => 50.00,
    ]);

    $apple = Company::create([
        'name' => 'Apple',
        'ticker' => 'AAPL',
        'description' => 'Big tech apple',
        'shares_value' => 2490,
        'rent' => 1000,
        'risk' => 20,
    ]);

    $tesla = Company::create([
        'name' => 'Tesla',
        'ticker' => 'TSLA',
        'description' => 'EV maker tesla',
        'shares_value' => 780,
        'rent' => 800,
        'risk' => 35,
    ]);

    CompanyShare::create([
        'holding_id' => $holding->id,
        'company_id' => $apple->id,
        'holder_type' => 'HOLDING',
        'quantity' => 100,
    ]);

    CompanyShare::create([
        'holding_id' => $holding->id,
        'company_id' => $tesla->id,
        'holder_type' => 'HOLDING',
        'quantity' => 150,
    ]);

    $response = $this->withSession(['player_id' => $mario->id])
        ->get('/players/'.$mario->id.'/holdings/'.$holding->id);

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
        'nova_tokens' => 50,
    ]);

    HoldingMember::create([
        'player_id' => $player->id,
        'holding_id' => $holding->id,
        'capital_supplied' => 5000000,
        'own_percentage' => 100.00,
    ]);

    $company = Company::create([
        'name' => 'Holding Subsidiary SpA',
        'ticker' => 'HSS',
        'description' => 'Azienda sussidiaria',
        'shares_value' => 500,
        'rent' => 2500,
        'risk' => 30,
        'inactive_penalty' => 1.00,
        'owner_type' => 'HOLDING',
        'owner_id' => $holding->id,
        'total_shares' => 1000,
        'available_system_shares' => 400,
    ]);

    $response = $this->withSession(['player_id' => $player->id])
        ->get('/players/'.$player->id.'/holdings/'.$holding->id);

    $response->assertStatus(200);
    $response->assertSee('Società Controllate');
    $response->assertSee('Holding Subsidiary SpA');
    $response->assertSee('HSS');
    $response->assertSee('/CompaniesDashboard/'.$company->id);
});

test('if holding does not own companies owned company section is invisible', function () {
    $player = Player::create([
        'name' => 'MarioRossi',
        'capital' => 1250000,
    ]);

    $holding = Holding::create([
        'name' => 'Empty Holding',
        'capital' => 1000000,
        'nova_tokens' => 0,
    ]);

    HoldingMember::create([
        'player_id' => $player->id,
        'holding_id' => $holding->id,
        'capital_supplied' => 1000000,
        'own_percentage' => 100.00,
    ]);

    $response = $this->withSession(['player_id' => $player->id])
        ->get('/players/'.$player->id.'/holdings/'.$holding->id);

    $response->assertStatus(200);
    $response->assertDontSee('Società Controllate');
});
