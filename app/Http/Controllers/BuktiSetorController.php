<?php

namespace App\Http\Controllers;

use App\Models\TransaksiSetor;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

class BuktiSetorController extends Controller
{
    public function cetakPdf($id)
    {
        $setor = TransaksiSetor::with(['nasabah', 'sampah', 'admin'])->findOrFail($id);
        $user  = Auth::user();

        if ($user->role === 'nasabah' && $setor->user_id !== $user->id) {
            abort(403, 'Anda tidak berhak mengakses bukti setor ini.');
        }

        $pdf = Pdf::loadView('pdf.bukti-setor', compact('setor'))
            ->setPaper('a6', 'portrait');

        return $pdf->stream('bukti-setor-' . $setor->kode_transaksi . '.pdf');
    }
}