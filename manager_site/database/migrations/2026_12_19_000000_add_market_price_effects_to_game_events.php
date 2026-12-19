<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('game_events', function (Blueprint $table) {
            $table->string('category')->nullable();
            $table->string('target_company')->nullable();
            $table->decimal('price_effect_percentage', 5, 2)->default(0);
        });
    }

    public function down(): void
    {
        Schema::table('game_events', function (Blueprint $table) {
            $table->dropColumn(['category', 'target_company', 'price_effect_percentage']);
        });
    }
};
