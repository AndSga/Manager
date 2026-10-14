<?php

use App\Models\Company;
use App\Models\Game;
use App\Models\Holding;
use App\Models\Player;

test('dashboard contains Ricarica button near player name', function () {
    $player = Player::create(['name' => 'DashboardPlayer', 'capital' => 1000000]);

    $response = $this->withSession(['player_id' => $player->id])
        ->get('/dashboard');

    $response->assertStatus(200);
    $response->assertSee('DashboardPlayer');
    $response->assertSee('Ricarica');
    $response->assertSee('btn-reload');
    $response->assertSee('window.location.reload()');
});

test('companies index contains Ricarica button near player name', function () {
    $player = Player::create(['name' => 'CompaniesPlayer', 'capital' => 1000000]);
    Company::create([
        'name' => 'Index Corp',
        'ticker' => 'IXC',
        'description' => 'Index Corp Description',
        'shares_value' => 50,
        'rent' => 5,
        'risk' => 10,
    ]);

    $response = $this->withSession(['player_id' => $player->id])
        ->get('/companies');

    $response->assertStatus(200);
    $response->assertSee('CompaniesPlayer');
    $response->assertSee('Ricarica');
    $response->assertSee('btn-reload');
});

test('company detail page contains Ricarica button near player name', function () {
    $player = Player::create(['name' => 'CompanyDetailPlayer', 'capital' => 1000000]);
    $company = Company::create([
        'name' => 'Test Reload Corp',
        'ticker' => 'TRC',
        'description' => 'Test description',
        'shares_value' => 100,
        'rent' => 10,
        'risk' => 20,
    ]);

    $response = $this->withSession(['player_id' => $player->id])
        ->get('/CompaniesDashboard/'.$company->id);

    $response->assertStatus(200);
    $response->assertSee('CompanyDetailPlayer');
    $response->assertSee('Ricarica');
    $response->assertSee('btn-reload');
});

test('operations page contains Ricarica button near player name', function () {
    $player = Player::create(['name' => 'OperationsPlayer', 'capital' => 1000000]);

    $response = $this->withSession(['player_id' => $player->id])
        ->get('/operations');

    $response->assertStatus(200);
    $response->assertSee('OperationsPlayer');
    $response->assertSee('Ricarica');
    $response->assertSee('btn-reload');
});

test('holdings dashboard and show pages contain Ricarica button near player name', function () {
    $player = Player::create(['name' => 'HoldingPlayer', 'capital' => 1000000]);
    $holding = Holding::create([
        'name' => 'Alpha Holding',
        'creator_id' => $player->id,
        'capital' => 300000,
    ]);
    $holding->members()->attach($player->id, [
        'capital_supplied' => 300000,
        'own_percentage' => 100,
    ]);

    $resDashboard = $this->withSession(['player_id' => $player->id])
        ->get('/players/'.$player->id.'/holdings');
    $resDashboard->assertStatus(200);
    $resDashboard->assertSee('HoldingPlayer');
    $resDashboard->assertSee('Ricarica');

    $resShow = $this->withSession(['player_id' => $player->id])
        ->get('/players/'.$player->id.'/holdings/'.$holding->id);
    $resShow->assertStatus(200);
    $resShow->assertSee('HoldingPlayer');
    $resShow->assertSee('Ricarica');
});

test('new holding page contains Ricarica button near player name', function () {
    $player = Player::create(['name' => 'NewHoldingPlayer', 'capital' => 1000000]);

    $response = $this->withSession(['player_id' => $player->id])
        ->get('/newHoldings');

    $response->assertStatus(200);
    $response->assertSee('NewHoldingPlayer');
    $response->assertSee('Ricarica');
});

test('player portfolio page contains Ricarica button near player name', function () {
    $player = Player::create(['name' => 'PortfolioPlayer', 'capital' => 1000000]);

    $response = $this->withSession(['player_id' => $player->id])
        ->get('/players/'.$player->id);

    $response->assertStatus(200);
    $response->assertSee('PortfolioPlayer');
    $response->assertSee('Ricarica');
});

test('ranking page contains Ricarica button near player name', function () {
    $player = Player::create(['name' => 'RankingPlayer', 'capital' => 1000000]);

    $response = $this->withSession(['player_id' => $player->id])
        ->get('/ranking');

    $response->assertStatus(200);
    $response->assertSee('RankingPlayer');
    $response->assertSee('Ricarica');
});

test('player lobby contains Ricarica button near player name', function () {
    $game = Game::create(['name' => 'LobbyGame', 'status' => 'LOBBY', 'code' => 543219]);
    $player = Player::create(['name' => 'LobbyPlayer', 'capital' => 1250000, 'game_id' => $game->id]);

    $response = $this->withSession(['player_id' => $player->id, 'player_name' => 'LobbyPlayer'])
        ->get('/playerLobby');

    $response->assertStatus(200);
    $response->assertSee('LobbyPlayer');
    $response->assertSee('Ricarica');
});

test('news page explicitly does NOT contain the Ricarica button', function () {
    $player = Player::create(['name' => 'NewsReader', 'capital' => 1000000]);

    $response = $this->withSession(['player_id' => $player->id])
        ->get('/news');

    $response->assertStatus(200);
    $response->assertSee('NewsReader');
    $response->assertDontSee('btn-reload');
    $response->assertDontSee('Ricarica');
});
