<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->foreignId('company_id')->nullable()->change();
            $table->foreignId('nova_token_id')->nullable()->after('company_id')
                ->constrained('nova_tokens')->nullOnDelete();
            $table->decimal('nova_price', 12, 2)->nullable()->after('shares_number');
            $table->integer('nova_number')->nullable()->after('nova_price');
        });
    }

    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->dropConstrainedForeignId('nova_token_id');
            $table->dropColumn(['nova_price', 'nova_number']);
            $table->foreignId('company_id')->nullable(false)->change();
        });
    }
};
