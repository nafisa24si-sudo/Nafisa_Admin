<?php

namespace App\Http\Controllers;

use App\Models\Profil;
use Illuminate\Http\Request;

class ProfilController extends Controller
{
    public function index()
    {
        $profil = Profil::all();
        return view('profil.index', compact('profil'));
    }

    public function create()
    {
        return view('profil.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_desa' => 'required',
            'email' => 'required|email|unique:profil,email',
        ]);

        Profil::create($request->all());
        return redirect()->route('profil.index')->with('success', 'Profil berhasil ditambahkan');
    }

    public function edit(Profil $profil)
    {
        return view('profil.edit', compact('profil'));
    }

    public function update(Request $request, Profil $profil)
    {
        $profil->update($request->all());
        return redirect()->route('profil.index')->with('success', 'Profil berhasil diperbarui');
    }

    public function destroy(Profil $profil)
    {
        $profil->delete();
        return redirect()->route('profil.index')->with('success', 'Profil dihapus');
    }
}
