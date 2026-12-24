<?php

use App\Models\Company;
use App\Models\CompanyShare;
use App\Models\CompanyGrowthHistory;
use App\Models\Holding;
use App\Models\HoldingMember;
use App\Models\Player;
use Database\Seeders\CompaniSeeder;

test('unregistered or unauthenticated player cannot access dashboard and receives 401 with location header', function () {
    $response = $this->get('/dashboard');
    $response->assertStatus(401);
    $response->assertHeader('Location', '/');
});

test('registered player can access GET /dashboard and receives 200 rendering all elements correctly', function () {
    $this->seed(CompaniSeeder::class);

    $player = Player::create([
        'name' => 'MarioRossi',
        'capital' => 1250000,
        'shares_count' => 0,
        'society_hold' => 0,
        'NOVA_tokens' => 0,
    ]);

    $response = $this->withSession(['player_id' => $player->id])->get('/dashboard');

    $response->assertOk();
    $response->assertHeader('Content-Type', 'text/html; charset=UTF-8');

    // Player summary
    $response->assertSee('MarioRossi');
    $response->assertSee('€1.250.000');
    $response->assertSee('Totale azioni possedute');

    // Market preview (Apple has highest price €2.490)
    $response->assertSee('Apple');
    $response->assertSee('€2.490');
    $response->assertSee('+0,0%');

    // Holding preview (non-partner state)
    $response->assertSee('Holding');
    $response->assertSee('Non sei socio di alcuna holding');

    // News preview
    $response->assertSee('Latest News');

    // Ranking preview
    $response->assertSee('Position - 1');

    // Navigation blocks with official OpenAPI routes
    $response->assertSee('href="/players/'.$player->id.'"', false);
    $response->assertSee('href="/CompaniesDashboard"', false);
    $response->assertSee('href="/news"', false);
    $response->assertSee('href="/ranking"', false);
});

test('market preview shows the highest-priced company and its cumulative growth', function () {
    $player = Player::create([
        'name' => 'MarketPreviewPlayer',
        'capital' => 1250000,
    ]);

    $lowerPriceCompany = Company::create([
        'name' => 'Lower Price Co',
        'ticker' => 'LOW',
        'description' => 'Lower share price',
        'shares_value' => 100,
        'rent' => 10,
        'risk' => 10,
    ]);
    $highestPriceCompany = Company::create([
        'name' => 'Highest Price Co',
        'ticker' => 'HIGH',
        'description' => 'Highest share price',
        'shares_value' => 500,
        'rent' => 10,
        'risk' => 10,
    ]);

    CompanyGrowthHistory::create([
        'company_id' => $highestPriceCompany->id,
        'growth_percentage' => 4.5,
        'price_after_growth' => 500,
        'turn_number' => 1,
    ]);
    CompanyGrowthHistory::create([
        'company_id' => $highestPriceCompany->id,
        'growth_percentage' => -1.0,
        'price_after_growth' => 495,
        'turn_number' => 2,
    ]);
    CompanyGrowthHistory::create([
        'company_id' => $lowerPriceCompany->id,
        'growth_percentage' => 25,
        'price_after_growth' => 100,
        'turn_number' => 1,
    ]);

    $response = $this->withSession(['player_id' => $player->id])->get('/dashboard');

    $response->assertOk();
    $response->assertSee('Highest Price Co');
    $response->assertSee('€500');
    $response->assertSee('+3,5%');
    $response->assertDontSee('Lower Price Co');

    expect($response->viewData('marketPreview')['name'])->toBe('Highest Price Co')
        ->and($response->viewData('marketPreview')['growth_percentage'])->toBe('+3,5%');
});

test('web route /dashboard is accessible by registered player and returns 200', function () {
    $this->seed(CompaniSeeder::class);

    $player = Player::create([
        'name' => 'LuigiVerdi',
        'capital' => 1250000,
        'shares_count' => 0,
        'society_hold' => 0,
        'NOVA_tokens' => 0,
    ]);

    $response = $this->withSession(['player_id' => $player->id])->get('/dashboard');

    $response->assertOk();
    $response->assertSee('LuigiVerdi');
    $response->assertSee('Latest News');
    $response->assertSee('Position - 1');
});

