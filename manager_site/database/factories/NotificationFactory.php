<?php

namespace Database\Factories;

use App\Models\Game;
use App\Models\Notification;
use App\Models\Player;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Notification>
 */
class NotificationFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var class-string<Notification>
     */
    protected $model = Notification::class;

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
            'type' => fake()->randomElement([Notification::TYPE_BUY_REQUEST, Notification::TYPE_SELL_PROPOSAL, Notification::TYPE_HOLDING_PARTNERSHIP]),
            'sender_type' => 'PLAYER',
            'sender_id' => Player::factory(),
            'receiver_type' => 'PLAYER',
            'receiver_id' => Player::factory(),
            'status' => Notification::STATUS_PENDING,
            'title' => fake()->sentence(3),
            'details' => [
                'company_id' => 1,
                'shares' => 50,
                'price_per_share' => 120.0,
            ],
        ];
    }
}
