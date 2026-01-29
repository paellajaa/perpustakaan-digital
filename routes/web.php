<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\BukuController;
use App\Http\Controllers\Admin\AnggotaController;
use App\Http\Controllers\PeminjamanController;

Route::get('/', function () { return view('welcome'); });

// --- AKSES SISWA ---
Route::middleware(['auth', 'role:siswa'])->group(function () {
    // Halaman Utama Siswa
    Route::get('/dashboard', function () { return view('dashboard'); })->name('dashboard'); 
    
    // Fitur Peminjaman
    Route::get('/pinjam-buku', [PeminjamanController::class, 'index'])->name('pinjam.index');
    Route::get('/koleksi-saya', [PeminjamanController::class, 'koleksiSaya'])->name('pinjam.koleksi');
    Route::post('/pinjam-proses/{id}', [PeminjamanController::class, 'store'])->name('pinjam.store');
    Route::post('/kembalikan/{id}', [PeminjamanController::class, 'kembalikan'])->name('pinjam.kembalikan');
});

// --- AKSES ADMIN ---
Route::middleware(['auth', 'role:admin'])->group(function () {
    // Dashboard Admin
    Route::get('/admin/dashboard', function () { return view('admin.dashboard'); })->name('admin.dashboard');
    
    // Kelola Data (Buku & Anggota)
    Route::resource('admin/buku', BukuController::class)->names('buku');
    Route::resource('admin/anggota', AnggotaController::class)->names('anggota');
    
    // Kelola Transaksi & ACC
    Route::get('/admin/transaksi', [PeminjamanController::class, 'adminIndex'])->name('admin.transaksi');
    Route::post('/admin/peminjaman/acc/{id}', [PeminjamanController::class, 'accPinjaman'])->name('admin.pinjam.acc');
});

// --- PENGATURAN PROFIL (UMUM) ---
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';