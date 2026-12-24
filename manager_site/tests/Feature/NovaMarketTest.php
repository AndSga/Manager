<?php

use App\Models\Game;
use App\Models\NovaToken;
use App\Models\Player;
use App\Models\Transaction;

test('each game receives one seeded nova token market', function () {
    $game = Game::create([
        'name' => 'Nova Game',
        'status' => 'LOBBY',
        'code' => 812345,
        'current_turn' => 1,
        'current_phase' => 'TURN_OPEN',
    ]);

    $nova = NovaToken::where('game_id', $game->id)->first();

    expect($nova)->not->toBeNull()
        ->and((float) $nova->price)->toBe(20000.0)
        ->and($nova->quantity)->toBe(500)
        ->and($nova->available_quantity)->toBe(500)
        ->and($nova->risk)->toBe(90)
        ->and((float) $nova->growth_percentage)->toBe(0.0);
});

test('buying nova from the system updates capital supply price and transaction', function () {
    $game = Game::create([
        'name' => 'Nova Buy',
        'status' => 'RUNNING',
        'code' => 812346,
        'current_turn' => 2,
        'current_phase' => 'MARKET',
    ]);
    $player = Player::create([
        'game_id' => $game->id,
        'name' => 'Nova Buyer',
        'capital' => 500000,
        'nova_tokens' => 0,
    ]);

    $response = $this->withSession(['player_id' => $player->id])
        ->post('/nova/buy', [
            'quantity' => 10,
            'seller_type' => 'SYSTEM',
        ]);

    $response->assertSessionHas('success');

    $nova = NovaToken::where('game_id', $game->id)->firstOrFail();
    $totalCost = round(20000 * (pow(1.01, 10) - 1) / 0.01, 2);
    expect($player->fresh()->nova_tokens)->toBe(10)
        ->and((float) $player->fresh()->capital)->toBe(500000.0 - $totalCost)
        ->and($nova->quantity)->toBe(490)
        ->and($nova->available_quantity)->toBe(490)
        ->and((float) $nova->price)->toBe(round(20000 * pow(1.01, 10), 2))
        ->and((float) $nova->growth_percentage)->toBe(round(((float) $nova->price - 20000) / 20000 * 100, 4));

    expect(Transaction::where('is_nova', true)->where('asset_id', $nova->id)->count())->toBe(1);
    $transaction = Transaction::where('is_nova', true)->where('asset_id', $nova->id)->firstOrFail();
    expect($transaction->quantity)->toBe(10)
        ->and($transaction->is_nova)->toBeTrue();
});

test('selling nova to the system decreases nova and records a transaction', function () {
    $game = Game::create([
        'name' => 'Nova Sell',
        'status' => 'RUNNING',
        'code' => 812347,
        'current_turn' => 1,
        'current_phase' => 'MARKET',
    ]);
    $player = Player::create([
        'game_id' => $game->id,
        'name' => 'Nova Seller',
        'capital' => 100000,
        'nova_tokens' => 20,
    ]);

    $this->withSession(['player_id' => $player->id])
        ->post('/nova/sell', [
            'quantity' => 5,
            'buyer_type' => 'SYSTEM',
        ])
        ->assertSessionHas('success');

    $nova = NovaToken::where('game_id', $game->id)->firstOrFail();
    $saleProceeds = round(20000 * (1 - pow(1.01, -5)) / 0.01, 2);
    expect($player->fresh()->nova_tokens)->toBe(15)
        ->and((float) $player->fresh()->capital)->toBe(100000.0 + $saleProceeds)
        ->and($nova->quantity)->toBe(505)
        ->and($nova->available_quantity)->toBe(505)
        ->and((float) $nova->price)->toBe(round(20000 * pow(1.01, -5), 2))
        ->and((float) $nova->growth_percentage)->toBe(round(((float) $nova->price - 20000) / 20000 * 100, 4));

    expect(Transaction::where('is_nova', true)->where('asset_id', $nova->id)->count())->toBe(1);
});

test('nova trade between players does not change market price or supply', function () {
    $game = Game::create([
        'name' => 'Nova P2P',
        'status' => 'RUNNING',
        'code' => 812348,
        'current_turn' => 3,
        'current_phase' => 'MARKET',
    ]);
    $buyer = Player::create([
        'game_id' => $game->id,
        'name' => 'Buyer',
        'capital' => 100000,
        'nova_tokens' => 0,
    ]);
    $seller = Player::create([
        'game_id' => $game->id,
        'name' => 'Seller',
        'capital' => 100000,
        'nova_tokens' => 10,
    ]);

    $nova = NovaToken::where('game_id', $game->id)->firstOrFail();
    $oldPrice = (float) $nova->price;
    $oldSupply = $nova->available_quantity;

    $this->withSession(['player_id' => $buyer->id])
        ->post('/nova/buy', [
            'quantity' => 3,
            'seller_type' => 'PLAYER',
            'seller_id' => $seller->id,
            'price' => 15000,
        ])
        ->assertSessionHas('success');

    $nova->refresh();
    expect($buyer->fresh()->nova_tokens)->toBe(3)
        ->and($seller->fresh()->nova_tokens)->toBe(7)
        ->and((float) $buyer->fresh()->capital)->toBe(55000.0)
        ->and((float) $seller->fresh()->capital)->toBe(145000.0)
        ->and((float) $nova->price)->toBe($oldPrice)
        ->and($nova->available_quantity)->toBe($oldSupply);

    $transaction = Transaction::where('is_nova', true)->where('asset_id', $nova->id)->firstOrFail();
    expect($transaction->quantity)->toBe(3)
        ->and((float) $transaction->price)->toBe(15000.0);
});
