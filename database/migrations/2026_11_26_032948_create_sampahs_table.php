<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sampahs', function (Blueprint $table) {
            $table->id();
            $table->string('kode_sampah', 20)->unique();
            $table->string('nama_sampah', 100);
            $table->enum('kategori', ['Plastik', 'Kertas', 'Besi', 'Kaca']);
            $table->decimal('harga_beli_warga', 10, 2);
            $table->decimal('harga_jual_pengepul', 10, 2);
            $table->integer('poin_per_kg')->default(10);
            $table->decimal('stok_gudang_kg', 10, 2)->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sampahs');
    }
};