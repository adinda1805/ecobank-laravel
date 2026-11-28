<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransaksiSetor extends Model
{
    protected $fillable = [
        'kode_transaksi', 'user_id', 'sampah_id', 'admin_id',
        'berat_kg', 'harga_satuan', 'total_rp', 'total_poin', 'tanggal_setor'
    ];

    public function nasabah() { return $this->belongsTo(User::class, 'user_id'); }
    public function sampah()  { return $this->belongsTo(Sampah::class, 'sampah_id'); }
    public function admin()   { return $this->belongsTo(User::class, 'admin_id'); }
}