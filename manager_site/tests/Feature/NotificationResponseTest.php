<?php

use App\Models\Company;
use App\Models\CompanyShare;
use App\Models\Game;
use App\Models\Holding;
use App\Models\HoldingMember;
use App\Models\Notification;
use App\Models\Player;
use App\Models\Transaction;

test('POST /news/accept returns 401 when player is not authenticated', function () {
    $response = $this->post('/news/accept', ['notification_id' => 1]);

    $response->assertStatus(401);
    $response->assertHeader('Location', '/');
});

test('POST /news/accept returns 404 when notification does not exist', function () {
    $player = Player::create([
        'name' => 'RegisteredPlayer',
        'capital' => 100000,
    ]);

    $response = $this->withSession(['player_id' => $player->id])
        ->post('/news/accept', ['notification_id' => 99999]);

    $response->assertStatus(404);
});

test('POST /news/accept returns 403 when responding player is unauthorized', function () {
    $game = Game::create(['name' => 'AuthGame', 'status' => 'RUNNING', 'code' => 123451]);

    $buyer = Player::create(['game_id' => $game->id, 'name' => 'BuyerP', 'capital' => 50000]);
    $seller = Player::create(['game_id' => $game->id, 'name' => 'SellerP', 'capital' => 50000]);
    $intruder = Player::create(['game_id' => $game->id, 'name' => 'IntruderP', 'capital' => 50000]);

    $company = Company::create([
        'game_id' => $game->id,
        'name' => 'AuthCompany',
        'ticker' => 'ATC',
        'description' => 'Test',
        'shares_value' => 100.00,
        'available_system_shares' => 50,
        'rent' => 100.00,
        'risk' => 10,
    ]);

    $notif = Notification::create([
        'game_id' => $game->id,
        'turn_number' => 1,
        'type' => Notification::TYPE_BUY_REQUEST,
        'sender_type' => 'PLAYER',
        'sender_id' => $buyer->id,
        'receiver_type' => 'PLAYER',
        'receiver_id' => $seller->id,
        'status' => Notification::STATUS_PENDING,
        'title' => 'Trade request',
        'details' => ['company_id' => $company->id, 'quantity' => 2, 'price' => 100.0],
    ]);

    $response = $this->withSession(['player_id' => $intruder->id])
        ->post('/news/accept', ['notification_id' => $notif->id]);

    $response->assertStatus(403);
});

test('POST /news/accept accepts trade, creates transaction, updates shares and capital, and sends outcome notification without buttons', function () {
    $game = Game::create(['name' => 'TradeGame', 'status' => 'RUNNING', 'code' => 123452]);

    $buyer = Player::create(['game_id' => $game->id, 'name' => 'BuyerPlayer', 'capital' => 10000]);
    $seller = Player::create(['game_id' => $game->id, 'name' => 'SellerPlayer', 'capital' => 20000]);

    $company = Company::create([
        'game_id' => $game->id,
        'name' => 'FutureEnergy',
        'ticker' => 'FEN',
        'description' => 'Renewables',
        'shares_value' => 250.00,
        'available_system_shares' => 50,
        'rent' => 100.00,
        'risk' => 10,
    ]);

    CompanyShare::create([
        'player_id' => $seller->id,
        'company_id' => $company->id,
        'holder_type' => 'PLAYER',
        'quantity' => 10,
    ]);

    $notif = Notification::create([
        'game_id' => $game->id,
        'turn_number' => 1,
        'type' => Notification::TYPE_BUY_REQUEST,
        'sender_type' => 'PLAYER',
        'sender_id' => $buyer->id,
        'receiver_type' => 'PLAYER',
        'receiver_id' => $seller->id,
        'status' => Notification::STATUS_PENDING,
        'title' => 'Richiesta di acquisto: 4 quote FutureEnergy',
        'details' => [
            'company_id' => $company->id,
            'quantity' => 4,
            'price' => 300.00,
            'total_price' => 1200.00,
            'sender_id' => $buyer->id,
            'receiver_id' => $seller->id,
        ],
    ]);

    $response = $this->withSession(['player_id' => $seller->id])
        ->post('/news/accept', ['notification_id' => $notif->id]);

    $response->assertStatus(303);
    $response->assertHeader('Location', url('/dashboard'));

    // 1. Transaction must be recorded
    $this->assertDatabaseHas('transactions', [
        'game_id' => $game->id,
        'asset_id' => $company->id,
        'is_nova' => false,
        'seller_type' => 'PLAYER',
        'seller_id' => $seller->id,
        'buyer_type' => 'PLAYER',
        'buyer_id' => $buyer->id,
        'price' => '300.00',
        'quantity' => 4,
    ]);

    // 2. Original notification status updated to ACCEPTED
    expect($notif->fresh()->status)->toBe(Notification::STATUS_ACCEPTED);

    // 3. Buyer capital deducted, seller capital incremented
    expect((float) $buyer->fresh()->capital)->toEqual(8800.0);
    expect((float) $seller->fresh()->capital)->toEqual(21200.0);

    // 4. Shares transferred
    expect(CompanyShare::where('player_id', $seller->id)->where('company_id', $company->id)->value('quantity'))->toEqual(6);
    expect(CompanyShare::where('player_id', $buyer->id)->where('company_id', $company->id)->value('quantity'))->toEqual(4);

    // 5. Outcome notification sent to buyer with status ACCEPTED (no respond buttons)
    $this->assertDatabaseHas('notifications', [
        'game_id' => $game->id,
        'type' => Notification::TYPE_BUY_REQUEST,
        'sender_id' => $seller->id,
        'receiver_id' => $buyer->id,
        'status' => Notification::STATUS_ACCEPTED,
    ]);
});

