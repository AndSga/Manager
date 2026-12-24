<?php

use App\Models\Company;
use App\Models\CompanyShare;
use App\Models\Game;
use App\Models\Holding;
use App\Models\HoldingMember;
use App\Models\Notification;
use App\Models\Player;
use App\Models\Transaction;

test('transactions record can be created and persisted based on Table 10 in database.md', function () {
    $game = Game::create([
        'name' => 'Market Game',
        'status' => 'RUNNING',
        'code' => 112233,
        'current_turn' => 1,
    ]);

    $company = Company::create([
        'name' => 'CyberTech Inc',
        'ticker' => 'CYB',
        'description' => 'Cybersecurity solutions',
        'shares_value' => 150.00,
        'rent' => 200.00,
        'risk' => 15,
    ]);

    $seller = Player::create([
        'name' => 'AliceSeller',
        'capital' => 1250000,
    ]);

    $buyer = Player::create([
        'name' => 'BobBuyer',
        'capital' => 1250000,
    ]);

    $transaction = Transaction::create([
        'game_id' => $game->id,
        'turn_number' => 2,
        'seller_type' => Player::class,
        'seller_id' => $seller->id,
        'buyer_type' => Player::class,
        'buyer_id' => $buyer->id,
        'company_id' => $company->id,
        'shares_price' => 175.50,
        'shares_number' => 10,
    ]);

    $this->assertDatabaseHas('transactions', [
        'id' => $transaction->id,
        'game_id' => $game->id,
        'turn_number' => 2,
        'seller_type' => 'PLAYER',
        'seller_id' => $seller->id,
        'buyer_type' => 'PLAYER',
        'buyer_id' => $buyer->id,
        'asset_id' => $company->id,
        'is_nova' => false,
        'price' => '175.50',
        'quantity' => 10,
    ]);

    expect($transaction->game)->toBeInstanceOf(Game::class)
        ->and($transaction->game->id)->toBe($game->id)
        ->and($transaction->company)->toBeInstanceOf(Company::class)
        ->and($transaction->company->id)->toBe($company->id)
        ->and($transaction->seller)->toBeInstanceOf(Player::class)
        ->and($transaction->seller->id)->toBe($seller->id)
        ->and($transaction->buyer)->toBeInstanceOf(Player::class)
        ->and($transaction->buyer->id)->toBe($buyer->id)
        ->and($transaction->total_amount)->toBe(1755.0)
        ->and($transaction->isSoldBySystem())->toBeFalse()
        ->and($transaction->isBoughtBySystem())->toBeFalse();
});

test('transactions support system seller (null seller) when buying from system', function () {
    $game = Game::create([
        'name' => 'System Buy Game',
        'status' => 'RUNNING',
        'code' => 445566,
    ]);

    $company = Company::create([
        'name' => 'GreenEnergy',
        'ticker' => 'GRE',
        'description' => 'Renewable energy',
        'shares_value' => 100.00,
        'rent' => 120.00,
        'risk' => 10,
    ]);

    $buyer = Player::create([
        'name' => 'CharlieBuyer',
        'capital' => 1250000,
    ]);

    $transaction = Transaction::create([
        'game_id' => $game->id,
        'turn_number' => 1,
        'seller_type' => null,
        'seller_id' => null,
        'buyer_type' => Player::class,
        'buyer_id' => $buyer->id,
        'company_id' => $company->id,
        'shares_price' => 100.00,
        'shares_number' => 5,
    ]);

    expect($transaction->seller)->toBeNull()
        ->and($transaction->isSoldBySystem())->toBeTrue()
        ->and($transaction->isBoughtBySystem())->toBeFalse()
        ->and($transaction->buyer)->toBeInstanceOf(Player::class)
        ->and($transaction->buyer->name)->toBe('CharlieBuyer');
});

