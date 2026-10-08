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
        Schema::create('companies', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('ticker')->unique();
            $table->text('description')->nullable();
            $table->decimal('share_price', 12, 2)->default(0);
            $table->decimal('price', 12, 2)->default(0);
            $table->decimal('rent', 12, 2)->default(0);
            $table->integer('risk')->default(0);
            $table->decimal('inactivity_penalty', 5, 2)->default(0);
            $table->integer('total_shares')->default(1000);
            $table->integer('shares_available')->default(1000);
            $table->integer('player_owned_shares')->default(0);
            $table->decimal('growth_percentage', 3, 2)->default(0);
            $table->unsignedBigInteger('owner_id')->nullable()->default(null);
            $table->json('special_properties')->nullable();
            $table->json('event_rules')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('companies');
    }
};
