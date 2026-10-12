<?php

namespace Database\Factories;

use App\Models\Game;
use App\Models\GameEvent;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<GameEvent>
 */
class GameEventFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var class-string<GameEvent>
     */
    protected $model = GameEvent::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'game_id' => Game::factory(),
            'turn_number' => 1,
            'title' => fake()->sentence(3),
            'body' => fake()->paragraph(),
        ];
    }
}
