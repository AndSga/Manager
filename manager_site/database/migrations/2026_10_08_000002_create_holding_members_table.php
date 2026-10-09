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
        Schema::create('holding_members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('player_id')->constrained('players')->cascadeOnDelete();
            $table->foreignId('holding_id')->constrained('holdings')->cascadeOnDelete();
            $table->decimal('capital_supplied', 10, 2);
            $table->decimal('own_percentage', 5, 2);
            $table->timestamps();

            $table->unique(['player_id', 'holding_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('holding_members');
    }
};
