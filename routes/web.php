<?php

use App\Http\Controllers\ArsipController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KlienController;
use App\Http\Controllers\KontakController;
use App\Http\Controllers\RiwayatController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

// Autentikasi
Route::get('/login', [AuthController::class, 'login'])->name('login');

// Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// Master Klien
Route::get('/klien', [KlienController::class, 'index'])->name('klien.index');
Route::get('/klien/tambah', [KlienController::class, 'create'])->name('klien.create');
Route::get('/klien/{kode}', [KlienController::class, 'show'])->name('klien.show');
Route::get('/klien/{kode}/edit', [KlienController::class, 'edit'])->name('klien.edit');
Route::put('/klien/{kode}', [KlienController::class, 'update'])->name('klien.update');

// Kontak Klien
Route::get('/kontak', [KontakController::class, 'index'])->name('kontak.index');
Route::get('/kontak/tambah', [KontakController::class, 'create'])->name('kontak.create');
Route::get('/kontak/{id}/edit', [KontakController::class, 'edit'])->name('kontak.edit');

// Riwayat Interaksi
Route::get('/riwayat', [RiwayatController::class, 'index'])->name('riwayat.index');
Route::get('/riwayat/tambah', [RiwayatController::class, 'create'])->name('riwayat.create');

// Arsip
Route::get('/arsip', [ArsipController::class, 'index'])->name('arsip.index');
