<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('company_growth_history', function (Blueprint $table) {
            $table->dropUnique(['company_id', 'turn_number']);
        });
    }

    public function down(): void
    {
        Schema::table('company_growth_history', function (Blueprint $table) {
            $table->unique(['company_id', 'turn_number']);
        });
    }
};
