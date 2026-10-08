<?php

use App\Models\Company;
use Database\Seeders\CompaniSeeder;
use Database\Seeders\CompanySeeder;
use Database\Seeders\DatabaseSeeder;

test('CompaniSeeder seeds exactly 30 companies with accurate initial values from section 3.1', function () {
    $this->seed(CompaniSeeder::class);

    expect(Company::count())->toBe(30);

    // Verifiche puntuali su aziende chiave
    $apple = Company::where('ticker', 'AAPL')->first();
    expect($apple)->not->toBeNull();
    expect($apple->name)->toBe('Apple');
    expect((float) $apple->share_price)->toBe(2490.0);
    expect((float) $apple->price)->toBe(2490.0);
    expect((float) $apple->rent)->toBe(15000.0);
    expect($apple->risk)->toBe(55);
    expect($apple->inactivity_penalty)->toBe(1.0);
    expect($apple->total_shares)->toBe(1000);
    expect($apple->available_system_shares)->toBe(1000);
    expect($apple->player_owned_shares)->toBe(0);

    $samsung = Company::where('ticker', '005930.KS')->first();
    expect($samsung)->not->toBeNull();
    expect($samsung->name)->toBe('Samsung Electronics');
    expect((float) $samsung->share_price)->toBe(1650.0);
    expect((float) $samsung->rent)->toBe(9500.0);
    expect($samsung->risk)->toBe(60);
    expect($samsung->inactivity_penalty)->toBe(1.1);

    $hermes = Company::where('ticker', 'RMS.PA')->first();
    expect($hermes)->not->toBeNull();
    expect($hermes->name)->toBe('Hermès International');
    expect((float) $hermes->share_price)->toBe(880.0);
    expect((float) $hermes->rent)->toBe(9800.0);
    expect($hermes->risk)->toBe(45);
    expect($hermes->inactivity_penalty)->toBe(0.7);

    $pfizer = Company::where('ticker', 'PFE')->first();
    expect($pfizer)->not->toBeNull();
    expect($pfizer->name)->toBe('Pfizer');
    expect((float) $pfizer->share_price)->toBe(680.0);
    expect((float) $pfizer->rent)->toBe(10200.0);
    expect($pfizer->risk)->toBe(55);
    expect($pfizer->inactivity_penalty)->toBe(1.0);
});

test('DatabaseSeeder calls CompaniSeeder and creates the 30 companies', function () {
    $this->seed(DatabaseSeeder::class);

    expect(Company::count())->toBe(30);
});

test('CompaniSeeder is idempotent and does not create duplicate records if run multiple times', function () {
    $this->seed(CompaniSeeder::class);
    $this->seed(CompaniSeeder::class);

    expect(Company::count())->toBe(30);
});

test('CompanySeeder alias works properly', function () {
    $this->seed(CompanySeeder::class);

    expect(Company::count())->toBe(30);
});