test('transactions support system buyer (null buyer) when selling to system', function () {
    $game = Game::create([
        'name' => 'System Sell Game',
        'status' => 'RUNNING',
        'code' => 778899,
    ]);

    $company = Company::create([
        'name' => 'BioPharma',
        'ticker' => 'BIO',
        'description' => 'Healthcare solutions',
        'shares_value' => 200.00,
        'rent' => 250.00,
        'risk' => 20,
    ]);

    $seller = Holding::create([
        'name' => 'Global Healthcare Holding',
        'capital' => 3000000,
    ]);

    $transaction = Transaction::create([
        'game_id' => $game->id,
        'turn_number' => 1,
        'seller_type' => Holding::class,
        'seller_id' => $seller->id,
        'buyer_type' => null,
        'buyer_id' => null,
        'company_id' => $company->id,
        'shares_price' => 200.00,
        'shares_number' => 20,
    ]);

    expect($transaction->buyer)->toBeNull()
        ->and($transaction->isBoughtBySystem())->toBeTrue()
        ->and($transaction->isSoldBySystem())->toBeFalse()
        ->and($transaction->seller)->toBeInstanceOf(Holding::class)
        ->and($transaction->seller->name)->toBe('Global Healthcare Holding');
});

test('transactions support polymorphic holding seller and buyer', function () {
    $game = Game::create([
        'name' => 'Holdings Market Game',
        'status' => 'RUNNING',
        'code' => 121212,
    ]);

    $company = Company::create([
        'name' => 'Robotics Corp',
        'ticker' => 'ROB',
        'description' => 'Industrial automation',
        'shares_value' => 350.00,
        'rent' => 400.00,
        'risk' => 35,
    ]);

    $sellerHolding = Holding::create(['name' => 'Alpha Holding', 'capital' => 2000000]);
    $buyerHolding = Holding::create(['name' => 'Beta Holding', 'capital' => 2500000]);

    $transaction = Transaction::create([
        'game_id' => $game->id,
        'turn_number' => 3,
        'seller_type' => Holding::class,
        'seller_id' => $sellerHolding->id,
        'buyer_type' => Holding::class,
        'buyer_id' => $buyerHolding->id,
        'company_id' => $company->id,
        'shares_price' => 360.00,
        'shares_number' => 15,
    ]);

    expect($transaction->seller)->toBeInstanceOf(Holding::class)
        ->and($transaction->seller->name)->toBe('Alpha Holding')
        ->and($transaction->buyer)->toBeInstanceOf(Holding::class)
        ->and($transaction->buyer->name)->toBe('Beta Holding');
});

test('transactions default turn_number and shares_number to 1', function () {
    $game = Game::create([
        'name' => 'Default Values Game',
        'status' => 'RUNNING',
        'code' => 343434,
    ]);

    $company = Company::create([
        'name' => 'AeroSpace Ltd',
        'ticker' => 'AER',
        'description' => 'Aerospace engineering',
        'shares_value' => 500.00,
        'rent' => 600.00,
        'risk' => 40,
    ]);

    $transaction = Transaction::create([
        'game_id' => $game->id,
        'company_id' => $company->id,
        'shares_price' => 500.00,
    ]);

    expect($transaction->turn_number)->toBe(1)
        ->and($transaction->shares_number)->toBe(1);
});

