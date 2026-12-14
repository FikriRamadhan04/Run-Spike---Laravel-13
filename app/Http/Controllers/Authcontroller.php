<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Menampilkan Halaman Login
    public function showLogin()
    {
        // Kalau sudah login, tidak perlu melihat form login lagi
        if (Auth::check()) {
            return redirect()->route('products.index');
        }

        return view('auth.login');
    }

    // Memproses data login
    public function login(Request $request)
    {
        $akun = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        // Cek ke database apakah akun cocok
        if (Auth::attempt($akun)) {
            // buat session
            $request->session()->regenerate();
            return redirect()->route('products.index');
        }

        // jika email/password salah kembalikan ke login dengan pesan error
        return back()->withErrors(['login_error' => 'email atau password salah']);
    }

    // Proses Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}