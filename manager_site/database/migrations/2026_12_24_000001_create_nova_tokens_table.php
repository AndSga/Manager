<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nova_tokens', function (Blueprint $table) {
            $table->id();
            $table->foreignId('game_id')->unique()->constrained('games')->cascadeOnDelete();
            $table->decimal('price', 12, 2)->default(20000);
            $table->integer('quantity')->default(500);
            $table->integer('available_quantity')->default(500);
            $table->integer('risk')->default(90);
            $table->decimal('growth_percentage', 8, 4)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nova_tokens');
    }
};
