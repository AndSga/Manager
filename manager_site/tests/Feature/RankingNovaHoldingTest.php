<?php

use App\Models\Company;
use App\Models\CompanyShare;
use App\Models\Game;
use App\Models\Holding;
use App\Models\HoldingMember;
use App\Models\NovaToken;
use App\Models\Player;

test('ranking includes player nova and proportional holding assets', function () {
    $game = Game::create([
        'name' => 'Ranking Nova Game',
        'status' => 'RUNNING',
        'code' => 812349,
        'current_turn' => 4,
        'current_phase' => 'RANKING',
    ]);

    $nova = NovaToken::where('game_id', $game->id)->firstOrFail();
    $nova->update(['price' => 20000]);

    $company = Company::create([
        'game_id' => $game->id,
        'name' => 'Test Corp',
        'ticker' => 'TEST-NOVA',
        'description' => 'Test company',
        'shares_value' => 100,
        'rent' => 10,
        'risk' => 10,
        'available_system_shares' => 1000,
    ]);

    $player = Player::create([
        'game_id' => $game->id,
        'name' => 'Nova Ranking Player',
        'capital' => 1000000,
        'nova_tokens' => 10,
    ]);
    $holding = Holding::create([
        'game_id' => $game->id,
        'name' => 'Nova Holding',
        'capital' => 500000,
        'nova_tokens' => 20,
    ]);
    HoldingMember::create([
        'player_id' => $player->id,
        'holding_id' => $holding->id,
        'capital_supplied' => 500000,
        'own_percentage' => 50,
    ]);
    CompanyShare::create([
        'player_id' => $player->id,
        'holding_id' => null,
        'company_id' => $company->id,
        'holder_type' => 'PLAYER',
        'quantity' => 10,
    ]);
    CompanyShare::create([
        'player_id' => null,
        'holding_id' => $holding->id,
        'company_id' => $company->id,
        'holder_type' => 'HOLDING',
        'quantity' => 10,
    ]);

    $response = $this->withSession(['player_id' => $player->id])
        ->get('/ranking');
    $response->assertStatus(200);
    $response->assertSee('Capitale totale');
    $response->assertDontSee('Valore azioni');
    $response->assertDontSee('Valore NOVA');

    $ranking = $response->viewData('ranking');
    expect($ranking[0]['name'])->toBe('Nova Ranking Player');
    expect(array_key_exists('total_assets', $ranking[0]))->toBeFalse();

    $finalResponse = $this->withSession(['player_id' => $player->id])
        ->get('/finalRank');
    $finalResponse->assertStatus(200);
    $finalResponse->assertSee('Capitale liquido');
    $finalResponse->assertSee('Valore azioni');
    $finalResponse->assertSee('Valore NOVA');
    $finalResponse->assertSee('Capitale holding proporzionale');
    $finalResponse->assertSee('Azioni holding proporzionali');
    $finalResponse->assertSee('NOVA holding proporzionali');

    $finalRanking = $finalResponse->viewData('ranking');
    expect($finalRanking[0]['breakdown']['liquid_capital'])->toBe(1000000.0)
        ->and($finalRanking[0]['breakdown']['shares_value'])->toBe(1000.0)
        ->and($finalRanking[0]['breakdown']['nova_value'])->toBe(200000.0)
        ->and($finalRanking[0]['breakdown']['holding_capital'])->toBe(250000.0)
        ->and($finalRanking[0]['breakdown']['holding_shares_value'])->toBe(500.0)
        ->and($finalRanking[0]['breakdown']['holding_nova_value'])->toBe(200000.0);
});
