<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class KlienController extends Controller
{
    /**
     * Menampilkan daftar Master Klien.
     */
    public function index(): View
    {
        return view('klien.index');
    }

    /**
     * Menampilkan formulir tambah klien baru.
     */
    public function create(): View
    {
        return view('klien.create');
    }

    /**
     * Menampilkan detail klien beserta kontak dan riwayat interaksinya.
     */
    public function show(Request $request, string $kode): View
    {
        $klien = Client::with(['contacts', 'interactions'])
            ->where('code', $kode)
            ->orWhere('id', $kode)
            ->first();

        $tab = $request->query('tab', 'info');
        $kontaks = $klien ? $klien->contacts : collect();
        $interaksis = $klien ? $klien->interactions : collect();
        $picCount = $kontaks->where('type', 'PIC')->count();
        $dirCount = $kontaks->where('type', 'Direktur')->count();

        return view('klien.show', compact(
            'klien',
            'kode',
            'tab',
            'kontaks',
            'interaksis',
            'picCount',
            'dirCount'
        ));
    }

    /**
     * Menampilkan formulir edit data klien.
     */
    public function edit(string $kode): View
    {
        $klien = Client::where('code', $kode)
            ->orWhere('id', $kode)
            ->first();

        return view('klien.edit', compact('klien', 'kode'));
    }

    /**
     * Memperbarui data klien.
     */
    public function update(Request $request, string $kode): RedirectResponse
    {
        $klien = Client::where('code', $kode)
            ->orWhere('id', $kode)
            ->firstOrFail();

        $klien->update([
            'name' => $request->input('nama') ?? $request->input('name') ?? $klien->name,
            'address' => $request->input('alamat') ?? $request->input('address') ?? $klien->address,
            'city' => $request->input('kota') ?? $request->input('city') ?? $klien->city,
            'phone' => $request->input('telp') ?? $request->input('phone') ?? $klien->phone,
            'mobile' => $request->input('hp') ?? $request->input('mobile') ?? $klien->mobile,
            'email' => $request->input('email') ?? $klien->email,
            'status' => in_array($request->input('status'), ['Arsip', 'archived'], true) ? 'archived' : 'active',
        ]);

        return redirect()
            ->route('klien.index')
            ->with('success', 'Data klien berhasil diperbarui.');
    }
}
