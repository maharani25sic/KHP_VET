<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard User') - KHP VET</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f8f9; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .card-stat-blue { border-left: 5px solid #0a9396; }
        .card-stat-green { border-left: 5px solid #2a9d8f; }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">

    {{-- Top Navbar Customer --}}
    <x-navbar-user />

    {{-- Area Konten Utama --}}
    <main class="container py-4 py-lg-5 flex-grow-1">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show rounded-3" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </main>

    {{-- Footer Simpel (Persis Landing Page) --}}
    <footer class="text-white text-center py-4 mt-auto" style="background-color: #044358;">
        <div class="container">
            <h6 class="fw-bold mb-1" style="letter-spacing: 0.5px;">KHP VET CLINIC</h6>
            <p class="small text-white-50 mb-0">&copy; 2026 KHP VET. Trusted Care For Your Pet.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>