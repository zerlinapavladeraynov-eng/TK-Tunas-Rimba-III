@extends('layouts.parent')

@section('title', 'Dashboard Orang Tua — TK Tunas Rimba')
@section('page_title', 'Dashboard Orang Tua / Wali')
@section('breadcrumb', 'Selamat datang, ' . auth()->user()->nama)

@section('content')
    <div class="row g-4 mb-4">
        <div class="col-lg-5">
            <div class="tr-card p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h6 mb-0">Informasi Anak Anda</h2>
                    <span class="badge-status badge-diterima">Diterima</span>
                </div>
                <div class="d-flex align-items-center gap-3 mb-3">
                    @if ($anak->foto_anak && ! str_ends_with(strtolower($anak->foto_anak), '.pdf'))
                        <img src="{{ route('orang-tua.foto-anak') }}" alt="{{ $anak->nama_anak }}" class="rounded-3 border" style="width: 72px; height: 72px; object-fit: cover;">
                    @else
                        <span class="tr-avatar-circle" style="width: 64px; height: 64px; font-size: 1.2rem;">
                            {{ strtoupper(substr($anak->nama_anak, 0, 2)) }}
                        </span>
                    @endif
                    <div>
                        <div class="h5 mb-1">{{ $anak->nama_anak }}</div>
                        <div class="small text-muted-tr">{{ $anak->kelas?->nama_kelas ?? '-' }}</div>
                        <small class="text-muted-tr">Kode: {{ $anak->kode_pendaftaran }}</small>
                    </div>
                </div>
                <div class="p-3 rounded-3 small mb-3" style="background-color: var(--tr-cream); border: 1px solid var(--tr-border);">
                    <div class="text-muted-tr">Wali Kelas / Guru Pengampu</div>
                    <div class="fw-semibold">{{ $anak->kelas?->guru?->nama ?? 'Belum ditetapkan' }}</div>
                    <div class="text-muted-tr">{{ $anak->kelas?->guru?->jabatan ?? '' }}</div>
                </div>
                <a href="{{ route('orang-tua.anak') }}" class="btn btn-sm btn-tr-primary">
                    Lihat Detail Anak <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="tr-card p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h2 class="h6 mb-0">Jadwal Hari Ini ({{ $hariIni }})</h2>
                        <small class="text-muted-tr">Kelas {{ $anak->kelas?->nama_kelas ?? '-' }}</small>
                    </div>
                    <a href="{{ route('orang-tua.jadwal') }}" class="btn btn-sm btn-tr-outline">Semua Jadwal</a>
                </div>
                <div class="d-grid gap-2">
                    @forelse ($jadwalHariIni as $jadwal)
                        <div class="p-3 rounded-3 d-flex flex-wrap justify-content-between align-items-center gap-2" style="background-color: var(--tr-cream); border: 1px solid var(--tr-border);">
                            <div>
                                <div class="fw-semibold">{{ $jadwal->nama_jadwal }}</div>
                                <small class="text-muted-tr">Guru: {{ $jadwal->guru?->nama ?? '-' }}</small>
                            </div>
                            <span class="badge-status badge-diterima">
                                {{ substr($jadwal->jam_mulai, 0, 5) }} – {{ substr($jadwal->jam_selesai, 0, 5) }} WIB
                            </span>
                        </div>
                    @empty
                        <div class="p-4 rounded-3 text-center text-muted-tr small" style="background-color: var(--tr-cream); border: 1px solid var(--tr-border);">
                            Tidak ada jadwal pembelajaran khusus pada hari {{ $hariIni }}.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="tr-card p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h6 mb-0">Kegiatan Terbaru</h2>
                    <a href="{{ route('orang-tua.kegiatan') }}" class="small text-decoration-none" style="color: var(--tr-green-dark);">Lihat Semua</a>
                </div>
                <div class="d-grid gap-2">
                    @forelse ($kegiatanTerbaru as $item)
                        <div class="p-3 rounded-3 border" style="border-color: var(--tr-border) !important;">
                            <div class="d-flex justify-content-between align-items-center gap-2 mb-1">
                                <strong class="small">{{ $item->judul }}</strong>
                                <span class="badge-status badge-info-soft">{{ $item->tanggal->translatedFormat('d M Y') }}</span>
                            </div>
                            <small class="text-muted-tr">{{ Str::limit($item->deskripsi, 110) }}</small>
                        </div>
                    @empty
                        <small class="text-muted-tr">Belum ada kegiatan terbaru.</small>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="tr-card p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h6 mb-0">Pengumuman Terbaru</h2>
                    <a href="{{ route('orang-tua.pengumuman') }}" class="small text-decoration-none" style="color: var(--tr-green-dark);">Lihat Semua</a>
                </div>
                <div class="d-grid gap-2">
                    @forelse ($pengumumanTerbaru as $item)
                        <div class="p-3 rounded-3 border" style="border-color: var(--tr-border) !important;">
                            <div class="d-flex justify-content-between align-items-center gap-2 mb-1">
                                <strong class="small">{{ $item->judul }}</strong>
                                <span class="badge-status badge-menunggu">{{ $item->tanggal_publish->translatedFormat('d M Y') }}</span>
                            </div>
                            <small class="text-muted-tr">{{ Str::limit($item->isi, 115) }}</small>
                        </div>
                    @empty
                        <small class="text-muted-tr">Belum ada pengumuman.</small>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
