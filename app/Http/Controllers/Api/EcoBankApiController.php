<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Sampah;
use App\Models\TransaksiSetor;
use App\Models\TransaksiTarik;
use App\Models\PenjualanPengepul;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class EcoBankApiController extends Controller
{
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users,email',
            'no_hp'    => 'required|string|max:20',
            'alamat'   => 'required|string|max:255',
            'password' => 'required|min:6',
        ]);

        $user = User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'no_hp'    => $validated['no_hp'],
            'alamat'   => $validated['alamat'],
            'role'     => 'nasabah',
            'saldo'    => 0,
            'poin'     => 0,
            'password' => Hash::make($validated['password']),
        ]);

        $token = $user->createToken('ecobank-token')->plainTextToken;

        return response()->json([
            'status'  => 'success',
            'message' => 'Registrasi nasabah berhasil',
            'token'   => $token,
            'user'    => $user,
        ], 201);
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['status' => 'error', 'message' => 'Email atau password salah'], 401);
        }

        $token = $user->createToken('ecobank-token')->plainTextToken;

        return response()->json([
            'status'  => 'success',
            'message' => 'Login berhasil',
            'token'   => $token,
            'user'    => $user,
        ]);
    }

    public function dashboard(Request $request)
    {
        $trenBulanan = TransaksiSetor::select(
                DB::raw('MONTH(tanggal_setor) as bulan'),
                DB::raw('SUM(berat_kg) as total_kg')
            )
            ->whereYear('tanggal_setor', date('Y'))
            ->groupBy('bulan')
            ->pluck('total_kg', 'bulan');

        $komposisi = TransaksiSetor::join('sampahs', 'transaksi_setors.sampah_id', '=', 'sampahs.id')
            ->select('sampahs.kategori', DB::raw('SUM(transaksi_setors.berat_kg) as total_kg'))
            ->groupBy('sampahs.kategori')
            ->get();

        return response()->json([
            'status' => 'success',
            'kpi'    => [
                'total_berat_masuk_kg' => (float) TransaksiSetor::sum('berat_kg'),
                'total_saldo_nasabah'  => (float) User::where('role', 'nasabah')->sum('saldo'),
                'stok_gudang_kg'       => (float) Sampah::sum('stok_gudang_kg'),
                'profit_bersih_rp'     => (float) PenjualanPengepul::sum('profit_bersih'),
            ],
            'charts' => [
                'tren_bulanan_kg'    => $trenBulanan,
                'komposisi_kategori' => $komposisi,
            ],
            'profil_aktif' => $request->user(),
        ]);
    }

    public function katalogSampah()
    {
        return response()->json(['status' => 'success', 'data' => Sampah::all()]);
    }

    public function storeSetor(Request $request)
    {
        if ($request->user()->role !== 'admin') {
            return response()->json(['status' => 'error', 'message' => 'Akses ditolak: Khusus Admin'], 403);
        }

        $request->validate([
            'user_id'   => 'required|exists:users,id',
            'sampah_id' => 'required|exists:sampahs,id',
            'berat_kg'  => 'required|numeric|min:0.1',
        ]);

        $transaksi = DB::transaction(function () use ($request) {
            $sampah = Sampah::lockForUpdate()->findOrFail($request->sampah_id);
            $warga  = User::lockForUpdate()->findOrFail($request->user_id);

            $totalRp   = $request->berat_kg * $sampah->harga_beli_warga;
            $totalPoin = (int) round($request->berat_kg * $sampah->poin_per_kg);

            $setor = TransaksiSetor::create([
                'kode_transaksi' => 'STR-' . now()->format('YmdHis'),
                'user_id'        => $warga->id,
                'sampah_id'      => $sampah->id,
                'admin_id'       => $request->user()->id,
                'berat_kg'       => $request->berat_kg,
                'harga_satuan'   => $sampah->harga_beli_warga,
                'total_rp'       => $totalRp,
                'total_poin'     => $totalPoin,
                'tanggal_setor'  => now()->toDateString(),
            ]);

            $warga->increment('saldo', $totalRp);
            $warga->increment('poin', $totalPoin);
            $sampah->increment('stok_gudang_kg', $request->berat_kg);

            return $setor->load(['nasabah:id,name,saldo,poin', 'sampah:id,nama_sampah,kategori']);
        });

        return response()->json(['status' => 'success', 'message' => 'Setoran berhasil', 'data' => $transaksi], 201);
    }

    public function storeTarik(Request $request)
    {
        if ($request->user()->role !== 'admin') {
            return response()->json(['status' => 'error', 'message' => 'Akses ditolak: Khusus Admin'], 403);
        }

        $request->validate([
            'user_id'       => 'required|exists:users,id',
            'nominal_tarik' => 'required|numeric|min:5000',
            'metode'        => 'required|in:Tunai,Transfer Bank,E-Wallet',
        ]);

        $warga = User::findOrFail($request->user_id);

        if ($request->nominal_tarik > $warga->saldo) {
            return response()->json(['status' => 'error', 'message' => 'Saldo tidak mencukupi'], 422);
        }

        $tarik = DB::transaction(function () use ($request, $warga) {
            $trx = TransaksiTarik::create([
                'kode_tarik'    => 'TRK-' . now()->format('YmdHis'),
                'user_id'       => $warga->id,
                'admin_id'      => $request->user()->id,
                'nominal_tarik' => $request->nominal_tarik,
                'metode'        => $request->metode,
                'tanggal_tarik' => now()->toDateString(),
            ]);

            $warga->decrement('saldo', $request->nominal_tarik);
            return $trx;
        });

        return response()->json([
            'status'     => 'success',
            'message'    => 'Penarikan berhasil',
            'sisa_saldo' => (float) $warga->fresh()->saldo,
            'data'       => $tarik,
        ], 201);
    }

    public function storePenjualan(Request $request)
    {
        if ($request->user()->role !== 'admin') {
            return response()->json(['status' => 'error', 'message' => 'Akses ditolak: Khusus Admin'], 403);
        }

        $request->validate([
            'sampah_id'        => 'required|exists:sampahs,id',
            'nama_pengepul'    => 'required|string|max:100',
            'berat_terjual_kg' => 'required|numeric|min:1',
        ]);

        $sampah = Sampah::findOrFail($request->sampah_id);

        if ($request->berat_terjual_kg > $sampah->stok_gudang_kg) {
            return response()->json(['status' => 'error', 'message' => 'Stok gudang tidak mencukupi'], 422);
        }

        $penjualan = DB::transaction(function () use ($request, $sampah) {
            $pendapatan = $request->berat_terjual_kg * $sampah->harga_jual_pengepul;
            $modalBeli  = $request->berat_terjual_kg * $sampah->harga_beli_warga;
            $profit     = $pendapatan - $modalBeli;

            $jual = PenjualanPengepul::create([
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
            return $jual;
        });

        return response()->json(['status' => 'success', 'message' => 'Penjualan tercatat', 'data' => $penjualan], 201);
    }

    public function riwayat(Request $request)
    {
        $user = $request->user();

        return response()->json([
            'status'  => 'success',
            'setoran' => TransaksiSetor::with(['nasabah:id,name', 'sampah:id,nama_sampah,kategori'])
                ->when($user->role === 'nasabah', fn($q) => $q->where('user_id', $user->id))
                ->latest()->get(),
            'penarikan' => TransaksiTarik::with('nasabah:id,name')
                ->when($user->role === 'nasabah', fn($q) => $q->where('user_id', $user->id))
                ->latest()->get(),
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['status' => 'success', 'message' => 'Token berhasil dicabut']);
    }
}