test('transactions relationships on Game, Company, Player, and Holding work as expected', function () {
    $game = Game::create([
        'name' => 'Relations Game',
        'status' => 'RUNNING',
        'code' => 565656,
    ]);

    $company = Company::create([
        'name' => 'Quantum Computing',
        'ticker' => 'QNT',
        'description' => 'Quantum hardware',
        'shares_value' => 800.00,
        'rent' => 900.00,
        'risk' => 50,
    ]);

    $player = Player::create(['name' => 'DanPlayer', 'capital' => 1500000]);
    $holding = Holding::create(['name' => 'Delta Holding', 'capital' => 5000000]);

    // Player sells to Holding
    $tx1 = Transaction::create([
        'game_id' => $game->id,
        'turn_number' => 1,
        'seller_type' => Player::class,
        'seller_id' => $player->id,
        'buyer_type' => Holding::class,
        'buyer_id' => $holding->id,
        'company_id' => $company->id,
        'shares_price' => 800.00,
        'shares_number' => 5,
    ]);

    // Holding sells to Player
    $tx2 = Transaction::create([
        'game_id' => $game->id,
        'turn_number' => 2,
        'seller_type' => Holding::class,
        'seller_id' => $holding->id,
        'buyer_type' => Player::class,
        'buyer_id' => $player->id,
        'company_id' => $company->id,
        'shares_price' => 850.00,
        'shares_number' => 3,
    ]);

    // Game transactions relation
    expect($game->transactions)->toHaveCount(2)
        ->and($game->transactions->pluck('id')->all())->toContain($tx1->id, $tx2->id);

    // Company transactions relation
    expect($company->transactions)->toHaveCount(2)
        ->and($company->transactions->pluck('id')->all())->toContain($tx1->id, $tx2->id);

    // Player seller and buyer relations
    expect($player->sellerTransactions)->toHaveCount(1)
        ->and($player->sellerTransactions->first()->id)->toBe($tx1->id)
        ->and($player->buyerTransactions)->toHaveCount(1)
        ->and($player->buyerTransactions->first()->id)->toBe($tx2->id);

    // Holding seller and buyer relations
    expect($holding->sellerTransactions)->toHaveCount(1)
        ->and($holding->sellerTransactions->first()->id)->toBe($tx2->id)
        ->and($holding->buyerTransactions)->toHaveCount(1)
        ->and($holding->buyerTransactions->first()->id)->toBe($tx1->id);
});

test('transactions cascade delete when game or company is deleted', function () {
    $game = Game::create([
        'name' => 'Cascade Test Game',
        'status' => 'FINISHED',
        'code' => 787878,
    ]);

    $company = Company::create([
        'name' => 'Ephemeral Corp',
        'ticker' => 'EPH',
        'description' => 'Temporary test company',
        'shares_value' => 50.00,
        'rent' => 60.00,
        'risk' => 5,
    ]);

    $tx = Transaction::create([
        'game_id' => $game->id,
        'company_id' => $company->id,
        'shares_price' => 50.00,
        'shares_number' => 2,
    ]);

    $this->assertDatabaseHas('transactions', ['id' => $tx->id]);

    $company->delete();

    $this->assertDatabaseMissing('transactions', ['id' => $tx->id]);
});

test('transaction factory creates valid instances and supports system states', function () {
    $transaction = Transaction::factory()->create();

    expect($transaction)->toBeInstanceOf(Transaction::class)
        ->and($transaction->game)->toBeInstanceOf(Game::class)
        ->and($transaction->company)->toBeInstanceOf(Company::class)
        ->and($transaction->seller)->toBeInstanceOf(Player::class)
        ->and($transaction->buyer)->toBeInstanceOf(Player::class)
        ->and($transaction->shares_number)->toBeGreaterThan(0);

    $fromSystemTx = Transaction::factory()->fromSystem()->create();
    expect($fromSystemTx->seller)->toBeNull()
        ->and($fromSystemTx->isSoldBySystem())->toBeTrue();

    $toSystemTx = Transaction::factory()->toSystem()->create();
    expect($toSystemTx->buyer)->toBeNull()
        ->and($toSystemTx->isBoughtBySystem())->toBeTrue();
});

