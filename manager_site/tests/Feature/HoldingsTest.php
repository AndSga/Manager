<?php

use App\Models\Company;
use App\Models\CompanyShare;
use App\Models\Holding;
use App\Models\HoldingMember;
use App\Models\Player;

test('if the player is not register send 401 code on holdings page', function () {
    $player = Player::create([
        'name' => 'MarioRossi',
        'capital' => 1250000,
    ]);

    $response = $this->get('/players/'.$player->id.'/holdings');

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
        ->get('/players/invalid/holdings');

    $responseInvalid->assertStatus(400);
    $responseInvalid->assertHeader('Location', '/dashboard');

    // Invalid non-positive integer
    $responseZero = $this->withSession(['player_id' => $player->id])
        ->get('/players/0/holdings');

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
        ->get('/players/999999/holdings');

    $response->assertStatus(404);
    $response->assertHeader('Location', '/dashboard');
});

test('registered player can view holdings dashboard with vertical list of cards', function () {
    $player = Player::create([
        'name' => 'MarioRossi',
        'capital' => 1250000,
    ]);

    $luigi = Player::create([
        'name' => 'LuigiVerdi',
        'capital' => 1000000,
    ]);

    $anna = Player::create([
        'name' => 'AnnaNeri',
        'capital' => 1000000,
    ]);

    $holding1 = Holding::create([
        'name' => 'Nova Capital Holding',
        'capital' => 3000000,
        'nova_tokens' => 45,
    ]);

    $holding2 = Holding::create([
        'name' => 'Apex Ventures Holding',
        'capital' => 7500000,
        'nova_tokens' => 90,
    ]);

    HoldingMember::create([
        'player_id' => $player->id,
        'holding_id' => $holding1->id,
        'capital_supplied' => 1500000,
        'own_percentage' => 50.0,
    ]);

    HoldingMember::create([
        'player_id' => $luigi->id,
        'holding_id' => $holding1->id,
        'capital_supplied' => 1500000,
        'own_percentage' => 50.0,
    ]);

    HoldingMember::create([
        'player_id' => $player->id,
        'holding_id' => $holding2->id,
        'capital_supplied' => 3750000,
        'own_percentage' => 50.0,
    ]);

    HoldingMember::create([
        'player_id' => $anna->id,
        'holding_id' => $holding2->id,
        'capital_supplied' => 3750000,
        'own_percentage' => 50.0,
    ]);

    $company = Company::create([
        'name' => 'TestCo',
        'ticker' => 'TCO',
        'description' => 'Test co',
        'shares_value' => 100,
        'rent' => 100,
        'risk' => 10,
    ]);

    CompanyShare::create([
        'holding_id' => $holding1->id,
        'company_id' => $company->id,
        'holder_type' => 'HOLDING',
        'quantity' => 250,
    ]);

    CompanyShare::create([
        'holding_id' => $holding2->id,
        'company_id' => $company->id,
        'holder_type' => 'HOLDING',
        'quantity' => 600,
    ]);

    $response = $this->withSession(['player_id' => $player->id])
        ->get('/players/'.$player->id.'/holdings');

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
    $response->assertSee('/players/'.$player->id.'/holdings/'.$holding1->id);
    $response->assertSee('/players/'.$player->id.'/holdings/'.$holding2->id);
});

test('clicking holding card opens holding detail page with all details', function () {
    $player = Player::create([
        'name' => 'MarioRossi',
        'capital' => 1250000,
    ]);

    $carlo = Player::create([
        'name' => 'CarloBianchi',
        'capital' => 1000000,
    ]);

    $holding = Holding::create([
        'name' => 'Titan Holding Group',
        'capital' => 4200000,
        'nova_tokens' => 55,
    ]);

    HoldingMember::create([
        'player_id' => $player->id,
        'holding_id' => $holding->id,
        'capital_supplied' => 2100000,
        'own_percentage' => 50.0,
    ]);

    HoldingMember::create([
        'player_id' => $carlo->id,
        'holding_id' => $holding->id,
        'capital_supplied' => 2100000,
        'own_percentage' => 50.0,
    ]);

    $company = Company::create([
        'name' => 'Titan Subsidiary',
        'ticker' => 'TSUB',
        'description' => 'Subsidiary',
        'shares_value' => 100,
        'rent' => 100,
        'risk' => 10,
    ]);

    CompanyShare::create([
        'holding_id' => $holding->id,
        'company_id' => $company->id,
        'holder_type' => 'HOLDING',
        'quantity' => 380,
    ]);

    $response = $this->withSession(['player_id' => $player->id])
        ->get('/players/'.$player->id.'/holdings/'.$holding->id);

    $response->assertOk();
    $response->assertSee('Titan Holding Group');
    $response->assertSee('€4.200.000');
    $response->assertSee('MarioRossi, CarloBianchi');
    $response->assertSee('380');
    $response->assertSee('55');
});
