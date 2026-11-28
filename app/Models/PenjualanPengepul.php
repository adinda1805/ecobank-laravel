<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PenjualanPengepul extends Model
{
    protected $fillable = [
        'kode_penjualan', 'sampah_id', 'nama_pengepul',
        'berat_terjual_kg', 'harga_jual_kg', 'total_pendapatan', 'profit_bersih', 'tanggal_jual'
    ];

    public function sampah() { return $this->belongsTo(Sampah::class); }
}