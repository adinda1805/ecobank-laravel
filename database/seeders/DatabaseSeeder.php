<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Sampah;
use App\Models\TransaksiSetor;
use App\Models\PenjualanPengepul;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Admin EcoBank',
            'email' => 'admin@ecobank.id',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'no_hp' => '0811-0000-1111',
            'alamat' => 'Kantor Pusat Bank Sampah',
        ]);

        $budi = User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@warga.id',
            'password' => Hash::make('password'),
            'role' => 'nasabah',
            'no_hp' => '0812-3456-7890',
            'alamat' => 'Blok A No. 05, RT 01',
            'saldo' => 157150,
            'poin' => 695,
        ]);

        $siti = User::create([
            'name' => 'Siti Rahmawati',
            'email' => 'siti@warga.id',
            'password' => Hash::make('password'),
            'role' => 'nasabah',
            'no_hp' => '0856-7788-9900',
            'alamat' => 'Blok B No. 11, RT 03',
            'saldo' => 70000,
            'poin' => 300,
        ]);

        $plastik = Sampah::create([
            'kode_sampah' => 'PLS-01',
            'nama_sampah' => 'Botol Plastik PET Bening',
            'kategori' => 'Plastik',
            'harga_beli_warga' => 3500,
            'harga_jual_pengepul' => 4800,
            'poin_per_kg' => 15,
            'stok_gudang_kg' => 35.0,
        ]);

        $kertas = Sampah::create([
            'kode_sampah' => 'KRT-01',
            'nama_sampah' => 'Kardus Bekas Kering',
            'kategori' => 'Kertas',
            'harga_beli_warga' => 2200,
            'harga_jual_pengepul' => 3100,
            'poin_per_kg' => 10,
            'stok_gudang_kg' => 22.0,
        ]);

        $besi = Sampah::create([
            'kode_sampah' => 'BSI-01',
            'nama_sampah' => 'Besi Tua & Kaleng',
            'kategori' => 'Besi',
            'harga_beli_warga' => 4500,
            'harga_jual_pengepul' => 6000,
            'poin_per_kg' => 20,
            'stok_gudang_kg' => 12.5,
        ]);

        $kaca = Sampah::create([
            'kode_sampah' => 'KCA-01',
            'nama_sampah' => 'Botol Kaca Sirup/Kecap',
            'kategori' => 'Kaca',
            'harga_beli_warga' => 1500,
            'harga_jual_pengepul' => 2300,
            'poin_per_kg' => 8,
            'stok_gudang_kg' => 10.0,
        ]);

        TransaksiSetor::create([
            'kode_transaksi' => 'STR-20260915-01',
            'user_id' => $budi->id,
            'sampah_id' => $plastik->id,
            'admin_id' => $admin->id,
            'berat_kg' => 15.0,
            'harga_satuan' => 3500,
            'total_rp' => 52500,
            'total_poin' => 225,
            'tanggal_setor' => now()->subMonths(2)->toDateString(),
        ]);

        TransaksiSetor::create([
            'kode_transaksi' => 'STR-20261010-02',
            'user_id' => $siti->id,
            'sampah_id' => $plastik->id,
            'admin_id' => $admin->id,
            'berat_kg' => 20.0,
            'harga_satuan' => 3500,
            'total_rp' => 70000,
            'total_poin' => 300,
            'tanggal_setor' => now()->subMonth()->toDateString(),
        ]);

        TransaksiSetor::create([
            'kode_transaksi' => 'STR-20261110-03',
            'user_id' => $budi->id,
            'sampah_id' => $kertas->id,
            'admin_id' => $admin->id,
            'berat_kg' => 22.0,
            'harga_satuan' => 2200,
            'total_rp' => 48400,
            'total_poin' => 220,
            'tanggal_setor' => now()->toDateString(),
        ]);

        TransaksiSetor::create([
            'kode_transaksi' => 'STR-20261115-04',
            'user_id' => $budi->id,
            'sampah_id' => $besi->id,
            'admin_id' => $admin->id,
            'berat_kg' => 12.5,
            'harga_satuan' => 4500,
            'total_rp' => 56250,
            'total_poin' => 250,
            'tanggal_setor' => now()->toDateString(),
        ]);

        PenjualanPengepul::create([
            'kode_penjualan' => 'PJL-20261118-01',
            'sampah_id' => $plastik->id,
            'nama_pengepul' => 'PT. Green Recycle Nusantara',
            'berat_terjual_kg' => 25.0,
            'harga_jual_kg' => 4800,
            'total_pendapatan' => 120000,
            'profit_bersih' => 32500,
            'tanggal_jual' => now()->toDateString(),
        ]);
    }
}