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
        Schema::table('riwayat_aset', function (Blueprint $table) {
            $table->string('sk_nomor')->nullable()->after('aksi');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('riwayat_aset', function (Blueprint $table) {
            $table->dropColumn('sk_nomor');
        });
    }
};
