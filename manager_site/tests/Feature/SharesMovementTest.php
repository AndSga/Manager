<?php

use App\Models\Company;
use App\Models\CompanyShare;
use App\Models\Player;
use Database\Seeders\CompaniSeeder;

test('unregistered or unauthenticated player cannot access GET /api/v1/{player_id}/SharesMovement and receives 401 with location header', function () {
    $player = Player::create([
        'name' => 'MarioRossi',
        'capital' => 1250000,
    ]);

    $response = $this->get('/api/v1/'.$player->id.'/SharesMovement');

    $response->assertStatus(401);
    $response->assertHeader('Location', '/');
});

test('invalid player_id on GET /api/v1/{player_id}/SharesMovement returns 400 with location header', function () {
    $player = Player::create([
        'name' => 'MarioRossi',
        'capital' => 1250000,
    ]);

    // Non-numeric string
    $responseInvalid = $this->withSession(['player_id' => $player->id])
        ->get('/api/v1/invalid/SharesMovement');

    $responseInvalid->assertStatus(400);
    $responseInvalid->assertHeader('Location', '/dashboard');

    // Non-positive integer (zero)
    $responseZero = $this->withSession(['player_id' => $player->id])
        ->get('/api/v1/0/SharesMovement');

    $responseZero->assertStatus(400);
    $responseZero->assertHeader('Location', '/dashboard');

    // Negative integer
    $responseNegative = $this->withSession(['player_id' => $player->id])
        ->get('/api/v1/-5/SharesMovement');

    $responseNegative->assertStatus(400);
    $responseNegative->assertHeader('Location', '/dashboard');
});

test('non-existent player on GET /api/v1/{player_id}/SharesMovement returns 404 with location header', function () {
    $player = Player::create([
        'name' => 'MarioRossi',
        'capital' => 1250000,
    ]);

    $response = $this->withSession(['player_id' => $player->id])
        ->get('/api/v1/999999/SharesMovement');

    $response->assertStatus(404);
    $response->assertHeader('Location', '/dashboard');
});

test('registered player can access GET /api/v1/{player_id}/SharesMovement and renders form with buy/sell switch and all fields', function () {
    $this->seed(CompaniSeeder::class);

    $player = Player::create([
        'name' => 'MarioRossi',
        'capital' => 1250000,
    ]);

    $otherPlayer = Player::create([
        'name' => 'LuigiVerdi',
        'capital' => 800000,
    ]);

    $response = $this->withSession(['player_id' => $player->id])
        ->get('/api/v1/'.$player->id.'/SharesMovement');

    $response->assertOk();
    $response->assertHeader('Content-Type', 'text/html; charset=UTF-8');

    // 1. Card containing a form
    $response->assertSee('movement-card');
    $response->assertSee('id="movement-form"', false);

    // 2. Switch buy / sell
    $response->assertSee('switch-btn-buy');
    $response->assertSee('switch-btn-sell');

    // 3. Buy section: searchable company select, ticker on side, description on bottom
    $response->assertSee('id="buy_company_search"', false);
    $response->assertSee('id="buy_company_select"', false);
    $response->assertSee('id="buy_company_ticker_display"', false);
    $response->assertSee('id="buy_company_description_box"', false);

    // Buy section: integer number field for shares, beside it actual price
    $response->assertSee('id="buy_shares_count"', false);
    $response->assertSee('id="buy_actual_price_badge"', false);

    // Buy section: inactive total cost field
    $response->assertSee('id="buy_total_cost"', false);
    $response->assertSee('inactive-field');

    // Buy section: confirm button
    $response->assertSee('id="btn-confirm-buy"', false);

    // 4. Sell section: select for players and system (default system, only player names)
    $response->assertSee('id="sell_player_search"', false);
    $response->assertSee('id="sell_target_select"', false);
    $response->assertSee('<option value="system" selected>System</option>', false);
    $response->assertSee('<option value="'.$otherPlayer->id.'">LuigiVerdi</option>', false);

    // Sell section: integer number field for shares to sell
    $response->assertSee('id="sell_shares_count"', false);

    // Sell section: decimal price per share (deactivated if system)
    $response->assertSee('id="sell_share_price"', false);

    // Sell section: inactive total cost field
    $response->assertSee('id="sell_total_cost"', false);

    // Sell section: confirm button
    $response->assertSee('id="btn-confirm-sell"', false);
});

