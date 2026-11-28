<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Authcontroller extends Controller
{
    // Menampilkan Halaman Login
public function login(Request $request){
    $akun = $request->validate(
        [
            'email' => 'required|email',
            'password' => 'required'
        ]
    );
    // Cek ke database apakah akun cocok 
    if(Auth::attemp($akun)){
         // buat session
        $request->session()->regenerate();
        return redirect()->route('products.index');
    }
    // jika emial/password salah kembalikan ke login dengan pesan error
    return back()->withErrors(['login_error' => 'email atau password salah']);
}
// Proses Logout
public function logout(request $request){
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenaretToken();
    return redirect()->route('login');
}
}