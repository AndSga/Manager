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
            'game_id' => null,
            'name' => fake()->company(),
            'ticker' => strtoupper(fake()->unique()->lexify('????')),
            'description' => fake()->sentence(),
            'shares_value' => 100.00,
            'rent' => 80.00,
            'risk' => 20,
            'inactive_penalty' => 1.0,
            'total_shares' => 1000,
            'available_system_shares' => 1000,
            'owner_type' => null,
            'owner_id' => null,
        ];
    }
}
