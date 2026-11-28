<?php

namespace App\Imports;

use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class NasabahImport implements ToCollection, WithHeadingRow
{
    public int $berhasil = 0;
    public array $gagal = [];

    public function collection(Collection $rows): void
    {
        DB::transaction(function () use ($rows): void {
            foreach ($rows as $index => $row) {
                $barisKe = $index + 2;

                // Normalisasi key agar aman jika ada spasi atau huruf besar/kecil
                $data = [];
                foreach ($row->toArray() as $key => $val) {
                    $cleanKey = strtolower(trim((string) $key));
                    $data[$cleanKey] = $val;
                }

                $name   = trim((string) ($data['name'] ?? ''));
                $email  = strtolower(trim((string) ($data['email'] ?? '')));
                $noHp   = trim((string) ($data['no_hp'] ?? ''));
                $alamat = trim((string) ($data['alamat'] ?? ''));
                $saldo  = $data['saldo'] ?? 0;
                $poin   = $data['poin'] ?? 0;
                $pass   = trim((string) ($data['password'] ?? ''));

                // Lewati baris yang sepenuhnya kosong
                if ($name === '' && $email === '' && $noHp === '' && $alamat === '') {
                    continue;
                }

                // Jika sel saldo/poin kosong di Excel/CSV, anggap 0
                if (is_string($saldo) && trim($saldo) === '') {
                    $saldo = 0;
                }
                if (is_string($poin) && trim($poin) === '') {
                    $poin = 0;
                }

                if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $this->gagal[] = "Baris {$barisKe}: nama wajib diisi dan email harus valid.";
                    continue;
                }

                if (!is_numeric($saldo) || (float) $saldo < 0 || !is_numeric($poin) || (float) $poin < 0) {
                    $this->gagal[] = "Baris {$barisKe}: saldo atau poin tidak valid.";
                    continue;
                }

                if (User::where('email', $email)->exists()) {
                    $this->gagal[] = "Baris {$barisKe}: email {$email} sudah terdaftar.";
                    continue;
                }

                User::create([
                    'name'     => $name,
                    'email'    => $email,
                    'role'     => 'nasabah',
                    'no_hp'    => $noHp !== '' ? $noHp : null,
                    'alamat'   => $alamat !== '' ? $alamat : null,
                    'saldo'    => (float) $saldo,
                    'poin'     => (int) $poin,
                    'password' => Hash::make($pass !== '' ? $pass : 'ecobank123'),
                ]);

                $this->berhasil++;
            }
        });
    }
}
