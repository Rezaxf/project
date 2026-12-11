<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('asets', function (Blueprint $table) {
            $table->id();

            // Data Utama Aset
            $table->string('kode_barang');
            $table->string('nama_barang');
            $table->string('nup')->nullable();
            $table->text('spesifikasi')->nullable();
            $table->string('merk_tipe')->nullable();
            $table->integer('jumlah')->default(1);
            $table->decimal('harga', 15, 2)->default(0);
            $table->string('cara_perolehan')->nullable();
            $table->date('tanggal_perolehan')->nullable(); // 🔥 Kolom tanggal ditambahkan
            $table->string('jenis_barang')->nullable();
            $table->string('kondisi')->nullable();
            $table->string('kode_sku')->nullable();

            // Lokasi Kampus
            $table->string('gedung')->default('Gedung A10');
            $table->string('lantai')->nullable();
            $table->string('ruangan')->nullable();
            $table->string('pj_ruangan')->nullable();

            $table->timestamps();
            $table->softDeletes(); // 🔥 Wajib untuk fitur Kotak Sampah
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('asets');
    }
};