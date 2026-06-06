<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PanganController;
use App\Http\Controllers\ProfileController; // 1. Pastikan Controller Profile di-import

// Akses Publik untuk Warga
Route::get('/', [PanganController::class, 'index'])->name('pangan.index');
Route::get('/dashboard', [PanganController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

// Akses Khusus Akun Peran Pedagang
Route::middleware(['auth', 'role:pedagang'])->group(function () {
    Route::get('/pedagang/input', [PanganController::class, 'createInput'])->name('pedagang.input');
    Route::post('/pedagang/input', [PanganController::class, 'storeInput'])->name('pedagang.store');
});

// 2. Tambahkan Route Profile Bawaan Breeze di bawah ini agar file navigation tidak error
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
