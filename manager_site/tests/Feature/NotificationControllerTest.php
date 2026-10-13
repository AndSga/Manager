<?php

use App\Models\Company;
use App\Models\CompanyShare;
use App\Models\GameEvent;
use App\Models\Holding;
use App\Models\HoldingMember;
use App\Models\Notification;
use App\Models\Player;

test('unregistered or unauthenticated player cannot access notifications', function () {
    $response = $this->get('/notifications');

    $response->assertStatus(401);
});

test('pending notifications select only PENDING status and filter by player visibility', function () {
    $player1 = Player::create(['name' => 'Alice', 'capital' => 1000000]);
    $player2 = Player::create(['name' => 'Bob', 'capital' => 1000000]);
    $player3 = Player::create(['name' => 'Charlie', 'capital' => 1000000]);

    // Pending Buy Request from Bob to Alice
    $pendingBuyReq = Notification::create([
        'turn_number' => 1,
        'type' => Notification::TYPE_BUY_REQUEST,
        'sender_type' => 'PLAYER',
        'sender_id' => $player2->id,
        'receiver_type' => 'PLAYER',
        'receiver_id' => $player1->id,
        'status' => Notification::STATUS_PENDING,
        'title' => 'Richiesta di acquisto per Alice',
        'details' => ['company_id' => 1, 'quantity' => 10, 'price' => 50, 'sender_id' => $player2->id, 'receiver_id' => $player1->id],
    ]);

    // Already accepted Buy Request
    $acceptedBuyReq = Notification::create([
        'turn_number' => 1,
        'type' => Notification::TYPE_BUY_REQUEST,
        'sender_type' => 'PLAYER',
        'sender_id' => $player2->id,
        'receiver_type' => 'PLAYER',
        'receiver_id' => $player1->id,
        'status' => Notification::STATUS_ACCEPTED,
        'title' => 'Richiesta gia accettata',
        'details' => ['company_id' => 1, 'quantity' => 5, 'price' => 50],
    ]);

    // Broadcast Sell Proposal
    $sellProposal = Notification::create([
        'turn_number' => 1,
        'type' => Notification::TYPE_SELL_PROPOSAL,
        'sender_type' => 'PLAYER',
        'sender_id' => $player3->id,
        'receiver_type' => null,
        'receiver_id' => null,
        'status' => Notification::STATUS_PENDING,
        'title' => 'Proposta pubblica di vendita da Charlie',
        'details' => ['company_id' => 2, 'quantity' => 20, 'price' => 100],
    ]);

    // 1. Alice's notifications
    $responseAlice = $this->withSession(['player_id' => $player1->id])->getJson('/notifications');
    $responseAlice->assertStatus(200);
    $dataAlice = $responseAlice->json();

    // Alice should see pendingBuyReq and sellProposal, but NOT acceptedBuyReq
    $aliceTitles = collect($dataAlice)->pluck('title')->all();
    expect($aliceTitles)->toContain('Richiesta di acquisto per Alice');
    expect($aliceTitles)->toContain('Proposta pubblica di vendita da Charlie');
    expect($aliceTitles)->not->toContain('Richiesta gia accettata');

    // 2. Charlie's notifications (third party to the buy request)
    $responseCharlie = $this->withSession(['player_id' => $player3->id])->getJson('/notifications');
    $responseCharlie->assertStatus(200);
    $dataCharlie = $responseCharlie->json();

    $charlieTitles = collect($dataCharlie)->pluck('title')->all();
    // Charlie should see the public proposal, but CANNOT see Alice's private buy request
    expect($charlieTitles)->toContain('Proposta pubblica di vendita da Charlie');
    expect($charlieTitles)->not->toContain('Richiesta di acquisto per Alice');
});

