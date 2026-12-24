<?php

use App\Models\Company;
use App\Models\CompanyShare;
use App\Models\Holding;
use App\Models\HoldingMember;
use App\Models\Notification;
use App\Models\Player;
use Database\Seeders\CompaniSeeder;

test('unregistered or unauthenticated player cannot access GET /{player_id}/SharesMovement and receives 401 with location header', function () {
    $player = Player::create([
        'name' => 'MarioRossi',
        'capital' => 1250000,
    ]);

    $response = $this->get('/'.$player->id.'/SharesMovement');

    $response->assertStatus(401);
    $response->assertHeader('Location', '/');
});

test('invalid player_id on GET /{player_id}/SharesMovement returns 400 with location header', function () {
    $player = Player::create([
        'name' => 'MarioRossi',
        'capital' => 1250000,
    ]);

    // Non-numeric string
    $responseInvalid = $this->withSession(['player_id' => $player->id])
        ->get('/invalid/SharesMovement');

    $responseInvalid->assertStatus(400);
    $responseInvalid->assertHeader('Location', '/dashboard');

    // Non-positive integer (zero)
    $responseZero = $this->withSession(['player_id' => $player->id])
        ->get('/0/SharesMovement');

    $responseZero->assertStatus(400);
    $responseZero->assertHeader('Location', '/dashboard');

    // Negative integer
    $responseNegative = $this->withSession(['player_id' => $player->id])
        ->get('/-5/SharesMovement');

    $responseNegative->assertStatus(400);
    $responseNegative->assertHeader('Location', '/dashboard');
});

test('non-existent player on GET /{player_id}/SharesMovement returns 404 with location header', function () {
    $player = Player::create([
        'name' => 'MarioRossi',
        'capital' => 1250000,
    ]);

    $response = $this->withSession(['player_id' => $player->id])
        ->get('/999999/SharesMovement');

    $response->assertStatus(404);
    $response->assertHeader('Location', '/dashboard');
});

