<?php

namespace Database\Factories;

use App\Models\Company;
use App\Models\CompanyGrowthHistory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CompanyGrowthHistory>
 */
class CompanyGrowthHistoryFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var class-string<CompanyGrowthHistory>
     */
    protected $model = CompanyGrowthHistory::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'company_id' => Company::factory(),
            'growth_percentage' => fake()->randomFloat(2, -10, 20),
            'price_after_growth' => fake()->randomFloat(2, 50, 5000),
            'turn_number' => 1,
        ];
    }
}
