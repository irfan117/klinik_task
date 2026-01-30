<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth', 'verified'])->group(function () {
    // Dashboard
    Route::get('/dashboard', function () {
        return view('pages.dashboard.index');
    })->name('dashboard');

    // Pasien
    Route::get('/pasien', function () {
        return view('pages.pasien.index');
    })->name('pasien.index');

    // Antrian
    Route::get('/antrian', function () {
        return view('pages.antrian.index');
    })->name('antrian.index');

    // Rekam Medis
    Route::get('/rekam-medis', function () {
        return view('pages.rekam-medis.index');
    })->name('rekam-medis.index');

    // Obat
    Route::get('/obat', function () {
        return view('pages.obat.index');
    })->name('obat.index');

    // Resep
    Route::get('/resep', function () {
        return view('pages.resep.index');
    })->name('resep.index');

    // Pembayaran
    Route::get('/pembayaran', function () {
        return view('pages.pembayaran.index');
    })->name('pembayaran.index');

    // User Management
    Route::get('/user', function () {
        return view('pages.user.index');
    })->name('user.index');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
