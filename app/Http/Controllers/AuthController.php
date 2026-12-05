<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Menampilkan halaman login
    public function showLogin()
    {
        return view('auth.login');
    }

    // Memproses login
    public function login(Request $request)
    {
        // Memeriksa input yang dimasukkan
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        // Memeriksa email dan password
        if (Auth::attempt($credentials)) {

            // Memperbarui session login
            $request->session()->regenerate();

            // Mengambil data user yang sedang login
            $user = Auth::user();

            // Mengarahkan pengguna berdasarkan role
            if ($user->role == 'mahasiswa') {
                return redirect('/mahasiswa/dashboard');

            } elseif ($user->role == 'dosen_pa') {
                return redirect('/dosen-pa/dashboard');

            } elseif ($user->role == 'admin') {
                return redirect('/admin/dashboard');

            } elseif ($user->role == 'prodi') {
                return redirect('/prodi/dashboard');
            }

            // Jika role tidak dikenali
            Auth::logout();

            return redirect('/login')->withErrors(['email' => 'Role akun tidak dikenali.']);
        }

        // Jika email atau pw salah
        return back()->withErrors([
            'email' => 'Email atau password yang dimasukkan salah.'])->onlyInput('email');
    }
}