test('POST /news/deny denies trade, does not create transaction, and sends outcome notification without buttons', function () {
    $game = Game::create(['name' => 'DenyGame', 'status' => 'RUNNING', 'code' => 123453]);

    $buyer = Player::create(['game_id' => $game->id, 'name' => 'BuyerDeny', 'capital' => 15000]);
    $seller = Player::create(['game_id' => $game->id, 'name' => 'SellerDeny', 'capital' => 25000]);

    $company = Company::create([
        'game_id' => $game->id,
        'name' => 'SpaceLogistics',
        'ticker' => 'SPL',
        'description' => 'Logistics',
        'shares_value' => 500.00,
        'available_system_shares' => 50,
        'rent' => 100.00,
        'risk' => 10,
    ]);

    CompanyShare::create([
        'player_id' => $seller->id,
        'company_id' => $company->id,
        'holder_type' => 'PLAYER',
        'quantity' => 10,
    ]);

    $notif = Notification::create([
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
            'quantity' => 3,
            'price' => 500.00,
        ],
    ]);

    // Test both /news/deny and alias /new/deny
    $response = $this->withSession(['player_id' => $seller->id])
        ->post('/news/deny', ['notification_id' => $notif->id]);

    $response->assertStatus(303);
    $response->assertHeader('Location', url('/dashboard'));

    // 1. No transaction created
    expect(Transaction::count())->toBe(0);

    // 2. Shares and capital remain unchanged
    expect((float) $buyer->fresh()->capital)->toEqual(15000.0);
    expect((float) $seller->fresh()->capital)->toEqual(25000.0);
    expect(CompanyShare::where('player_id', $seller->id)->value('quantity'))->toEqual(10);
    expect(CompanyShare::where('player_id', $buyer->id)->count())->toEqual(0);

    // 3. Original notification marked REJECTED
    expect($notif->fresh()->status)->toBe(Notification::STATUS_REJECTED);

    // 4. Outcome notification sent to buyer with status REJECTED (no buttons)
    $this->assertDatabaseHas('notifications', [
        'game_id' => $game->id,
        'sender_id' => $seller->id,
        'receiver_id' => $buyer->id,
        'status' => Notification::STATUS_REJECTED,
    ]);
});

