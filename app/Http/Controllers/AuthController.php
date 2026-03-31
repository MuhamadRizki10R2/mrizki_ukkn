<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // 1. Tampilkan Halaman Login
    public function showLogin()
    {
        return view('auth.login');
    }

    // 2. Proses Login
    public function login(Request $request)
    {

        $role = $request->role;

        if ($role == 'admin') {
            if (Auth::guard('admin')->attempt(['username' => $request->username, 'password' => $request->password])) {
                return redirect()->intended('/admin/dashboard');
            }
        } else {
            // LOGIN SISWA - PASTIKAN KUNCI-NYA ADALAH 'nis'
            if (Auth::guard('siswa')->attempt(['nis' => $request->nis, 'password' => $request->password])) {
                return redirect()->intended('/siswa/dashboard');
            }
        }

        return back()->with('error', 'Login Gagal! Periksa kembali NIS/Username dan Password.');
    }

    // 3. Proses Logout
    public function logout()
    {
        Auth::guard('admin')->logout();
        Auth::guard('siswa')->logout();
        return redirect('/login');
    }
}
