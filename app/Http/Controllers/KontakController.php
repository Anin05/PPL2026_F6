<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class KontakController extends Controller
{
    /**
     * Menampilkan daftar Kontak Klien.
     */
    public function index(): View
    {
        return view('kontak.index');
    }

    /**
     * Menampilkan formulir tambah kontak baru.
     */
    public function create(): View
    {
        return view('kontak.create');
    }

    /**
     * Menampilkan formulir edit kontak.
     */
    public function edit(string $id): View
    {
        return view('kontak.edit', compact('id'));
    }
}
