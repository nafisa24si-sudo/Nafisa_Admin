<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\KategoriBeritaController;
use App\Http\Controllers\BeritaController;
use Illuminate\Support\Facades\Route;

// Rute Auth
Route::get('/auth', [AuthController::class, 'index'])->name('auth.login.form');
Route::post('/auth/login', [AuthController::class, 'login'])->name('auth.login');
Route::get('/auth/logout', [AuthController::class, 'logout'])->name('auth.logout');

// Rute Dashboard (Protected)
Route::get('/dashboard', function () {
    if (!session()->has('username')) {
        return redirect()->route('auth.login.form')->with('error', 'Silakan login terlebih dahulu!');
    }
    return view('dashboard');
})->name('dashboard');

// Rute Profil Desa (Protected)
Route::get('/profil', function () {
    if (!session()->has('username')) {
        return redirect()->route('auth.login.form')->with('error', 'Silakan login terlebih dahulu!');
    }
    return app(ProfilController::class)->index();
})->name('profil.index');

// Redirect root to dashboard if authenticated, otherwise to login
Route::get('/', function () {
    return session()->has('username') ? redirect()->route('dashboard') : redirect()->route('auth.login.form');



Route::resource('profil', ProfilController::class);
Route::resource('kategori-berita', KategoriBeritaController::class);
Route::resource('berita', BeritaController::class);

});