<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('players', function (Blueprint $table) {
            $table->id();
            $table->foreignId('game_id')->nullable()->constrained('games')->nullOnDelete();
            $table->string('name', 30);
            $table->decimal('capital', 10, 2)->default(1250000.00);
            $table->integer('nova_tokens')->default(0);
            $table->enum('current_phase', [
                'TURN_OPEN',
                'RENTS',
                'EVENTS',
                'MARKET',
                'OWNER_MANAGEMENT',
                'MINIGAME',
                'RESULTS',
                'RANKING',
                'TURN_CLOSE',
            ])->default('TURN_OPEN');
            $table->unsignedInteger('code')->nullable()->unique();
            $table->integer('shares_count')->default(0);
            $table->integer('society_hold')->default(0);
            $table->json('movements')->nullable();
            $table->json('shares_portfolio')->nullable();
            $table->json('holdings')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('players');
    }
};
