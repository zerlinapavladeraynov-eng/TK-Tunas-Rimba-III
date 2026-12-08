@extends('layouts.public')

@section('title', 'Pengumuman — TK Tunas Rimba')

@section('content')
    <x-page-header eyebrow="PENGUMUMAN" title="Pengumuman Sekolah"
        subtitle="Informasi resmi terbaru bagi calon peserta didik dan orang tua/wali." />

    <div class="tr-grid" style="gap: 1.1rem; max-width: 900px;">
        @forelse ($pengumumanList as $item)
            @php $ringkas = Str::limit($item->isi, 170); $panjang = mb_strlen($item->isi) > 170; @endphp
            <article class="tr-card tr-card-hover tr-note">
                <span class="tr-meta"><x-icon name="calendar-check" /> {{ $item->tanggal_publish->translatedFormat('d F Y') }}</span>
                <h2 class="h4" style="margin:0;">{{ $item->judul }}</h2>
                @if ($panjang)
                    <p class="tr-note-short">{{ $ringkas }}</p>
                    <p class="tr-note-more">{{ $item->isi }}</p>
                    <button type="button" class="tr-note-toggle" data-note-toggle aria-expanded="false">
                        <span>Baca selengkapnya</span> <x-icon name="chevron-right" />
                    </button>
                @else
                    <p>{{ $item->isi }}</p>
                @endif
            </article>
        @empty
            <div class="tr-card tr-empty">Belum ada pengumuman yang dipublikasikan.</div>
        @endforelse
    </div>

    <div class="mt-4 tr-pagination">{{ $pengumumanList->links() }}</div>
@endsection
