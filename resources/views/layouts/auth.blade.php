<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.head-assets')
    <title>@yield('title', 'Autentikasi — TK Tunas Rimba')</title>
</head>
<body class="tr-auth-simple">
    <header>
        <a href="{{ route('home') }}" class="d-flex align-items-center gap-2 text-decoration-none">
            <x-school-logo :size="34" />
            <span class="tr-brand-name">TK Tunas Rimba</span>
        </a>
        <a href="{{ route('home') }}" class="btn btn-sm btn-tr-outline">
            <i class="bi bi-arrow-left"></i> Kembali ke Beranda
        </a>
    </header>

    <main>
        <div class="w-100" style="max-width: 490px;">
            @include('partials.alerts')
            @yield('content')
        </div>
    </main>

    <footer class="text-center py-3 small text-muted-tr">
        &copy; {{ date('Y') }} TK Tunas Rimba
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
