<nav class="sidebar sidebar-offcanvas" id="sidebar">
  <ul class="nav">
    <li class="nav-item nav-profile">
      <a href="{{ route('admin.dashboard') }}" class="nav-link">
        <div class="nav-profile-text d-flex flex-column">
          <span class="font-weight-bold mb-2">Admin Desa</span>
          <span class="text-secondary text-small">Dashboard</span>
        </div>
      </a>
    </li>
    <li class="nav-item">
      <a class="nav-link" href="{{ route('profil.index') }}">
        <span class="menu-title">Profil Desa</span>
        <i class="mdi mdi-home menu-icon"></i>
      </a>
    </li>
    <li class="nav-item">
      <a class="nav-link" href="{{ route('kategori-berita.index') }}">
        <span class="menu-title">Kategori Berita</span>
        <i class="mdi mdi-folder menu-icon"></i>
      </a>
    </li>
    <li class="nav-item">
      <a class="nav-link" href="{{ route('berita.index') }}">
        <span class="menu-title">Berita</span>
        <i class="mdi mdi-newspaper menu-icon"></i>
      </a>
    </li>
    <li class="nav-item">
      <a class="nav-link" href="{{ route('agenda.index') }}">
        <span class="menu-title">Agenda</span>
        <i class="mdi mdi-calendar menu-icon"></i>
      </a>
    </li>
    <li class="nav-item">
      <a class="nav-link" href="{{ route('galeri.index') }}">
        <span class="menu-title">Galeri</span>
        <i class="mdi mdi-image-album menu-icon"></i>
      </a>
    </li>
  </ul>
</nav>
