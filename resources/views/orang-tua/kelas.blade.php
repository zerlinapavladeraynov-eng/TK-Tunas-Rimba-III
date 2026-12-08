@extends('layouts.parent')

@section('title', 'Informasi Kelas — Portal Orang Tua')
@section('page_title', 'Informasi Kelas')
@section('breadcrumb', 'Detail kelompok kelas dan guru pengampu')

@section('content')
    <div class="row g-4">
        <div class="col-lg-6">
            <div class="tr-card p-4 h-100">
                <span class="badge-status badge-diterima mb-2">Kelas Siswa</span>
                <h2 class="h4 mb-1">{{ $anak->kelas?->nama_kelas ?? '-' }}</h2>
                <p class="text-muted-tr mb-4">{{ $anak->kelas?->kelompok ?? '-' }}</p>

                <div class="p-3 rounded-3 d-grid gap-2 small" style="background-color: var(--tr-cream); border: 1px solid var(--tr-border);">
                    <div><span class="text-muted-tr">Kapasitas Kelas:</span> <strong>{{ $anak->kelas?->kapasitas ?? '-' }} siswa</strong></div>
                    <div><span class="text-muted-tr">Peserta Didik Terdaftar:</span> <strong>{{ $anak->nama_anak }}</strong></div>
                    <div><span class="text-muted-tr">Informasi Kelas:</span> Kelas pembelajaran aktif sesuai jadwal mingguan TK Tunas Rimba.</div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="tr-card p-4 h-100">
                <h2 class="h6 mb-3">Guru Pengampu / Wali Kelas</h2>
                @if ($anak->kelas?->guru)
                    <div class="d-flex align-items-center gap-3">
                        @if ($anak->kelas->guru->foto)
                            <img src="{{ asset('storage/' . $anak->kelas->guru->foto) }}" alt="{{ $anak->kelas->guru->nama }}" class="rounded-3 border" style="width: 82px; height: 82px; object-fit: cover;">
                        @else
                            <span class="tr-avatar-circle" style="width: 68px; height: 68px;">{{ strtoupper(substr($anak->kelas->guru->nama, 0, 2)) }}</span>
                        @endif
                        <div>
                            <div class="h5 mb-1">{{ $anak->kelas->guru->nama }}</div>
                            <span class="badge-status badge-info-soft">{{ $anak->kelas->guru->jabatan }}</span>
                        </div>
                    </div>
                @else
                    <p class="text-muted-tr small mb-0">Informasi guru pengampu belum ditetapkan oleh admin.</p>
                @endif
            </div>
        </div>
    </div>
@endsection
