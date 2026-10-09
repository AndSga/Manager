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
        Schema::create('games', function (Blueprint $table) {
            $table->id();
            $table->string('name', 30);
            $table->enum('status', ['LOBBY', 'RUNNING', 'PAUSED', 'FINISHED'])->default('LOBBY');
            $table->integer('current_turn')->default(1);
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
            $table->unsignedInteger('code')->unique();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('games');
    }
};
