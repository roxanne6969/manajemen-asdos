<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Show the admin home page.
     */
    public function adminHome(): View
    {
        return view('dashboard.admin');
    }

    /**
     * Show the dosen home page.
     */
    public function dosenHome(): View
    {
        return view('dashboard.dosen');
    }

    /**
     * Show the mahasiswa home page.
     */
    public function mahasiswaHome(): View
    {
        return view('dashboard.mahasiswa');
    }
}
