@extends('layouts.public')

@section('title', 'Kegiatan Sekolah — TK Tunas Rimba')

@section('content')
    <x-page-header eyebrow="KEGIATAN" title="Kegiatan Sekolah"
        subtitle="Agenda kegiatan pembelajaran, kunjungan edukatif, dan acara resmi sekolah." />

    <div class="tr-grid tr-grid-3">
        @forelse ($kegiatanList as $kegiatan)
            <article class="tr-card tr-card-hover">
                <div class="tr-card-body" style="padding: 1.6rem;">
                    <div class="d-flex justify-content-between align-items-center gap-2">
                        <span class="badge-status badge-info-soft"><x-icon name="calendar" /> {{ $kegiatan->tanggal->translatedFormat('d M Y') }}</span>
                        @if ($kegiatan->galeri_count > 0)
                            <span class="tr-meta"><x-icon name="image" /> {{ $kegiatan->galeri_count }} foto</span>
                        @endif
                    </div>
                    <h2 class="mt-2">{{ $kegiatan->judul }}</h2>
                    <p>{{ $kegiatan->deskripsi }}</p>
                    @if ($kegiatan->galeri_count > 0)
                        <a href="{{ route('public.galeri', ['kegiatan' => $kegiatan->id_kegiatan]) }}" class="tr-link-arrow">Lihat Dokumentasi <x-icon name="arrow-right" /></a>
                    @endif
                </div>
            </article>
        @empty
            <div class="tr-card tr-empty">Belum ada kegiatan yang tercatat.</div>
        @endforelse
    </div>

    <div class="mt-4 tr-pagination">{{ $kegiatanList->links() }}</div>
@endsection
