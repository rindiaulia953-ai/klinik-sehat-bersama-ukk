<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Pasien;

class PasienController extends Controller
{
    public function index()
    {
        // Ambil semua data pasien
        $pasiens = Pasien::all();
        return view('petugas.dashboard', compact('pasiens'));
    }
}