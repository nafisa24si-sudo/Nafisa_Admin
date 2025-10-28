<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="{{ asset('admin/assets/css/style.css') }}">
</head>
<body>
    <div class="container-scroller">
        {{-- Header / Navbar --}}
        @include('partials.header')

        {{-- Sidebar --}}
        @include('partials.sidebar')

        {{-- Konten halaman --}}
        <div class="main-panel">
            <div class="content-wrapper">
                @yield('content')
            </div>
        </div>

        {{-- Footer --}}
        @include('partials.footer')
    </div>

    <script src="{{ asset('admin/assets/js/script.js') }}"></script>
</body>
</html>
