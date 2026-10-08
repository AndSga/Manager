<?php

use App\Models\Company;
use App\Models\Player;
use Database\Seeders\CompaniSeeder;

test('unregistered or unauthenticated player cannot access GET /api/v1/CompaniesDashboard and receives 401', function () {
    $response = $this->get('/api/v1/CompaniesDashboard');
    $response->assertStatus(401);
    $response->assertHeader('Location', '/');
});

test('registered player can access GET /api/v1/CompaniesDashboard and receives 200 with text/html', function () {
    $this->seed(CompaniSeeder::class);

    $player = Player::create([
        'name' => 'MarioRossi',
        'capital' => 1250000,
    ]);

    $response = $this->withSession(['player_id' => $player->id])->get('/api/v1/CompaniesDashboard');

    $response->assertOk();
    $response->assertHeader('Content-Type', 'text/html; charset=UTF-8');
});

test('companies dashboard table displays essential information: name, ticker, share price with growth, available shares', function () {
    $this->seed(CompaniSeeder::class);

    $player = Player::create([
        'name' => 'MarioRossi',
        'capital' => 1250000,
    ]);

    $response = $this->withSession(['player_id' => $player->id])->get('/api/v1/CompaniesDashboard');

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
    $response->assertSee('/companies/'.$apple->id);
});

test('clicking row allows user to visit company page and see everything about the company', function () {
    $this->seed(CompaniSeeder::class);

    $player = Player::create([
        'name' => 'MarioRossi',
        'capital' => 1250000,
    ]);

    $apple = Company::where('ticker', 'AAPL')->first();

    $response = $this->withSession(['player_id' => $player->id])->get('/companies/'.$apple->id);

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

    $response = $this->get('/companies/'.$apple->id);
    $response->assertStatus(401);
    $response->assertHeader('Location', '/');
});

test('share price updates dynamically based on growth percentage', function () {
    $company = Company::create([
        'name' => 'Test Tech',
        'ticker' => 'TEST',
        'description' => 'Test tech company',
        'share_price' => 1000,
        'growth_percentage' => 10.0, // +10%
        'total_shares' => 1000,
        'shares_available' => 1000,
    ]);

    $player = Player::create([
        'name' => 'MarioRossi',
        'capital' => 1250000,
    ]);

    $response = $this->withSession(['player_id' => $player->id])->get('/api/v1/CompaniesDashboard');

    $response->assertOk();
    $response->assertSee('Test Tech');
    $response->assertSee('TEST');
    $response->assertSee('€1.100'); // 1000 * 1.10 = 1100
    $response->assertSee('+10,0%');
});
