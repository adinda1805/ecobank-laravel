<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sampah extends Model
{
    protected $fillable = [
        'kode_sampah', 'nama_sampah', 'kategori',
        'harga_beli_warga', 'harga_jual_pengepul',
        'poin_per_kg', 'stok_gudang_kg'
    ];

    public function transaksiSetor()
    {
        return $this->hasMany(TransaksiSetor::class);
    }
}