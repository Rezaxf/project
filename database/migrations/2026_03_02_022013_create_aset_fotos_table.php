<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('aset_fotos')) {
            Schema::create('aset_fotos', function (Blueprint $table) {
                $table->id();
                $table->foreignId('aset_id')->constrained('asets')->cascadeOnDelete();
                $table->string('path');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('aset_fotos');
    }
};