test('buying shares from system records a transaction in transactions table', function () {
    $game = Game::create([
        'name' => 'Buy Test Game',
        'status' => 'RUNNING',
        'code' => 998877,
    ]);

    $player = Player::create([
        'game_id' => $game->id,
        'name' => 'MarketBuyer',
        'capital' => 500000,
    ]);

    $company = Company::create([
        'name' => 'SolarTech',
        'ticker' => 'SLR',
        'description' => 'Solar Energy',
        'shares_value' => 200.00,
        'rent' => 250.00,
        'risk' => 15,
        'available_system_shares' => 500,
    ]);

    $response = $this->withSession(['player_id' => $player->id])
        ->post('/'.$player->id.'/SharesMovement', [
            'action_type' => 'BUY',
            'company_id' => $company->id,
            'shares' => 10,
        ]);

    $response->assertRedirect('/'.$player->id.'/SharesMovement');

    $this->assertDatabaseHas('transactions', [
        'game_id' => $game->id,
        'asset_id' => $company->id,
        'is_nova' => false,
        'buyer_type' => 'PLAYER',
        'buyer_id' => $player->id,
        'seller_id' => null,
        'quantity' => 10,
        'price' => '201.81',
    ]);
});

test('selling shares to system records a transaction in transactions table', function () {
    $game = Game::create([
        'name' => 'Sell Test Game',
        'status' => 'RUNNING',
        'code' => 887766,
    ]);

    $player = Player::create([
        'game_id' => $game->id,
        'name' => 'MarketSeller',
        'capital' => 100000,
    ]);

    $company = Company::create([
        'name' => 'BioEnergy',
        'ticker' => 'BEN',
        'description' => 'Biofuels',
        'shares_value' => 150.00,
        'rent' => 180.00,
        'risk' => 20,
    ]);

    CompanyShare::create([
        'player_id' => $player->id,
        'company_id' => $company->id,
        'holder_type' => 'PLAYER',
        'quantity' => 25,
    ]);

    $response = $this->withSession(['player_id' => $player->id])
        ->post('/'.$player->id.'/SharesMovement', [
            'action_type' => 'SELL',
            'company_id' => $company->id,
            'shares' => 5,
            'sell_target' => 'system',
        ]);

    $response->assertRedirect('/'.$player->id.'/SharesMovement');

    $this->assertDatabaseHas('transactions', [
        'game_id' => $game->id,
        'asset_id' => $company->id,
        'is_nova' => false,
        'seller_type' => 'PLAYER',
        'seller_id' => $player->id,
        'buyer_id' => null,
        'quantity' => 5,
        'price' => '149.10',
    ]);
});

test('accepting a BUY_REQUEST notification records a transaction in transactions table', function () {
    $game = Game::create([
        'name' => 'Notification Tx Game',
        'status' => 'RUNNING',
        'code' => 665544,
    ]);

    $seller = Player::create([
        'game_id' => $game->id,
        'name' => 'NotifSeller',
        'capital' => 100000,
    ]);

    $buyer = Player::create([
        'game_id' => $game->id,
        'name' => 'NotifBuyer',
        'capital' => 200000,
    ]);

    $company = Company::create([
        'name' => 'CloudNet',
        'ticker' => 'CLD',
        'description' => 'Cloud services',
        'shares_value' => 300.00,
        'rent' => 350.00,
        'risk' => 25,
    ]);

    CompanyShare::create([
        'player_id' => $seller->id,
        'company_id' => $company->id,
        'holder_type' => 'PLAYER',
        'quantity' => 20,
    ]);

    $notification = Notification::create([
        'game_id' => $game->id,
        'turn_number' => 1,
        'type' => Notification::TYPE_BUY_REQUEST,
        'sender_type' => 'PLAYER',
        'sender_id' => $buyer->id,
        'receiver_type' => 'PLAYER',
        'receiver_id' => $seller->id,
        'status' => Notification::STATUS_PENDING,
        'title' => 'Richiesta acquisto',
        'details' => [
            'company_id' => $company->id,
            'quantity' => 10,
            'price' => 300.0,
        ],
    ]);

    $response = $this->withSession(['player_id' => $seller->id])
        ->post('/notifications/'.$notification->id.'/accept');

    $this->assertDatabaseHas('transactions', [
        'game_id' => $game->id,
        'asset_id' => $company->id,
        'is_nova' => false,
        'seller_type' => 'PLAYER',
        'seller_id' => $seller->id,
        'buyer_type' => 'PLAYER',
        'buyer_id' => $buyer->id,
        'quantity' => 10,
        'price' => '300.00',
    ]);
});

