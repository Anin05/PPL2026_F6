<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    /**
     * Menampilkan halaman utama dashboard CRM.
     */
    public function index(): View
    {
        return view('dashboard');
    }
}
