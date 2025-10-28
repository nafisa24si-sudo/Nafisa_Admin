<nav class="navbar default-layout-navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
  <div class="text-center navbar-brand-wrapper d-flex align-items-center justify-content-center">
    <a class="navbar-brand brand-logo" href="{{ route('admin.dashboard') }}">BinaDesa</a>
  </div>
  <div class="navbar-menu-wrapper d-flex align-items-stretch">
    <ul class="navbar-nav navbar-nav-right">
      <li class="nav-item">
        <form action="{{ route('auth.logout') }}" method="POST">
          @csrf
          <button type="submit" class="btn btn-danger btn-sm mt-2">Logout</button>
        </form>
      </li>
    </ul>
  </div>
</nav>
