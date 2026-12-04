  {{-- resources/views/partials/header.blade.php --}}
  <header id="header" class="header d-flex align-items-center fixed-top">
    <div class="header-container container-fluid container-xl position-relative d-flex align-items-center justify-content-end">

      <a href="{{ route('home') }}" class="logo d-flex align-items-center me-auto">
        <h1 class="sitename">Bethany</h1>
      </a>

      <nav id="navmenu" class="navmenu">
        <ul>
          <li><a href="{{ route('home') }}#hero" class="active">Inicio</a></li>
          <li><a href="{{ route('home') }}#about">Nosotros</a></li>
          <li><a href="{{ route('home') }}#services">Servicios</a></li>
          <li><a href="{{ route('home') }}#portfolio">Portafolio</a></li>
          <li><a href="{{ route('home') }}#team">Equipo</a></li>
          <li><a href="{{ route('home') }}#contact">Contacto</a></li>
        </ul>
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>

      <a class="btn-getstarted" href="{{ route('home') }}#about">Comenzar</a>

    </div>
  </header>
