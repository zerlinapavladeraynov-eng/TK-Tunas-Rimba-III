@extends('layouts.admin')

@section('title', 'Pengaturan — Admin TK Tunas Rimba')
@section('page_title', 'Pengaturan Akun &amp; Sistem')
@section('breadcrumb', 'Kelola profil administrator dan status integrasi Google OAuth')

@section('content')
    <div class="row g-4">
        <div class="col-lg-7">
            <div class="tr-card p-4">
                <h2 class="h6 mb-3">Profil Administrator</h2>
                <form method="POST" action="{{ route('admin.pengaturan.update') }}">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="nama" class="form-control" value="{{ old('nama', $user->nama) }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email (Login Google)</label>
                        <input type="email" class="form-control bg-light" value="{{ $user->email }}" disabled>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nomor WhatsApp</label>
                        <input type="text" name="no_whatsapp" class="form-control" value="{{ old('no_whatsapp', $user->no_whatsapp) }}">
                    </div>
                    <hr class="my-3">
                    <div class="row g-3 mb-3">
                        <div class="col-sm-6">
                            <label class="form-label">Password Baru (Opsional)</label>
                            <input type="password" name="password" class="form-control" placeholder="Minimal 8 karakter">
                        </div>
                        <div class="col-sm-6">
                            <label class="form-label">Konfirmasi Password Baru</label>
                            <input type="password" name="password_confirmation" class="form-control">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-tr-primary">Simpan Pengaturan</button>
                </form>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="tr-card p-4">
                <h2 class="h6 mb-3">Status Konfigurasi Google OAuth</h2>
                <div class="mb-3">
                    @if ($oauthConfigured)
                        <span class="badge-status badge-diterima"><i class="bi bi-check-circle-fill"></i> Terkonfigurasi di Environment</span>
                    @else
                        <span class="badge-status badge-menunggu"><i class="bi bi-exclamation-circle"></i> Belum Dikonfigurasi Lengkap</span>
                    @endif
                </div>
                <p class="small text-muted-tr">
                    Credential Google OAuth (<code>GOOGLE_CLIENT_ID</code>, <code>GOOGLE_CLIENT_SECRET</code>, <code>GOOGLE_REDIRECT_URI</code>) dikelola secara aman melalui file <code>.env</code> server dan tidak pernah ditampilkan di antarmuka publik.
                </p>
                <div class="p-3 rounded-3 small" style="background-color: var(--tr-cream); border: 1px solid var(--tr-border);">
                    <div class="fw-semibold mb-1">Redirect URI Terdaftar:</div>
                    <code>{{ $redirectUri ?: url('/auth/google/callback') }}</code>
                </div>
            </div>
        </div>
    </div>
@endsection
