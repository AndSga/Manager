<?php

use App\Http\Controllers\NewsController;
use App\Models\GameEvent;
use App\Models\Notification;
use App\Models\Player;

beforeEach(function () {
    NewsController::clearMockEvents();
});

test('GET /news/feed and /events/feed return 401 when player is not authenticated', function () {
    $resNews = $this->getJson('/news/feed');
    $resNews->assertStatus(401);

    $resEvents = $this->getJson('/events/feed');
    $resEvents->assertStatus(401);
});

test('GET /news/feed returns json structure with feed, events and notifications', function () {
    $player = Player::create([
        'name' => 'LivePlayer1',
        'capital' => 1000000,
    ]);

    $response = $this->withSession(['player_id' => $player->id])
        ->getJson('/news/feed');

    $response->assertStatus(200);
    $response->assertJsonStructure([
        'success',
        'feed',
        'events',
        'notifications',
        'count',
    ]);
    expect($response->json('success'))->toBeTrue();
});

test('GET /news with format=json or json header returns real-time JSON feed', function () {
    $player = Player::create([
        'name' => 'JsonFormatPlayer',
        'capital' => 1000000,
    ]);

    $response = $this->withSession(['player_id' => $player->id])
        ->get('/news?format=json');

    $response->assertStatus(200);
    $response->assertJson([
        'success' => true,
    ]);
});

test('when a GameEvent is stored in game_events table it is immediately returned in real-time feed', function () {
    $player = Player::create([
        'name' => 'ObserverPlayer',
        'capital' => 1000000,
    ]);

    // Initial check: feed is empty of game_events
    $initialRes = $this->withSession(['player_id' => $player->id])
        ->getJson('/news/feed');
    $initialRes->assertStatus(200);
    expect($initialRes->json('feed'))->toBeEmpty();

    // 1. Store first event in game_events table
    $event1 = GameEvent::create([
        'turn_number' => 1,
        'title' => 'Inizio Contrattazioni Mercato Globale',
        'body' => 'I mercati finanziari hanno aperto regolarmente.',
    ]);

    // Next poll: event1 is immediately returned
    $poll1 = $this->withSession(['player_id' => $player->id])
        ->getJson('/news/feed');
    $poll1->assertStatus(200);
    $feed1 = $poll1->json('feed');
    expect($feed1)->toHaveCount(1);
    expect($feed1[0]['id'])->toBe('event_'.$event1->id);
    expect($feed1[0]['title'])->toBe('Inizio Contrattazioni Mercato Globale');
    expect($feed1[0]['item_type'])->toBe('event');

    // 2. Store second event in game_events table
    $event2 = GameEvent::create([
        'turn_number' => 1,
        'title' => 'Forte Rialzo Titoli Sostenibili',
        'body' => 'Le aziende del settore energetico registrano +8%.',
    ]);

    // Next poll: both events are returned, newest first (LIFO)
    $poll2 = $this->withSession(['player_id' => $player->id])
        ->getJson('/news/feed');
    $poll2->assertStatus(200);
    $feed2 = $poll2->json('feed');
    expect($feed2)->toHaveCount(2);
    expect($feed2[0]['id'])->toBe('event_'.$event2->id);
    expect($feed2[0]['title'])->toBe('Forte Rialzo Titoli Sostenibili');
    expect($feed2[1]['id'])->toBe('event_'.$event1->id);
});

test('when a Notification is stored in notifications table it is immediately returned in real-time feed for authorized receiver', function () {
    $sender = Player::create(['name' => 'LiveSender', 'capital' => 500000]);
    $receiver = Player::create(['name' => 'LiveReceiver', 'capital' => 500000]);
    $bystander = Player::create(['name' => 'LiveBystander', 'capital' => 500000]);

    // Initial check: receiver feed is empty
    $resBefore = $this->withSession(['player_id' => $receiver->id])
        ->getJson('/news/feed');
    expect($resBefore->json('feed'))->toBeEmpty();

    // Store a notification in notifications table
    $notif = Notification::create([
        'turn_number' => 1,
        'type' => Notification::TYPE_BUY_REQUEST,
        'sender_type' => 'PLAYER',
        'sender_id' => $sender->id,
        'receiver_type' => 'PLAYER',
        'receiver_id' => $receiver->id,
        'status' => Notification::STATUS_PENDING,
        'title' => 'Richiesta di acquisto azioni Solaris',
        'details' => [
            'company_id' => 1,
            'quantity' => 100,
            'price' => 50,
            'total_price' => 5000,
        ],
    ]);

    // Receiver immediately sees it on next poll
    $resReceiver = $this->withSession(['player_id' => $receiver->id])
        ->getJson('/news/feed');
    $resReceiver->assertStatus(200);
    $feedReceiver = $resReceiver->json('feed');
    expect($feedReceiver)->toHaveCount(1);
    expect($feedReceiver[0]['id'])->toBe('notif_'.$notif->id);
    expect($feedReceiver[0]['title'])->toBe('Richiesta di acquisto azioni Solaris');
    expect($feedReceiver[0]['item_type'])->toBe('notification');
    expect($feedReceiver[0]['can_respond'])->toBeTrue();

    // Bystander cannot see it (privacy protected)
    $resBystander = $this->withSession(['player_id' => $bystander->id])
        ->getJson('/news/feed');
    $resBystander->assertStatus(200);
    expect($resBystander->json('feed'))->toBeEmpty();
});

