<nav class="navbar navbar-expand-lg navbar-dark py-3 sticky-top shadow-sm" style="background-color: #066382;">
    <div class="container">
        {{-- Brand Logo (Senada dengan Landing Page) --}}
        <a class="navbar-brand fw-bold fs-4 d-flex align-items-center gap-2" href="{{ route('user.dashboard') }}">
            <span class="bg-white rounded-circle d-inline-flex align-items-center justify-content-center"
                style="width: 38px; height: 38px; color: #066382;">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 512 512">
                    <path d="M226.5 92.9c14.3 42.9-.3 86.2-32.6 96.8s-70.1-15.6-84.4-58.5s.3-86.2 32.6-96.8s70.1 15.6 84.4 58.5zM100.4 198.6c18.9 32.4 14.3 70.1-10.2 84.1s-59.7-.9-78.5-33.3S-2.7 179.3 21.8 165.3s59.7 .9 78.5 33.3zM69.2 401.2C121.6 259.9 214.7 224 256 224s134.4 35.9 186.8 177.2c3.6 9.7 5.2 20.1 5.2 30.5v1.6c0 25.8-20.9 46.7-46.7 46.7c-11.5 0-22.9-1.4-34-4.2l-88-22c-15.3-3.8-31.3-3.8-46.6 0l-88 22c-11.1 2.8-22.5 4.2-34 4.2C84.9 480 64 459.1 64 433.3v-1.6c0-10.4 1.6-20.8 5.2-30.5zM421.8 282.7c-24.5-14-29.1-51.7-10.2-84.1s54-47.3 78.5-33.3s29.1 51.7 10.2 84.1s-54 47.3-78.5 33.3zM310.1 189.7c-32.3-10.6-46.9-53.9-32.6-96.8s52.1-69.1 84.4-58.5s46.9 53.9 32.6 96.8s-52.1 69.1-84.4 58.5z" />
                </svg>
            </span>
            <span>KHP <span style="color: #38e4ff;">VET</span></span>
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarUserMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarUserMenu">
            {{-- Menu Navigasi Customer di Tengah --}}
            <ul class="navbar-nav mx-auto gap-lg-2 my-3 my-lg-0 fw-medium">
                <li class="nav-item">
                    <a href="{{ route('user.dashboard') }}"
                        class="nav-link px-3 py-2 rounded-pill d-inline-flex align-items-center gap-2 {{ request()->routeIs('user.dashboard') ? 'bg-white fw-bold shadow-sm' : 'text-white' }}"
                        style="{{ request()->routeIs('user.dashboard') ? 'color: #066382;' : '' }}">
                        <i class="bi bi-grid-fill"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('user.hewan.index') }}"
                        class="nav-link px-3 py-2 rounded-pill d-inline-flex align-items-center gap-2 {{ request()->routeIs('user.hewan.*') ? 'bg-white fw-bold shadow-sm' : 'text-white' }}"
                        style="{{ request()->routeIs('user.hewan.*') ? 'color: #066382;' : '' }}">
                        <i class="bi bi-heart-pulse"></i>
                        <span>Hewan Saya</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('user.booking.index') }}"
                        class="nav-link px-3 py-2 rounded-pill d-inline-flex align-items-center gap-2 {{ request()->routeIs('user.booking.*') ? 'bg-white fw-bold shadow-sm' : 'text-white' }}"
                        style="{{ request()->routeIs('user.booking.*') ? 'color: #066382;' : '' }}">
                        <i class="bi bi-calendar-check"></i>
                        <span>Booking</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('user.riwayat') }}"
                        class="nav-link px-3 py-2 rounded-pill d-inline-flex align-items-center gap-2 {{ request()->routeIs('user.riwayat') ? 'bg-white fw-bold shadow-sm' : 'text-white' }}"
                        style="{{ request()->routeIs('user.riwayat') ? 'color: #066382;' : '' }}">
                        <i class="bi bi-file-earmark-text"></i>
                        <span>Riwayat</span>
                    </a>
                </li>
            </ul>

            {{-- Info Akun & Tombol Log Out di Kanan --}}
            <div class="d-flex align-items-center gap-2">
                <div class="d-flex align-items-center rounded-pill px-3 py-1"
                    style="background-color: #044358; border: 1px solid #00b4d8;">
                    <span class="text-white small fw-semibold pe-2 d-inline-flex align-items-center gap-1">
                        <i class="bi bi-person-circle" style="color: #38e4ff;"></i>
                        {{ Auth::user()->nama ?? Auth::user()->name ?? 'Customer' }}
                    </span>
                    <span class="text-info">|</span>
                    <form action="{{ route('logout') }}" method="POST" class="d-inline m-0">
                        @csrf
                        <button type="submit"
                            class="btn btn-link text-warning text-decoration-none small fw-semibold ps-2 pe-0 py-0 d-inline-flex align-items-center gap-1">
                            <i class="bi bi-box-arrow-right"></i> Log Out
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</nav>