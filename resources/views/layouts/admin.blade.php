<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.head-assets')
    <title>@yield('title', 'Dashboard Admin — TK Tunas Rimba')</title>
    @stack('styles')
</head>
<body>
    <div class="tr-dashboard-shell">
        <aside id="adminSidebar" class="tr-admin-sidebar no-print">
            <a href="{{ route('admin.dashboard') }}" class="sidebar-brand">
                <x-school-logo :size="34" />
                <div>
                    <div class="lh-sm">TK Tunas Rimba</div>
                    <small class="fw-normal" style="font-size: 0.72rem; opacity: 0.78;">Panel Administrator</small>
                </div>
            </a>

            <nav class="sidebar-menu">
                <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                    <i class="bi bi-grid-1x2"></i> Dashboard
                </a>
                <a class="nav-link {{ request()->routeIs('admin.pendaftaran.*') ? 'active' : '' }}" href="{{ route('admin.pendaftaran.index') }}">
                    <i class="bi bi-person-lines-fill"></i> Pendaftaran
                </a>
                <a class="nav-link {{ request()->routeIs('admin.riwayat-status.*') ? 'active' : '' }}" href="{{ route('admin.riwayat-status.index') }}">
                    <i class="bi bi-clock-history"></i> Riwayat Status
                </a>
                <a class="nav-link {{ request()->routeIs('admin.kunjungan.*') ? 'active' : '' }}" href="{{ route('admin.kunjungan.index') }}">
                    <i class="bi bi-calendar-check"></i> Kunjungan
                </a>

                <div class="menu-group-label">Data Master</div>
                <a class="nav-link {{ request()->routeIs('admin.kelas.*') ? 'active' : '' }}" href="{{ route('admin.kelas.index') }}">
                    <i class="bi bi-door-open"></i> Kelas
                </a>
                <a class="nav-link {{ request()->routeIs('admin.guru-staff.*') ? 'active' : '' }}" href="{{ route('admin.guru-staff.index') }}">
                    <i class="bi bi-people"></i> Guru &amp; Staff
                </a>
                <a class="nav-link {{ request()->routeIs('admin.pengguna.*') ? 'active' : '' }}" href="{{ route('admin.pengguna.index') }}">
                    <i class="bi bi-person-gear"></i> Pengguna
                </a>

                <div class="menu-group-label">Akademik</div>
                <a class="nav-link {{ request()->routeIs('admin.jadwal.*') ? 'active' : '' }}" href="{{ route('admin.jadwal.index') }}">
                    <i class="bi bi-calendar3"></i> Jadwal
                </a>
                <a class="nav-link {{ request()->routeIs('admin.kegiatan.*') ? 'active' : '' }}" href="{{ route('admin.kegiatan.index') }}">
                    <i class="bi bi-journal-bookmark"></i> Kegiatan
                </a>

                <div class="menu-group-label">Konten Website</div>
                <a class="nav-link {{ request()->routeIs('admin.galeri.*') ? 'active' : '' }}" href="{{ route('admin.galeri.index') }}">
                    <i class="bi bi-images"></i> Galeri
                </a>
                <a class="nav-link {{ request()->routeIs('admin.program.*') ? 'active' : '' }}" href="{{ route('admin.program.index') }}">
                    <i class="bi bi-award"></i> Program
                </a>
                <a class="nav-link {{ request()->routeIs('admin.fasilitas.*') ? 'active' : '' }}" href="{{ route('admin.fasilitas.index') }}">
                    <i class="bi bi-building"></i> Fasilitas
                </a>
                <a class="nav-link {{ request()->routeIs('admin.pengumuman.*') ? 'active' : '' }}" href="{{ route('admin.pengumuman.index') }}">
                    <i class="bi bi-megaphone"></i> Pengumuman
                </a>

                <div class="menu-group-label">Sekolah &amp; Sistem</div>
                <a class="nav-link {{ request()->routeIs('admin.profil-sekolah.*') ? 'active' : '' }}" href="{{ route('admin.profil-sekolah.edit') }}">
                    <i class="bi bi-bank"></i> Profil Sekolah
                </a>
                <a class="nav-link {{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}" href="{{ route('admin.laporan.index') }}">
                    <i class="bi bi-file-earmark-bar-graph"></i> Laporan
                </a>
                <a class="nav-link {{ request()->routeIs('admin.pengaturan.*') ? 'active' : '' }}" href="{{ route('admin.pengaturan.index') }}">
                    <i class="bi bi-sliders"></i> Pengaturan
                </a>

                <form method="POST" action="{{ route('logout') }}" class="mt-3 pt-2 border-top" style="border-color: rgba(255,255,255,0.12) !important;">
                    @csrf
                    <button type="submit" class="nav-link w-100 border-0 bg-transparent text-start">
                        <i class="bi bi-box-arrow-left"></i> Logout
                    </button>
                </form>
            </nav>
        </aside>

        <div class="tr-dashboard-main">
            <header class="tr-dashboard-topbar no-print">
                <div class="d-flex align-items-center gap-3">
                    <button type="button" class="btn btn-sm btn-tr-outline d-lg-none" onclick="document.getElementById('adminSidebar').classList.toggle('show')">
                        <i class="bi bi-list"></i>
                    </button>
                    <div>
                        <h1 class="h5 mb-0">@yield('page_title', 'Dashboard Admin')</h1>
                        <small class="text-muted-tr">@yield('breadcrumb', 'Sistem Informasi TK Tunas Rimba')</small>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <a href="{{ route('home') }}" class="btn btn-sm btn-tr-outline d-none d-md-inline-flex align-items-center gap-1" target="_blank">
                        <i class="bi bi-globe"></i> Lihat Website
                    </a>
                    <div class="d-flex align-items-center gap-2">
                        <span class="tr-avatar-circle">{{ strtoupper(substr(auth()->user()->nama, 0, 2)) }}</span>
                        <div class="d-none d-sm-block lh-sm">
                            <div class="small fw-semibold">{{ auth()->user()->nama }}</div>
                            <small class="text-muted-tr" style="font-size: 0.74rem;">Administrator</small>
                        </div>
                    </div>
                </div>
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