test('portfolio page renders real transactions in movements card', function () {
    $game = Game::create([
        'name' => 'Portfolio Tx Game',
        'status' => 'RUNNING',
        'code' => 554433,
    ]);

    $player = Player::create([
        'game_id' => $game->id,
        'name' => 'PortfolioPlayer',
        'capital' => 500000,
    ]);

    $company = Company::create([
        'name' => 'NanoTech Corp',
        'ticker' => 'NANO',
        'description' => 'Nanotechnology',
        'shares_value' => 450.00,
        'rent' => 500.00,
        'risk' => 30,
    ]);

    Transaction::create([
        'game_id' => $game->id,
        'turn_number' => 1,
        'seller_type' => null,
        'seller_id' => null,
        'buyer_type' => 'PLAYER',
        'buyer_id' => $player->id,
        'company_id' => $company->id,
        'shares_price' => 450.00,
        'shares_number' => 8,
    ]);

    $response = $this->withSession(['player_id' => $player->id])
        ->get('/players/'.$player->id);

    $response->assertOk();
    $response->assertSee('Acquisto 8 azioni NanoTech Corp');
    $response->assertSee('€3.600');
});

test('POST /operations/buying with target_type SYSTEM creates transaction instance and no notification', function () {
    $game = Game::create([
        'name' => 'Buy System Game',
        'status' => 'RUNNING',
        'code' => 101010,
    ]);

    $player = Player::create([
        'game_id' => $game->id,
        'name' => 'BuyerSystemPlayer',
        'capital' => 50000,
    ]);

    $company = Company::create([
        'game_id' => $game->id,
        'name' => 'SolarEnergy',
        'ticker' => 'SLR',
        'description' => 'Solar power',
        'shares_value' => 100.00,
        'available_system_shares' => 50,
        'rent' => 100.00,
        'risk' => 10,
    ]);

    $response = $this->withSession(['player_id' => $player->id])
        ->post('/operations/buying', [
            'company_id' => $company->id,
            'quantity' => 10,
            'target_type' => 'SYSTEM',
            'receiver_id' => null,
            'price' => null,
            'holding_id' => null,
        ]);

    $response->assertRedirect('/operations');

    $this->assertDatabaseHas('transactions', [
        'game_id' => $game->id,
        'asset_id' => $company->id,
        'is_nova' => false,
        'seller_type' => null,
        'seller_id' => null,
        'buyer_type' => 'PLAYER',
        'buyer_id' => $player->id,
        'price' => '100.91',
        'quantity' => 10,
    ]);

    // No notification should be created
    expect(Notification::count())->toBe(0);
});

test('POST /operations/buying as HOLDING with target_type SYSTEM creates transaction with HOLDING buyer and no notification', function () {
    $game = Game::create([
        'name' => 'Holding Buy System Game',
        'status' => 'RUNNING',
        'code' => 101011,
    ]);

    $player = Player::create([
        'game_id' => $game->id,
        'name' => 'MajorityPartner',
        'capital' => 50000,
    ]);

    $holding = Holding::create([
        'game_id' => $game->id,
        'name' => 'AlphaHolding',
        'capital' => 80000,
    ]);

    HoldingMember::create([
        'holding_id' => $holding->id,
        'player_id' => $player->id,
        'own_percentage' => 70.0,
        'capital_supplied' => 56000,
    ]);

    $company = Company::create([
        'game_id' => $game->id,
        'name' => 'WindPower',
        'ticker' => 'WND',
        'description' => 'Wind energy',
        'shares_value' => 200.00,
        'available_system_shares' => 50,
        'rent' => 100.00,
        'risk' => 10,
    ]);

    $response = $this->withSession(['player_id' => $player->id])
        ->post('/operations/buying', [
            'holding_id' => $holding->id,
            'company_id' => $company->id,
            'quantity' => 5,
            'target_type' => 'SYSTEM',
        ]);

    $response->assertRedirect('/operations');

    $this->assertDatabaseHas('transactions', [
        'game_id' => $game->id,
        'asset_id' => $company->id,
        'is_nova' => false,
        'seller_type' => null,
        'seller_id' => null,
        'buyer_type' => 'HOLDING',
        'buyer_id' => $holding->id,
        'price' => '200.80',
        'quantity' => 5,
    ]);

    expect(Notification::count())->toBe(0);
});

