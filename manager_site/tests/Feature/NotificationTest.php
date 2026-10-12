<?php

use App\Models\Game;
use App\Models\Holding;
use App\Models\Notification;
use App\Models\Player;

test('notifications record can be created and persisted based on Table 9 in database.md', function () {
    $game = Game::create([
        'name' => 'Notification Game',
        'status' => 'RUNNING',
        'code' => 333444,
    ]);

    $sender = Player::create([
        'name' => 'SenderPlayer',
        'capital' => 1250000,
    ]);

    $receiver = Player::create([
        'name' => 'ReceiverPlayer',
        'capital' => 1250000,
    ]);

    $notification = Notification::create([
        'game_id' => $game->id,
        'turn_number' => 1,
        'type' => Notification::TYPE_BUY_REQUEST,
        'sender_type' => Player::class,
        'sender_id' => $sender->id,
        'receiver_type' => Player::class,
        'receiver_id' => $receiver->id,
        'status' => Notification::STATUS_PENDING,
        'title' => 'Richiesta di acquisto azioni',
        'details' => [
            'company_id' => 1,
            'company_name' => 'Apple',
            'shares' => 50,
            'price_per_share' => 2490.0,
            'total_price' => 124500.0,
        ],
    ]);

    $this->assertDatabaseHas('notifications', [
        'id' => $notification->id,
        'game_id' => $game->id,
        'type' => 'BUY_REQUEST',
        'status' => 'PENDING',
        'title' => 'Richiesta di acquisto azioni',
        'sender_id' => $sender->id,
        'receiver_id' => $receiver->id,
    ]);

    expect($notification->sender)->toBeInstanceOf(Player::class);
    expect($notification->sender->name)->toBe('SenderPlayer');
    expect($notification->receiver)->toBeInstanceOf(Player::class);
    expect($notification->receiver->name)->toBe('ReceiverPlayer');
    expect($notification->details['company_name'])->toBe('Apple');
    expect($notification->details['shares'])->toBe(50);
});

test('notifications support polymorphic holding sender and nullable receiver for broadcast proposals', function () {
    $game = Game::create([
        'name' => 'Holding Game',
        'status' => 'RUNNING',
        'code' => 555666,
    ]);

    $holding = Holding::create([
        'name' => 'Alpha Holding',
        'capital' => 2000000,
    ]);

    $broadcastNotification = Notification::create([
        'game_id' => $game->id,
        'turn_number' => 1,
        'type' => Notification::TYPE_SELL_PROPOSAL,
        'sender_type' => Holding::class,
        'sender_id' => $holding->id,
        'receiver_type' => null,
        'receiver_id' => null,
        'status' => Notification::STATUS_PENDING,
        'title' => 'Proposta vendita azioni sul mercato',
        'details' => [
            'shares' => 100,
            'company' => 'Microsoft',
        ],
    ]);

    expect($broadcastNotification->sender)->toBeInstanceOf(Holding::class);
    expect($broadcastNotification->sender->name)->toBe('Alpha Holding');
    expect($broadcastNotification->receiver)->toBeNull();

    // Check relationship on Holding model
    expect($holding->sentNotifications)->toHaveCount(1);
    expect($holding->sentNotifications->first()->id)->toBe($broadcastNotification->id);
});

test('player relationships sentNotifications and receivedNotifications work as expected', function () {
    $playerA = Player::create(['name' => 'PlayerA']);
    $playerB = Player::create(['name' => 'PlayerB']);

    $notif = Notification::create([
        'type' => Notification::TYPE_BUY_REQUEST,
        'sender_type' => Player::class,
        'sender_id' => $playerA->id,
        'receiver_type' => Player::class,
        'receiver_id' => $playerB->id,
        'title' => 'Notifica A verso B',
        'details' => ['test' => true],
    ]);

    expect($playerA->sentNotifications)->toHaveCount(1);
    expect($playerA->sentNotifications->first()->id)->toBe($notif->id);

    expect($playerB->receivedNotifications)->toHaveCount(1);
    expect($playerB->receivedNotifications->first()->id)->toBe($notif->id);
});

test('notification status lifecycle can transition between valid enum states', function () {
    $player = Player::create(['name' => 'StatusPlayer']);

    $notif = Notification::create([
        'type' => Notification::TYPE_BUY_REQUEST,
        'sender_type' => Player::class,
        'sender_id' => $player->id,
        'title' => 'Test Lifecycle',
        'details' => [],
    ]);

    expect($notif->status)->toBe(Notification::STATUS_PENDING);

    $notif->update(['status' => Notification::STATUS_ACCEPTED]);
    expect($notif->fresh()->status)->toBe(Notification::STATUS_ACCEPTED);

    $notif->update(['status' => Notification::STATUS_REJECTED]);
    expect($notif->fresh()->status)->toBe(Notification::STATUS_REJECTED);

    $notif->update(['status' => Notification::STATUS_CANCELLED]);
    expect($notif->fresh()->status)->toBe(Notification::STATUS_CANCELLED);
});

test('notification factory creates valid instances', function () {
    $notification = Notification::factory()->create();

    expect($notification)->toBeInstanceOf(Notification::class);
    expect($notification->game)->toBeInstanceOf(Game::class);
    expect($notification->sender)->toBeInstanceOf(Player::class);
    expect($notification->receiver)->toBeInstanceOf(Player::class);
    expect($notification->details)->toBeArray();
});

