<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Lansia;

class DashboardPetugasController extends Controller
{
    public function index()
    {
        return view('petugas.dashboard', [
            'menunggu' => Lansia::where('status', 'menunggu')->count(),
            'dikonfirmasi' => Lansia::where('status', 'dikonfirmasi')->count(),
            'ditolak' => Lansia::where('status', 'ditolak')->count(),
            'meninggal' => Lansia::where('status', 'meninggal')->count(),

            // PENTING UNTUK MAP
            'maps' => Lansia::all()
        ]);
    }
}