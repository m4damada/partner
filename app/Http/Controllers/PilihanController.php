<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Penting untuk memeriksa user

class PilihanController extends Controller
{
    /**
     * Menampilkan halaman pilihan navigasi.
     */
    public function index()
    {
        // Kita tidak perlu mengirim data apa pun,
        // karena logikanya akan ditangani langsung di view.
        return view('pilihan-navigasi');
    }
}