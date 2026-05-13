<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lansia;
use Illuminate\Http\Request;

class LansiaController extends Controller
{
    public function index(Request $request)
    {
        $query = Lansia::query();

        if ($request->search) {
            $query->where('nama', 'like', '%' . $request->search . '%');
        }

        $lansia = $query->get();

        return view('admin.lansia.index', compact('lansia'));
    }

    public function create()
    {
        return view('admin.lansia.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nik' => 'required',
            'nama' => 'required',
            'umur' => 'required|integer',
            'alamat' => 'required',
            'desa' => 'required',
            'kecamatan' => 'required',
            'kabupaten' => 'required',
            'provinsi' => 'required',
        ]);

        Lansia::create([
            'user_id' => auth()->id() ?? 1, // ✔ aman kalau belum login
            'nik' => $request->nik,
            'nama' => $request->nama,
            'umur' => $request->umur,
            'alamat' => $request->alamat,
            'desa' => $request->desa,
            'kecamatan' => $request->kecamatan,
            'kabupaten' => $request->kabupaten,
            'provinsi' => $request->provinsi,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'status' => 'menunggu',
        ]);

        return redirect('/admin/lansia')->with('success', 'Data berhasil ditambahkan');
    }

    public function show($id)
    {
        $lansia = Lansia::findOrFail($id);
        return view('admin.lansia.show', compact('lansia'));
    }

    public function edit($id)
    {
        $lansia = Lansia::findOrFail($id);
        return view('admin.lansia.edit', compact('lansia'));
    }

    public function update(Request $request, $id)
    {
        $lansia = Lansia::findOrFail($id);

        $lansia->update([
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
        ]);

        return redirect('/admin/lansia')->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        Lansia::findOrFail($id)->delete();

        return redirect('/admin/lansia')->with('success', 'Data berhasil dihapus');
    }

    public function verifikasi($id)
    {
        Lansia::findOrFail($id)->update([
            'status' => 'dikonfirmasi'
        ]);

        return redirect('/admin/lansia');
    }

    public function tolak($id)
    {
        Lansia::findOrFail($id)->update([
            'status' => 'ditolak'
        ]);

        return redirect('/admin/lansia');
    }
    
}