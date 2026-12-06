<?php

use App\Models\Company;
use App\Models\Game;
use App\Models\GameEvent;
use App\Models\Notification;
use App\Models\Player;
use Database\Seeders\CompanySeeder;

function makeGame(string $name, int $code): Game
{
    return Game::create([
        'name' => $name,
        'status' => 'RUNNING',
        'code' => $code,
    ]);
}

test('starting a game seeds the 30 companies bound to that game', function () {
    $game = makeGame('Seed Game', 700001);

    $this->post('/lobby/start', ['game_id' => $game->id])
        ->assertStatus(303);

    expect(Company::where('game_id', $game->id)->count())->toBe(30);
});

test('every game owns independent companies and deleting a game cascades its companies', function () {
    $gameA = makeGame('Game A', 700002);
    $gameB = makeGame('Game B', 700003);

    CompanySeeder::seedForGame($gameA);
    CompanySeeder::seedForGame($gameB);

    expect(Company::where('game_id', $gameA->id)->count())->toBe(30)
        ->and(Company::where('game_id', $gameB->id)->count())->toBe(30);

    $gameA->delete();

    expect(Company::where('game_id', $gameA->id)->count())->toBe(0)
        ->and(Company::where('game_id', $gameB->id)->count())->toBe(30);
});

test('news only shows game events of the current game', function () {
    $gameA = makeGame('News Game A', 700004);
    $gameB = makeGame('News Game B', 700005);

    $player = Player::create([
        'game_id' => $gameA->id,
        'name' => 'NewsGamePlayer',
        'capital' => 1000000,
    ]);

    GameEvent::create([
        'game_id' => $gameA->id,
        'turn_number' => 1,
        'title' => 'Evento della partita corrente',
        'body' => 'Visibile solo ai giocatori della partita A.',
    ]);

    GameEvent::create([
        'game_id' => $gameB->id,
        'turn_number' => 1,
        'title' => 'Evento di un altra partita',
        'body' => 'Non deve essere mostrato nella partita A.',
    ]);

    $response = $this->withSession(['player_id' => $player->id])->get('/news');

    $response->assertOk();
    $response->assertSee('Evento della partita corrente');
    $response->assertDontSee('Evento di un altra partita');
});

test('news only shows notifications of the current game', function () {
    $gameA = makeGame('Notification Game A', 700006);
    $gameB = makeGame('Notification Game B', 700007);

    $receiver = Player::create([
        'game_id' => $gameA->id,
        'name' => 'NotificationReceiverA',
        'capital' => 1000000,
    ]);

    $sender = Player::create([
        'game_id' => $gameA->id,
        'name' => 'NotificationSenderA',
        'capital' => 1000000,
    ]);

    Notification::create([
        'game_id' => $gameA->id,
        'turn_number' => 1,
        'type' => Notification::TYPE_BUY_REQUEST,
        'sender_type' => 'PLAYER',
        'sender_id' => $sender->id,
        'receiver_type' => 'PLAYER',
        'receiver_id' => $receiver->id,
        'status' => Notification::STATUS_PENDING,
        'title' => 'Notifica partita corrente',
        'details' => ['company_id' => 1, 'quantity' => 5, 'price' => 10],
    ]);

    Notification::create([
        'game_id' => $gameB->id,
        'turn_number' => 1,
        'type' => Notification::TYPE_BUY_REQUEST,
        'sender_type' => 'PLAYER',
        'sender_id' => $sender->id,
        'receiver_type' => 'PLAYER',
        'receiver_id' => $receiver->id,
        'status' => Notification::STATUS_PENDING,
        'title' => 'Notifica di un altra partita',
        'details' => ['company_id' => 1, 'quantity' => 5, 'price' => 10],
    ]);

    $response = $this->withSession(['player_id' => $receiver->id])->get('/news');

    $response->assertOk();
    $response->assertSee('Notifica partita corrente');
    $response->assertDontSee('Notifica di un altra partita');
});

test('a company belonging to another game cannot be opened', function () {
    $gameA = makeGame('Company Game A', 700008);
    $gameB = makeGame('Company Game B', 700009);

    $playerA = Player::create([
        'game_id' => $gameA->id,
        'name' => 'CompanyPlayerA',
        'capital' => 1000000,
    ]);

    $companyB = Company::create([
        'game_id' => $gameB->id,
        'name' => 'Foreign Company',
        'ticker' => 'FRGN',
        'description' => 'Company belonging to another game',
        'shares_value' => 100,
        'rent' => 10,
        'risk' => 10,
    ]);

    $this->withSession(['player_id' => $playerA->id])
        ->get('/CompaniesDashboard/'.$companyB->id)
        ->assertStatus(404);
});
