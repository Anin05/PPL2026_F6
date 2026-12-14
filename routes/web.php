<?php

use Illuminate\Support\Facades\Route;
use App\Models\Client;
use Illuminate\Http\Request;

Route::redirect('/', '/dashboard');
Route::view('/login', 'login')->name('login');
Route::view('/dashboard', 'dashboard')->name('dashboard');

// Master Klien
Route::view('/klien', 'klien.index')->name('klien.index');
Route::view('/klien/tambah', 'klien.create')->name('klien.create');

Route::get('/klien/{kode}', function ($kode) {
    $klien = Client::with(['contacts', 'interactions'])
        ->where('code', $kode)
        ->orWhere('id', $kode)
        ->first();
    $tab = request('tab', 'info');
    $kontaks = $klien ? $klien->contacts : collect();
    $interaksis = $klien ? $klien->interactions : collect();
    $picCount = $kontaks->where('type', 'PIC')->count();
    $dirCount = $kontaks->where('type', 'Direktur')->count();
    return view('klien.show', compact('klien', 'kode', 'tab', 'kontaks', 'interaksis', 'picCount', 'dirCount'));
})->name('klien.show');

Route::get('/klien/{kode}/edit', function ($kode) {
    $klien = Client::where('code', $kode)->orWhere('id', $kode)->first();
    return view('klien.edit', compact('klien', 'kode'));
})->name('klien.edit');

Route::put('/klien/{kode}', function (Request $request, $kode) {
    $klien = Client::where('code', $kode)->orWhere('id', $kode)->firstOrFail();
    $klien->update([
        'name' => $request->input('nama') ?? $request->input('name') ?? $klien->name,
        'address' => $request->input('alamat') ?? $request->input('address') ?? $klien->address,
        'city' => $request->input('kota') ?? $request->input('city') ?? $klien->city,
        'phone' => $request->input('telp') ?? $request->input('phone') ?? $klien->phone,
        'mobile' => $request->input('hp') ?? $request->input('mobile') ?? $klien->mobile,
        'email' => $request->input('email') ?? $klien->email,
        'status' => in_array($request->input('status'), ['Arsip', 'archived']) ? 'archived' : 'active',
    ]);
    return redirect()->route('klien.index')->with('success', 'Data klien berhasil diperbarui.');
})->name('klien.update');

// Kontak Klien
Route::view('/kontak', 'kontak.index')->name('kontak.index');
Route::view('/kontak/tambah', 'kontak.create')->name('kontak.create');
Route::get('/kontak/{id}/edit', fn ($id) => view('kontak.edit', compact('id')))->name('kontak.edit');

// Riwayat Interaksi
Route::view('/riwayat', 'riwayat.index')->name('riwayat.index');
Route::view('/riwayat/tambah', 'riwayat.create')->name('riwayat.create');

// Arsip
Route::view('/arsip', 'arsip.index')->name('arsip.index');
