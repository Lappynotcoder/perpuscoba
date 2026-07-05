<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>PerpusProdi | Internal System</title>
  <link rel="stylesheet" href="{{ asset('assets/adminlte/plugins/fontawesome-free/css/all.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/adminlte/dist/css/adminlte.min.css') }}">
  @stack('styles')
</head>
<body class="hold-transition {{ Auth::check() ? 'sidebar-mini' : 'login-page' }}">

  @auth
    <div class="wrapper">
      @include('layouts.navbar')
      @include('layouts.sidebar')
      <div class="content-wrapper">
        <div class="container-fluid pt-3">
          @yield('content')
        </div>
      </div>
    </div>
  @else
    <div class="login-page-container d-flex align-items-center justify-content-center" style="min-height: 100vh;">
      @yield('content')
    </div>
  @endauth

  <script src="{{ asset('assets/adminlte/plugins/jquery/jquery.min.js') }}"></script>
  <script src="{{ asset('assets/adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('assets/adminlte/dist/js/adminlte.min.js') }}"></script>
  @stack('scripts')
</body>
</html>