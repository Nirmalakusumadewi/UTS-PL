<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lansia;

class DashboardAdminController extends Controller
{
    public function index()
    {
        $konfirmasi = Lansia::where('status', 'dikonfirmasi')->count();
        $menunggu = Lansia::where('status', 'menunggu')->count();
        $ditolak = Lansia::where('status', 'ditolak')->count();
        $meninggal = Lansia::where('status', 'meninggal')->count();

        $maps = Lansia::all();

        return view('admin.dashboard', compact(
            'konfirmasi',
            'menunggu',
            'ditolak',
            'meninggal',
            'maps'
        ));
    }
}