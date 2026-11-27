<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\TransaksiController;
use App\Models\Layanan;
use App\Models\Transaksi;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// 1. Halaman Depan (Bawaan Laravel / Login)
Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }
    $layanans = Layanan::all();
    return view('welcome', compact('layanans'));
})->name('home');
// 2. Semua halaman aplikasi WAJIB LOGIN
Route::middleware('auth')->group(function () {

    // Halaman Utama Setelah Login (Otomatis sesuai Role)
    Route::get('/dashboard', function () {
        $user = Auth::user();

        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        if ($user->role === 'kasir') {
            return redirect()->route('kasir.dashboard');
        }

        // Khusus role 'user': arahkan ke view/user/index.blade.php
        $layanans   = Layanan::all();
     

        return view('user.index', compact('layanans',));
    })->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // User & Kasir membuat pesanan
    Route::post('/pesan-layanan', [TransaksiController::class, 'store'])->name('user.pesan');

    // Khusus ADMIN (Kelola CRUD Layanan)
    Route::middleware('role:admin')->group(function () {
        Route::get('/admin/dashboard', [LayananController::class, 'index'])->name('admin.dashboard');
        Route::resource('layanan', LayananController::class);
    });

    // Khusus KASIR & ADMIN (Kelola Transaksi)
    Route::middleware('role:kasir,admin')->group(function () {
        Route::get('/kasir/dashboard', [TransaksiController::class, 'index'])->name('kasir.dashboard');
        Route::resource('transaksi', TransaksiController::class);
    });
});

require __DIR__.'/auth.php';