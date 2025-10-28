<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BeritaController extends Controller
{
    public function index()
    {
        $berita = [
            ['judul' => 'Pembangunan Jalan Baru', 'penulis' => 'Admin Desa', 'status' => 'Publikasi', 'terbit_at' => '2025-10-15'],
            ['judul' => 'Gotong Royong Bersama', 'penulis' => 'Sekretaris Desa', 'status' => 'Publikasi', 'terbit_at' => '2025-09-25']
        ];

        return view('berita.index', compact('berita'));
    }
}
