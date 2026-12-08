@extends('layouts.public')

@section('title', 'Galeri Sekolah — TK Tunas Rimba')

@section('content')
    <x-page-header eyebrow="GALERI" title="Galeri Dokumentasi"
        subtitle="Kumpulan foto kegiatan pembelajaran dan acara siswa TK Tunas Rimba.">
        <x-slot:actions>
            <form method="GET" action="{{ route('public.galeri') }}" class="d-flex gap-2">
                <select name="kegiatan" class="form-select form-select-sm" style="min-width: 220px;" aria-label="Filter kegiatan">
                    <option value="">Semua Kegiatan</option>
                    @foreach ($kegiatanOptions as $opt)
                        <option value="{{ $opt->id_kegiatan }}" @selected(request('kegiatan') == $opt->id_kegiatan)>{{ $opt->judul }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-tr-primary btn-sm">Filter</button>
            </form>
        </x-slot:actions>
    </x-page-header>

    <div class="tr-grid tr-grid-3">
        @forelse ($galeriList as $foto)
            <button type="button" class="tr-gallery-item tr-card tr-card-hover tr-card-media"
                    data-lightbox data-src="{{ asset('storage/' . $foto->foto) }}"
                    data-title="{{ $foto->judul }}" data-caption="{{ $foto->kegiatan?->judul ?? 'Dokumentasi Umum' }}">
                <div class="tr-thumb-wrap"><img src="{{ asset('storage/' . $foto->foto) }}" alt="{{ $foto->judul }}" class="tr-thumb" loading="lazy"></div>
                <div class="tr-card-body">
                    <h2 style="font-size:1.1rem;">{{ $foto->judul }}</h2>
                    <span class="tr-meta"><x-icon name="party-popper" /> {{ $foto->kegiatan?->judul ?? 'Dokumentasi Umum' }}</span>
                </div>
            </button>
        @empty
            <div class="tr-card tr-empty">Tidak ada foto galeri untuk filter ini.</div>
        @endforelse
    </div>

    <div class="mt-4 tr-pagination">{{ $galeriList->links() }}</div>

    @include('partials.lightbox')
@endsection
