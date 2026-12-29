<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ReservasiController;
use App\Http\Controllers\TempatController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Route Halaman Pelanggan (dapat diakses tanpa login)
|--------------------------------------------------------------------------
*/
Route::get('/', [TempatController::class, 'beranda']);                 // Beranda & daftar tempat
Route::get('/reservasi', [ReservasiController::class, 'create']);      // Form pemesanan meja
Route::get('/konfirmasi', function () {                                // Cegah akses GET langsung ke konfirmasi
    return redirect('/reservasi');
});
Route::post('/konfirmasi', [ReservasiController::class, 'konfirmasi']); // Validasi & pratinjau pesanan
Route::post('/reservasi', [ReservasiController::class, 'store']);       // Simpan reservasi & pembayaran awal
Route::get('/tiket', [ReservasiController::class, 'tiket']);            // Tampilkan tiket reservasi

/*
|--------------------------------------------------------------------------
| Route Autentikasi Admin (menggunakan AuthController)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'form'])->name('login'); // Form login (named route untuk redirect middleware auth)
    Route::post('/login', [AuthController::class, 'login']);              // Proses login admin
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth'); // Keluar dari sesi admin

/*
|--------------------------------------------------------------------------
| Route Area Admin (seluruhnya dilindungi middleware auth)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    // CRUD pilihan tempat makan
    Route::get('/kelola', [TempatController::class, 'index']);
    Route::get('/tambah', [TempatController::class, 'create']);
    Route::post('/tempat', [TempatController::class, 'store']);
    Route::get('/tempat/{tempat}/edit', [TempatController::class, 'edit']);
    Route::put('/tempat/{tempat}', [TempatController::class, 'update']);
    Route::delete('/tempat/{tempat}', [TempatController::class, 'destroy']);

    // Pengelolaan daftar reservasi & status pembayaran simulasi
    Route::get('/admin/reservasi', [ReservasiController::class, 'index']);
    Route::patch('/admin/reservasi/{reservasi}/konfirmasi', [ReservasiController::class, 'konfirmasiAdmin']);
    Route::patch('/admin/reservasi/{reservasi}/batal', [ReservasiController::class, 'batalkan']);
    Route::patch('/admin/reservasi/{reservasi}/lunas', [ReservasiController::class, 'tandaiLunas']);
});
