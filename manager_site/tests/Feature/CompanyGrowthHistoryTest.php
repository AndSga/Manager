<?php

use App\Models\Company;
use App\Models\CompanyGrowthHistory;
use App\Models\Player;

test('company growth history model can be created with valid attributes', function () {
    $company = Company::create([
        'name' => 'Growth Corp',
        'ticker' => 'GRW',
        'description' => 'Azienda in forte crescita',
        'shares_value' => 150.00,
        'rent' => 200.00,
        'risk' => 25,
    ]);

    $history = CompanyGrowthHistory::create([
        'company_id' => $company->id,
        'growth_percentage' => 4.50,
        'price_after_growth' => 156.75,
        'turn_number' => 1,
    ]);

    expect($history->id)->not->toBeNull()
        ->and($history->company_id)->toBe($company->id)
        ->and($history->growth_percentage)->toBe(4.5)
        ->and($history->price_after_growth)->toBe('156.75')
        ->and($history->turn_number)->toBe(1)
        ->and($history->company->id)->toBe($company->id)
        ->and($history->formatted_growth_percentage)->toBe('+4,5%')
        ->and($history->formatted_price_after_growth)->toBe('€157');
});

test('company has many growth histories relation', function () {
    $company = Company::create([
        'name' => 'Tech Ventures',
        'ticker' => 'TVEN',
        'description' => 'Venture capitalist',
        'shares_value' => 300.00,
        'rent' => 500.00,
        'risk' => 40,
    ]);

    CompanyGrowthHistory::create([
        'company_id' => $company->id,
        'growth_percentage' => 2.0,
        'price_after_growth' => 306.0,
        'turn_number' => 1,
    ]);

    CompanyGrowthHistory::create([
        'company_id' => $company->id,
        'growth_percentage' => -1.5,
        'price_after_growth' => 301.41,
        'turn_number' => 2,
    ]);

    expect($company->growthHistories)->toHaveCount(2)
        ->and($company->growthHistories->pluck('turn_number')->all())->toBe([1, 2]);
});

test('company page renders growth history card with records from company_growth_history table', function () {
    $player = Player::create([
        'name' => 'InvestorPlayer',
        'capital' => 2000000,
    ]);

    $company = Company::create([
        'name' => 'Alpha Dynamics',
        'ticker' => 'ADYN',
        'description' => 'Alpha dynamics leader di mercato',
        'shares_value' => 1000.00,
        'rent' => 1500.00,
        'risk' => 30,
        'owner_type' => 'PLAYER',
        'owner_id' => $player->id,
    ]);

    CompanyGrowthHistory::create([
        'company_id' => $company->id,
        'growth_percentage' => 3.2,
        'price_after_growth' => 1032.00,
        'turn_number' => 1,
    ]);

    CompanyGrowthHistory::create([
        'company_id' => $company->id,
        'growth_percentage' => -2.1,
        'price_after_growth' => 1010.33,
        'turn_number' => 2,
    ]);

    $response = $this->withSession(['player_id' => $player->id])
        ->get('/api/v1/CompaniesDashboard/'.$company->id);

    $response->assertOk();
    $response->assertSee('Ultime 5 Percentuali di Crescita');
    $response->assertSee('Turno 1');
    $response->assertSee('+3,2%');
    $response->assertSee('Turno 2');
    $response->assertSee('-2,1%');
});