test('notification show endpoint returns full JSON details and can_respond permission', function () {
    $seller = Player::create(['name' => 'Seller', 'capital' => 1000000]);
    $buyer = Player::create(['name' => 'Buyer', 'capital' => 1000000]);
    $stranger = Player::create(['name' => 'Stranger', 'capital' => 1000000]);

    $notif = Notification::create([
        'turn_number' => 1,
        'type' => Notification::TYPE_BUY_REQUEST,
        'sender_type' => 'PLAYER',
        'sender_id' => $buyer->id,
        'receiver_type' => 'PLAYER',
        'receiver_id' => $seller->id,
        'status' => Notification::STATUS_PENDING,
        'title' => 'Dettagli Notifica Test',
        'details' => [
            'company_id' => 7,
            'quantity' => 25,
            'price' => 80.5,
            'sender_id' => $buyer->id,
            'receiver_id' => $seller->id,
        ],
    ]);

    // Seller (receiver) can view and can respond
    $responseSeller = $this->withSession(['player_id' => $seller->id])->getJson("/notifications/{$notif->id}");
    $responseSeller->assertStatus(200);
    $responseSeller->assertJson([
        'id' => $notif->id,
        'type' => Notification::TYPE_BUY_REQUEST,
        'can_respond' => true,
        'details' => [
            'company_id' => 7,
            'quantity' => 25,
            'price' => 80.5,
            'sender_id' => $buyer->id,
            'receiver_id' => $seller->id,
        ],
    ]);

    // Stranger cannot view private BUY_REQUEST
    $responseStranger = $this->withSession(['player_id' => $stranger->id])->getJson("/notifications/{$notif->id}");
    $responseStranger->assertStatus(403);
});

test('holding partner permissions for BUY_REQUEST (majority and equal can respond, minority cannot)', function () {
    $holding = Holding::create(['name' => 'TestCorp Holding', 'capital' => 5000000]);

    $majorityPartner = Player::create(['name' => 'MajorPartner', 'capital' => 1000000]);
    $minorityPartner = Player::create(['name' => 'MinorPartner', 'capital' => 1000000]);

    HoldingMember::create([
        'player_id' => $majorityPartner->id,
        'holding_id' => $holding->id,
        'capital_supplied' => 600000,
        'own_percentage' => 60.0,
    ]);

    HoldingMember::create([
        'player_id' => $minorityPartner->id,
        'holding_id' => $holding->id,
        'capital_supplied' => 400000,
        'own_percentage' => 40.0,
    ]);

    $buyer = Player::create(['name' => 'BuyerOfHolding', 'capital' => 2000000]);

    $notif = Notification::create([
        'turn_number' => 1,
        'type' => Notification::TYPE_BUY_REQUEST,
        'sender_type' => 'PLAYER',
        'sender_id' => $buyer->id,
        'receiver_type' => 'HOLDING',
        'receiver_id' => $holding->id,
        'status' => Notification::STATUS_PENDING,
        'title' => 'Richiesta di acquisto quote a TestCorp Holding',
        'details' => ['company_id' => 3, 'quantity' => 10, 'price' => 100],
    ]);

    // Majority partner can view and can_respond is true
    $resMajor = $this->withSession(['player_id' => $majorityPartner->id])->getJson("/notifications/{$notif->id}");
    $resMajor->assertStatus(200);
    expect($resMajor->json('can_respond'))->toBeTrue();

    // Minority partner can view (it is for their holding) but can_respond is false
    $resMinor = $this->withSession(['player_id' => $minorityPartner->id])->getJson("/notifications/{$notif->id}");
    $resMinor->assertStatus(200);
    expect($resMinor->json('can_respond'))->toBeFalse();

    // Minority partner attempting to decline is rejected with 403
    $resMinorAction = $this->withSession(['player_id' => $minorityPartner->id])
        ->postJson("/notifications/{$notif->id}/respond", ['action' => 'decline']);
    $resMinorAction->assertStatus(403);
    expect($notif->fresh()->status)->toBe(Notification::STATUS_PENDING);

    // Majority partner can decline successfully
    $resMajorAction = $this->withSession(['player_id' => $majorityPartner->id])
        ->postJson("/notifications/{$notif->id}/respond", ['action' => 'decline']);
    $resMajorAction->assertStatus(200);
    expect($notif->fresh()->status)->toBe(Notification::STATUS_REJECTED);
});

