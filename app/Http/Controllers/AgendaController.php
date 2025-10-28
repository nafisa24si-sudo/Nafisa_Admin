<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AgendaController extends Controller
{
    public function index()
    {
        $agenda = [
            ['judul' => 'Musyawarah Desa', 'lokasi' => 'Balai Desa', 'tanggal_mulai' => '2025-11-01', 'tanggal_selesai' => '2025-11-01', 'penyelenggara' => 'Pemdes Sukamaju']
        ];

        return view('agenda.index', compact('agenda'));
    }
}
