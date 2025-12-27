<!doctype html>
<html lang="id" data-bs-theme="light">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title','Admin')</title>

  <!-- Bootstrap & FA -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet"/>

  <style>
    body { background:#f6f7fb; }
    .container-narrow { max-width: 1200px; }
    .table-nowrap td, .table-nowrap th { white-space: nowrap; }
    .avatar-sm { width:40px; height:40px; object-fit:cover; border-radius:50%; }
    .card-header { background:#fff; }
    .btn-icon { width:34px; height:34px; display:inline-flex; align-items:center; justify-content:center; padding:0; }
    .form-control, .form-select { border-radius:.6rem; }
    .sticky-actions { position:sticky; right:0; background:linear-gradient(90deg, rgba(255,255,255,0), #fff 30%); }
  </style>
</head>
<body>
  <nav class="navbar navbar-expand-lg bg-white border-bottom mb-4">
    <div class="container container-narrow">
      <a class="navbar-brand fw-semibold" href="{{ route('admin.vcards.index') }}">
        <i class="fa-solid fa-id-card-clip me-2"></i>VCards Admin
      </a>
    </div>
  </nav>

  <div class="container container-narrow">
    @if(session('ok'))
      <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('ok') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    @endif
    @yield('content')
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // enable tooltips
    document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => new bootstrap.Tooltip(el));
  </script>
</body>
</html>
