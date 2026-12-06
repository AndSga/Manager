<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Add the per-game ownership to companies and allow the same ticker to be
     * reused by the 30 companies seeded for every game.
     */
    public function up(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->foreignId('game_id')
                ->nullable()
                ->after('id')
                ->constrained('games')
                ->cascadeOnDelete();
        });

        Schema::table('companies', function (Blueprint $table) {
            $table->dropUnique(['ticker']);
            $table->unique(['game_id', 'ticker']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->dropUnique(['game_id', 'ticker']);
            $table->unique('ticker');
        });

        Schema::table('companies', function (Blueprint $table) {
            $table->dropConstrainedForeignId('game_id');
        });
    }
};
