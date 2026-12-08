<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.head-assets')
    <title>@yield('title', 'TK Tunas Rimba — Tempat Tumbuh, Belajar, dan Bermain')</title>
    @stack('styles')
</head>
<body>
    <div class="tr-shell">
        @include('partials.public-sidebar')

        <div class="tr-shell-main">
            <div class="tr-mobile-bar no-print">
                <button type="button" class="tr-mobile-toggle" id="trMobileToggle" aria-label="Buka menu">
                    <x-icon name="menu" />
                </button>
                <a href="{{ route('home') }}" class="tr-topbar-brand d-flex align-items-center gap-2 text-decoration-none">
                    <x-school-logo :size="30" />
                    <span class="tr-brand-name">TK Tunas Rimba</span>
                </a>
                <div class="tr-topbar-actions">
                    @auth
                        <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('orang-tua.dashboard') }}" class="btn btn-tr-outline btn-sm"><x-icon name="layout-dashboard" /> Dashboard</a>
                    @else
                        <button type="button" class="btn btn-tr-outline btn-sm" data-login-open><x-icon name="log-in" /> Masuk</button>
                        <a href="{{ route('pendaftaran.create') }}" class="btn btn-tr-orange btn-sm"><x-icon name="user-plus" /> Daftar</a>
                    @endauth
                </div>
            </div>

            <main class="tr-content">
                @if (session('success'))
                    <div class="alert alert-success border-0 shadow-sm mb-3" style="background-color:#DCEBDD;color:#145C43;">{{ session('success') }}</div>
                @endif
                @yield('content')
            </main>

            <footer class="tr-footer no-print">
                <div class="tr-footer-inner">
                    <div>&copy; {{ date('Y') }} TK Tunas Rimba. Setiap langkah kecil adalah awal dari masa depan yang hebat.</div>
                    <div class="tr-footer-links">
                        <a href="{{ route('public.jadwal') }}">Jadwal Sekolah</a>
                        <a href="{{ route('pendaftaran.create') }}">Pendaftaran Siswa Baru</a>
                        <a href="{{ route('login.orang-tua') }}">Portal Orang Tua</a>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    @guest
        @include('partials.login-modal')
    @endguest

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @include('partials.lucide')
    <script src="{{ asset('js/tr-public.js') }}"></script>
    @stack('scripts')
</body>
</html>
