{{-- resources/views/layouts/bethany.blade.php --}}
<!DOCTYPE html>
<html lang="es">

<head>
  @include('partials.head')
</head>

<body class="@yield('body_class', 'index-page')">
  @include('partials.header')
  <main class="main">
    @yield('content')
  </main>
  @include('partials.footer')
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center">
    <i class="bi bi-arrow-up-short"></i>
  </a>
  <div id="preloader"></div>
  @include('partials.scripts')
</body>

</html>