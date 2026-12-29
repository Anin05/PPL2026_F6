<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class AuthController extends Controller
{
    /**
     * Menampilkan halaman login.
     */
    public function login(): View
    {
        return view('login');
    }
}
