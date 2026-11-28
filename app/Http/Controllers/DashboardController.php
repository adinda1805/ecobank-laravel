<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Sampah;
use App\Models\TransaksiSetor;
use App\Models\PenjualanPengepul;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $totalBeratMasuk = TransaksiSetor::sum('berat_kg');
        $totalSaldoWarga = User::where('role', 'nasabah')->sum('saldo');
        $stokGudang      = Sampah::sum('stok_gudang_kg');
        $profitBersih    = PenjualanPengepul::sum('profit_bersih');

        $trenBulanan = TransaksiSetor::select(
                DB::raw('MONTH(tanggal_setor) as bulan'),
                DB::raw('SUM(berat_kg) as total_kg')
            )
            ->whereYear('tanggal_setor', date('Y'))
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->pluck('total_kg', 'bulan')
            ->toArray();

        $dataBarChart = [];
        for ($i = 1; $i <= 12; $i++) {
            $dataBarChart[] = (float) ($trenBulanan[$i] ?? 0);
        }

        $komposisiKategori = TransaksiSetor::join('sampahs', 'transaksi_setors.sampah_id', '=', 'sampahs.id')
            ->select('sampahs.kategori', DB::raw('SUM(transaksi_setors.berat_kg) as total_kg'))
            ->groupBy('sampahs.kategori')
            ->get();

        $riwayatSetor = TransaksiSetor::with(['nasabah', 'sampah'])
            ->when($user->role === 'nasabah', fn($q) => $q->where('user_id', $user->id))
            ->latest()
            ->take(10)
            ->get();

        $daftarNasabah = User::where('role', 'nasabah')
            ->withSum('setoran as total_setor_kg', 'berat_kg')
            ->latest()
            ->get();

        $daftarSampah = Sampah::all();

        return view('dashboard', compact(
            'totalBeratMasuk', 'totalSaldoWarga', 'stokGudang', 'profitBersih',
            'dataBarChart', 'komposisiKategori', 'riwayatSetor',
            'daftarNasabah', 'daftarSampah'
        ));
    }
}