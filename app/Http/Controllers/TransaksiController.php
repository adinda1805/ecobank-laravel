<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Sampah;
use App\Models\TransaksiSetor;
use App\Models\TransaksiTarik;
use App\Models\PenjualanPengepul;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class TransaksiController extends Controller
{
    public function storeSetor(Request $request)
    {
        $request->validate([
            'user_id'   => 'required|exists:users,id',
            'sampah_id' => 'required|exists:sampahs,id',
            'berat_kg'  => 'required|numeric|min:0.1',
        ]);

        DB::transaction(function () use ($request) {
            $sampah = Sampah::lockForUpdate()->findOrFail($request->sampah_id);
            $warga  = User::lockForUpdate()->findOrFail($request->user_id);

            $totalRp   = $request->berat_kg * $sampah->harga_beli_warga;
            $totalPoin = (int) round($request->berat_kg * $sampah->poin_per_kg);

            TransaksiSetor::create([
                'kode_transaksi' => 'STR-' . now()->format('YmdHis'),
                'user_id'        => $warga->id,
                'sampah_id'      => $sampah->id,
                'admin_id'       => Auth::id(),
                'berat_kg'       => $request->berat_kg,
                'harga_satuan'   => $sampah->harga_beli_warga,
                'total_rp'       => $totalRp,
                'total_poin'     => $totalPoin,
                'tanggal_setor'  => now()->toDateString(),
            ]);

            $warga->increment('saldo', $totalRp);
            $warga->increment('poin', $totalPoin);
            $sampah->increment('stok_gudang_kg', $request->berat_kg);
        });

        return back()->with('success', 'Setoran berhasil ditimbang! Saldo & Eco-Poin warga otomatis bertambah.');
    }

    public function storeTarik(Request $request)
    {
        $request->validate([
            'user_id'       => 'required|exists:users,id',
            'nominal_tarik' => 'required|numeric|min:5000',
            'metode'        => 'required|in:Tunai,Transfer Bank,E-Wallet',
        ]);

        $warga = User::findOrFail($request->user_id);

        if ($request->nominal_tarik > $warga->saldo) {
            return back()->with('error', 'Gagal! Nominal penarikan melebihi saldo nasabah.');
        }

        DB::transaction(function () use ($request, $warga) {
            TransaksiTarik::create([
                'kode_tarik'    => 'TRK-' . now()->format('YmdHis'),
                'user_id'       => $warga->id,
                'admin_id'      => Auth::id(),
                'nominal_tarik' => $request->nominal_tarik,
                'metode'        => $request->metode,
                'tanggal_tarik' => now()->toDateString(),
            ]);

            $warga->decrement('saldo', $request->nominal_tarik);
        });

        return back()->with('success', 'Penarikan saldo Rp ' . number_format($request->nominal_tarik, 0, ',', '.') . ' berhasil diproses.');
    }

    public function storePenjualan(Request $request)
    {
        $request->validate([
            'sampah_id'        => 'required|exists:sampahs,id',
            'nama_pengepul'    => 'required|string|max:100',
            'berat_terjual_kg' => 'required|numeric|min:1',
        ]);

        $sampah = Sampah::findOrFail($request->sampah_id);

        if ($request->berat_terjual_kg > $sampah->stok_gudang_kg) {
            return back()->with('error', 'Stok gudang tidak mencukupi! Stok tersedia: ' . $sampah->stok_gudang_kg . ' kg.');
        }

        DB::transaction(function () use ($request, $sampah) {
            $pendapatan = $request->berat_terjual_kg * $sampah->harga_jual_pengepul;
            $modalBeli  = $request->berat_terjual_kg * $sampah->harga_beli_warga;
            $profit     = $pendapatan - $modalBeli;

            PenjualanPengepul::create([
                'kode_penjualan'   => 'PJL-' . now()->format('YmdHis'),
                'sampah_id'        => $sampah->id,
                'nama_pengepul'    => $request->nama_pengepul,
                'berat_terjual_kg' => $request->berat_terjual_kg,
                'harga_jual_kg'    => $sampah->harga_jual_pengepul,
                'total_pendapatan' => $pendapatan,
                'profit_bersih'    => $profit,
                'tanggal_jual'     => now()->toDateString(),
            ]);

            $sampah->decrement('stok_gudang_kg', $request->berat_terjual_kg);
        });

        return back()->with('success', 'Penjualan ke pengepul tercatat! Profit kas bank sampah diperbarui.');
    }
}