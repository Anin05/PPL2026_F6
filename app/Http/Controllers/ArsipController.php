<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class ArsipController extends Controller
{
    /**
     * Menampilkan daftar klien yang diarsipkan.
     */
    public function index(): View
    {
        return view('arsip.index');
    }
}
