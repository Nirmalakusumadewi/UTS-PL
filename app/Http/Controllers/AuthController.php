<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

// 🔥 TAMBAHAN BARU (JANGAN HAPUS YANG LAMA)
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        // validasi sederhana biar aman
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $data = $request->only('email', 'password');

        if (Auth::attempt($data)) {

            $request->session()->regenerate(); // 🔥 penting biar aman (anti session hijack)

            if (Auth::user()->role == 'admin') {
                return redirect('/admin');
            } else {
                return redirect('/petugas');
            }
        }

        return back()->with('error', 'Email atau password salah');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        // 🔥 bersihkan session biar aman
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }

    // ======================================================
    // 🔥 TAMBAHAN FITUR REGISTER (TIDAK MENGUBAH KODE LAMA)
    // ======================================================

    public function showRegister()
    {
        return view('register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6'
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'petugas'
        ]);

        return redirect('/login')->with('success', 'Akun berhasil dibuat, silakan login');
    }
}