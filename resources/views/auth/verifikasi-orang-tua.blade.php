@extends('layouts.auth')

@section('title', 'Verifikasi Akun Orang Tua — TK Tunas Rimba')

@section('content')
    <div class="tr-card p-4 p-md-5">
        <div class="text-center mb-4">
            <span class="badge-status badge-menunggu mb-2">Tahap Aktivasi Portal</span>
            <h1 class="h4 mb-1">Verifikasi Akun Orang Tua</h1>
            <p class="small text-muted-tr mb-0">
                Halo <strong>{{ $user->nama }}</strong> ({{ $user->email }}). Hubungkan akun Anda dengan data siswa yang sudah dinyatakan <strong>Diterima</strong> oleh admin.
            </p>
        </div>

        <form method="POST" action="{{ route('orang-tua.verifikasi.submit') }}">
            @csrf
            <div class="mb-3">
                <label for="kode_pendaftaran" class="form-label">Kode Pendaftaran Anak</label>
                <input type="text" id="kode_pendaftaran" name="kode_pendaftaran" class="form-control" value="{{ old('kode_pendaftaran') }}" placeholder="Contoh: PPDB-2026-0002" required>
            </div>
            <div class="mb-3">
                <label for="kode_verifikasi" class="form-label">Kode Verifikasi dari Admin</label>
                <input type="text" id="kode_verifikasi" name="kode_verifikasi" class="form-control" value="{{ old('kode_verifikasi') }}" placeholder="Contoh: VERIF2026" required>
            </div>
            <div class="mb-3">
                <label for="no_whatsapp" class="form-label">Nomor WhatsApp Pendaftar</label>
                <input type="text" id="no_whatsapp" name="no_whatsapp" class="form-control" value="{{ old('no_whatsapp', $user->no_whatsapp) }}" placeholder="08xxxxxxxxxx" required>
            </div>
            <button type="submit" class="btn btn-tr-primary w-100 mb-3">
                <i class="bi bi-shield-check me-1"></i> Verifikasi &amp; Aktifkan Portal
            </button>
        </form>

        <div class="tr-card-soft p-3 small text-muted-tr mb-3">
            <strong>Belum memiliki kode verifikasi?</strong><br>
            Pastikan pendaftaran anak telah berstatus <strong>Diterima</strong>. Jika Anda belum menerima kode verifikasi, silakan hubungi pihak admin TK Tunas Rimba untuk bantuan aktivasi akun.
        </div>

        <form method="POST" action="{{ route('logout') }}" class="text-center">
            @csrf
            <button type="submit" class="btn btn-link btn-sm text-decoration-none text-danger">
                <i class="bi bi-box-arrow-left me-1"></i> Keluar dari Akun
            </button>
        </form>
    </div>
@endsection
