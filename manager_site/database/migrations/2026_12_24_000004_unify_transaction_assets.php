<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->string('asset_type')->nullable()->after('buyer_id');
            $table->unsignedBigInteger('asset_id')->nullable()->after('asset_type');
            $table->decimal('price', 12, 2)->nullable()->after('asset_id');
            $table->integer('quantity')->default(1)->after('price');
            $table->boolean('is_nova')->default(false)->after('quantity');
        });

        DB::table('transactions')
            ->whereNotNull('nova_token_id')
            ->update([
                'asset_type' => 'App\Models\NovaToken',
                'asset_id' => DB::raw('nova_token_id'),
                'price' => DB::raw('nova_price'),
                'quantity' => DB::raw('nova_number'),
                'is_nova' => true,
            ]);

        DB::table('transactions')
            ->whereNull('nova_token_id')
            ->whereNotNull('company_id')
            ->update([
                'asset_type' => 'App\Models\Company',
                'asset_id' => DB::raw('company_id'),
                'price' => DB::raw('shares_price'),
                'quantity' => DB::raw('shares_number'),
                'is_nova' => false,
            ]);

        Schema::table('transactions', function (Blueprint $table) {
            $table->dropConstrainedForeignId('nova_token_id');
            $table->dropColumn([
                'nova_price',
                'nova_number',
                'company_id',
                'shares_price',
                'shares_number',
            ]);
        });
    }

    public function down(): void
    {
        Schema::table('transactions', function (Blueprint $table) {
            $table->foreignId('company_id')->nullable()->after('buyer_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('nova_token_id')->nullable()->after('company_id')->constrained('nova_tokens')->nullOnDelete();
            $table->decimal('shares_price', 12, 2)->nullable()->after('nova_token_id');
            $table->integer('shares_number')->nullable()->after('shares_price');
            $table->decimal('nova_price', 12, 2)->nullable()->after('shares_number');
            $table->integer('nova_number')->nullable()->after('nova_price');
        });

        DB::table('transactions')->where('is_nova', false)->update([
            'company_id' => DB::raw('asset_id'),
            'shares_price' => DB::raw('price'),
            'shares_number' => DB::raw('quantity'),
        ]);
        DB::table('transactions')->where('is_nova', true)->update([
            'nova_token_id' => DB::raw('asset_id'),
            'nova_price' => DB::raw('price'),
            'nova_number' => DB::raw('quantity'),
        ]);

        Schema::table('transactions', function (Blueprint $table) {
            $table->dropColumn(['asset_type', 'asset_id', 'price', 'quantity', 'is_nova']);
        });
    }
};
