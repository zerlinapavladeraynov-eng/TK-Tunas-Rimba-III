@extends('layouts.auth')

@section('title', 'Buat Akun Orang Tua — TK Tunas Rimba')

@section('content')
    <div class="tr-card p-4 p-md-5">
        <div class="text-center mb-4">
            <div class="d-inline-block mb-2">
                <x-school-logo :size="48" />
            </div>
            <h1 class="h4 mb-1">Buat Akun Orang Tua / Wali</h1>
            <p class="small text-muted-tr mb-0">Daftarkan akun untuk proses verifikasi dan aktivasi portal setelah anak dinyatakan diterima.</p>
        </div>

        <a href="{{ route('auth.google', ['portal' => 'register']) }}" class="btn btn-light border w-100 py-2 d-flex align-items-center justify-content-center gap-2 fw-semibold mb-3" style="border-color: #D5DBD0 !important;">
            <svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true">
                <path fill="#EA4335" d="M12 10.2v3.9h5.5c-.2 1.2-1.5 3.6-5.5 3.6-3.3 0-6-2.7-6-6s2.7-6 6-6c1.9 0 3.1.8 3.8 1.5l2.6-2.5C16.7 3.1 14.6 2 12 2 6.5 2 2 6.5 2 12s4.5 10 10 10c5.8 0 9.6-4.1 9.6-9.8 0-.7-.1-1.2-.2-2H12z"/>
            </svg>
            <span>Login dengan Google</span>
        </a>

        <div class="text-center small text-muted-tr my-3">— atau daftar menggunakan email —</div>

        <form method="POST" action="{{ route('register.store') }}">
            @csrf
            <div class="mb-3">
                <label for="nama" class="form-label">Nama Lengkap Orang Tua / Wali</label>
                <input type="text" id="nama" name="nama" class="form-control" value="{{ old('nama') }}" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email Aktif</label>
                <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}" required>
            </div>
            <div class="mb-3">
                <label for="no_whatsapp" class="form-label">Nomor WhatsApp</label>
                <input type="text" id="no_whatsapp" name="no_whatsapp" class="form-control" value="{{ old('no_whatsapp') }}" placeholder="081234567890" required>
            </div>
            <div class="row g-2 mb-3">
                <div class="col-sm-6">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" id="password" name="password" class="form-control" required>
                </div>
                <div class="col-sm-6">
                    <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required>
                </div>
            </div>
            <button type="submit" class="btn btn-tr-primary w-100">Buat Akun &amp; Lanjutkan Verifikasi</button>
        </form>

        <div class="mt-4 pt-3 border-top text-center small text-muted-tr">
            Sudah punya akun? <a href="{{ route('login.orang-tua') }}" class="fw-semibold text-decoration-none" style="color: var(--tr-green-dark);">Login di sini</a>
        </div>
    </div>
@endsection