test('registered player can access GET /{player_id}/SharesMovement and renders form with buy/sell switch and all fields', function () {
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
        ->get('/'.$player->id.'/SharesMovement');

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

test('player can buy shares from system via POST /{player_id}/SharesMovement', function () {
    $this->seed(CompaniSeeder::class);

    $player = Player::create([
        'name' => 'BuyerPlayer',
        'capital' => 100000,
    ]);

    $apple = Company::where('ticker', 'AAPL')->firstOrFail();
    $sharePrice = (float) $apple->shares_value; // 2490

    $response = $this->withSession(['player_id' => $player->id])
        ->post('/'.$player->id.'/SharesMovement', [
            'action_type' => 'BUY',
            'company_id' => $apple->id,
            'shares' => 5,
        ]);

    $response->assertRedirect('/'.$player->id.'/SharesMovement');

    $player->refresh();
    expect((float) $player->capital)->toEqual(100000 - round($sharePrice * (pow(1.002, 5) - 1) / 0.002, 2));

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
        ->post('/'.$player->id.'/SharesMovement', [
            'action_type' => 'BUY',
            'company_id' => $apple->id,
            'shares' => 1,
        ]);

    $response->assertRedirect('/'.$player->id.'/SharesMovement');
    $response->assertSessionHas('error');

    $player->refresh();
    expect((float) $player->capital)->toEqual(100.0);
    expect(CompanyShare::where('player_id', $player->id)->count())->toEqual(0);
});

test('player can sell shares to system at actual price via POST /{player_id}/SharesMovement', function () {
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
        ->post('/'.$player->id.'/SharesMovement', [
            'action_type' => 'SELL',
            'sell_company_id' => $apple->id,
            'sell_shares' => 4,
            'buyer' => 'system',
        ]);

    $response->assertRedirect('/'.$player->id.'/SharesMovement');

    $player->refresh();
    expect((float) $player->capital)->toEqual(50000 + round($sharePrice * (1 - pow(1.002, -4)) / 0.002, 2));

    $share = CompanyShare::where('player_id', $player->id)->where('company_id', $apple->id)->first();
    expect($share->quantity)->toEqual(6);
});

test('player selling to another player creates a notification proposal without direct transfer', function () {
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

    // Sell proposal to player: 3000.00 each for 2 shares
    $response = $this->withSession(['player_id' => $seller->id])
        ->post('/'.$seller->id.'/SharesMovement', [
            'action_type' => 'SELL',
            'sell_company_id' => $apple->id,
            'sell_shares' => 2,
            'buyer' => (string) $buyer->id,
            'sell_price' => 3000.00,
        ]);

    $response->assertRedirect('/'.$seller->id.'/SharesMovement');

    // Capitals and shares must remain unchanged until accepted
    $seller->refresh();
    $buyer->refresh();

    expect((float) $seller->capital)->toEqual(10000.0);
    expect((float) $buyer->capital)->toEqual(50000.0);

    $sellerShare = CompanyShare::where('player_id', $seller->id)->where('company_id', $apple->id)->first();
    expect($sellerShare->quantity)->toEqual(5);

    $buyerShare = CompanyShare::where('player_id', $buyer->id)->where('company_id', $apple->id)->first();
    expect($buyerShare)->toBeNull();

    // A SELL_PROPOSAL notification must be created
    $this->assertDatabaseHas('notifications', [
        'type' => Notification::TYPE_SELL_PROPOSAL,
        'sender_type' => 'PLAYER',
        'sender_id' => $seller->id,
        'receiver_type' => 'PLAYER',
        'receiver_id' => $buyer->id,
        'status' => Notification::STATUS_PENDING,
    ]);

    // No transaction should be created yet
    $this->assertDatabaseMissing('transactions', [
        'seller_id' => $seller->id,
        'buyer_id' => $buyer->id,
    ]);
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

test('unregistered player cannot access GET /operations and receives 401 with Location header', function () {
    $response = $this->get('/operations');

    $response->assertStatus(401);
    $response->assertHeader('Location', '/');
});

test('registered player can access GET /operations and receives 200', function () {
    $this->seed(CompaniSeeder::class);

    $player = Player::create([
        'name' => 'OperationsPlayer',
        'capital' => 1250000,
    ]);

    $response = $this->withSession(['player_id' => $player->id])
        ->get('/operations');

    $response->assertStatus(200);
    $response->assertSee('Buy/Sell Shares');
    $response->assertSee('OperationsPlayer');
    $response->assertSee('Apple');
});

test('player can buy shares from system via POST /operations/buying with 303 redirect', function () {
    $this->seed(CompaniSeeder::class);

    $player = Player::create([
        'name' => 'SystemBuyer',
        'capital' => 500000,
    ]);

    $apple = Company::where('ticker', 'AAPL')->firstOrFail();
    $initialSystemShares = (int) $apple->available_system_shares;
    $sharePrice = (float) $apple->shares_value;

    $response = $this->withSession(['player_id' => $player->id])
        ->post('/operations/buying', [
            'seller_type' => 'COMPANY',
            'company_id' => $apple->id,
            'quantity' => 10,
        ]);

    $response->assertStatus(303);
    $response->assertRedirect('/operations');

    expect((float) $player->fresh()->capital)->toBe(500000 - round($sharePrice * (pow(1.002, 10) - 1) / 0.002, 2));
    expect((int) $apple->fresh()->available_system_shares)->toBe($initialSystemShares - 10);

    $shares = CompanyShare::where('player_id', $player->id)->where('company_id', $apple->id)->first();
    expect($shares)->not->toBeNull();
    expect($shares->quantity)->toBe(10);
});

test('buying shares from another player via POST /operations/buying sends a BUY_REQUEST notification', function () {
    $this->seed(CompaniSeeder::class);

    $buyer = Player::create([
        'name' => 'RequestingBuyer',
        'capital' => 500000,
    ]);

    $seller = Player::create([
        'name' => 'TargetSeller',
        'capital' => 100000,
    ]);

    $apple = Company::where('ticker', 'AAPL')->firstOrFail();

    CompanyShare::create([
        'player_id' => $seller->id,
        'company_id' => $apple->id,
        'holder_type' => 'PLAYER',
        'quantity' => 20,
    ]);

    $response = $this->withSession(['player_id' => $buyer->id])
        ->post('/operations/buying', [
            'seller_type' => 'PLAYER',
            'seller_id' => $seller->id,
            'company_id' => $apple->id,
            'quantity' => 5,
            'price' => 2500.0,
        ]);

    $response->assertStatus(303);

    // Shares and capital NOT yet transferred (pending confirmation)
    expect((float) $buyer->fresh()->capital)->toBe(500000.0);
    expect(CompanyShare::where('player_id', $seller->id)->where('company_id', $apple->id)->first()->quantity)->toBe(20);

    // Notification created
    $notif = Notification::where('type', Notification::TYPE_BUY_REQUEST)
        ->where('sender_id', $buyer->id)
        ->where('receiver_id', $seller->id)
        ->first();

    expect($notif)->not->toBeNull();
    expect($notif->status)->toBe(Notification::STATUS_PENDING);
    expect($notif->details['quantity'])->toBe(5);
    expect((float) $notif->details['price'])->toBe(2500.0);
});

test('majority partner can buy shares for holding but minority partner cannot', function () {
    $this->seed(CompaniSeeder::class);

    $holding = Holding::create(['name' => 'Joint Holding', 'capital' => 2000000]);

    $majorPartner = Player::create(['name' => 'Major', 'capital' => 500000]);
    $minorPartner = Player::create(['name' => 'Minor', 'capital' => 500000]);

    HoldingMember::create([
        'player_id' => $majorPartner->id,
        'holding_id' => $holding->id,
        'capital_supplied' => 600000,
        'own_percentage' => 60.0,
    ]);

    HoldingMember::create([
        'player_id' => $minorPartner->id,
        'holding_id' => $holding->id,
        'capital_supplied' => 400000,
        'own_percentage' => 40.0,
    ]);

    $apple = Company::where('ticker', 'AAPL')->firstOrFail();

    // Minority partner attempt is rejected with 403
    $resMinor = $this->withSession(['player_id' => $minorPartner->id])
        ->post('/operations/buying', [
            'buyer_type' => 'HOLDING',
            'buyer_id' => $holding->id,
            'seller_type' => 'COMPANY',
            'company_id' => $apple->id,
            'quantity' => 2,
        ]);

    $resMinor->assertStatus(403);

    // Majority partner can buy successfully
    $resMajor = $this->withSession(['player_id' => $majorPartner->id])
        ->post('/operations/buying', [
            'buyer_type' => 'HOLDING',
            'buyer_id' => $holding->id,
            'seller_type' => 'COMPANY',
            'company_id' => $apple->id,
            'quantity' => 2,
        ]);

    $resMajor->assertStatus(303);

    $holdingShare = CompanyShare::where('holding_id', $holding->id)->where('company_id', $apple->id)->first();
    expect($holdingShare)->not->toBeNull();
    expect($holdingShare->quantity)->toBe(2);
});

test('player can sell shares to system at stored price via POST /operations/selling', function () {
    $this->seed(CompaniSeeder::class);

    $player = Player::create([
        'name' => 'SystemSeller',
        'capital' => 10000,
    ]);

    $apple = Company::where('ticker', 'AAPL')->firstOrFail();
    $initialSystemShares = (int) $apple->available_system_shares;
    $sharePrice = (float) $apple->shares_value;

    CompanyShare::create([
        'player_id' => $player->id,
        'company_id' => $apple->id,
        'holder_type' => 'PLAYER',
        'quantity' => 10,
    ]);

    $response = $this->withSession(['player_id' => $player->id])
        ->post('/operations/selling', [
            'buyer_type' => 'COMPANY',
            'company_id' => $apple->id,
            'quantity' => 4,
        ]);

    $response->assertStatus(303);
    $response->assertRedirect('/operations');

    expect((float) $player->fresh()->capital)->toBe(10000 + round($sharePrice * (1 - pow(1.002, -4)) / 0.002, 2));
    expect((int) $apple->fresh()->available_system_shares)->toBe($initialSystemShares + 4);
    expect(CompanyShare::where('player_id', $player->id)->where('company_id', $apple->id)->first()->quantity)->toBe(6);
});

test('player selling to other players via POST /operations/selling creates a SELL_PROPOSAL notification with custom price', function () {
    $this->seed(CompaniSeeder::class);

    $player = Player::create([
        'name' => 'ProposingSeller',
        'capital' => 50000,
    ]);

    $apple = Company::where('ticker', 'AAPL')->firstOrFail();

    CompanyShare::create([
        'player_id' => $player->id,
        'company_id' => $apple->id,
        'holder_type' => 'PLAYER',
        'quantity' => 10,
    ]);

    $response = $this->withSession(['player_id' => $player->id])
        ->post('/operations/selling', [
            'buyer' => 'proposal',
            'company_id' => $apple->id,
            'quantity' => 5,
            'price' => 3500.0,
        ]);

    $response->assertStatus(303);

    // Shares not deducted yet (waiting for buyer agreed purchase)
    expect(CompanyShare::where('player_id', $player->id)->where('company_id', $apple->id)->first()->quantity)->toBe(10);

    // Notification SELL_PROPOSAL created for all players
    $notif = Notification::where('type', Notification::TYPE_SELL_PROPOSAL)
        ->where('sender_id', $player->id)
        ->first();

    expect($notif)->not->toBeNull();
    expect($notif->receiver_id)->toBeNull();
    expect($notif->details['quantity'])->toBe(5);
    expect((float) $notif->details['price'])->toBe(3500.0);
});

test('cannot sell more shares than owned', function () {
    $this->seed(CompaniSeeder::class);

    $player = Player::create([
        'name' => 'OverSeller',
        'capital' => 10000,
    ]);

    $apple = Company::where('ticker', 'AAPL')->firstOrFail();

    CompanyShare::create([
        'player_id' => $player->id,
        'company_id' => $apple->id,
        'holder_type' => 'PLAYER',
        'quantity' => 3,
    ]);

    // Attempts to sell 5 shares when owning only 3
    $response = $this->withSession(['player_id' => $player->id])
        ->post('/operations/selling', [
            'company_id' => $apple->id,
            'quantity' => 5,
        ]);

    $response->assertStatus(303);
    $response->assertSessionHas('error');

    // Shares unchanged
    expect(CompanyShare::where('player_id', $player->id)->where('company_id', $apple->id)->first()->quantity)->toBe(3);
});
