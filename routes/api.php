<?php

use App\Http\Controllers\Api\EcoBankApiController;
use Illuminate\Support\Facades\Route;

Route::post('/register', [EcoBankApiController::class, 'register']);
Route::post('/login', [EcoBankApiController::class, 'login']);
Route::get('/sampah', [EcoBankApiController::class, 'katalogSampah']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/dashboard', [EcoBankApiController::class, 'dashboard']);
    Route::get('/riwayat', [EcoBankApiController::class, 'riwayat']);
    Route::post('/logout', [EcoBankApiController::class, 'logout']);

    Route::post('/transaksi/setor', [EcoBankApiController::class, 'storeSetor']);
    Route::post('/transaksi/tarik', [EcoBankApiController::class, 'storeTarik']);
    Route::post('/transaksi/jual', [EcoBankApiController::class, 'storePenjualan']);
});