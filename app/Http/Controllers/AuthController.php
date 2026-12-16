<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (session()->has('user_login')) {
            return redirect('/laporan?menu=dashboard');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        // Daftar akun login (aman tanpa perlu ubah tabel database)
        $akun = [
            'admin' => ['password' => 'admin123', 'nama' => 'Admin Kedai', 'role' => 'Admin'],
            'kasir' => ['password' => 'kasir123', 'nama' => 'Kasir Kedai', 'role' => 'Kasir'],
        ];

        $user =$request->username;
        $pass =$request->password;

        if (isset($akun[$user]) &&$akun[$user]['password'] ===$pass) {
            session([
                'user_login' => true,
                'user_nama'  => $akun[$user]['nama'],
                'user_role'  => $akun[$user]['role'],
            ]);

            return redirect('/laporan?menu=dashboard');
        }

        return back()->with('error', 'Username atau password salah!');
    }

    public function logout(Request $request)
    {
        $request->session()->flush();
        return redirect('/login')->with('success', 'Berhasil logout.');
    }
}