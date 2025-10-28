<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    // Menampilkan form login
    public function index()
    {
        // Jika sudah login, redirect ke dashboard
        if (session()->has('username')) {
            return redirect()->route('dashboard');
        }
        return view('auth.login-form');
    }

    // Proses login
    public function login(Request $request)
    {
        $username = $request->input('username');
        $password = $request->input('password');

        if ($username === 'nafisa' && $password === 'nafisa23') {
            session(['username' => $username]);
            return redirect()->route('dashboard')->with('success', 'Login berhasil!');
        } else {
            return back()->with('error', 'Username atau password salah!');
        }
    }

    // Logout
    public function logout()
    {
        session()->forget('username');
        return redirect('/auth')->with('success', 'Logout berhasil!');
    }
}