test('POST /operations/buying with target_type PLAYER creates notification instance and no transaction', function () {
    $game = Game::create([
        'name' => 'Buy Player Game',
        'status' => 'RUNNING',
        'code' => 101012,
    ]);

    $buyer = Player::create([
        'game_id' => $game->id,
        'name' => 'AspiringBuyer',
        'capital' => 50000,
    ]);

    $seller = Player::create([
        'game_id' => $game->id,
        'name' => 'TargetSeller',
        'capital' => 50000,
    ]);

    $company = Company::create([
        'game_id' => $game->id,
        'name' => 'BioHealth',
        'ticker' => 'BIO',
        'description' => 'Biotech',
        'shares_value' => 150.00,
        'available_system_shares' => 50,
        'rent' => 100.00,
        'risk' => 10,
    ]);

    CompanyShare::create([
        'player_id' => $seller->id,
        'company_id' => $company->id,
        'holder_type' => 'PLAYER',
        'quantity' => 15,
    ]);

    $response = $this->withSession(['player_id' => $buyer->id])
        ->post('/operations/buying', [
            'company_id' => $company->id,
            'quantity' => 5,
            'target_type' => 'PLAYER',
            'receiver_id' => $seller->id,
            'price' => 160.00,
        ]);

    $response->assertRedirect('/operations');

    // Notification must be created
    $this->assertDatabaseHas('notifications', [
        'game_id' => $game->id,
        'type' => Notification::TYPE_BUY_REQUEST,
        'sender_type' => 'PLAYER',
        'sender_id' => $buyer->id,
        'receiver_type' => 'PLAYER',
        'receiver_id' => $seller->id,
        'status' => Notification::STATUS_PENDING,
    ]);

    // No transaction instance should be created
    expect(Transaction::count())->toBe(0);
    // Shares and capital should not change
    expect((float) $buyer->fresh()->capital)->toEqual(50000.0);
    expect(CompanyShare::where('player_id', $seller->id)->value('quantity'))->toEqual(15);
});

test('POST /operations/buying with target_type HOLDING creates notification instance and no transaction', function () {
    $game = Game::create([
        'name' => 'Buy Holding Game',
        'status' => 'RUNNING',
        'code' => 101013,
    ]);

    $buyer = Player::create([
        'game_id' => $game->id,
        'name' => 'BuyerPlayer',
        'capital' => 60000,
    ]);

    $sellerHolding = Holding::create([
        'game_id' => $game->id,
        'name' => 'TargetHolding',
        'capital' => 100000,
    ]);

    $company = Company::create([
        'game_id' => $game->id,
        'name' => 'QuantumChip',
        'ticker' => 'QTM',
        'description' => 'Quantum computing',
        'shares_value' => 250.00,
        'available_system_shares' => 50,
        'rent' => 100.00,
        'risk' => 10,
    ]);

    CompanyShare::create([
        'holding_id' => $sellerHolding->id,
        'company_id' => $company->id,
        'holder_type' => 'HOLDING',
        'quantity' => 20,
    ]);

    $response = $this->withSession(['player_id' => $buyer->id])
        ->post('/operations/buying', [
            'company_id' => $company->id,
            'quantity' => 4,
            'target_type' => 'HOLDING',
            'receiver_id' => $sellerHolding->id,
            'price' => 250.00,
        ]);

    $response->assertRedirect('/operations');

    $this->assertDatabaseHas('notifications', [
        'game_id' => $game->id,
        'type' => Notification::TYPE_BUY_REQUEST,
        'sender_type' => 'PLAYER',
        'sender_id' => $buyer->id,
        'receiver_type' => 'HOLDING',
        'receiver_id' => $sellerHolding->id,
        'status' => Notification::STATUS_PENDING,
    ]);

    expect(Transaction::count())->toBe(0);
});

