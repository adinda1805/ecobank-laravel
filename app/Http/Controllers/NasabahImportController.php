<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Imports\NasabahImport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\StreamedResponse;

class NasabahImportController extends Controller
{
    public function downloadTemplate(): StreamedResponse
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Khusus admin.');
        }

        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="template-nasabah-ecobank.csv"',
        ];

        $columns = ['name', 'email', 'no_hp', 'alamat', 'saldo', 'poin', 'password'];

        return response()->stream(function () use ($columns) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, $columns);
            fputcsv($handle, ['Siti Aminah', 'siti@example.com', '081234567890', 'Jl. Melati No. 5', '0', '0', 'ecobank123']);
            fclose($handle);
        }, 200, $headers);
    }

    public function store(Request $request)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Khusus admin.');
        }

        $request->validate([
            'file_nasabah' => ['required', 'file', 'mimes:xlsx,xls,csv', 'max:5120'],
        ]);

        $import = new NasabahImport();
        Excel::import($import, $request->file('file_nasabah'));

        $pesan = "Import selesai: {$import->berhasil} nasabah ditambahkan.";
        if (!empty($import->gagal)) {
            $pesan .= ' Kendala: ' . implode(' | ', $import->gagal);
        }

        return back()->with('status', $pesan);
    }
}