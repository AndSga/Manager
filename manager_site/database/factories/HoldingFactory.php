<?php

namespace Database\Factories;

use App\Models\Holding;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Holding>
 */
class HoldingFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var class-string<Holding>
     */
    protected $model = Holding::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->company(),
            'capital' => 1250000.00,
            'nova_tokens' => 0,
        ];
    }
}
