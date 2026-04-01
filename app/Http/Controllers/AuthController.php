<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function tampil_login()
    {
        return view('login');
    }

   public function submit_login(Request $request)
{
    $credentials = $request->only('email', 'password');

    if (Auth::attempt($credentials)) {

        $request->session()->regenerate();

        $role = Auth::user()->role;

        if ($role === 'admin') {
            return redirect()->route('admin');
        }

        if ($role === 'pengguna') {
            return redirect()->route('pengguna');
        }

        if ($role === 'peminjam') {
            return redirect()->route('peminjam');
        }
    }

    return back()->with('gagal', 'Email atau Password salah');
}
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}