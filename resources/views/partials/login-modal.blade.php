@php
    $portal = old('portal', session('open_login', 'orang_tua'));
    $portal = in_array($portal, ['admin', 'orang_tua'], true) ? $portal : 'orang_tua';
    $autoOpen = session()->has('open_login') || session()->has('error') || session()->has('warning') || $errors->any() || old('portal');
@endphp

<div class="tr-modal" id="trLoginModal" role="dialog" aria-modal="true" aria-labelledby="trLoginTitle" hidden data-auto-open="{{ $autoOpen ? '1' : '0' }}">
    <div class="tr-modal-panel">
        <button type="button" class="tr-modal-close" data-login-close aria-label="Tutup"><x-icon name="x" /></button>

        <span class="tr-eyebrow">SELAMAT DATANG KEMBALI</span>
        <h2 id="trLoginTitle" class="tr-modal-title">Mulai perjalanan belajarmu.</h2>
        <p class="sub">Masuk untuk mengakses informasi dan layanan TK Tunas Rimba.</p>

        @if (session('error') || session('warning') || $errors->any())
            <div class="alert alert-danger border-0 small py-2 mb-3">
                {{ session('error') ?? session('warning') ?? $errors->first() }}
            </div>
        @endif

        <div class="tr-seg" role="tablist" aria-label="Pilih jenis akses">
            <button type="button" role="tab" data-portal="orang_tua" class="{{ $portal === 'orang_tua' ? 'active' : '' }}" aria-selected="{{ $portal === 'orang_tua' ? 'true' : 'false' }}"><x-icon name="users" /> Login Orang Tua</button>
            <button type="button" role="tab" data-portal="admin" class="{{ $portal === 'admin' ? 'active' : '' }}" aria-selected="{{ $portal === 'admin' ? 'true' : 'false' }}"><x-icon name="shield-check" /> Login Admin</button>
        </div>

        <form method="POST" action="{{ route('login.password') }}">
            @csrf
            <input type="hidden" name="portal" id="portalInput" value="{{ $portal }}">

            <div class="tr-field">
                <label for="loginEmail">Email</label>
                <input type="email" id="loginEmail" name="email" class="tr-input" value="{{ old('email') }}" placeholder="Masukkan email Anda" autocomplete="email" required>
            </div>
            <div class="tr-field">
                <label for="loginPassword">Kata sandi</label>
                <div class="tr-input-wrap">
                    <input type="password" id="loginPassword" name="password" class="tr-input" placeholder="Masukkan kata sandi" autocomplete="current-password" required>
                    <button type="button" class="tr-eye" id="trTogglePassword" aria-label="Tampilkan kata sandi"><x-icon name="eye" /></button>
                </div>
            </div>
            <div class="tr-row-between">
                <label class="tr-check"><input type="checkbox" name="remember"> Ingat saya</label>
                <a href="{{ route('register') }}" id="trRegisterLink" class="fw-semibold text-decoration-none" @if ($portal === 'admin') hidden @endif>Buat akun portal</a>
            </div>
            <button type="submit" class="btn btn-tr-primary tr-btn-block">Masuk</button>
        </form>

        <div class="tr-divider">atau</div>
        <a href="{{ route('auth.google', ['portal' => $portal]) }}" id="trGoogleBtn" class="tr-btn-google"
           data-url-orang-tua="{{ route('auth.google', ['portal' => 'orang_tua']) }}"
           data-url-admin="{{ route('auth.google', ['portal' => 'admin']) }}">
            <svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true"><path fill="#EA4335" d="M12 10.2v3.9h5.5c-.2 1.2-1.5 3.6-5.5 3.6-3.3 0-6-2.7-6-6s2.7-6 6-6c1.9 0 3.1.8 3.8 1.5l2.6-2.5C16.7 3.1 14.6 2 12 2 6.5 2 2 6.5 2 12s4.5 10 10 10c5.8 0 9.6-4.1 9.6-9.8 0-.7-.1-1.2-.2-2H12z"/></svg>
            <span>Masuk dengan Google</span>
        </a>

        <p class="tr-auth-foot mb-0">Belum memiliki akun? <a href="{{ route('pendaftaran.create') }}">Daftar sekarang.</a></p>
    </div>
</div>
