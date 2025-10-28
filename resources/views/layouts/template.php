<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title') - Bina Desa</title>

  <!-- Vendor CSS -->
  <link rel="stylesheet" href="{{ asset('tamplate/vendors/mdi/css/materialdesignicons.min.css') }}">
  <link rel="stylesheet" href="{{ asset('tamplate/vendors/css/vendor.bundle.base.css') }}">

  <!-- Template CSS -->
  <link rel="stylesheet" href="{{ asset('tamplate/css/style.css') }}">
  <link rel="shortcut icon" href="{{ asset('tamplate/images/favicon.png') }}" />
</head>

<body>
  <div class="container-scroller">

    {{-- Header --}}
    @include('partials.header')

    <div class="container-fluid page-body-wrapper">

      {{-- Sidebar --}}
      @include('partials.sidebar')

      {{-- Konten utama --}}
      <div class="main-panel">
        <div class="content-wrapper">
          @yield('content')
        </div>

        {{-- Footer --}}
        @include('partials.footer')
      </div>
    </div>
  </div>

  <!-- JS -->
  <script src="{{ asset('tamplate/vendors/js/vendor.bundle.base.js') }}"></script>
  <script src="{{ asset('tamplate/js/off-canvas.js') }}"></script>
  <script src="{{ asset('tamplate/js/hoverable-collapse.js') }}"></script>
  <script src="{{ asset('tamplate/js/misc.js') }}"></script>
  <script src="{{ asset('tamplate/js/dashboard.js') }}"></script>
</body>
</html>