test('authorized receiver can decline a BUY_REQUEST', function () {
    $seller = Player::create(['name' => 'SellerDecline', 'capital' => 1000000]);
    $buyer = Player::create(['name' => 'BuyerDecline', 'capital' => 1000000]);

    $notif = Notification::create([
        'turn_number' => 1,
        'type' => Notification::TYPE_BUY_REQUEST,
        'sender_type' => 'PLAYER',
        'sender_id' => $buyer->id,
        'receiver_type' => 'PLAYER',
        'receiver_id' => $seller->id,
        'status' => Notification::STATUS_PENDING,
        'title' => 'Offerta da Rifiutare',
        'details' => ['company_id' => 1, 'quantity' => 5, 'price' => 100],
    ]);

    $response = $this->withSession(['player_id' => $seller->id])
        ->post("/notifications/{$notif->id}/respond", ['action' => 'decline']);

    $response->assertRedirect('/news');
    expect($notif->fresh()->status)->toBe(Notification::STATUS_REJECTED);
});

test('authorized receiver can accept a BUY_REQUEST and shares and capital are transferred', function () {
    $company = Company::create([
        'name' => 'SolarTech',
        'ticker' => 'SLR',
        'description' => 'Solar energy solutions company',
        'shares_value' => 50.0,
        'growth_percentage' => 5.0,
        'available_system_shares' => 500,
    ]);

    $seller = Player::create(['name' => 'SellerAccept', 'capital' => 200000.0]);
    $buyer = Player::create(['name' => 'BuyerAccept', 'capital' => 500000.0]);

    // Seller owns 30 shares
    CompanyShare::create([
        'player_id' => $seller->id,
        'company_id' => $company->id,
        'holder_type' => 'PLAYER',
        'quantity' => 30,
    ]);

    // Buy request for 10 shares at €50 each = €500 total
    $notif = Notification::create([
        'turn_number' => 1,
        'type' => Notification::TYPE_BUY_REQUEST,
        'sender_type' => 'PLAYER',
        'sender_id' => $buyer->id,
        'receiver_type' => 'PLAYER',
        'receiver_id' => $seller->id,
        'status' => Notification::STATUS_PENDING,
        'title' => 'Richiesta di acquisto 10 quote SolarTech',
        'details' => [
            'company_id' => $company->id,
            'quantity' => 10,
            'price' => 50.0,
            'sender_id' => $buyer->id,
            'receiver_id' => $seller->id,
        ],
    ]);

    $response = $this->withSession(['player_id' => $seller->id])
        ->postJson("/notifications/{$notif->id}/respond", ['action' => 'accept']);

    $response->assertStatus(200);
    $response->assertJson(['success' => true]);

    // Verify Notification status
    expect($notif->fresh()->status)->toBe(Notification::STATUS_ACCEPTED);

    // Verify Capital transfer
    // Buyer: 500000 - 500 = 499500
    // Seller: 200000 + 500 = 200500
    expect((float) $buyer->fresh()->capital)->toBe(499500.0);
    expect((float) $seller->fresh()->capital)->toBe(200500.0);

    // Verify Share transfer
    // Seller: 30 - 10 = 20
    $sellerShare = CompanyShare::where('player_id', $seller->id)->where('company_id', $company->id)->first();
    expect($sellerShare->quantity)->toBe(20);

    // Buyer: 0 + 10 = 10
    $buyerShare = CompanyShare::where('player_id', $buyer->id)->where('company_id', $company->id)->first();
    expect($buyerShare)->not->toBeNull();
    expect($buyerShare->quantity)->toBe(10);

    // Verify GameEvent recorded
    $this->assertDatabaseHas('game_events', [
        'title' => 'Transazione Completata: Compravendita Quote',
    ]);
});

