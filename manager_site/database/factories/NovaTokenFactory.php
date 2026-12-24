<?php

namespace Database\Factories;

use App\Models\Game;
use App\Models\NovaToken;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<NovaToken> */
class NovaTokenFactory extends Factory
{
    protected $model = NovaToken::class;

    public function definition(): array
    {
        return [
            'game_id' => Game::factory(),
            'price' => 20000,
            'quantity' => 500,
            'available_quantity' => 500,
            'risk' => 90,
            'growth_percentage' => 0,
        ];
    }
}
