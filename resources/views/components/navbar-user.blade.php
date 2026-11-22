<nav class="navbar navbar-expand-lg navbar-dark shadow-sm sticky-top" style="background: linear-gradient(90deg, #005f73 0%, #0a9396 100%);">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="{{ route('user.dashboard') }}">
            <span class="bg-white text-dark rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 34px; height: 34px;">🐾</span>
            <span>KHP VET</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarUser">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarUser">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-lg-3">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('user.dashboard') ? 'active fw-semibold border-bottom border-2 border-white' : '' }}" href="{{ route('user.dashboard') }}">
                        Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('user.hewan.*') ? 'active fw-semibold border-bottom border-2 border-white' : '' }}" href="#">
                        Hewan Saya
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('user.booking.*') ? 'active fw-semibold border-bottom border-2 border-white' : '' }}" href="#">
                        Booking
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('user.riwayat') ? 'active fw-semibold border-bottom border-2 border-white' : '' }}" href="#">
                        Riwayat
                    </a>
                </li>
            </ul>

            <div class="dropdown">
                <button class="btn btn-light btn-sm rounded-pill px-3 fw-semibold dropdown-toggle text-dark" type="button" data-bs-toggle="dropdown">
                    Halo, {{ Auth::user()->nama_lengkap ?? 'User' }}
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                    <li><a class="dropdown-item" href="{{ route('home') }}">Ke Halaman Utama</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger fw-semibold">Log Out</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</nav>