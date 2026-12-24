<?php

use App\Models\Company;
use App\Models\CompanyGrowthHistory;
use App\Models\CompanyShare;
use App\Models\Game;
use App\Models\GameEvent;
use App\Models\Player;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;

function createMarketPriceTestCompany(float $price): Company
{
    return Company::create([
        'name' => 'Market Test Company',
        'ticker' => 'MTC',
        'description' => 'Company for testing system market price movements.',
        'shares_value' => $price,
        'rent' => 100,
        'risk' => 10,
        'available_system_shares' => 1000,
    ]);
}

test('buying shares from the system applies the geometric price and cost formulas', function () {
    $this->withoutMiddleware(PreventRequestForgery::class);

    $player = Player::create(['name' => 'Buyer', 'capital' => 10000]);
    $company = createMarketPriceTestCompany(200);

    $this->withSession(['player_id' => $player->id])
        ->post('/operations/buying', [
            'company_id' => $company->id,
            'quantity' => 10,
            'target_type' => 'SYSTEM',
        ])
        ->assertSessionHas('success');

    expect((float) $company->fresh()->shares_value)->toBe(204.04)
        ->and((float) CompanyGrowthHistory::where('company_id', $company->id)->first()->growth_percentage)->toBe(2.02)
        ->and((float) CompanyGrowthHistory::where('company_id', $company->id)->first()->price_after_growth)->toBe(204.04)
        ->and((float) $player->fresh()->capital)->toBe(10000.0 - round(200 * (pow(1.002, 10) - 1) / 0.002, 2));
});

test('selling shares to the system applies the geometric price and proceeds formulas', function () {
    $this->withoutMiddleware(PreventRequestForgery::class);

    $player = Player::create(['name' => 'Seller', 'capital' => 10000]);
    $company = createMarketPriceTestCompany(200);

    CompanyShare::create([
        'player_id' => $player->id,
        'company_id' => $company->id,
        'holder_type' => 'PLAYER',
        'quantity' => 10,
    ]);

    $this->withSession(['player_id' => $player->id])
        ->post('/operations/selling', [
            'company_id' => $company->id,
            'quantity' => 10,
            'target_type' => 'SYSTEM',
        ])
        ->assertSessionHas('success');

    expect((float) $company->fresh()->shares_value)->toBe(196.04)
        ->and((float) CompanyGrowthHistory::where('company_id', $company->id)->first()->growth_percentage)->toBe(-1.98)
        ->and((float) CompanyGrowthHistory::where('company_id', $company->id)->first()->price_after_growth)->toBe(196.04)
        ->and((float) $player->fresh()->capital)->toBe(10000.0 + round(200 * (1 - pow(1.002, -10)) / 0.002, 2));
});

test('small system trades still apply the rounded price change and record history', function () {
    $this->withoutMiddleware(PreventRequestForgery::class);

    $player = Player::create(['name' => 'Small Buyer', 'capital' => 10000]);
    $company = createMarketPriceTestCompany(100);

    $this->withSession(['player_id' => $player->id])
        ->post('/operations/buying', [
            'company_id' => $company->id,
            'quantity' => 1,
            'target_type' => 'SYSTEM',
        ])
        ->assertSessionHas('success');

    expect((float) $company->fresh()->shares_value)->toBe(100.20);
    expect(CompanyGrowthHistory::where('company_id', $company->id)->exists())->toBeTrue();
});

test('market event movements below one euro do not change price or create history', function () {
    $game = Game::create([
        'name' => 'Small Market Event Game',
        'status' => 'RUNNING',
        'code' => 135793,
        'current_turn' => 4,
    ]);
    $company = $game->companies()->where('ticker', 'PFE')->firstOrFail();
    $startingPrice = (float) $company->shares_value;

    GameEvent::create([
        'game_id' => $game->id,
        'turn_number' => 4,
        'category' => 'market_event',
        'target_company' => $company->ticker,
        'price_effect_percentage' => 0.1,
        'title' => 'Small market rise',
        'body' => 'The movement is under one euro.',
    ]);

    expect((float) $company->fresh()->shares_value)->toBe($startingPrice)
        ->and(CompanyGrowthHistory::where('company_id', $company->id)->exists())->toBeFalse();
});

test('market game events update company price and record growth history', function () {
    $game = Game::create([
        'name' => 'Market Event Game',
        'status' => 'RUNNING',
        'code' => 135791,
        'current_turn' => 3,
    ]);
    $company = $game->companies()->where('ticker', 'AAPL')->firstOrFail();
    $startingPrice = (float) $company->shares_value;

    GameEvent::create([
        'game_id' => $game->id,
        'turn_number' => 3,
        'category' => 'market_event',
        'target_company' => $company->ticker,
        'price_effect_percentage' => 5,
        'title' => 'Market rise',
        'body' => 'A market event raises the company price.',
    ]);

    $history = CompanyGrowthHistory::where('company_id', $company->id)->firstOrFail();
    expect((float) $company->fresh()->shares_value)->toBe(round($startingPrice * 1.05, 2))
        ->and($history->turn_number)->toBe(3)
        ->and($history->growth_percentage)->toBe(5.0)
        ->and((float) $history->price_after_growth)->toBe(round($startingPrice * 1.05, 2));
});

test('multiple price movements in one turn each get a growth history entry', function () {
    $this->withoutMiddleware(PreventRequestForgery::class);

    $game = Game::create([
        'name' => 'Repeated Market Game',
        'status' => 'RUNNING',
        'code' => 135792,
        'current_turn' => 1,
    ]);
    $player = Player::create([
        'game_id' => $game->id,
        'name' => 'Buyer',
        'capital' => 100000,
    ]);
    $company = $game->companies()->where('ticker', 'AAPL')->firstOrFail();

    foreach ([1, 2] as $quantity) {
        $this->withSession(['player_id' => $player->id])
            ->post('/operations/buying', [
                'company_id' => $company->id,
                'quantity' => $quantity,
                'target_type' => 'SYSTEM',
            ]);
    }

    expect(CompanyGrowthHistory::where('company_id', $company->id)->where('turn_number', 1)->count())->toBe(2);
});
