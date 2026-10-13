<?php

use App\Models\GameEvent;
use App\Models\Holding;
use App\Models\HoldingMember;
use App\Models\Notification;
use App\Models\Player;

test('unregistered or unauthenticated player cannot access GET /{player_id}/NewHolding and receives 401 with location header', function () {
    $player = Player::create([
        'name' => 'MarioRossi',
        'capital' => 1250000,
    ]);

    $response = $this->get('/'.$player->id.'/NewHolding');

    $response->assertStatus(401);
    $response->assertHeader('Location', '/');
});

test('invalid player_id on GET /{player_id}/NewHolding returns 400 with location header', function () {
    $player = Player::create([
        'name' => 'MarioRossi',
        'capital' => 1250000,
    ]);

    // Non-numeric string
    $responseInvalid = $this->withSession(['player_id' => $player->id])
        ->get('/invalid/NewHolding');

    $responseInvalid->assertStatus(400);
    $responseInvalid->assertHeader('Location', '/dashboard');

    // Non-positive integer (zero)
    $responseZero = $this->withSession(['player_id' => $player->id])
        ->get('/0/NewHolding');

    $responseZero->assertStatus(400);
    $responseZero->assertHeader('Location', '/dashboard');

    // Negative integer
    $responseNegative = $this->withSession(['player_id' => $player->id])
        ->get('/-5/NewHolding');

    $responseNegative->assertStatus(400);
    $responseNegative->assertHeader('Location', '/dashboard');
});

test('non-existent player on GET /{player_id}/NewHolding returns 404 with location header', function () {
    $player = Player::create([
        'name' => 'MarioRossi',
        'capital' => 1250000,
    ]);

    $response = $this->withSession(['player_id' => $player->id])
        ->get('/999999/NewHolding');

    $response->assertStatus(404);
    $response->assertHeader('Location', '/dashboard');
});

