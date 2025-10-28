<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class KategoriBeritaController extends Controller
{
    public function index()
    {
        $kategori = [
            ['id' => 1, 'nama' => 'Pemerintahan', 'slug' => 'pemerintahan', 'deskripsi' => 'Informasi pemerintahan desa'],
            ['id' => 2, 'nama' => 'Kegiatan', 'slug' => 'kegiatan', 'deskripsi' => 'Berita kegiatan masyarakat']
        ];

        return view('berita.kategori', compact('kategori'));
    }
}