test('POST /operations/selling with target_type SYSTEM creates transaction instance and no notification', function () {
    $game = Game::create([
        'name' => 'Sell System Game',
        'status' => 'RUNNING',
        'code' => 101014,
    ]);

    $player = Player::create([
        'game_id' => $game->id,
        'name' => 'SellerSystemPlayer',
        'capital' => 10000,
    ]);

    $company = Company::create([
        'game_id' => $game->id,
        'name' => 'AeroTech',
        'ticker' => 'AERO',
        'description' => 'Aerospace',
        'shares_value' => 300.00,
        'available_system_shares' => 20,
        'rent' => 100.00,
        'risk' => 10,
    ]);

    CompanyShare::create([
        'player_id' => $player->id,
        'company_id' => $company->id,
        'holder_type' => 'PLAYER',
        'quantity' => 10,
    ]);

    $response = $this->withSession(['player_id' => $player->id])
        ->post('/operations/selling', [
            'company_id' => $company->id,
            'quantity' => 4,
            'target_type' => 'SYSTEM',
            'receiver_id' => null,
            'holding_id' => null,
        ]);

    $response->assertRedirect('/operations');

    $this->assertDatabaseHas('transactions', [
        'game_id' => $game->id,
        'asset_id' => $company->id,
        'is_nova' => false,
        'seller_type' => 'PLAYER',
        'seller_id' => $player->id,
        'buyer_type' => null,
        'buyer_id' => null,
        'price' => '298.51',
        'quantity' => 4,
    ]);

    expect(Notification::count())->toBe(0);
    expect((float) $player->fresh()->capital)->toEqual(10000.0 + round(300 * (1 - pow(1.002, -4)) / 0.002, 2));
    expect(CompanyShare::where('player_id', $player->id)->value('quantity'))->toEqual(6);
});

test('POST /operations/selling as HOLDING with target_type SYSTEM creates transaction with HOLDING seller and no notification', function () {
    $game = Game::create([
        'name' => 'Holding Sell System Game',
        'status' => 'RUNNING',
        'code' => 101015,
    ]);

    $player = Player::create([
        'game_id' => $game->id,
        'name' => 'HoldingMajorityPartner',
        'capital' => 20000,
    ]);

    $holding = Holding::create([
        'game_id' => $game->id,
        'name' => 'BetaHolding',
        'capital' => 50000,
    ]);

    HoldingMember::create([
        'holding_id' => $holding->id,
        'player_id' => $player->id,
        'own_percentage' => 60.0,
        'capital_supplied' => 30000,
    ]);

    $company = Company::create([
        'game_id' => $game->id,
        'name' => 'RoboticsAI',
        'ticker' => 'RAI',
        'description' => 'Robotics',
        'shares_value' => 500.00,
        'available_system_shares' => 15,
        'rent' => 100.00,
        'risk' => 10,
    ]);

    CompanyShare::create([
        'holding_id' => $holding->id,
        'company_id' => $company->id,
        'holder_type' => 'HOLDING',
        'quantity' => 10,
    ]);

    $response = $this->withSession(['player_id' => $player->id])
        ->post('/operations/selling', [
            'holding_id' => $holding->id,
            'company_id' => $company->id,
            'quantity' => 2,
            'target_type' => 'SYSTEM',
        ]);

    $response->assertRedirect('/operations');

    $this->assertDatabaseHas('transactions', [
        'game_id' => $game->id,
        'asset_id' => $company->id,
        'is_nova' => false,
        'seller_type' => 'HOLDING',
        'seller_id' => $holding->id,
        'buyer_type' => null,
        'buyer_id' => null,
        'price' => '498.51',
        'quantity' => 2,
    ]);

    expect(Notification::count())->toBe(0);
});

