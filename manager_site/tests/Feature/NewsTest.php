<?php

use App\Http\Controllers\NewsController;
use App\Models\GameEvent;
use App\Models\Notification;
use App\Models\Player;

beforeEach(function () {
    NewsController::clearMockEvents();
});

test('if the player is not register send 401 code on events and news page', function () {
    $response = $this->get('/news');

    $response->assertStatus(401);
    $response->assertHeader('Location', '/');

    // Also check backwards compatible alias
    $responseAlias = $this->get('/events');
    $responseAlias->assertStatus(401);
    $responseAlias->assertHeader('Location', '/');
});

test('registered player can access news page and receive 200 code', function () {
    $player = Player::create([
        'name' => 'MarioRossi',
        'capital' => 1250000,
    ]);

    $response = $this->withSession(['player_id' => $player->id])
        ->get('/news');

    $response->assertStatus(200);
    $response->assertSee('Notizie ed Eventi');
    $response->assertSee('MarioRossi');
});

test('each news card is divided into two sections: title and description', function () {
    $player = Player::create([
        'name' => 'MarioRossi',
        'capital' => 1250000,
    ]);

    NewsController::addMockEvent([
        'id' => 101,
        'title' => 'Accordo Commerciale Storico tra Apple e Tesla',
        'description' => 'I due giganti industriali hanno siglato una partnership strategica pluriennale per la fornitura di componenti software.',
        'category' => 'Mercato',
    ]);

    $response = $this->withSession(['player_id' => $player->id])
        ->get('/news');

    $response->assertStatus(200);

    // Section 1: Title
    $response->assertSee('Accordo Commerciale Storico tra Apple e Tesla');
    $response->assertSee('Mercato');

    // Section 2: Description
    $response->assertSee('I due giganti industriali hanno siglato una partnership strategica');
});

test('when a new event arrives it is shown as first (last arrived, first shown)', function () {
    $player = Player::create([
        'name' => 'MarioRossi',
        'capital' => 1250000,
    ]);

    // First event
    NewsController::addMockEvent([
        'id' => 1,
        'title' => 'PRIMA NOTIZIA: Avvio delle contrattazioni',
        'description' => 'Le contrattazioni sono iniziate regolarmente.',
        'timestamp' => '2026-10-09 10:00:00',
    ]);

    // Second event (arrived later)
    NewsController::addMockEvent([
        'id' => 2,
        'title' => 'SECONDA NOTIZIA: Fluttuazione dei mercati',
        'description' => 'I mercati registrano una forte volatilità.',
        'timestamp' => '2026-10-09 11:00:00',
    ]);

    // Third event (latest arrived)
    NewsController::addMockEvent([
        'id' => 3,
        'title' => 'TERZA NOTIZIA: Annuncio straordinario',
        'description' => 'Nuovo annuncio rilasciato pochi istanti fa.',
        'timestamp' => '2026-10-09 12:00:00',
    ]);

    $response = $this->withSession(['player_id' => $player->id])
        ->get('/news');

    $response->assertStatus(200);

    $content = $response->getContent();
    $posThird = strpos($content, 'TERZA NOTIZIA: Annuncio straordinario');
    $posSecond = strpos($content, 'SECONDA NOTIZIA: Fluttuazione dei mercati');
    $posFirst = strpos($content, 'PRIMA NOTIZIA: Avvio delle contrattazioni');

    expect($posThird)->not->toBeFalse();
    expect($posSecond)->not->toBeFalse();
    expect($posFirst)->not->toBeFalse();

    // Verify ordering: Third (latest) < Second < First (oldest)
    expect($posThird)->toBeLessThan($posSecond);
    expect($posSecond)->toBeLessThan($posFirst);
});

test('news view contains a scroll container', function () {
    $player = Player::create([
        'name' => 'MarioRossi',
        'capital' => 1250000,
    ]);

    $response = $this->withSession(['player_id' => $player->id])
        ->get('/news');

    $response->assertStatus(200);
    $response->assertSee('news-scroll-container');
});

