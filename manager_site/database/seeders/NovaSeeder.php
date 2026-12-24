<?php

namespace Database\Seeders;

use App\Models\Game;
use App\Models\NovaToken;
use Illuminate\Database\Seeder;

class NovaSeeder extends Seeder
{
    public static function seedForGame(int|Game $game): NovaToken
    {
        $gameId = $game instanceof Game ? (int) $game->id : (int) $game;

        return NovaToken::firstOrCreate(
            ['game_id' => $gameId],
            [
                'price' => 20000,
                'quantity' => 500,
                'available_quantity' => 500,
                'risk' => 90,
                'growth_percentage' => 0,
            ],
        );
    }
}
