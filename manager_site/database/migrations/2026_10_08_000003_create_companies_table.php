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
            $table->string('name', 30);
            $table->string('ticker', 20)->unique();
            $table->text('description');
            $table->integer('total_shares')->default(1000);
            $table->decimal('shares_value', 10, 2)->default(100.00);
            $table->decimal('rent', 10, 2);
            $table->decimal('inactive_penalty', 5, 2)->default(1.00);
            $table->integer('risk');
            $table->nullableMorphs('owner');
            $table->integer('available_system_shares')->default(1000);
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
