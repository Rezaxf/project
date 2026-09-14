<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('asets', 'latitude')) {
            Schema::table('asets', function (Blueprint $table) {
                $table->decimal('latitude', 10, 8)->nullable();
            });
        }

        if (!Schema::hasColumn('asets', 'longitude')) {
            Schema::table('asets', function (Blueprint $table) {
                $table->decimal('longitude', 11, 8)->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('asets', 'latitude')) {
            Schema::table('asets', function (Blueprint $table) {
                $table->dropColumn('latitude');
            });
        }

        if (Schema::hasColumn('asets', 'longitude')) {
            Schema::table('asets', function (Blueprint $table) {
                $table->dropColumn('longitude');
            });
        }
    }
};