test('player can buy shares from system via POST /api/v1/{player_id}/SharesMovement', function () {
    $this->seed(CompaniSeeder::class);

    $player = Player::create([
        'name' => 'BuyerPlayer',
        'capital' => 100000,
    ]);

    $apple = Company::where('ticker', 'AAPL')->firstOrFail();
    $sharePrice = (float) $apple->shares_value; // 2490

    $response = $this->withSession(['player_id' => $player->id])
        ->post('/api/v1/'.$player->id.'/SharesMovement', [
            'action_type' => 'BUY',
            'company_id' => $apple->id,
            'shares' => 5,
        ]);

    $response->assertRedirect('/api/v1/'.$player->id.'/SharesMovement');

    $player->refresh();
    expect((float) $player->capital)->toEqual(100000 - (5 * $sharePrice));

    $share = CompanyShare::where('player_id', $player->id)->where('company_id', $apple->id)->first();
    expect($share)->not->toBeNull();
    expect($share->quantity)->toEqual(5);
});

test('player cannot buy shares if capital is insufficient', function () {
    $this->seed(CompaniSeeder::class);

    $player = Player::create([
        'name' => 'PoorPlayer',
        'capital' => 100, // Not enough for Apple at 2490
    ]);

    $apple = Company::where('ticker', 'AAPL')->firstOrFail();

    $response = $this->withSession(['player_id' => $player->id])
        ->post('/api/v1/'.$player->id.'/SharesMovement', [
            'action_type' => 'BUY',
            'company_id' => $apple->id,
            'shares' => 1,
        ]);

    $response->assertRedirect('/api/v1/'.$player->id.'/SharesMovement');
    $response->assertSessionHas('error');

    $player->refresh();
    expect((float) $player->capital)->toEqual(100.0);
    expect(CompanyShare::where('player_id', $player->id)->count())->toEqual(0);
});

test('player can sell shares to system at actual price via POST /api/v1/{player_id}/SharesMovement', function () {
    $this->seed(CompaniSeeder::class);

    $player = Player::create([
        'name' => 'SellerPlayer',
        'capital' => 50000,
    ]);

    $apple = Company::where('ticker', 'AAPL')->firstOrFail();
    $sharePrice = (float) $apple->shares_value;

    CompanyShare::create([
        'player_id' => $player->id,
        'company_id' => $apple->id,
        'holder_type' => 'PLAYER',
        'quantity' => 10,
    ]);

    $response = $this->withSession(['player_id' => $player->id])
        ->post('/api/v1/'.$player->id.'/SharesMovement', [
            'action_type' => 'SELL',
            'sell_company_id' => $apple->id,
            'sell_shares' => 4,
            'buyer' => 'system',
        ]);

    $response->assertRedirect('/api/v1/'.$player->id.'/SharesMovement');

    $player->refresh();
    expect((float) $player->capital)->toEqual(50000 + (4 * $sharePrice));

    $share = CompanyShare::where('player_id', $player->id)->where('company_id', $apple->id)->first();
    expect($share->quantity)->toEqual(6);
});

test('player can sell shares to another player at custom agreed price', function () {
    $this->seed(CompaniSeeder::class);

    $seller = Player::create([
        'name' => 'Seller',
        'capital' => 10000,
    ]);

    $buyer = Player::create([
        'name' => 'Buyer',
        'capital' => 50000,
    ]);

    $apple = Company::where('ticker', 'AAPL')->firstOrFail();

    CompanyShare::create([
        'player_id' => $seller->id,
        'company_id' => $apple->id,
        'holder_type' => 'PLAYER',
        'quantity' => 5,
    ]);

    // Agreed price: 3000.00 each for 2 shares = 6000.00
    $response = $this->withSession(['player_id' => $seller->id])
        ->post('/api/v1/'.$seller->id.'/SharesMovement', [
            'action_type' => 'SELL',
            'sell_company_id' => $apple->id,
            'sell_shares' => 2,
            'buyer' => (string) $buyer->id,
            'sell_price' => 3000.00,
        ]);

    $response->assertRedirect('/api/v1/'.$seller->id.'/SharesMovement');

    $seller->refresh();
    $buyer->refresh();

    expect((float) $seller->capital)->toEqual(16000.0);
    expect((float) $buyer->capital)->toEqual(44000.0);

    $sellerShare = CompanyShare::where('player_id', $seller->id)->where('company_id', $apple->id)->first();
    expect($sellerShare->quantity)->toEqual(3);

    $buyerShare = CompanyShare::where('player_id', $buyer->id)->where('company_id', $apple->id)->first();
    expect($buyerShare->quantity)->toEqual(2);
});

test('web route /SharesMovement is accessible by registered player and returns 200', function () {
    $player = Player::create([
        'name' => 'LuigiVerdi',
        'capital' => 1000000,
    ]);

    $response = $this->withSession(['player_id' => $player->id])
        ->get('/SharesMovement/'.$player->id);

    $response->assertOk();
    $response->assertSee('Buy/Sell Shares');
    $response->assertSee('LuigiVerdi');
});