test('when a public SELL_PROPOSAL notification is stored it is immediately returned to all players', function () {
    $seller = Player::create(['name' => 'PublicSeller', 'capital' => 500000]);
    $buyer1 = Player::create(['name' => 'PublicBuyer1', 'capital' => 500000]);
    $buyer2 = Player::create(['name' => 'PublicBuyer2', 'capital' => 500000]);

    $notif = Notification::create([
        'turn_number' => 1,
        'type' => Notification::TYPE_SELL_PROPOSAL,
        'sender_type' => 'PLAYER',
        'sender_id' => $seller->id,
        'receiver_type' => null,
        'receiver_id' => null,
        'status' => Notification::STATUS_PENDING,
        'title' => 'Vendita Pubblica Pacchetto Azioni Alpha',
        'details' => [
            'company_id' => 4,
            'quantity' => 200,
            'price' => 30,
        ],
    ]);

    // Buyer 1 sees it immediately
    $resBuyer1 = $this->withSession(['player_id' => $buyer1->id])->getJson('/news/feed');
    expect($resBuyer1->json('feed'))->toHaveCount(1);
    expect($resBuyer1->json('feed')[0]['title'])->toBe('Vendita Pubblica Pacchetto Azioni Alpha');

    // Buyer 2 sees it immediately
    $resBuyer2 = $this->withSession(['player_id' => $buyer2->id])->getJson('/news/feed');
    expect($resBuyer2->json('feed'))->toHaveCount(1);
    expect($resBuyer2->json('feed')[0]['title'])->toBe('Vendita Pubblica Pacchetto Azioni Alpha');
});

test('when a notification status changes from PENDING to ACCEPTED it is immediately removed from the pending real-time feed', function () {
    $sender = Player::create(['name' => 'StatusSender', 'capital' => 500000]);
    $receiver = Player::create(['name' => 'StatusReceiver', 'capital' => 500000]);

    $notif = Notification::create([
        'turn_number' => 1,
        'type' => Notification::TYPE_BUY_REQUEST,
        'sender_type' => 'PLAYER',
        'sender_id' => $sender->id,
        'receiver_type' => 'PLAYER',
        'receiver_id' => $receiver->id,
        'status' => Notification::STATUS_PENDING,
        'title' => 'Offerta da Accettare',
        'details' => ['company_id' => 1, 'quantity' => 10, 'price' => 10],
    ]);

    // First poll: pending notification is present
    $pollBefore = $this->withSession(['player_id' => $receiver->id])->getJson('/news/feed');
    expect($pollBefore->json('feed'))->toHaveCount(1);

    // Status updated to ACCEPTED (e.g. after response)
    $notif->update(['status' => Notification::STATUS_ACCEPTED]);

    // Next poll: notification is immediately excluded from pending feed
    $pollAfter = $this->withSession(['player_id' => $receiver->id])->getJson('/news/feed');
    expect($pollAfter->json('feed'))->toBeEmpty();
});

test('news blade view renders the live-indicator badge and real-time polling code', function () {
    $player = Player::create([
        'name' => 'BladeCheckPlayer',
        'capital' => 1000000,
    ]);

    $response = $this->withSession(['player_id' => $player->id])
        ->get('/news');

    $response->assertStatus(200);
    $response->assertSee('live-indicator');
    $response->assertSee('live-dot');
    $response->assertSee('pollLiveNews');
    $response->assertSee('setInterval(pollLiveNews, 1000)');
    $response->assertSee('/news/feed');
});
