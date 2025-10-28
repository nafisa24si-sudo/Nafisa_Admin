<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Selamat Datang</title>
</head>
<body>
    <h1>Selamat Datang, {{ $username }} 🎉</h1>
    <p>Kamu berhasil login ke sistem profil desa.</p>
    <a href="{{ route('auth.logout') }}">Logout</a>
</body>
</html>
