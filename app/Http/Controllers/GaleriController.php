<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GaleriController extends Controller
{
    public function index()
    {
        $galeri = [
            ['judul' => 'Kegiatan Gotong Royong', 'deskripsi' => 'Warga membersihkan lingkungan desa.'],
            ['judul' => 'Pembangunan Balai Desa', 'deskripsi' => 'Proses pembangunan balai desa baru.']
        ];

        return view('galeri.index', compact('galeri'));
    }
}
