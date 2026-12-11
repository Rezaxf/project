<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('riwayat_aset', function (Blueprint $table) {
        $table->id();
        $table->foreignId('aset_id')->constrained('asets')->onDelete('cascade');
        
        // Relasi ke tabel users
        $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null');
        
        $table->string('aksi')->nullable();
        
        // Kolom dinamis pengganti kolom statis lama
        $table->string('field')->nullable();
        $table->text('nilai_lama')->nullable();
        $table->text('nilai_baru')->nullable();
        $table->text('keterangan')->nullable();
        
        // Dipertahankan untuk fitur Hapus Aset
        $table->string('sk_nomor')->nullable(); 
        
        $table->timestamps();
    });
}

    public function down(): void
    {
        if (Schema::hasTable('riwayat_aset')) {
            Schema::dropIfExists('riwayat_aset');
        }
    }
};