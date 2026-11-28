<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaksi_setors', function (Blueprint $table) {
            $table->id();
            $table->string('kode_transaksi', 30)->unique();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('sampah_id')->constrained('sampahs')->restrictOnDelete();
            $table->foreignId('admin_id')->constrained('users');
            $table->decimal('berat_kg', 8, 2);
            $table->decimal('harga_satuan', 10, 2);
            $table->decimal('total_rp', 12, 2);
            $table->integer('total_poin');
            $table->date('tanggal_setor');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksi_setors');
    }
};