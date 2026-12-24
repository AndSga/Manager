<?php

use App\Models\Company;
use App\Models\CompanyGrowthHistory;
use App\Models\Player;
use Database\Seeders\CompaniSeeder;

test('unregistered or unauthenticated player cannot access GET /CompaniesDashboard and receives 401', function () {
    $response = $this->get('/CompaniesDashboard');
    $response->assertStatus(401);
    $response->assertHeader('Location', '/');
});

test('registered player can access GET /CompaniesDashboard and receives 200 with text/html', function () {
    $this->seed(CompaniSeeder::class);

    $player = Player::create([
        'name' => 'MarioRossi',
        'capital' => 1250000,
    ]);

    $response = $this->withSession(['player_id' => $player->id])->get('/CompaniesDashboard');

    $response->assertOk();
    $response->assertHeader('Content-Type', 'text/html; charset=UTF-8');
});

test('companies dashboard table displays essential information: name, ticker, share price with growth, available shares', function () {
    $this->seed(CompaniSeeder::class);

    $player = Player::create([
        'name' => 'MarioRossi',
        'capital' => 1250000,
    ]);

    $response = $this->withSession(['player_id' => $player->id])->get('/CompaniesDashboard');

    $response->assertOk();

    // Verifiche per Apple (AAPL)
    $response->assertSee('Apple');
    $response->assertSee('AAPL');
    $response->assertSee('€2.490');
    $response->assertSee('+0,0%');
    $response->assertSee('1.000');

    // Verifiche per Microsoft (MSFT)
    $response->assertSee('Microsoft');
    $response->assertSee('MSFT');
    $response->assertSee('€2.250');

    // Verifiche link alla pagina di dettaglio per ogni riga
    $apple = Company::where('ticker', 'AAPL')->first();
    $response->assertSee('/CompaniesDashboard/'.$apple->id);
});

test('clicking row allows user to visit company page and see everything about the company', function () {
    $this->seed(CompaniSeeder::class);

    $player = Player::create([
        'name' => 'MarioRossi',
        'capital' => 1250000,
    ]);

    $apple = Company::where('ticker', 'AAPL')->first();

    $response = $this->withSession(['player_id' => $player->id])->get('/CompaniesDashboard/'.$apple->id);

    $response->assertOk();
    $response->assertSee('Apple');
    $response->assertSee('AAPL');
    $response->assertSee('Colosso tech globale: iPhone, Mac, iPad e servizi digitali.');
    $response->assertSee('€2.490');
    $response->assertSee('€15.000'); // Rent
    $response->assertSee('55 / 100'); // Risk
    $response->assertSee('1,0%'); // Inactivity penalty
    $response->assertSee('1.000'); // Total and available shares
    $response->assertSee('Nessun controllore');
});

test('unauthenticated player cannot view company detail page and receives 401', function () {
    $this->seed(CompaniSeeder::class);
    $apple = Company::where('ticker', 'AAPL')->first();

    $response = $this->get('/CompaniesDashboard/'.$apple->id);
    $response->assertStatus(401);
    $response->assertHeader('Location', '/');
});

test('share price updates dynamically based on growth percentage', function () {
    $company = Company::create([
        'name' => 'Test Tech',
        'ticker' => 'TEST',
        'description' => 'Test tech company',
        'shares_value' => 1100,
        'rent' => 5000,
        'inactive_penalty' => 1.0,
        'risk' => 20,
        'total_shares' => 1000,
        'available_system_shares' => 1000,
    ]);

    $player = Player::create([
        'name' => 'MarioRossi',
        'capital' => 1250000,
    ]);

    $response = $this->withSession(['player_id' => $player->id])->get('/CompaniesDashboard');

    $response->assertOk();
    $response->assertSee('Test Tech');
    $response->assertSee('TEST');
    $response->assertSee('€1.100');
});

test('companies dashboard displays the sum of all recorded growth changes', function () {
    $company = Company::create([
        'name' => 'Growth Corp',
        'ticker' => 'GROW',
        'description' => 'Growth test company',
        'shares_value' => 105,
        'rent' => 5000,
        'risk' => 20,
    ]);

    CompanyGrowthHistory::create([
        'company_id' => $company->id,
        'growth_percentage' => 5.25,
        'price_after_growth' => 105,
        'turn_number' => 1,
    ]);
    CompanyGrowthHistory::create([
        'company_id' => $company->id,
        'growth_percentage' => -2.10,
        'price_after_growth' => 102.80,
        'turn_number' => 2,
    ]);

    $player = Player::create([
        'name' => 'GrowthTester',
        'capital' => 1250000,
    ]);

    $response = $this->withSession(['player_id' => $player->id])
        ->get('/CompaniesDashboard');

    $response->assertOk();
    $response->assertSee('+3,2%');
});

test('companies table displays company name and ticker on only one line with adjusted column dimensions', function () {
    $company = Company::create([
        'name' => 'Very Long Company Name Holdings Corp',
        'ticker' => 'VLCNH',
        'description' => 'Test long name',
        'shares_value' => 2000,
        'rent' => 6000,
        'inactive_penalty' => 1.0,
        'risk' => 20,
        'total_shares' => 1000,
        'available_system_shares' => 800,
    ]);

    $player = Player::create([
        'name' => 'LineTester',
        'capital' => 1000000,
    ]);

    $response = $this->withSession(['player_id' => $player->id])->get('/CompaniesDashboard');

    $response->assertOk();

    // Verify column classes exist in markup
    $response->assertSee('col-company');
    $response->assertSee('col-ticker');

    $html = $response->getContent();

    // Verify company-name and ticker-pill styles enforce single line (white-space: nowrap)
    expect($html)->toContain('.col-company');
    expect($html)->toContain('.col-ticker');
    expect($html)->toContain('white-space: nowrap !important;');

    // Verify app.css enforces single-line and adjusted dimensions
    $css = file_get_contents(resource_path('css/app.css'));
    expect($css)->toContain('.col-company');
    expect($css)->toContain('.col-ticker');
    expect($css)->toMatch('/\.col-company\s*\{[^}]*min-width:\s*250px;/s');
    expect($css)->toMatch('/\.col-ticker\s*\{[^}]*min-width:\s*100px;/s');
    expect($css)->toMatch('/\.company-name\s*\{[^}]*white-space:\s*nowrap\s*!important;/s');
    expect($css)->toMatch('/\.ticker-pill\s*\{[^}]*white-space:\s*nowrap\s*!important;/s');
});