test('notifications are clickable while events are not clickable', function () {
    $player1 = Player::create(['name' => 'Player1', 'capital' => 1000000]);
    $player2 = Player::create(['name' => 'Player2', 'capital' => 1000000]);

    // Event
    GameEvent::create([
        'turn_number' => 1,
        'title' => 'Database Event Market Surge',
        'body' => 'Market opened with high volume.',
    ]);

    // Notification for Player1
    Notification::create([
        'turn_number' => 1,
        'type' => Notification::TYPE_BUY_REQUEST,
        'sender_type' => 'PLAYER',
        'sender_id' => $player2->id,
        'receiver_type' => 'PLAYER',
        'receiver_id' => $player1->id,
        'status' => Notification::STATUS_PENDING,
        'title' => 'Richiesta di acquisto azioni TechCorp',
        'details' => ['company_id' => 1, 'quantity' => 10, 'price' => 100],
    ]);

    $response = $this->withSession(['player_id' => $player1->id])
        ->get('/news');

    $response->assertStatus(200);
    $content = $response->getContent();

    // Event should not be clickable
    expect($content)->toContain('Database Event Market Surge');
    expect($content)->toContain('data-clickable="false"');

    // Notification should be clickable
    expect($content)->toContain('Richiesta di acquisto azioni TechCorp');
    expect($content)->toContain('data-clickable="true"');
    expect($content)->toContain('notification-clickable-card');
});

test('events in the database are visible to all players', function () {
    $playerA = Player::create(['name' => 'PlayerA', 'capital' => 1000000]);
    $playerB = Player::create(['name' => 'PlayerB', 'capital' => 1000000]);

    GameEvent::create([
        'turn_number' => 1,
        'title' => 'Accordo Globale Petrolio',
        'body' => 'I prezzi del petrolio salgono del 12%.',
    ]);

    // Player A sees it
    $responseA = $this->withSession(['player_id' => $playerA->id])->get('/news');
    $responseA->assertStatus(200);
    $responseA->assertSee('Accordo Globale Petrolio');

    // Player B also sees it
    $responseB = $this->withSession(['player_id' => $playerB->id])->get('/news');
    $responseB->assertStatus(200);
    $responseB->assertSee('Accordo Globale Petrolio');
});

test('only receiver can see BUY_REQUEST notifications', function () {
    $sender = Player::create(['name' => 'SenderPlayer', 'capital' => 1000000]);
    $receiver = Player::create(['name' => 'ReceiverPlayer', 'capital' => 1000000]);
    $thirdParty = Player::create(['name' => 'ThirdPartyPlayer', 'capital' => 1000000]);

    Notification::create([
        'turn_number' => 1,
        'type' => Notification::TYPE_BUY_REQUEST,
        'sender_type' => 'PLAYER',
        'sender_id' => $sender->id,
        'receiver_type' => 'PLAYER',
        'receiver_id' => $receiver->id,
        'status' => Notification::STATUS_PENDING,
        'title' => 'Offerta Privata di Acquisto #999',
        'details' => ['company_id' => 2, 'quantity' => 50, 'price' => 200],
    ]);

    // Receiver sees it
    $responseReceiver = $this->withSession(['player_id' => $receiver->id])->get('/news');
    $responseReceiver->assertStatus(200);
    $responseReceiver->assertSee('Offerta Privata di Acquisto #999');

    // Third party CANNOT see it
    $responseThird = $this->withSession(['player_id' => $thirdParty->id])->get('/news');
    $responseThird->assertStatus(200);
    $responseThird->assertDontSee('Offerta Privata di Acquisto #999');
});

test('every player can see SELL_PROPOSAL notifications', function () {
    $seller = Player::create(['name' => 'SellerPlayer', 'capital' => 1000000]);
    $player1 = Player::create(['name' => 'BuyerOne', 'capital' => 1000000]);
    $player2 = Player::create(['name' => 'BuyerTwo', 'capital' => 1000000]);

    Notification::create([
        'turn_number' => 1,
        'type' => Notification::TYPE_SELL_PROPOSAL,
        'sender_type' => 'PLAYER',
        'sender_id' => $seller->id,
        'receiver_type' => null,
        'receiver_id' => null,
        'status' => Notification::STATUS_PENDING,
        'title' => 'Annuncio Pubblico: Vendita Azioni GreenPower',
        'details' => ['company_id' => 5, 'quantity' => 100, 'price' => 75],
    ]);

    // Buyer 1 sees it
    $response1 = $this->withSession(['player_id' => $player1->id])->get('/news');
    $response1->assertStatus(200);
    $response1->assertSee('Annuncio Pubblico: Vendita Azioni GreenPower');

    // Buyer 2 sees it
    $response2 = $this->withSession(['player_id' => $player2->id])->get('/news');
    $response2->assertStatus(200);
    $response2->assertSee('Annuncio Pubblico: Vendita Azioni GreenPower');
});

