@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h4>Tambah Data Profil</h4>
    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('profil.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Nama Desa</label>
                        <input type="text" name="nama_desa" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Kecamatan</label>
                        <input type="text" name="kecamatan" class="form-control">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Kabupaten</label>
                        <input type="text" name="kabupaten" class="form-control">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Provinsi</label>
                        <input type="text" name="provinsi" class="form-control">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Telepon</label>
                        <input type="text" name="telepon" class="form-control">
                    </div>
                    <div class="col-md-12 mb-3">
                        <label>Alamat Kantor</label>
                        <textarea name="alamat_kantor" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Visi</label>
                        <textarea name="visi" class="form-control" rows="2"></textarea>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Misi</label>
                        <textarea name="misi" class="form-control" rows="2"></textarea>
                    </div>
                </div>
                <button class="btn btn-primary">Simpan</button>
                <a href="{{ route('profil.index') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>
@endsection
