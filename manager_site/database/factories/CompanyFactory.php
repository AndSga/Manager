<?php

namespace Database\Factories;

use App\Models\Company;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Company>
 */
class CompanyFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var class-string<Company>
     */
    protected $model = Company::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->company(),
            'ticker' => strtoupper(fake()->unique()->lexify('????')),
            'description' => fake()->sentence(),
            'share_price' => 1000.00,
            'price' => 1000.00,
            'rent' => 8000.00,
            'risk' => 50,
            'inactivity_penalty' => 1.0,
            'total_shares' => 1000,
            'shares_total' => 1000,
            'available_system_shares' => 1000,
            'shares_available' => 1000,
            'player_owned_shares' => 0,
            'owner_id' => null,
            'special_properties' => null,
            'event_rules' => null,
        ];
    }
}