test('filters by news type and notification type work correctly', function () {
    $player = Player::create(['name' => 'FilteringPlayer', 'capital' => 1000000]);

    GameEvent::create([
        'turn_number' => 1,
        'title' => 'Evento Esclusivo Macroeconomico',
        'body' => 'I tassi di interesse rimangono invariati.',
    ]);

    Notification::create([
        'turn_number' => 1,
        'type' => Notification::TYPE_BUY_REQUEST,
        'sender_type' => 'PLAYER',
        'sender_id' => 9999,
        'receiver_type' => 'PLAYER',
        'receiver_id' => $player->id,
        'status' => Notification::STATUS_PENDING,
        'title' => 'Notifica Filtro BuyRequest',
        'details' => ['company_id' => 1, 'quantity' => 10, 'price' => 10],
    ]);

    // Query filter for events only
    $responseEventsOnly = $this->withSession(['player_id' => $player->id])
        ->get('/news?type=event');
    $responseEventsOnly->assertStatus(200);
    $responseEventsOnly->assertSee('Evento Esclusivo Macroeconomico');
    $responseEventsOnly->assertDontSee('Notifica Filtro BuyRequest');

    // Query filter for notifications only
    $responseNotifsOnly = $this->withSession(['player_id' => $player->id])
        ->get('/news?type=notification');
    $responseNotifsOnly->assertStatus(200);
    $responseNotifsOnly->assertSee('Notifica Filtro BuyRequest');
    $responseNotifsOnly->assertDontSee('Evento Esclusivo Macroeconomico');

    // Query filter by notification type
    $responseBuyOnly = $this->withSession(['player_id' => $player->id])
        ->get('/news?notif_type=BUY_REQUEST');
    $responseBuyOnly->assertStatus(200);
    $responseBuyOnly->assertSee('Notifica Filtro BuyRequest');

    $responseSellOnly = $this->withSession(['player_id' => $player->id])
        ->get('/news?notif_type=SELL_PROPOSAL');
    $responseSellOnly->assertStatus(200);
    $responseSellOnly->assertDontSee('Notifica Filtro BuyRequest');
});

test('only receiver and sender can see HOLDING_PARTNERSHIP notifications in news feed', function () {
    $creator = Player::create(['name' => 'HoldingCreator', 'capital' => 1000000]);
    $invited = Player::create(['name' => 'HoldingInvited', 'capital' => 1000000]);
    $bystander = Player::create(['name' => 'HoldingBystander', 'capital' => 1000000]);

    Notification::create([
        'turn_number' => 1,
        'type' => Notification::TYPE_HOLDING_PARTNERSHIP,
        'sender_type' => 'PLAYER',
        'sender_id' => $creator->id,
        'receiver_type' => 'PLAYER',
        'receiver_id' => $invited->id,
        'status' => Notification::STATUS_PENDING,
        'title' => 'Richiesta Partnership Holding Omega',
        'details' => [
            'holding_name' => 'Holding Omega',
            'contributed_capital' => 150000,
        ],
    ]);

    // Invited player can see it
    $resInvited = $this->withSession(['player_id' => $invited->id])->get('/news');
    $resInvited->assertStatus(200);
    $resInvited->assertSee('Richiesta Partnership Holding Omega');

    // Creator (sender) can see it
    $resCreator = $this->withSession(['player_id' => $creator->id])->get('/news');
    $resCreator->assertStatus(200);
    $resCreator->assertSee('Richiesta Partnership Holding Omega');

    // Bystander CANNOT see it
    $resBystander = $this->withSession(['player_id' => $bystander->id])->get('/news');
    $resBystander->assertStatus(200);
    $resBystander->assertDontSee('Richiesta Partnership Holding Omega');
});

