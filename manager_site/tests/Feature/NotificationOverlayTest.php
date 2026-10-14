<?php

use App\Models\GameEvent;
use App\Models\Notification;
use App\Models\Player;

test('GET /notifications/check-overlay returns 401 when player is not authenticated', function () {
    $response = $this->getJson('/notifications/check-overlay');

    $response->assertStatus(401);
});

test('GET /notifications/check-overlay returns has_new_notification false when no pending notifications exist', function () {
    $player = Player::create([
        'name' => 'OverlayUser1',
        'capital' => 1000000,
    ]);

    $response = $this->withSession(['player_id' => $player->id])
        ->getJson('/notifications/check-overlay');

    $response->assertStatus(200);
    $response->assertJson([
        'success' => true,
        'has_new_notification' => false,
        'message' => null,
        'count' => 0,
    ]);
});

test('when a notification is sent the player indicated as receiver gets overlay data with Hai una nuova notifica', function () {
    $sender = Player::create(['name' => 'SenderOverlay', 'capital' => 500000]);
    $receiver = Player::create(['name' => 'ReceiverOverlay', 'capital' => 500000]);

    // Create notification targeting $receiver
    $notif = Notification::create([
        'turn_number' => 1,
        'type' => Notification::TYPE_BUY_REQUEST,
        'sender_type' => 'PLAYER',
        'sender_id' => $sender->id,
        'receiver_type' => 'PLAYER',
        'receiver_id' => $receiver->id,
        'status' => Notification::STATUS_PENDING,
        'title' => 'Richiesta di acquisto azioni da Sender',
        'details' => ['company_id' => 1, 'quantity' => 10, 'price' => 100],
    ]);

    // Receiver gets has_new_notification = true and text "Hai una nuova notifica"
    $resReceiver = $this->withSession(['player_id' => $receiver->id])
        ->getJson('/notifications/check-overlay');

    $resReceiver->assertStatus(200);
    $resReceiver->assertJson([
        'success' => true,
        'has_new_notification' => true,
        'message' => 'Hai una nuova notifica',
        'count' => 1,
        'latest_notification_id' => $notif->id,
    ]);
});

test('only receiver receives notification overlay while other players do not', function () {
    $sender = Player::create(['name' => 'SenderP', 'capital' => 500000]);
    $receiver = Player::create(['name' => 'ReceiverP', 'capital' => 500000]);
    $thirdParty = Player::create(['name' => 'ThirdPartyP', 'capital' => 500000]);

    Notification::create([
        'turn_number' => 1,
        'type' => Notification::TYPE_BUY_REQUEST,
        'sender_type' => 'PLAYER',
        'sender_id' => $sender->id,
        'receiver_type' => 'PLAYER',
        'receiver_id' => $receiver->id,
        'status' => Notification::STATUS_PENDING,
        'title' => 'Offerta esclusiva per Receiver',
        'details' => ['company_id' => 2, 'quantity' => 20, 'price' => 50],
    ]);

    // Third-party player does NOT receive the notification
    $resThird = $this->withSession(['player_id' => $thirdParty->id])
        ->getJson('/notifications/check-overlay');

    $resThird->assertStatus(200);
    expect($resThird->json('has_new_notification'))->toBeFalse();
    expect($resThird->json('count'))->toBe(0);
});

test('game_events do NOT trigger the notification overlay', function () {
    $player = Player::create(['name' => 'GameEventWatcher', 'capital' => 1000000]);

    // Store a game event in the database
    GameEvent::create([
        'turn_number' => 1,
        'title' => 'Crisi Energetica Globale',
        'body' => 'I prezzi del greggio aumentano vistosamente.',
    ]);

    // Overlay check must strictly ignore game_events
    $response = $this->withSession(['player_id' => $player->id])
        ->getJson('/notifications/check-overlay');

    $response->assertStatus(200);
    expect($response->json('has_new_notification'))->toBeFalse();
    expect($response->json('count'))->toBe(0);
});

test('when public SELL_PROPOSAL is sent potential buyers receive the notification overlay', function () {
    $seller = Player::create(['name' => 'SellerUser', 'capital' => 500000]);
    $buyer = Player::create(['name' => 'BuyerUser', 'capital' => 500000]);

    $notif = Notification::create([
        'turn_number' => 1,
        'type' => Notification::TYPE_SELL_PROPOSAL,
        'sender_type' => 'PLAYER',
        'sender_id' => $seller->id,
        'receiver_type' => null,
        'receiver_id' => null,
        'status' => Notification::STATUS_PENDING,
        'title' => 'Vendita Azioni Pubblica Alpha',
        'details' => ['company_id' => 3, 'quantity' => 50, 'price' => 40],
    ]);

    // Buyer receives notification overlay
    $resBuyer = $this->withSession(['player_id' => $buyer->id])
        ->getJson('/notifications/check-overlay');

    $resBuyer->assertStatus(200);
    expect($resBuyer->json('has_new_notification'))->toBeTrue();
    expect($resBuyer->json('message'))->toBe('Hai una nuova notifica');

    // Seller (sender) does not receive an alert about their own offer
    $resSeller = $this->withSession(['player_id' => $seller->id])
        ->getJson('/notifications/check-overlay');
    expect($resSeller->json('has_new_notification'))->toBeFalse();
});

test('blade views render the notification overlay with Hai una nuova notifica and 3-second auto-disappearance logic', function () {
    $player = Player::create(['name' => 'ViewCheckUser', 'capital' => 1000000]);

    $response = $this->withSession(['player_id' => $player->id])
        ->get('/dashboard');

    $response->assertStatus(200);
    $response->assertSee('globalNotificationOverlay');
    $response->assertSee('Hai una nuova notifica');
    $response->assertSee('dismissNotificationOverlay');
    $response->assertSee('3000'); // 3 seconds timeout
});
