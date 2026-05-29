<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\AuthController;
use App\Models\Buku;
use App\Models\Anggota;
use App\Models\Transaksi;

// Auth routes
Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate']);
Route::get('/register', [AuthController::class, 'register'])->name('register');
Route::post('/register', [AuthController::class, 'store']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Dashboard
Route::get('/dashboard', function () {
    return view('dashboard', [
        'totalBuku' => Buku::sum('stok'),
        'totalAnggota' => Anggota::count(),
        'totalTransaksi' => Transaksi::count(),
    ]);
})->middleware('auth')->name('dashboard');

// ============ ROUTE UNTUK USER (PEMINJAMAN & PENGEMBALIAN) ============
Route::middleware(['auth'])->group(function () {
    Route::get('/peminjaman', [TransaksiController::class, 'peminjaman'])->name('peminjaman');
    Route::post('/pinjam', [TransaksiController::class, 'pinjam'])->name('pinjam.proses');
    Route::get('/pengembalian', [TransaksiController::class, 'pengembalian'])->name('pengembalian');
    Route::post('/cari', [TransaksiController::class, 'cari'])->name('pengembalian.cari');
    Route::post('/kembalikan/{id}', [TransaksiController::class, 'kembalikan'])->name('kembalikan.proses');
    Route::get('/peminjaman/create', [TransaksiController::class, 'create'])->name('peminjaman.create');
    Route::post('/peminjaman/store', [TransaksiController::class, 'store'])->name('peminjaman.store');
});

// ============ ROUTE UNTUK ADMIN (CRUD) ============
Route::resource('buku', BukuController::class)->middleware('auth');
Route::resource('anggota', AnggotaController::class)->middleware('auth');
Route::resource('transaksi', TransaksiController::class)->middleware('auth');

// Redirect root
Route::get('/', function () {
    return redirect()->route('login');
});
