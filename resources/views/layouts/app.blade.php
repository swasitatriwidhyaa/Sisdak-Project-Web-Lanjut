<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title','SISDAK')</title>
  <!-- Bootstrap 5 CDN (cepat) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background:#f5f7fb; }
    .sidebar { width:240px; }
    .card-blue { background: linear-gradient(90deg,#1e63d6,#2756b6); color:white; }
  </style>
</head>
<body>
  <div class="d-flex">
    <!-- Sidebar -->
    <aside class="sidebar bg-white border-end vh-100 p-3">
      <h5 class="text-primary">ORMAWA FMIPA</h5>
      <ul class="nav flex-column mt-4">
        <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Verifikasi Kegiatan</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Kalender Kegiatan</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Data ORMAWA</a></li>
        <li class="nav-item"><a class="nav-link" href="#">Laporan</a></li>
      </ul>
    </aside>

    <!-- Main -->
    <div class="flex-grow-1">
      <!-- Topbar -->
      <nav class="navbar navbar-expand bg-white border-bottom">
        <div class="container-fluid">
          <span class="navbar-brand mb-0 h1">@yield('page_title','')</span>
          <div class="d-flex align-items-center">
            <span class="me-3">{{ auth()->user()->name ?? 'Tamu' }}</span>
            <form method="POST" action="{{ route('logout') }}">
              @csrf
              <button class="btn btn-outline-secondary btn-sm">Logout</button>
            </form>
          </div>
        </div>
      </nav>

      <div class="container-fluid p-4">
        @yield('content')
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  @stack('scripts')
</body>
</html>
