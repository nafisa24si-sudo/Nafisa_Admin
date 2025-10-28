@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h4>Edit Data Profil</h4>
    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('profil.update', $profil->id) }}" method="POST">
                @csrf @method('PUT')
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Nama Desa</label>
                        <input type="text" name="nama_desa" value="{{ $profil->nama_desa }}" class="form-control">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Kecamatan</label>
                        <input type="text" name="kecamatan" value="{{ $profil->kecamatan }}" class="form-control">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Kabupaten</label>
                        <input type="text" name="kabupaten" value="{{ $profil->kabupaten }}" class="form-control">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Provinsi</label>
                        <input type="text" name="provinsi" value="{{ $profil->provinsi }}" class="form-control">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Email</label>
                        <input type="email" name="email" value="{{ $profil->email }}" class="form-control">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Telepon</label>
                        <input type="text" name="telepon" value="{{ $profil->telepon }}" class="form-control">
                    </div>
                    <div class="col-md-12 mb-3">
                        <label>Alamat Kantor</label>
                        <textarea name="alamat_kantor" class="form-control" rows="2">{{ $profil->alamat_kantor }}</textarea>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Visi</label>
                        <textarea name="visi" class="form-control" rows="2">{{ $profil->visi }}</textarea>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Misi</label>
                        <textarea name="misi" class="form-control" rows="2">{{ $profil->misi }}</textarea>
                    </div>
                </div>
                <button class="btn btn-warning">Update</button>
                <a href="{{ route('profil.index') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>
@endsection