test('POST /new/deny alias functions identically to /news/deny', function () {
    $game = Game::create(['name' => 'AliasGame', 'status' => 'RUNNING', 'code' => 123454]);

    $buyer = Player::create(['game_id' => $game->id, 'name' => 'BuyerAlias', 'capital' => 10000]);
    $seller = Player::create(['game_id' => $game->id, 'name' => 'SellerAlias', 'capital' => 20000]);

    $notif = Notification::create([
        'game_id' => $game->id,
        'turn_number' => 1,
        'type' => Notification::TYPE_BUY_REQUEST,
        'sender_type' => 'PLAYER',
        'sender_id' => $buyer->id,
        'receiver_type' => 'PLAYER',
        'receiver_id' => $seller->id,
        'status' => Notification::STATUS_PENDING,
        'title' => 'Richiesta acquisto',
        'details' => ['company_id' => 1, 'quantity' => 1, 'price' => 100.0],
    ]);

    $response = $this->withSession(['player_id' => $seller->id])
        ->post('/new/deny', ['notification_id' => $notif->id]);

    $response->assertStatus(303);
    expect($notif->fresh()->status)->toBe(Notification::STATUS_REJECTED);
});

test('HoldingPartnershipController creates holding and holding_members when all partners accept', function () {
    $game = Game::create(['name' => 'HoldingAcceptGame', 'status' => 'RUNNING', 'code' => 123455]);

    $founder = Player::create(['game_id' => $game->id, 'name' => 'PartnerA', 'capital' => 50000]);
    $partnerB = Player::create(['game_id' => $game->id, 'name' => 'PartnerB', 'capital' => 50000]);
    $partnerC = Player::create(['game_id' => $game->id, 'name' => 'PartnerC', 'capital' => 50000]);

    $proposalId = 'prop_test_123';
    $partners = [
        ['player_id' => $founder->id, 'contributed_capital' => 20000, 'own_percentage' => 40.0],
        ['player_id' => $partnerB->id, 'contributed_capital' => 15000, 'own_percentage' => 30.0],
        ['player_id' => $partnerC->id, 'contributed_capital' => 15000, 'own_percentage' => 30.0],
    ];

    $notifB = Notification::create([
        'game_id' => $game->id,
        'turn_number' => 1,
        'type' => Notification::TYPE_HOLDING_PARTNERSHIP,
        'sender_type' => 'PLAYER',
        'sender_id' => $founder->id,
        'receiver_type' => 'PLAYER',
        'receiver_id' => $partnerB->id,
        'status' => Notification::STATUS_PENDING,
        'title' => 'Richiesta partnership holding Synergy',
        'details' => [
            'proposal_id' => $proposalId,
            'holding_name' => 'Synergy Holding',
            'partners' => $partners,
        ],
    ]);

    $notifC = Notification::create([
        'game_id' => $game->id,
        'turn_number' => 1,
        'type' => Notification::TYPE_HOLDING_PARTNERSHIP,
        'sender_type' => 'PLAYER',
        'sender_id' => $founder->id,
        'receiver_type' => 'PLAYER',
        'receiver_id' => $partnerC->id,
        'status' => Notification::STATUS_PENDING,
        'title' => 'Richiesta partnership holding Synergy',
        'details' => [
            'proposal_id' => $proposalId,
            'holding_name' => 'Synergy Holding',
            'partners' => $partners,
        ],
    ]);

    // Partner B accepts
    $resB = $this->withSession(['player_id' => $partnerB->id])
        ->post('/news/acceptPartnership', ['notification_id' => $notifB->id]);

    $resB->assertStatus(303);
    expect($notifB->fresh()->status)->toBe(Notification::STATUS_ACCEPTED);
    // Not all have accepted yet, holding should not be created
    expect(Holding::where('name', 'Synergy Holding')->count())->toBe(0);

    // Partner C accepts (final partner!)
    $resC = $this->withSession(['player_id' => $partnerC->id])
        ->post('/news/acceptPartnership', ['notification_id' => $notifC->id]);

    $resC->assertStatus(303);
    expect($notifC->fresh()->status)->toBe(Notification::STATUS_ACCEPTED);

    // Now Holding & HoldingMembers MUST be created!
    $holding = Holding::where('name', 'Synergy Holding')->first();
    expect($holding)->not->toBeNull();
    expect((float) $holding->capital)->toEqual(50000.0);

    $this->assertDatabaseHas('holding_members', [
        'holding_id' => $holding->id,
        'player_id' => $founder->id,
        'capital_supplied' => 20000,
        'own_percentage' => 40.0,
    ]);

    $this->assertDatabaseHas('holding_members', [
        'holding_id' => $holding->id,
        'player_id' => $partnerB->id,
        'capital_supplied' => 15000,
        'own_percentage' => 30.0,
    ]);

    $this->assertDatabaseHas('holding_members', [
        'holding_id' => $holding->id,
        'player_id' => $partnerC->id,
        'capital_supplied' => 15000,
        'own_percentage' => 30.0,
    ]);

    // Check capital deduction from each partner
    expect((float) $founder->fresh()->capital)->toEqual(30000.0);
    expect((float) $partnerB->fresh()->capital)->toEqual(35000.0);
    expect((float) $partnerC->fresh()->capital)->toEqual(35000.0);

    // Outcome notification sent to each partner with status ACCEPTED
    foreach ([$founder, $partnerB, $partnerC] as $p) {
        $this->assertDatabaseHas('notifications', [
            'game_id' => $game->id,
            'receiver_id' => $p->id,
            'status' => Notification::STATUS_ACCEPTED,
            'title' => "Holding 'Synergy Holding' costituita con successo",
        ]);
    }
});

