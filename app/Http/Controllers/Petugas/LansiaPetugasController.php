<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\Lansia;

class LansiaPetugasController extends Controller
{
    public function index()
    {
        $lansia = Lansia::all();

        return view('petugas.lansia.index', compact('lansia'));
    }
}