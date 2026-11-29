<aside class="d-flex flex-column flex-shrink-0 p-3 text-white shadow"
    style="width: 260px; min-height: 100vh; background: linear-gradient(180deg, #005f73 0%, #0a9396 100%);">
    <a href="{{ route('admin.dashboard') }}"
        class="d-flex align-items-center mb-3 text-white text-decoration-none gap-2 px-2">
        <span class="bg-white rounded-circle d-inline-flex align-items-center justify-content-center"
            style="width: 36px; height: 36px; color: #005f73;">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 512 512">
                <path
                    d="M226.5 92.9c14.3 42.9-.3 86.2-32.6 96.8s-70.1-15.6-84.4-58.5s.3-86.2 32.6-96.8s70.1 15.6 84.4 58.5zM100.4 198.6c18.9 32.4 14.3 70.1-10.2 84.1s-59.7-.9-78.5-33.3S-2.7 179.3 21.8 165.3s59.7 .9 78.5 33.3zM69.2 401.2C121.6 259.9 214.7 224 256 224s134.4 35.9 186.8 177.2c3.6 9.7 5.2 20.1 5.2 30.5v1.6c0 25.8-20.9 46.7-46.7 46.7c-11.5 0-22.9-1.4-34-4.2l-88-22c-15.3-3.8-31.3-3.8-46.6 0l-88 22c-11.1 2.8-22.5 4.2-34 4.2C84.9 480 64 459.1 64 433.3v-1.6c0-10.4 1.6-20.8 5.2-30.5zM421.8 282.7c-24.5-14-29.1-51.7-10.2-84.1s54-47.3 78.5-33.3s29.1 51.7 10.2 84.1s-54 47.3-78.5 33.3zM310.1 189.7c-32.3-10.6-46.9-53.9-32.6-96.8s52.1-69.1 84.4-58.5s46.9 53.9 32.6 96.8s-52.1 69.1-84.4 58.5z" />
            </svg>
        </span>
        <div>
            <span class="fs-5 fw-bold d-block lh-1">KHP VET</span>
            <small class="text-white-50" style="font-size: 0.72rem; letter-spacing: 1px;">ADMIN PANEL</small>
        </div>
    </a>
    <hr class="border-light opacity-25">

    <ul class="nav nav-pills flex-column mb-auto gap-2">
        <li class="nav-item">
            <a href="{{ route('admin.dashboard') }}"
                class="nav-link d-flex align-items-center gap-3 py-2 px-3 rounded-3 {{ request()->routeIs('admin.dashboard') ? 'bg-white fw-bold shadow-sm' : 'text-white' }}"
                style="{{ request()->routeIs('admin.dashboard') ? 'color: #005f73;' : '' }}">
                <i class="bi bi-grid-fill fs-5"></i>
                <span>Dashboard</span>
            </a>
        </li>
        <li>
            <a href="{{ route('admin.booking.index') }}"
                class="nav-link d-flex align-items-center gap-3 py-2 px-3 rounded-3 {{ request()->routeIs('admin.booking.*') ? 'bg-white fw-bold shadow-sm' : 'text-white' }}"
                style="{{ request()->routeIs('admin.booking.*') ? 'color: #005f73;' : '' }}">
                <i class="bi bi-patch-check fs-5"></i>
                <span>Verifikasi & Booking</span>
            </a>
        </li>
        <li>
            <a href="{{ route('admin.pasien.index') }}"
                class="nav-link d-flex align-items-center gap-3 py-2 px-3 rounded-3 {{ request()->routeIs('admin.pasien.*') ? 'bg-white fw-bold shadow-sm' : 'text-white' }}"
                style="{{ request()->routeIs('admin.pasien.*') ? 'color: #005f73;' : '' }}">
                <i class="bi bi-heart-pulse fs-5"></i>
                <span>Data Pasien Hewan</span>
            </a>
        </li>
        <li>
            <a href="{{ route('admin.dokter.index') }}"
                class="nav-link d-flex align-items-center gap-3 py-2 px-3 rounded-3 {{ request()->routeIs('admin.dokter.*') ? 'bg-white fw-bold shadow-sm' : 'text-white' }}"
                style="{{ request()->routeIs('admin.dokter.*') ? 'color: #005f73;' : '' }}">
                <i class="bi bi-person-badge fs-5"></i>
                <span>Kelola Dokter</span>
            </a>
        </li>
        <li>
            <a href="{{ route('admin.rekam-medis.index') }}"
                class="nav-link d-flex align-items-center gap-3 py-2 px-3 rounded-3 {{ request()->routeIs('admin.rekam-medis.*') ? 'bg-white fw-bold shadow-sm' : 'text-white' }}"
                style="{{ request()->routeIs('admin.rekam-medis.*') ? 'color: #005f73;' : '' }}">
                <i class="bi bi-file-earmark-medical fs-5"></i>
                <span>Rekam Medis</span>
            </a>
        </li>
    </ul>

    <hr class="border-light opacity-25">
    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit"
            class="btn btn-danger w-100 rounded-pill fw-semibold py-2 d-flex align-items-center justify-content-center gap-2">
            <i class="bi bi-box-arrow-left"></i>
            <span>Log Out</span>
        </button>
    </form>
</aside>