<?php

use App\Http\Controllers\AuthNasabahController;
use App\Http\Controllers\BuktiSetorController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\NasabahImportController;
use App\Http\Controllers\TransaksiController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect()->route('login'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthNasabahController::class, 'showAuthForm'])->name('login');
    Route::post('/login', [AuthNasabahController::class, 'login'])->name('login.post');
});

Route::post('/register-nasabah', [AuthNasabahController::class, 'register'])->name('nasabah.register');

Route::middleware(['auth'])->group(function () {
    Route::post('/logout', [AuthNasabahController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::post('/transaksi/setor', [TransaksiController::class, 'storeSetor'])->name('transaksi.setor');
    Route::post('/transaksi/tarik', [TransaksiController::class, 'storeTarik'])->name('transaksi.tarik');
    Route::post('/transaksi/jual', [TransaksiController::class, 'storePenjualan'])->name('transaksi.jual');

    Route::get('/transaksi/{id}/bukti-pdf', [BuktiSetorController::class, 'cetakPdf'])
        ->name('transaksi.bukti-pdf');

    Route::get('/nasabah/template-csv', [NasabahImportController::class, 'downloadTemplate'])
        ->name('nasabah.template');
    Route::post('/nasabah/import', [NasabahImportController::class, 'store'])
        ->name('nasabah.import');

    Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');
    Route::get('/chat/messages', [ChatController::class, 'messages'])->name('chat.messages');
    Route::post('/chat/send', [ChatController::class, 'send'])->name('chat.send');
});