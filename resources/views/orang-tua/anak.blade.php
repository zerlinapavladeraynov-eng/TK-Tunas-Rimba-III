@extends('layouts.parent')

@section('title', 'Informasi Anak — Portal Orang Tua')
@section('page_title', 'Informasi Anak')
@section('breadcrumb', 'Data peserta didik yang terhubung dengan akun orang tua')

@section('content')
    <div class="tr-card p-4" style="max-width: 820px;">
        <div class="d-flex flex-wrap align-items-center gap-3 pb-4 mb-4 border-bottom">
            @if ($anak->foto_anak && ! str_ends_with(strtolower($anak->foto_anak), '.pdf'))
                <img src="{{ route('orang-tua.foto-anak') }}" alt="{{ $anak->nama_anak }}" class="rounded-3 border" style="width: 96px; height: 96px; object-fit: cover;">
            @else
                <span class="tr-avatar-circle" style="width: 80px; height: 80px; font-size: 1.5rem;">
                    {{ strtoupper(substr($anak->nama_anak, 0, 2)) }}
                </span>
            @endif
            <div>
                <span class="badge-status badge-diterima mb-1">Status: {{ $anak->status_pendaftaran }}</span>
                <h2 class="h4 mb-1">{{ $anak->nama_anak }}</h2>
                <div class="small text-muted-tr">Nomor Pendaftaran: <strong>{{ $anak->kode_pendaftaran }}</strong></div>
            </div>
        </div>

        <div class="row g-3 small">
            <div class="col-sm-6">
                <div class="text-muted-tr">Tempat, Tanggal Lahir</div>
                <div class="fw-semibold fs-6">{{ $anak->tempat_lahir }}, {{ $anak->tanggal_lahir?->translatedFormat('d F Y') }}</div>
            </div>
            <div class="col-sm-6">
                <div class="text-muted-tr">Jenis Kelamin</div>
                <div class="fw-semibold fs-6">{{ $anak->jenis_kelamin }}</div>
            </div>
            <div class="col-sm-6">
                <div class="text-muted-tr">Jenjang / Tahun Ajaran</div>
                <div class="fw-semibold fs-6">{{ $anak->jenjang }} ({{ $anak->tahun_ajaran }})</div>
            </div>
            <div class="col-sm-6">
                <div class="text-muted-tr">Kelas Terdaftar</div>
                <div class="fw-semibold fs-6">{{ $anak->kelas?->nama_kelas ?? '-' }} ({{ $anak->kelas?->kelompok ?? '-' }})</div>
            </div>
            <div class="col-sm-6">
                <div class="text-muted-tr">Nama Orang Tua / Wali</div>
                <div class="fw-semibold">{{ $anak->nama_orang_tua }}</div>
            </div>
            <div class="col-sm-6">
                <div class="text-muted-tr">Nomor WhatsApp</div>
                <div class="fw-semibold">{{ $anak->no_whatsapp }}</div>
            </div>
            <div class="col-12">
                <div class="text-muted-tr">Alamat</div>
                <div class="fw-semibold">{{ $anak->alamat }}</div>
            </div>
            @if ($anak->catatan_admin)
                <div class="col-12">
                    <div class="p-3 rounded-3" style="background-color: var(--tr-cream); border: 1px solid var(--tr-border);">
                        <div class="text-muted-tr mb-1">Catatan Penerimaan dari Sekolah</div>
                        <div>{{ $anak->catatan_admin }}</div>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
