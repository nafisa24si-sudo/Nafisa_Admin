<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Profil Desa</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-b from-blue-100 to-white min-h-screen font-sans">
    <nav class="bg-blue-700 text-white p-4 shadow-lg flex justify-between items-center">
        <h1 class="text-2xl font-bold">🌾 Sistem Profil Desa</h1>
        <div class="space-x-4">
            <a href="{{ route('dashboard') }}" class="hover:underline">Dashboard</a>
            <a href="{{ route('profil.index') }}" class="hover:underline">Profil Desa</a>
            <a href="{{ route('login') }}" class="hover:underline">Logout</a>
        </div>
    </nav>

    <div class="p-8">
        @yield('content')
    </div>

    <footer class="bg-blue-700 text-white text-center py-3 mt-10">
        &copy; 2025 Sistem Profil Desa. Semua Hak Dilindungi 🌿
    </footer>
</body>
</html>

