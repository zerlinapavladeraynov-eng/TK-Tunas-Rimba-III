<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.head-assets')
    <title>@yield('title', 'Portal Orang Tua — TK Tunas Rimba')</title>
    @stack('styles')
</head>
<body>
    <div class="tr-dashboard-shell">
        <aside id="parentSidebar" class="tr-parent-sidebar no-print">
            <a href="{{ route('orang-tua.dashboard') }}" class="sidebar-brand">
                <x-school-logo :size="32" />
                <div>
                    <div class="lh-sm">TK Tunas Rimba</div>
                    <small class="fw-normal" style="font-size: 0.72rem; opacity: 0.82;">Portal Orang Tua / Wali</small>
                </div>
            </a>

            <div class="parent-profile-box">
                <div class="d-flex align-items-center gap-2">
                    <span class="tr-avatar-circle">{{ strtoupper(substr(auth()->user()->nama, 0, 2)) }}</span>
                    <div class="min-w-0">
                        <div class="small fw-semibold text-truncate">{{ auth()->user()->nama }}</div>
                        <small class="text-muted-tr d-block" style="font-size: 0.74rem;">Orang Tua / Wali</small>
                    </div>
                </div>
            </div>

            <nav class="sidebar-menu">
                <a class="nav-link {{ request()->routeIs('orang-tua.dashboard') ? 'active' : '' }}" href="{{ route('orang-tua.dashboard') }}">
                    <i class="bi bi-house-door"></i> Dashboard
                </a>
                <a class="nav-link {{ request()->routeIs('orang-tua.anak') ? 'active' : '' }}" href="{{ route('orang-tua.anak') }}">
                    <i class="bi bi-person-badge"></i> Informasi Anak
                </a>
                <a class="nav-link {{ request()->routeIs('orang-tua.jadwal') ? 'active' : '' }}" href="{{ route('orang-tua.jadwal') }}">
                    <i class="bi bi-calendar3"></i> Jadwal Sekolah
                </a>
                <a class="nav-link {{ request()->routeIs('orang-tua.kelas') ? 'active' : '' }}" href="{{ route('orang-tua.kelas') }}">
                    <i class="bi bi-door-open"></i> Informasi Kelas
                </a>
                <a class="nav-link {{ request()->routeIs('orang-tua.kegiatan') ? 'active' : '' }}" href="{{ route('orang-tua.kegiatan') }}">
                    <i class="bi bi-journal-text"></i> Kegiatan Sekolah
                </a>
                <a class="nav-link {{ request()->routeIs('orang-tua.pengumuman') ? 'active' : '' }}" href="{{ route('orang-tua.pengumuman') }}">
                    <i class="bi bi-megaphone"></i> Pengumuman
                </a>
                <a class="nav-link {{ request()->routeIs('orang-tua.profil-sekolah') ? 'active' : '' }}" href="{{ route('orang-tua.profil-sekolah') }}">
                    <i class="bi bi-bank"></i> Profil Sekolah
                </a>

                <form method="POST" action="{{ route('logout') }}" class="mt-3 pt-2 border-top">
                    @csrf
                    <button type="submit" class="nav-link w-100 border-0 bg-transparent text-start text-danger">
                        <i class="bi bi-box-arrow-left"></i> Logout
                    </button>
                </form>
            </nav>
        </aside>

        <div class="tr-dashboard-main">
            <header class="tr-dashboard-topbar no-print">
                <div class="d-flex align-items-center gap-3">
                    <button type="button" class="btn btn-sm btn-tr-outline d-lg-none" onclick="document.getElementById('parentSidebar').classList.toggle('show')">
                        <i class="bi bi-list"></i>
                    </button>
                    <div>
                        <h1 class="h5 mb-0">@yield('page_title', 'Dashboard Orang Tua')</h1>
                        <small class="text-muted-tr">@yield('breadcrumb', 'Informasi Resmi Perkembangan & Jadwal Sekolah')</small>
                    </div>
                </div>
                <span class="badge-status badge-diterima d-none d-sm-inline-flex">
                    <i class="bi bi-shield-check"></i> Akun Terverifikasi
                </span>
            </header>

            <main class="tr-dashboard-content">
                @include('partials.alerts')
                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
