<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement(<<<'SQL'
            DO $$
            BEGIN
                CREATE TYPE difficulty_level AS ENUM ('Easy', 'Medium', 'Hard', 'Very Hard');
            EXCEPTION
                WHEN duplicate_object THEN NULL;
            END
            $$
            SQL);

        DB::statement(<<<'SQL'
            CREATE TABLE minigame_effects (
                id integer GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
                pool text NOT NULL CHECK (pool IN ('reward', 'penalty')),
                effect text NOT NULL CHECK (effect IN ('money', 'crypto', 'company_value')),
                amount numeric(10,2) NOT NULL,
                value smallint NOT NULL CHECK (value BETWEEN 0 AND 100),
                min_difficulty difficulty_level,
                exact_difficulty difficulty_level,
                weight integer NOT NULL DEFAULT 1 CHECK (weight > 0),
                CHECK (
                    (pool = 'reward' AND amount >= 0 AND min_difficulty IS NOT NULL AND exact_difficulty IS NULL) OR
                    (pool = 'penalty' AND amount < 0 AND exact_difficulty IS NOT NULL AND min_difficulty IS NULL)
                )
            )
            SQL);

        $effects = [];
        foreach ([0, 3, 6, 9, 12, 15, 18, 21, 24, 27, 30, 33, 36, 39, 40, 45, 50, 55, 60, 65, 70, 75, 80, 85, 90, 95, 100] as $value) {
            $difficulty = $value <= 40 ? 'Easy' : ($value <= 60 ? 'Medium' : ($value <= 80 ? 'Hard' : 'Very Hard'));
            $effects[] = [
                'pool' => 'reward',
                'effect' => 'money',
                'amount' => $value * 500,
                'value' => $value,
                'min_difficulty' => $difficulty,
                'exact_difficulty' => null,
            ];
        }

        $effects = [
            ...$effects,
            ['pool' => 'reward', 'effect' => 'crypto', 'amount' => 1, 'value' => 40, 'min_difficulty' => 'Easy', 'exact_difficulty' => null],
            ['pool' => 'reward', 'effect' => 'company_value', 'amount' => 3, 'value' => 36, 'min_difficulty' => 'Easy', 'exact_difficulty' => null],
            ['pool' => 'reward', 'effect' => 'company_value', 'amount' => 5, 'value' => 60, 'min_difficulty' => 'Medium', 'exact_difficulty' => null],
            ['pool' => 'reward', 'effect' => 'crypto', 'amount' => 2, 'value' => 80, 'min_difficulty' => 'Hard', 'exact_difficulty' => null],
            ['pool' => 'reward', 'effect' => 'company_value', 'amount' => 8, 'value' => 100, 'min_difficulty' => 'Very Hard', 'exact_difficulty' => null],
            ['pool' => 'penalty', 'effect' => 'money', 'amount' => -20000, 'value' => 0, 'min_difficulty' => null, 'exact_difficulty' => 'Easy'],
            ['pool' => 'penalty', 'effect' => 'crypto', 'amount' => -1, 'value' => 0, 'min_difficulty' => null, 'exact_difficulty' => 'Easy'],
            ['pool' => 'penalty', 'effect' => 'company_value', 'amount' => -3, 'value' => 0, 'min_difficulty' => null, 'exact_difficulty' => 'Easy'],
            ['pool' => 'penalty', 'effect' => 'money', 'amount' => -16000, 'value' => 3, 'min_difficulty' => null, 'exact_difficulty' => 'Easy'],
            ['pool' => 'penalty', 'effect' => 'money', 'amount' => -12000, 'value' => 6, 'min_difficulty' => null, 'exact_difficulty' => 'Easy'],
            ['pool' => 'penalty', 'effect' => 'money', 'amount' => -8000, 'value' => 9, 'min_difficulty' => null, 'exact_difficulty' => 'Easy'],
            ['pool' => 'penalty', 'effect' => 'money', 'amount' => -8000, 'value' => 0, 'min_difficulty' => null, 'exact_difficulty' => 'Medium'],
            ['pool' => 'penalty', 'effect' => 'money', 'amount' => -5000, 'value' => 5, 'min_difficulty' => null, 'exact_difficulty' => 'Medium'],
        ];

        DB::table('minigame_effects')->insert($effects);
    }

    public function down(): void
    {
        DB::statement('DROP TABLE IF EXISTS minigame_effects');
        DB::statement('DROP TYPE IF EXISTS difficulty_level');
    }
};