test('POST /operations/selling with target_type PLAYER creates notification instance and no transaction', function () {
    $game = Game::create([
        'name' => 'Sell Player Game',
        'status' => 'RUNNING',
        'code' => 101016,
    ]);

    $seller = Player::create([
        'game_id' => $game->id,
        'name' => 'SellerPlayer',
        'capital' => 10000,
    ]);

    $buyer = Player::create([
        'game_id' => $game->id,
        'name' => 'TargetBuyerPlayer',
        'capital' => 50000,
    ]);

    $company = Company::create([
        'game_id' => $game->id,
        'name' => 'FinTechSolutions',
        'ticker' => 'FTS',
        'description' => 'Financial software',
        'shares_value' => 400.00,
        'available_system_shares' => 30,
        'rent' => 100.00,
        'risk' => 10,
    ]);

    CompanyShare::create([
        'player_id' => $seller->id,
        'company_id' => $company->id,
        'holder_type' => 'PLAYER',
        'quantity' => 8,
    ]);

    $response = $this->withSession(['player_id' => $seller->id])
        ->post('/operations/selling', [
            'company_id' => $company->id,
            'quantity' => 3,
            'target_type' => 'PLAYER',
            'receiver_id' => $buyer->id,
            'price' => 420.00,
        ]);

    $response->assertRedirect('/operations');

    $this->assertDatabaseHas('notifications', [
        'game_id' => $game->id,
        'type' => Notification::TYPE_SELL_PROPOSAL,
        'sender_type' => 'PLAYER',
        'sender_id' => $seller->id,
        'receiver_type' => 'PLAYER',
        'receiver_id' => $buyer->id,
        'status' => Notification::STATUS_PENDING,
    ]);

    expect(Transaction::count())->toBe(0);
    expect(CompanyShare::where('player_id', $seller->id)->value('quantity'))->toEqual(8);
});

test('POST /operations/selling with target_type HOLDING creates notification instance and no transaction', function () {
    $game = Game::create([
        'name' => 'Sell Holding Game',
        'status' => 'RUNNING',
        'code' => 101017,
    ]);

    $seller = Player::create([
        'game_id' => $game->id,
        'name' => 'SellerPlayer2',
        'capital' => 15000,
    ]);

    $targetHolding = Holding::create([
        'game_id' => $game->id,
        'name' => 'GammaHolding',
        'capital' => 90000,
    ]);

    $company = Company::create([
        'game_id' => $game->id,
        'name' => 'SpaceMining',
        'ticker' => 'SPM',
        'description' => 'Asteroid mining',
        'shares_value' => 600.00,
        'available_system_shares' => 20,
        'rent' => 100.00,
        'risk' => 10,
    ]);

    CompanyShare::create([
        'player_id' => $seller->id,
        'company_id' => $company->id,
        'holder_type' => 'PLAYER',
        'quantity' => 12,
    ]);

    $response = $this->withSession(['player_id' => $seller->id])
        ->post('/operations/selling', [
            'company_id' => $company->id,
            'quantity' => 2,
            'target_type' => 'HOLDING',
            'receiver_id' => $targetHolding->id,
            'price' => 650.00,
        ]);

    $response->assertRedirect('/operations');

    $this->assertDatabaseHas('notifications', [
        'game_id' => $game->id,
        'type' => Notification::TYPE_SELL_PROPOSAL,
        'sender_type' => 'PLAYER',
        'sender_id' => $seller->id,
        'receiver_type' => 'HOLDING',
        'receiver_id' => $targetHolding->id,
        'status' => Notification::STATUS_PENDING,
    ]);

    expect(Transaction::count())->toBe(0);
});
