@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto mt-10 bg-white shadow-lg rounded-lg p-6">
    @if($profil->foto_desa)
        <img src="{{ asset('storage/'.$profil->foto_desa) }}" class="w-full h-64 object-cover rounded-lg mb-4">
    @endif

    <h2 class="text-3xl font-bold text-blue-700 mb-4">{{ $profil->nama_desa }}</h2>
    <p><strong>Alamat Kantor:</strong> {{ $profil->alamat_kantor }}</p>
    <p><strong>Email:</strong> {{ $profil->email }}</p>
    <p><strong>Telepon:</strong> {{ $profil->telepon }}</p>
    <p><strong>Visi:</strong> {{ $profil->visi }}</p>
    <p><strong>Misi:</strong> {{ $profil->misi }}</p>

    <a href="{{ route('profil.index') }}" class="mt-4 inline-block text-blue-600 hover:underline">← Kembali</a>
</div>
@endsection
