@extends('layouts.parent')

@section('title', 'Profil Sekolah — Portal Orang Tua')
@section('page_title', 'Profil Sekolah')
@section('breadcrumb', 'Informasi resmi TK Tunas Rimba')

@section('content')
    <div class="tr-card p-4 mb-4">
        <h2 class="h5 mb-3">{{ $profil?->nama_sekolah ?? 'TK Tunas Rimba' }}</h2>
        <div class="p-3 rounded-3 small" style="background-color: var(--tr-cream); border: 1px solid var(--tr-border);">
            <div class="fw-semibold mb-1">Alamat &amp; Kontak</div>
            <div class="mb-2">{{ $profil?->alamat ?? '-' }}</div>
            <div style="white-space: pre-line;">{{ $profil?->kontak ?? '-' }}</div>
        </div>
    </div>

    <div class="tr-card p-4">
        <h3 class="h6 mb-3">Daftar Guru &amp; Staff Sekolah</h3>
        <div class="row g-3">
            @foreach ($guruStaff as $guru)
                <div class="col-sm-6 col-lg-3">
                    <div class="p-3 rounded-3 border text-center h-100" style="border-color: var(--tr-border) !important;">
                        @if ($guru->foto)
                            <img src="{{ asset('storage/' . $guru->foto) }}" alt="{{ $guru->nama }}" class="rounded-2 mb-2 w-100" style="height: 130px; object-fit: cover;">
                        @endif
                        <div class="fw-semibold small">{{ $guru->nama }}</div>
                        <small class="text-muted-tr">{{ $guru->jabatan }}</small>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