test('HoldingPartnershipController cancels proposal and sends outcome notification when any partner denies', function () {
    $game = Game::create(['name' => 'HoldingDenyGame', 'status' => 'RUNNING', 'code' => 123456]);

    $founder = Player::create(['game_id' => $game->id, 'name' => 'FounderP', 'capital' => 50000]);
    $partnerB = Player::create(['game_id' => $game->id, 'name' => 'DenyingPartnerB', 'capital' => 50000]);

    $proposalId = 'prop_deny_456';
    $partners = [
        ['player_id' => $founder->id, 'contributed_capital' => 25000, 'own_percentage' => 50.0],
        ['player_id' => $partnerB->id, 'contributed_capital' => 25000, 'own_percentage' => 50.0],
    ];

    $notif = Notification::create([
        'game_id' => $game->id,
        'turn_number' => 1,
        'type' => Notification::TYPE_HOLDING_PARTNERSHIP,
        'sender_type' => 'PLAYER',
        'sender_id' => $founder->id,
        'receiver_type' => 'PLAYER',
        'receiver_id' => $partnerB->id,
        'status' => Notification::STATUS_PENDING,
        'title' => 'Richiesta partnership holding Nexus',
        'details' => [
            'proposal_id' => $proposalId,
            'holding_name' => 'Nexus Holding',
            'partners' => $partners,
        ],
    ]);

    $response = $this->withSession(['player_id' => $partnerB->id])
        ->post('/news/denypartnership', ['notification_id' => $notif->id]);

    $response->assertStatus(303);
    $response->assertHeader('Location', url('/dashboard'));

    // No holding created
    expect(Holding::where('name', 'Nexus Holding')->count())->toBe(0);
    expect(HoldingMember::count())->toBe(0);

    // Notification marked REJECTED
    expect($notif->fresh()->status)->toBe(Notification::STATUS_REJECTED);

    // Capitals untouched
    expect((float) $founder->fresh()->capital)->toEqual(50000.0);
    expect((float) $partnerB->fresh()->capital)->toEqual(50000.0);

    // Outcome notification sent to each partner with status REJECTED
    foreach ([$founder, $partnerB] as $p) {
        $this->assertDatabaseHas('notifications', [
            'game_id' => $game->id,
            'receiver_id' => $p->id,
            'status' => Notification::STATUS_REJECTED,
            'title' => "Costituzione holding 'Nexus Holding' rifiutata da {$partnerB->name}",
        ]);
    }
});

