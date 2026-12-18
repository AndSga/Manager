<?php

use App\Models\Company;
use App\Models\CompanyShare;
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

test('buying shares from the system raises the price by two percent per ten shares', function () {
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

    expect((float) $company->fresh()->shares_value)->toBe(204.0);
});

test('selling shares to the system lowers the price by two percent per ten shares', function () {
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

    expect((float) $company->fresh()->shares_value)->toBe(196.0);
});

test('price does not change when the calculated movement is less than one euro', function () {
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

    expect((float) $company->fresh()->shares_value)->toBe(100.0);
});
