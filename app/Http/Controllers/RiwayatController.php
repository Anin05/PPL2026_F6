<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class RiwayatController extends Controller
{
    /**
     * Menampilkan daftar Riwayat Interaksi.
     */
    public function index(): View
    {
        return view('riwayat.index');
    }

    /**
     * Menampilkan formulir catat interaksi baru.
     */
    public function create(): View
    {
        return view('riwayat.create');
    }
}