test('ProposalController POST /news/propose extracts SELL_PROPOSAL details and redirects to /operations with prefilled fields', function () {
    $game = Game::create(['name' => 'ProposalGame', 'status' => 'RUNNING', 'code' => 123457]);

    $seller = Player::create(['game_id' => $game->id, 'name' => 'SellerProposal', 'capital' => 30000]);
    $buyer = Player::create(['game_id' => $game->id, 'name' => 'BuyerProposal', 'capital' => 40000]);

    $company = Company::create([
        'game_id' => $game->id,
        'name' => 'QuantumDrive',
        'ticker' => 'QDR',
        'description' => 'Quantum propulsion',
        'shares_value' => 800.00,
        'available_system_shares' => 50,
        'rent' => 100.00,
        'risk' => 10,
    ]);

    $sellNotif = Notification::create([
        'game_id' => $game->id,
        'turn_number' => 1,
        'type' => Notification::TYPE_SELL_PROPOSAL,
        'sender_type' => 'PLAYER',
        'sender_id' => $seller->id,
        'receiver_type' => null,
        'receiver_id' => null,
        'status' => Notification::STATUS_PENDING,
        'title' => 'Proposta di vendita: 5 quote QuantumDrive',
        'details' => [
            'company_id' => $company->id,
            'company_name' => $company->name,
            'quantity' => 5,
            'price' => 850.00,
            'total_price' => 4250.00,
            'sender_id' => $seller->id,
            'sender_type' => 'PLAYER',
        ],
    ]);

    $response = $this->withSession(['player_id' => $buyer->id])
        ->post('/news/propose', ['notification_id' => $sellNotif->id]);

    $response->assertStatus(303);

    // Verify redirected URL contains prefilled parameters
    $redirectUrl = $response->headers->get('Location');
    expect($redirectUrl)->toContain('/operations?');
    expect($redirectUrl)->toContain('company_id='.$company->id);
    expect($redirectUrl)->toContain('quantity=5');
    expect($redirectUrl)->toContain('price=850');
    expect($redirectUrl)->toContain('seller_id='.$seller->id);
    expect($redirectUrl)->toContain('seller_type=PLAYER');

    // Follow the redirect to /operations and check the prefilled parameters are rendered
    $viewResponse = $this->withSession(['player_id' => $buyer->id])
        ->get($redirectUrl);

    $viewResponse->assertOk();
    $viewResponse->assertSee((string) $company->id);
    $viewResponse->assertSee('850');
});

test('news section displays only PENDING notifications and hides non-pending outcome notifications from interactive feed', function () {
    $game = Game::create(['name' => 'NewsFeedGame', 'status' => 'RUNNING', 'code' => 123458]);

    $player = Player::create(['game_id' => $game->id, 'name' => 'NewsViewer', 'capital' => 50000]);
    $sender = Player::create(['game_id' => $game->id, 'name' => 'SenderX', 'capital' => 50000]);

    // 1. Pending notification (visible with buttons)
    $pendingNotif = Notification::create([
        'game_id' => $game->id,
        'turn_number' => 1,
        'type' => Notification::TYPE_BUY_REQUEST,
        'sender_type' => 'PLAYER',
        'sender_id' => $sender->id,
        'receiver_type' => 'PLAYER',
        'receiver_id' => $player->id,
        'status' => Notification::STATUS_PENDING,
        'title' => 'Richiesta pendente con bottoni',
        'details' => ['company_id' => 1, 'quantity' => 2, 'price' => 100.0],
    ]);

    // 2. Accepted outcome notification (should NOT appear in news feed since not PENDING)
    $acceptedNotif = Notification::create([
        'game_id' => $game->id,
        'turn_number' => 1,
        'type' => Notification::TYPE_BUY_REQUEST,
        'sender_type' => 'PLAYER',
        'sender_id' => $sender->id,
        'receiver_type' => 'PLAYER',
        'receiver_id' => $player->id,
        'status' => Notification::STATUS_ACCEPTED,
        'title' => 'Esito accettato senza bottoni',
        'details' => ['company_id' => 1, 'quantity' => 2, 'price' => 100.0],
    ]);

    // 3. Rejected outcome notification (should NOT appear in news feed since not PENDING)
    $rejectedNotif = Notification::create([
        'game_id' => $game->id,
        'turn_number' => 1,
        'type' => Notification::TYPE_BUY_REQUEST,
        'sender_type' => 'PLAYER',
        'sender_id' => $sender->id,
        'receiver_type' => 'PLAYER',
        'receiver_id' => $player->id,
        'status' => Notification::STATUS_REJECTED,
        'title' => 'Esito rifiutato senza bottoni',
        'details' => ['company_id' => 1, 'quantity' => 2, 'price' => 100.0],
    ]);

    $response = $this->withSession(['player_id' => $player->id])
        ->get('/news');

    $response->assertOk();
    $response->assertSee('Richiesta pendente con bottoni');
    $response->assertDontSee('Esito accettato senza bottoni');
    $response->assertDontSee('Esito rifiutato senza bottoni');
});