test('registered player can access GET /{player_id}/NewHolding and renders form with all required fields', function () {
    $player1 = Player::create([
        'name' => 'MarioRossi',
        'capital' => 1250000,
    ]);

    $player2 = Player::create([
        'name' => 'PartnerPlayer',
        'capital' => 800000,
    ]);

    $response = $this->withSession(['player_id' => $player1->id])
        ->get('/'.$player1->id.'/NewHolding');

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

test('players can create a new holding together via POST /{player_id}/NewHolding', function () {
    $founder = Player::create([
        'name' => 'Andrea',
        'capital' => 500000,
    ]);

    $partner = Player::create([
        'name' => 'PartnerTwo',
        'capital' => 400000,
    ]);

    $response = $this->withSession(['player_id' => $founder->id])
        ->post('/'.$founder->id.'/NewHolding', [
            'name' => 'Alpha Holding',
            'partner' => (string) $partner->id,
            'player_capital' => 150000,
            'partner_capital' => 100000,
        ]);

    $response->assertRedirect('/'.$founder->id.'/NewHolding');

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

test('player can create a holding with the System via POST /{player_id}/NewHolding', function () {
    $founder = Player::create([
        'name' => 'SoloPlayer',
        'capital' => 1000000,
    ]);

    $response = $this->withSession(['player_id' => $founder->id])
        ->post('/'.$founder->id.'/NewHolding', [
            'name' => 'Beta Holding',
            'partner' => 'system',
            'player_capital' => 200000,
            'partner_capital' => 100000,
        ]);

    $response->assertRedirect('/'.$founder->id.'/NewHolding');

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

test('unregistered or unauthenticated player cannot access GET /newHoldings and receives 401 with location header', function () {
    $response = $this->get('/newHoldings');

    $response->assertStatus(401);
    $response->assertHeader('Location', '/');
});

test('registered player can access GET /newHoldings and receives 200 with all players and rule-conforming selects', function () {
    $player1 = Player::create([
        'name' => 'AliceFounder',
        'capital' => 1250000,
    ]);

    $player2 = Player::create([
        'name' => 'BobPartner',
        'capital' => 800000,
    ]);

    $player3 = Player::create([
        'name' => 'CharliePartner',
        'capital' => 600000,
    ]);

    $response = $this->withSession(['player_id' => $player1->id])
        ->get('/newHoldings');

    $response->assertOk();
    $response->assertHeader('Content-Type', 'text/html; charset=UTF-8');

    // Page title and banner
    $response->assertSee('New Holding');
    $response->assertSee('AliceFounder');
    $response->assertSee('€1.250.000');

    // Other players are present in options
    $response->assertSee('BobPartner');
    $response->assertSee('CharliePartner');

    // System option is NOT present when accessing /newHoldings (REQ-F09)
    $response->assertDontSee('<option value="system" selected>System</option>', false);

    // At least two selects are present for a maximum of four
    $response->assertSee('id="partner_select_1"', false);
    $response->assertSee('id="partner_select"', false);
    $response->assertSee('id="partner_select_3"', false);
    $response->assertSee('id="partner_select_4"', false);

    // Number fields for capital and linked owning percentage
    $response->assertSee('id="player_capital"', false);
    $response->assertSee('id="partner_capital"', false);
    $response->assertSee('id="partner_capital_3"', false);
    $response->assertSee('id="partner_capital_4"', false);
    $response->assertSee('id="player_percentage"', false);
    $response->assertSee('id="partner_percentage"', false);
    $response->assertSee('id="partner_percentage_3"', false);
    $response->assertSee('id="partner_percentage_4"', false);

    // Form points to /newHoldings/create
    $response->assertSee('action="/newHoldings/create"', false);
});

test('POST /newHoldings/create rejects invalid partner counts, empty name, or duplicate partners', function () {
    $founder = Player::create(['name' => 'Founder', 'capital' => 1000000]);
    $partner1 = Player::create(['name' => 'Partner1', 'capital' => 500000]);

    // 1. Empty holding name
    $resEmptyName = $this->withSession(['player_id' => $founder->id])
        ->postJson('/newHoldings/create', [
            'holding_name' => '',
            'partners' => [
                ['player_id' => $founder->id, 'contributed_capital' => 100000],
                ['player_id' => $partner1->id, 'contributed_capital' => 100000],
            ],
        ]);
    $resEmptyName->assertStatus(400);

    // 2. Less than 2 partners
    $resSolo = $this->withSession(['player_id' => $founder->id])
        ->postJson('/newHoldings/create', [
            'holding_name' => 'Solo Holding',
            'partners' => [
                ['player_id' => $founder->id, 'contributed_capital' => 100000],
            ],
        ]);
    $resSolo->assertStatus(400);

    // 3. Duplicate partners
    $resDuplicate = $this->withSession(['player_id' => $founder->id])
        ->postJson('/newHoldings/create', [
            'holding_name' => 'Dup Holding',
            'partners' => [
                ['player_id' => $founder->id, 'contributed_capital' => 100000],
                ['player_id' => $partner1->id, 'contributed_capital' => 100000],
                ['player_id' => $partner1->id, 'contributed_capital' => 50000],
            ],
        ]);
    $resDuplicate->assertStatus(400);

    // 4. More than 4 partners
    $p2 = Player::create(['name' => 'P2', 'capital' => 500000]);
    $p3 = Player::create(['name' => 'P3', 'capital' => 500000]);
    $p4 = Player::create(['name' => 'P4', 'capital' => 500000]);
    $p5 = Player::create(['name' => 'P5', 'capital' => 500000]);

    $resTooMany = $this->withSession(['player_id' => $founder->id])
        ->postJson('/newHoldings/create', [
            'holding_name' => 'Crowded Holding',
            'partners' => [
                ['player_id' => $founder->id, 'contributed_capital' => 10000],
                ['player_id' => $p2->id, 'contributed_capital' => 10000],
                ['player_id' => $p3->id, 'contributed_capital' => 10000],
                ['player_id' => $p4->id, 'contributed_capital' => 10000],
                ['player_id' => $p5->id, 'contributed_capital' => 10000],
            ],
        ]);
    $resTooMany->assertStatus(400);
});

test('POST /newHoldings/create validates that contributed capital is at least 1.00 and partner has enough capital', function () {
    $founder = Player::create(['name' => 'RichFounder', 'capital' => 1000000]);
    $poorPartner = Player::create(['name' => 'PoorPartner', 'capital' => 50]);

    // Capital less than 1.00
    $resZero = $this->withSession(['player_id' => $founder->id])
        ->postJson('/newHoldings/create', [
            'holding_name' => 'Zero Capital Holding',
            'partners' => [
                ['player_id' => $founder->id, 'contributed_capital' => 100000],
                ['player_id' => $poorPartner->id, 'contributed_capital' => 0.50],
            ],
        ]);
    $resZero->assertStatus(400);

    // Partner insufficient capital
    $resOver = $this->withSession(['player_id' => $founder->id])
        ->postJson('/newHoldings/create', [
            'holding_name' => 'Over Capital Holding',
            'partners' => [
                ['player_id' => $founder->id, 'contributed_capital' => 100000],
                ['player_id' => $poorPartner->id, 'contributed_capital' => 500],
            ],
        ]);
    $resOver->assertStatus(400);
    expect($resOver->json('message'))->toContain('non dispone di capitale sufficiente');
});

test('POST /newHoldings/create enforces rule that two holdings can have only one partner in common', function () {
    $playerA = Player::create(['name' => 'PlayerA', 'capital' => 1000000]);
    $playerB = Player::create(['name' => 'PlayerB', 'capital' => 1000000]);
    $playerC = Player::create(['name' => 'PlayerC', 'capital' => 1000000]);
    $playerD = Player::create(['name' => 'PlayerD', 'capital' => 1000000]);

    // Existing holding 1 with partners PlayerA and PlayerB
    $holding1 = Holding::create(['name' => 'Alpha Existing Holding', 'capital' => 200000]);
    HoldingMember::create(['player_id' => $playerA->id, 'holding_id' => $holding1->id, 'capital_supplied' => 100000, 'own_percentage' => 50.0]);
    HoldingMember::create(['player_id' => $playerB->id, 'holding_id' => $holding1->id, 'capital_supplied' => 100000, 'own_percentage' => 50.0]);

    // Case 1: PlayerA attempts to form another holding with PlayerB (shares 2 partners: A and B) -> REJECTED
    $resCommonAB = $this->withSession(['player_id' => $playerA->id])
        ->postJson('/newHoldings/create', [
            'holding_name' => 'Beta Holding Conflict',
            'partners' => [
                ['player_id' => $playerA->id, 'contributed_capital' => 50000],
                ['player_id' => $playerB->id, 'contributed_capital' => 50000],
                ['player_id' => $playerC->id, 'contributed_capital' => 50000],
            ],
        ]);

    $resCommonAB->assertStatus(400);
    expect($resCommonAB->json('message'))->toContain('due holding possono avere un solo socio in comune');

    // Case 2: Existing holding 2 has PlayerC and PlayerD
    $holding2 = Holding::create(['name' => 'Gamma Existing Holding', 'capital' => 200000]);
    HoldingMember::create(['player_id' => $playerC->id, 'holding_id' => $holding2->id, 'capital_supplied' => 100000, 'own_percentage' => 50.0]);
    HoldingMember::create(['player_id' => $playerD->id, 'holding_id' => $holding2->id, 'capital_supplied' => 100000, 'own_percentage' => 50.0]);

    // PlayerA attempts to form holding with PlayerC and PlayerD (shares 2 partners with holding 2: C and D) -> REJECTED
    $resCommonCD = $this->withSession(['player_id' => $playerA->id])
        ->postJson('/newHoldings/create', [
            'holding_name' => 'Delta Holding Conflict',
            'partners' => [
                ['player_id' => $playerA->id, 'contributed_capital' => 50000],
                ['player_id' => $playerC->id, 'contributed_capital' => 50000],
                ['player_id' => $playerD->id, 'contributed_capital' => 50000],
            ],
        ]);

    $resCommonCD->assertStatus(400);
    expect($resCommonCD->json('message'))->toContain('due holding possono avere un solo socio in comune');

    // Case 3: PlayerA forms holding with PlayerC only (shares 1 partner with holding 1 [A], 1 partner with holding 2 [C]) -> ACCEPTED
    $resAllowed = $this->withSession(['player_id' => $playerA->id])
        ->postJson('/newHoldings/create', [
            'holding_name' => 'Epsilon Valid Holding',
            'partners' => [
                ['player_id' => $playerA->id, 'contributed_capital' => 50000],
                ['player_id' => $playerC->id, 'contributed_capital' => 50000],
            ],
        ]);

    $resAllowed->assertStatus(303);
    $resAllowed->assertHeader('Location', '/dashboard');
});

test('POST /newHoldings/create does not create holding immediately, passes to waiting status and sends notifications', function () {
    $founder = Player::create(['name' => 'PromoterPlayer', 'capital' => 1000000]);
    $partner1 = Player::create(['name' => 'PartnerOne', 'capital' => 800000]);
    $partner2 = Player::create(['name' => 'PartnerTwo', 'capital' => 600000]);

    $holdingCountBefore = Holding::count();

    $response = $this->withSession(['player_id' => $founder->id])
        ->post('/newHoldings/create', [
            'holding_name' => 'Apex Union Holding',
            'partners' => [
                ['player_id' => $founder->id, 'contributed_capital' => 200000],
                ['player_id' => $partner1->id, 'contributed_capital' => 150000],
                ['player_id' => $partner2->id, 'contributed_capital' => 100000],
            ],
        ]);

    // Redirect to dashboard with 303
    $response->assertStatus(303);
    $response->assertRedirect('/dashboard');

    // Holding is NOT created yet in the database!
    expect(Holding::count())->toBe($holdingCountBefore);
    expect($founder->fresh()->capital)->toEqual(1000000.0);
    expect($partner1->fresh()->capital)->toEqual(800000.0);
    expect($partner2->fresh()->capital)->toEqual(600000.0);

    // Notifications sent to chosen partners with PENDING status
    $notifsPartner1 = Notification::where('receiver_id', $partner1->id)
        ->where('type', Notification::TYPE_HOLDING_PARTNERSHIP)
        ->get();
    expect($notifsPartner1)->toHaveCount(1);
    expect($notifsPartner1->first()->status)->toBe(Notification::STATUS_PENDING);
    expect($notifsPartner1->first()->details['holding_name'])->toBe('Apex Union Holding');

    $notifsPartner2 = Notification::where('receiver_id', $partner2->id)
        ->where('type', Notification::TYPE_HOLDING_PARTNERSHIP)
        ->get();
    expect($notifsPartner2)->toHaveCount(1);
    expect($notifsPartner2->first()->status)->toBe(Notification::STATUS_PENDING);
    expect($notifsPartner2->first()->details['holding_name'])->toBe('Apex Union Holding');

    // Both share the same proposal_id
    expect($notifsPartner1->first()->details['proposal_id'])->toBe($notifsPartner2->first()->details['proposal_id']);
});

test('holding is formed only if each chosen player accepts the partnership', function () {
    $founder = Player::create(['name' => 'AlphaLeader', 'capital' => 500000]);
    $partnerB = Player::create(['name' => 'BravoPartner', 'capital' => 300000]);
    $partnerC = Player::create(['name' => 'CharliePartner', 'capital' => 200000]);

    // 1. Submit proposal for 3 partners
    $this->withSession(['player_id' => $founder->id])
        ->postJson('/newHoldings/create', [
            'holding_name' => 'Trio Holding',
            'partners' => [
                ['player_id' => $founder->id, 'contributed_capital' => 150000],
                ['player_id' => $partnerB->id, 'contributed_capital' => 100000],
                ['player_id' => $partnerC->id, 'contributed_capital' => 50000],
            ],
        ]);

    expect(Holding::count())->toBe(0);

    $notifB = Notification::where('receiver_id', $partnerB->id)->first();
    $notifC = Notification::where('receiver_id', $partnerC->id)->first();

    // 2. Partner B accepts
    $resAcceptB = $this->withSession(['player_id' => $partnerB->id])
        ->postJson("/notifications/{$notifB->id}/respond", ['action' => 'accept']);

    $resAcceptB->assertStatus(200);
    $resAcceptB->assertJson(['holding_created' => false]);
    expect($notifB->fresh()->status)->toBe(Notification::STATUS_ACCEPTED);

    // Holding is STILL NOT created because Partner C has not accepted yet!
    expect(Holding::count())->toBe(0);
    expect($founder->fresh()->capital)->toEqual(500000.0);
    expect($partnerB->fresh()->capital)->toEqual(300000.0);

    // 3. Partner C accepts -> Now ALL chosen players have accepted!
    $resAcceptC = $this->withSession(['player_id' => $partnerC->id])
        ->postJson("/notifications/{$notifC->id}/respond", ['action' => 'accept']);

    $resAcceptC->assertStatus(200);
    $resAcceptC->assertJson(['holding_created' => true]);
    expect($notifC->fresh()->status)->toBe(Notification::STATUS_ACCEPTED);

    // Now Holding IS created!
    expect(Holding::count())->toBe(1);
    $holding = Holding::where('name', 'Trio Holding')->first();
    expect($holding)->not->toBeNull();
    expect((float) $holding->capital)->toEqual(300000.0); // 150k + 100k + 50k

    // Capitals are deducted
    expect((float) $founder->fresh()->capital)->toEqual(350000.0); // 500k - 150k
    expect((float) $partnerB->fresh()->capital)->toEqual(200000.0); // 300k - 100k
    expect((float) $partnerC->fresh()->capital)->toEqual(150000.0); // 200k - 50k

    // HoldingMember entries with percentages
    $mFounder = HoldingMember::where('holding_id', $holding->id)->where('player_id', $founder->id)->first();
    expect($mFounder)->not->toBeNull();
    expect((float) $mFounder->own_percentage)->toEqual(50.0);

    $mB = HoldingMember::where('holding_id', $holding->id)->where('player_id', $partnerB->id)->first();
    expect($mB)->not->toBeNull();
    expect((float) $mB->own_percentage)->toEqual(33.33);

    $mC = HoldingMember::where('holding_id', $holding->id)->where('player_id', $partnerC->id)->first();
    expect($mC)->not->toBeNull();
    expect((float) $mC->own_percentage)->toEqual(16.67);
});

test('holding is not created if any chosen player declines the partnership', function () {
    $founder = Player::create(['name' => 'FounderFail', 'capital' => 500000]);
    $partnerB = Player::create(['name' => 'PartnerAccept', 'capital' => 300000]);
    $partnerC = Player::create(['name' => 'PartnerReject', 'capital' => 200000]);

    $this->withSession(['player_id' => $founder->id])
        ->postJson('/newHoldings/create', [
            'holding_name' => 'Declined Holding',
            'partners' => [
                ['player_id' => $founder->id, 'contributed_capital' => 100000],
                ['player_id' => $partnerB->id, 'contributed_capital' => 100000],
                ['player_id' => $partnerC->id, 'contributed_capital' => 100000],
            ],
        ]);

    $notifB = Notification::where('receiver_id', $partnerB->id)->first();
    $notifC = Notification::where('receiver_id', $partnerC->id)->first();

    // Partner B accepts
    $this->withSession(['player_id' => $partnerB->id])
        ->postJson("/notifications/{$notifB->id}/respond", ['action' => 'accept']);

    // Partner C declines
    $resDecline = $this->withSession(['player_id' => $partnerC->id])
        ->postJson("/notifications/{$notifC->id}/respond", ['action' => 'decline']);

    $resDecline->assertStatus(200);
    expect($notifC->fresh()->status)->toBe(Notification::STATUS_REJECTED);

    // Holding is NEVER created!
    expect(Holding::where('name', 'Declined Holding')->exists())->toBeFalse();

    // No capitals deducted
    expect((float) $founder->fresh()->capital)->toEqual(500000.0);
    expect((float) $partnerB->fresh()->capital)->toEqual(300000.0);
    expect((float) $partnerC->fresh()->capital)->toEqual(200000.0);
});

test('dashboard links to /newHoldings for creating new holdings', function () {
    $player = Player::create([
        'name' => 'DashboardPlayer',
        'capital' => 1000000,
    ]);

    $response = $this->withSession(['player_id' => $player->id])->get('/dashboard');

    $response->assertOk();
    $response->assertSee('href="/newHoldings"', false);
    $response->assertSee('id="card-new-holding"', false);
});

