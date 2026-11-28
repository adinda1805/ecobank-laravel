<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penjualan_pengepuls', function (Blueprint $table) {
            $table->id();
            $table->string('kode_penjualan', 30)->unique();
            $table->foreignId('sampah_id')->constrained('sampahs');
            $table->string('nama_pengepul', 100);
            $table->decimal('berat_terjual_kg', 10, 2);
            $table->decimal('harga_jual_kg', 10, 2);
            $table->decimal('total_pendapatan', 12, 2);
            $table->decimal('profit_bersih', 12, 2);
            $table->date('tanggal_jual');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penjualan_pengepuls');
    }
};