test('accept fails if buyer capital is insufficient', function () {
    $company = Company::create([
        'name' => 'MegaCorp',
        'ticker' => 'MGC',
        'description' => 'Global enterprise conglomerate',
        'shares_value' => 1000.0,
        'growth_percentage' => 0.0,
        'available_system_shares' => 100,
    ]);

    $seller = Player::create(['name' => 'SellerRich', 'capital' => 10000.0]);
    $buyer = Player::create(['name' => 'BuyerPoor', 'capital' => 100.0]); // Only €100

    CompanyShare::create([
        'player_id' => $seller->id,
        'company_id' => $company->id,
        'holder_type' => 'PLAYER',
        'quantity' => 10,
    ]);

    // Requests 5 shares at €1000 = €5000 (buyer only has €100)
    $notif = Notification::create([
        'turn_number' => 1,
        'type' => Notification::TYPE_BUY_REQUEST,
        'sender_type' => 'PLAYER',
        'sender_id' => $buyer->id,
        'receiver_type' => 'PLAYER',
        'receiver_id' => $seller->id,
        'status' => Notification::STATUS_PENDING,
        'title' => 'Richiesta impossibile',
        'details' => [
            'company_id' => $company->id,
            'quantity' => 5,
            'price' => 1000.0,
        ],
    ]);

    $response = $this->withSession(['player_id' => $seller->id])
        ->postJson("/notifications/{$notif->id}/respond", ['action' => 'accept']);

    $response->assertStatus(400);
    $response->assertJsonFragment(['message' => "L'acquirente (BuyerPoor) non dispone di capitale sufficiente (€100.00) per completare l'acquisto (€5,000.00)"]);

    // No capital changed
    expect((float) $buyer->fresh()->capital)->toBe(100.0);
    expect($notif->fresh()->status)->toBe(Notification::STATUS_PENDING);
});

test('HOLDING_PARTNERSHIP notifications are visible only to receiver and sender, and only receiver can respond', function () {
    $creator = Player::create(['name' => 'Creator', 'capital' => 1000000]);
    $invited = Player::create(['name' => 'Invited', 'capital' => 1000000]);
    $stranger = Player::create(['name' => 'Stranger', 'capital' => 1000000]);

    $notif = Notification::create([
        'turn_number' => 1,
        'type' => Notification::TYPE_HOLDING_PARTNERSHIP,
        'sender_type' => 'PLAYER',
        'sender_id' => $creator->id,
        'receiver_type' => 'PLAYER',
        'receiver_id' => $invited->id,
        'status' => Notification::STATUS_PENDING,
        'title' => 'Richiesta partnership per Nuova Holding',
        'details' => [
            'proposal_id' => 'prop_test_123',
            'holding_name' => 'Nuova Holding',
            'creator_id' => $creator->id,
            'creator_name' => $creator->name,
            'contributed_capital' => 200000,
            'partners' => [
                ['player_id' => $creator->id, 'name' => $creator->name, 'contributed_capital' => 300000, 'own_percentage' => 60.0],
                ['player_id' => $invited->id, 'name' => $invited->name, 'contributed_capital' => 200000, 'own_percentage' => 40.0],
            ],
        ],
    ]);

    // 1. Invited player can view and can respond
    $resInvited = $this->withSession(['player_id' => $invited->id])->getJson("/notifications/{$notif->id}");
    $resInvited->assertStatus(200);
    expect($resInvited->json('can_respond'))->toBeTrue();

    // 2. Creator (sender) can view, but cannot respond to their own invitation
    $resCreator = $this->withSession(['player_id' => $creator->id])->getJson("/notifications/{$notif->id}");
    $resCreator->assertStatus(200);
    expect($resCreator->json('can_respond'))->toBeFalse();

    // 3. Stranger cannot view (403)
    $resStranger = $this->withSession(['player_id' => $stranger->id])->getJson("/notifications/{$notif->id}");
    $resStranger->assertStatus(403);

    // 4. Stranger cannot respond (403)
    $resStrangerAction = $this->withSession(['player_id' => $stranger->id])
        ->postJson("/notifications/{$notif->id}/respond", ['action' => 'accept']);
    $resStrangerAction->assertStatus(403);
});

