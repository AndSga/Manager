<?php

namespace Database\Factories;

use App\Models\Company;
use App\Models\Game;
use App\Models\Player;
use App\Models\Transaction;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Transaction>
 */
class TransactionFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var class-string<Transaction>
     */
    protected $model = Transaction::class;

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
            'seller_type' => 'PLAYER',
            'seller_id' => Player::factory(),
            'buyer_type' => 'PLAYER',
            'buyer_id' => Player::factory(),
            'asset_type' => (new Company)->getMorphClass(),
            'asset_id' => fn (array $attributes) => Company::factory()->create()->id,
            'price' => fake()->randomFloat(2, 10, 500),
            'quantity' => fake()->numberBetween(1, 100),
            'is_nova' => false,
        ];
    }

    /**
     * Indicate that the seller is the system.
     */
    public function fromSystem(): static
    {
        return $this->state(fn (array $attributes) => [
            'seller_type' => null,
            'seller_id' => null,
        ]);
    }

    /**
     * Indicate that the buyer is the system.
     */
    public function toSystem(): static
    {
        return $this->state(fn (array $attributes) => [
            'buyer_type' => null,
            'buyer_id' => null,
        ]);
    }
}
