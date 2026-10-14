<?php

use App\Models\Company;
use App\Models\Player;

test('companies table contains Acquista button for each company redirecting to operations with company_id', function () {
    $player = Player::create(['name' => 'MarketInvestor', 'capital' => 1000000]);

    $company1 = Company::create([
        'name' => 'Solaris Green Tech',
        'ticker' => 'SGT',
        'description' => 'Azienda leader nelle tecnologie solari',
        'shares_value' => 120,
        'rent' => 15,
        'risk' => 25,
        'total_shares' => 1000,
        'available_system_shares' => 800,
    ]);

    $company2 = Company::create([
        'name' => 'Quantum Computing Labs',
        'ticker' => 'QCL',
        'description' => 'Soluzioni di calcolo quantistico',
        'shares_value' => 350,
        'rent' => 40,
        'risk' => 60,
        'total_shares' => 500,
        'available_system_shares' => 450,
    ]);

    $response = $this->withSession(['player_id' => $player->id])
        ->get('/companies');

    $response->assertStatus(200);

    // Assert "Acquista" buttons exist
    $response->assertSee('Acquista');
    $response->assertSee('btn-company-buy');

    // Assert exact href links redirecting to /operations?company_id={id}
    $response->assertSee('/operations?company_id='.$company1->id);
    $response->assertSee('/operations?company_id='.$company2->id);
});

test('navigating to operations with company_id preselects that company in select field and sets company info', function () {
    $player = Player::create(['name' => 'MarketBuyer', 'capital' => 1000000]);

    $companyA = Company::create([
        'name' => 'Alpha Aerospazio',
        'ticker' => 'AERO',
        'description' => 'Sviluppo satelliti orbitali',
        'shares_value' => 500,
        'rent' => 50,
        'risk' => 30,
        'total_shares' => 1000,
        'available_system_shares' => 900,
    ]);

    $companyB = Company::create([
        'name' => 'Beta BioPharm',
        'ticker' => 'BIOP',
        'description' => 'Biotecnologie mediche avanzate',
        'shares_value' => 750,
        'rent' => 80,
        'risk' => 45,
        'total_shares' => 1000,
        'available_system_shares' => 850,
    ]);

    // Request operations passing company_id for companyB
    $response = $this->withSession(['player_id' => $player->id])
        ->get('/operations?company_id='.$companyB->id);

    $response->assertStatus(200);

    // Verify option for companyB is marked selected
    $content = $response->getContent();
    expect($content)->toContain('value="'.$companyB->id.'"');
    expect($content)->toContain('selected');

    // Verify displayed company info reflects companyB
    $response->assertSee('Beta BioPharm');
    $response->assertSee('BIOP');
    $response->assertSee('Biotecnologie mediche avanzate');
    $response->assertSee('750');
});

test('navigating to operations for different company updates prefill appropriately', function () {
    $player = Player::create(['name' => 'MarketBuyer2', 'capital' => 1000000]);

    $company1 = Company::create([
        'name' => 'Company One Energy',
        'ticker' => 'COE',
        'description' => 'Energy solutions',
        'shares_value' => 200,
        'rent' => 20,
        'risk' => 10,
        'total_shares' => 1000,
        'available_system_shares' => 900,
    ]);

    $company2 = Company::create([
        'name' => 'Company Two Robotics',
        'ticker' => 'C2R',
        'description' => 'Advanced robotics',
        'shares_value' => 420,
        'rent' => 45,
        'risk' => 35,
        'total_shares' => 1000,
        'available_system_shares' => 700,
    ]);

    // Check Company 1
    $res1 = $this->withSession(['player_id' => $player->id])
        ->get('/operations?company_id='.$company1->id);
    $res1->assertStatus(200);
    $res1->assertSee('Company One Energy');
    $res1->assertSee('COE');
    $res1->assertSee('200');

    // Check Company 2
    $res2 = $this->withSession(['player_id' => $player->id])
        ->get('/operations?company_id='.$company2->id);
    $res2->assertStatus(200);
    $res2->assertSee('Company Two Robotics');
    $res2->assertSee('C2R');
    $res2->assertSee('420');
});

test('companies table action buttons Dettaglio and Acquista are side-by-side with nowrap and table is scrollable laterally', function () {
    $player = Player::create(['name' => 'SideBySideTester', 'capital' => 1000000]);
    $company = Company::create([
        'name' => 'SideBySide Tech',
        'ticker' => 'SST',
        'description' => 'Test company',
        'shares_value' => 150,
        'rent' => 20,
        'risk' => 25,
        'total_shares' => 1000,
        'available_system_shares' => 700,
    ]);

    $response = $this->withSession(['player_id' => $player->id])
        ->get('/CompaniesDashboard');

    $response->assertStatus(200);

    // Verify both Dettaglio and Acquista buttons are rendered in the action group
    $response->assertSee('btn-company-detail');
    $response->assertSee('btn-company-buy');
    $response->assertSee('row-action-group');

    $html = $response->getContent();

    // Verify side-by-side nowrap styles
    expect($html)->toContain('white-space: nowrap');
    expect($html)->toContain('flex-wrap: nowrap');

    // Verify table is inside table-responsive for lateral scroll
    expect($html)->toContain('table-responsive');

    // Verify app.css enforces side-by-side nowrap for row-action
    $appCss = file_get_contents(resource_path('css/app.css'));
    expect($appCss)->toContain('.row-action');
    expect($appCss)->toContain('flex-wrap: nowrap !important;');
    expect($appCss)->toContain('white-space: nowrap !important;');
});