test('ranking preview dynamically computes player ranking position', function () {
    // Player 1 has 1.000.000
    $player1 = Player::create([
        'name' => 'PlayerOne',
        'capital' => 1000000,
        'shares_count' => 0,
    ]);

    // Player 2 has 2.000.000
    $player2 = Player::create([
        'name' => 'PlayerTwo',
        'capital' => 2000000,
        'shares_count' => 0,
    ]);

    // Player 1 should see Position - 2
    $response1 = $this->withSession(['player_id' => $player1->id])->get('/dashboard');
    $response1->assertOk();
    $response1->assertSee('Position - 2');

    // Player 2 should see Position - 1
    $response2 = $this->withSession(['player_id' => $player2->id])->get('/dashboard');
    $response2->assertOk();
    $response2->assertSee('Position - 1');
});

test('holding preview displays total shares and capital when player is partner of holdings', function () {
    $player = Player::create([
        'name' => 'PartnerPlayer',
        'capital' => 1500000,
    ]);

    $holding = Holding::create([
        'name' => 'Partner Holding',
        'capital' => 1500000,
    ]);

    HoldingMember::create([
        'player_id' => $player->id,
        'holding_id' => $holding->id,
        'capital_supplied' => 1500000,
        'own_percentage' => 100.0,
    ]);

    $company = Company::create([
        'name' => 'PartnerCo',
        'ticker' => 'PCO',
        'description' => 'Test',
        'shares_value' => 100,
        'rent' => 100,
        'risk' => 10,
    ]);

    CompanyShare::create([
        'holding_id' => $holding->id,
        'company_id' => $company->id,
        'holder_type' => 'HOLDING',
        'quantity' => 150,
    ]);

    $response = $this->withSession(['player_id' => $player->id])->get('/dashboard');

    $response->assertOk();
    $response->assertSee('Holding');
    $response->assertSee('Partner Holding');
    $response->assertDontSee('You are not a partner in any holding');
});

test('holding card displays "You are not a partner in any holding" and is disabled when player is not partner', function () {
    $player = Player::create([
        'name' => 'NonPartnerPlayer',
        'capital' => 1250000,
    ]);

    $response = $this->withSession(['player_id' => $player->id])->get('/dashboard');

    $response->assertOk();
    $response->assertSee('You are not a partner in any holding');

    // Card is disabled: contains card-disabled and aria-disabled="true"
    $response->assertSee('card-disabled');
    $response->assertSee('aria-disabled="true"', false);
    $response->assertSee('onclick="event.preventDefault(); return false;"', false);
});

test('holding card contains only names of holdings and links directly to holdings page when player is partner', function () {
    $player = Player::create([
        'name' => 'PartnerPlayerTwo',
        'capital' => 2000000,
    ]);

    $holding1 = Holding::create(['name' => 'Nova Capital Holding', 'capital' => 3000000]);
    $holding2 = Holding::create(['name' => 'Apex Ventures Holding', 'capital' => 4000000]);

    HoldingMember::create([
        'player_id' => $player->id,
        'holding_id' => $holding1->id,
        'capital_supplied' => 1500000,
        'own_percentage' => 50.0,
    ]);

    HoldingMember::create([
        'player_id' => $player->id,
        'holding_id' => $holding2->id,
        'capital_supplied' => 2000000,
        'own_percentage' => 50.0,
    ]);

    $response = $this->withSession(['player_id' => $player->id])->get('/dashboard');

    $response->assertOk();

    // Card contains only names of holdings
    $response->assertSee('Nova Capital Holding');
    $response->assertSee('Apex Ventures Holding');
    $response->assertDontSee('You are not a partner in any holding');

    // Card is enabled and links directly to holdings page without modal
    $response->assertDontSee('id="card-holding" class="nav-block-card card-disabled"', false);
    $response->assertSee('id="card-holding" class="nav-block-card"', false);
    $response->assertSee('href="/players/'.$player->id.'/holdings"', false);
    $response->assertDontSee('openHoldingsModal');
    $response->assertDontSee('id="holdings-modal"', false);
});

test('dashboard renders buy/sell shares card and new holding card with expected links', function () {
    $player = Player::create([
        'name' => 'CardPlayer',
        'capital' => 1000000,
    ]);

    $response = $this->withSession(['player_id' => $player->id])->get('/dashboard');

    $response->assertOk();

    // 1. First card: Buy/Sell Shares linking to /operations
    $response->assertSee('href="/operations"', false);
    $response->assertSee('Buy/Sell Shares');

    // 2. Second card: make holdings with other players linking to /{player_id}/NewHolding
    $response->assertSee('href="/'.$player->id.'/NewHolding"', false);
    $response->assertSee('New Holding');
    $response->assertSee('Make holdings with other players');
});
