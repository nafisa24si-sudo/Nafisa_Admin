<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Desa</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #e6f3ff, #ffffff);
            margin: 0;
            padding: 0;
        }
        header {
            background: #3498db;
            color: white;
            padding: 20px;
            text-align: center;
        }
        h1, h2 {
            margin: 0;
        }
        main {
            padding: 30px;
            max-width: 1000px;
            margin: 0 auto;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.1);
        }
        th, td {
            padding: 14px 16px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }
        th {
            background: #3498db;
            color: white;
        }
        tr:nth-child(even) {
            background: #f9f9f9;
        }
        a {
            color: #3498db;
            text-decoration: none;
            font-weight: bold;
        }
        a:hover {
            text-decoration: underline;
        }
        footer {
            text-align: center;
            margin: 30px 0;
            color: #555;
        }
        .btn-logout {
            display: inline-block;
            background: #e74c3c;
            color: white;
            padding: 8px 15px;
            border-radius: 8px;
            text-decoration: none;
            margin-bottom: 20px;
        }
        .btn-logout:hover {
            background: #c0392b;
        }
    </style>
</head>
<body>
    <header>
        <h1>📋 Daftar Profil Desa</h1>
    </header>

    <main>
        <div style="text-align:right;">
            <a href="{{ route('auth.logout') }}" class="btn-logout">Logout</a>
        </div>

        <table>
            <tr>
                <th>Nama Desa</th>
                <th>Kecamatan</th>
                <th>Kabupaten</th>
                <th>Provinsi</th>
                <th>Alamat Kantor</th>
                <th>Email</th>
                <th>Telepon</th>
                <th>Aksi</th>
            </tr>
            @foreach ($profils as $profil)
            <tr>
                <td>{{ $profil->nama_desa }}</td>
                <td>{{ $profil->kecamatan }}</td>
                <td>{{ $profil->kabupaten }}</td>
                <td>{{ $profil->provinsi }}</td>
                <td>{{ $profil->alamat_kantor }}</td>
                <td>{{ $profil->email }}</td>
                <td>{{ $profil->telepon }}</td>
                <td><a href="#">Detail</a></td>
            </tr>
            @endforeach
        </table>

        <h2 style="margin-top:40px;">✨ Visi & Misi Desa</h2>
        <table>
            <tr>
                <th>Nama Desa</th>
                <th>Visi</th>
                <th>Misi</th>
