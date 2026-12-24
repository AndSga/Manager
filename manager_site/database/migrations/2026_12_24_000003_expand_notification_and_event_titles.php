<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('notifications')) {
            Schema::table('notifications', function (Blueprint $table) {
                $table->text('title')->change();
            });
        }

        if (Schema::hasTable('game_events')) {
            Schema::table('game_events', function (Blueprint $table) {
                $table->text('title')->change();
            });
        }

        if (Schema::hasTable('companies')) {
            Schema::table('companies', function (Blueprint $table) {
                $table->string('name', 100)->change();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('notifications')) {
            Schema::table('notifications', function (Blueprint $table) {
                $table->string('title', 50)->change();
            });
        }

        if (Schema::hasTable('game_events')) {
            Schema::table('game_events', function (Blueprint $table) {
                $table->string('title', 50)->change();
            });
        }

        if (Schema::hasTable('companies')) {
            Schema::table('companies', function (Blueprint $table) {
                $table->string('name', 30)->change();
            });
        }
    }
};
