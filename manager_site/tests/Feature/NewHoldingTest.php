<?php

use App\Models\Holding;
use App\Models\HoldingMember;
use App\Models\Player;

test('unregistered or unauthenticated player cannot access GET /api/v1/{player_id}/NewHolding and receives 401 with location header', function () {
    $player = Player::create([
        'name' => 'MarioRossi',
        'capital' => 1250000,
    ]);

    $response = $this->get('/api/v1/'.$player->id.'/NewHolding');

    $response->assertStatus(401);
    $response->assertHeader('Location', '/');
});

test('invalid player_id on GET /api/v1/{player_id}/NewHolding returns 400 with location header', function () {
    $player = Player::create([
        'name' => 'MarioRossi',
        'capital' => 1250000,
    ]);

    // Non-numeric string
    $responseInvalid = $this->withSession(['player_id' => $player->id])
        ->get('/api/v1/invalid/NewHolding');

    $responseInvalid->assertStatus(400);
    $responseInvalid->assertHeader('Location', '/dashboard');

    // Non-positive integer (zero)
    $responseZero = $this->withSession(['player_id' => $player->id])
        ->get('/api/v1/0/NewHolding');

    $responseZero->assertStatus(400);
    $responseZero->assertHeader('Location', '/dashboard');

    // Negative integer
    $responseNegative = $this->withSession(['player_id' => $player->id])
        ->get('/api/v1/-5/NewHolding');

    $responseNegative->assertStatus(400);
    $responseNegative->assertHeader('Location', '/dashboard');
});

test('non-existent player on GET /api/v1/{player_id}/NewHolding returns 404 with location header', function () {
    $player = Player::create([
        'name' => 'MarioRossi',
        'capital' => 1250000,
    ]);

    $response = $this->withSession(['player_id' => $player->id])
        ->get('/api/v1/999999/NewHolding');

    $response->assertStatus(404);
    $response->assertHeader('Location', '/dashboard');
});

test('registered player can access GET /api/v1/{player_id}/NewHolding and renders form with all required fields', function () {
    $player1 = Player::create([
        'name' => 'MarioRossi',
        'capital' => 1250000,
    ]);

    $player2 = Player::create([
        'name' => 'PartnerPlayer',
        'capital' => 800000,
    ]);

    $response = $this->withSession(['player_id' => $player1->id])
        ->get('/api/v1/'.$player1->id.'/NewHolding');

    $response->assertOk();
    $response->assertHeader('Content-Type', 'text/html; charset=UTF-8');

    // 1. Card containing a form
    $response->assertSee('movement-card');
    $response->assertSee('id="new-holding-form"', false);

    // 2. Select for players and system, default is system, only name of the player
    $response->assertSee('id="partner_search"', false);
    $response->assertSee('id="partner_select"', false);
    $response->assertSee('<option value="system" selected>System</option>', false);
    $response->assertSee('<option value="'.$player2->id.'">PartnerPlayer</option>', false);

    // 3. Two number fields for capital, placeholders containing correspondent player names
    $response->assertSee('id="player_capital"', false);
    $response->assertSee('placeholder="MarioRossi"', false);
    $response->assertSee('id="partner_capital"', false);
    $response->assertSee('placeholder="System"', false);

    // 4. Two number fields, not active, with own percentage
    $response->assertSee('id="player_percentage"', false);
    $response->assertSee('id="partner_percentage"', false);
    $response->assertSee('inactive-field');

    // 5. Text field to insert the name of the holding
    $response->assertSee('id="holding_name"', false);

    // 6. Button to confirm movement
    $response->assertSee('id="btn-confirm-holding"', false);
    $response->assertSee('Conferma Movimento');
});

test('players can create a new holding together via POST /api/v1/{player_id}/NewHolding', function () {
    $founder = Player::create([
        'name' => 'Andrea',
        'capital' => 500000,
    ]);

    $partner = Player::create([
        'name' => 'PartnerTwo',
        'capital' => 400000,
    ]);

    $response = $this->withSession(['player_id' => $founder->id])
        ->post('/api/v1/'.$founder->id.'/NewHolding', [
            'name' => 'Alpha Holding',
            'partner' => (string) $partner->id,
            'player_capital' => 150000,
            'partner_capital' => 100000,
        ]);

    $response->assertRedirect('/api/v1/'.$founder->id.'/NewHolding');

    $founder->refresh();
    $partner->refresh();

    expect((float) $founder->capital)->toEqual(350000.0);
    expect((float) $partner->capital)->toEqual(300000.0);

    $holding = Holding::where('name', 'Alpha Holding')->first();
    expect($holding)->not->toBeNull();
    expect((float) $holding->capital)->toEqual(250000.0);

    $founderMember = HoldingMember::where('player_id', $founder->id)->where('holding_id', $holding->id)->first();
    expect($founderMember)->not->toBeNull();
    expect((float) $founderMember->capital_supplied)->toEqual(150000.0);
    expect((float) $founderMember->own_percentage)->toEqual(60.0);

    $partnerMember = HoldingMember::where('player_id', $partner->id)->where('holding_id', $holding->id)->first();
    expect($partnerMember)->not->toBeNull();
    expect((float) $partnerMember->capital_supplied)->toEqual(100000.0);
    expect((float) $partnerMember->own_percentage)->toEqual(40.0);
});

test('player can create a holding with the System via POST /api/v1/{player_id}/NewHolding', function () {
    $founder = Player::create([
        'name' => 'SoloPlayer',
        'capital' => 1000000,
    ]);

    $response = $this->withSession(['player_id' => $founder->id])
        ->post('/api/v1/'.$founder->id.'/NewHolding', [
            'name' => 'Beta Holding',
            'partner' => 'system',
            'player_capital' => 200000,
            'partner_capital' => 100000,
        ]);

    $response->assertRedirect('/api/v1/'.$founder->id.'/NewHolding');

    $founder->refresh();
    expect((float) $founder->capital)->toEqual(800000.0);

    $holding = Holding::where('name', 'Beta Holding')->first();
    expect($holding)->not->toBeNull();
    expect((float) $holding->capital)->toEqual(300000.0);

    $founderMember = HoldingMember::where('player_id', $founder->id)->where('holding_id', $holding->id)->first();
    expect($founderMember)->not->toBeNull();
    expect((float) $founderMember->capital_supplied)->toEqual(200000.0);
});

test('web route /NewHolding is accessible by registered player and returns 200', function () {
    $player = Player::create([
        'name' => 'LuigiVerdi',
        'capital' => 1000000,
    ]);

    $response = $this->withSession(['player_id' => $player->id])
        ->get('/NewHolding/'.$player->id);

    $response->assertOk();
    $response->assertSee('New Holding');
    $response->assertSee('LuigiVerdi');
});
