<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ClientController;

Route::redirect('/', '/dashboard');
Route::view('/login', 'login')->name('login');
Route::view('/dashboard', 'dashboard')->name('dashboard');

// Rute Website Klien (Blade Views)
Route::view('/klien', 'klien.index')->name('klien.index');
Route::view('/klien/tambah', 'klien.create')->name('klien.create');
Route::get('/klien/{kode}', [ClientController::class, 'showWeb'])->name('klien.show');

Route::get('/klien/{kode}/edit', [ClientController::class, 'edit'])->name('klien.edit');
Route::put('/klien/{clientId}', [ClientController::class, 'update'])->name('klien.update');

// TAMBAHKAN DUA RUTE INI:
Route::post('/klien/{clientId}/arsipkan', [ClientController::class, 'updateStatus'])->name('klien.arsipkan');
Route::post('/klien/{clientId}/pulihkan', [ClientController::class, 'updateStatus'])->name('klien.pulihkan');

Route::view('/kontak', 'kontak.index')->name('kontak.index');
Route::view('/kontak/tambah', 'kontak.create')->name('kontak.create');
Route::get('/kontak/{id}/edit', fn ($id) => view('kontak.edit', compact('id')))->name('kontak.edit');

Route::view('/riwayat', 'riwayat.index')->name('riwayat.index');
Route::view('/riwayat/tambah', 'riwayat.create')->name('riwayat.create');

Route::view('/arsip', 'arsip.index')->name('arsip.index');