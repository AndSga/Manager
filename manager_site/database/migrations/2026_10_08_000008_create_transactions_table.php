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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('game_id')->constrained('games')->cascadeOnDelete();
            $table->integer('turn_number')->default(1);
            $table->nullableMorphs('seller');
            $table->nullableMorphs('buyer');
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->decimal('shares_price', 10, 2);
            $table->integer('shares_number')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
