<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransaksiTarik extends Model
{
    protected $fillable = [
        'kode_tarik', 'user_id', 'admin_id', 'nominal_tarik', 'metode', 'tanggal_tarik'
    ];

    public function nasabah() { return $this->belongsTo(User::class, 'user_id'); }
}