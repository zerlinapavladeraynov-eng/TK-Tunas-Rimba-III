@extends('layouts.parent')

@section('title', 'Pengumuman — Portal Orang Tua')
@section('page_title', 'Pengumuman Sekolah')
@section('breadcrumb', 'Informasi resmi terbaru untuk orang tua dan wali siswa')

@section('content')
    <div class="d-grid gap-3">
        @forelse ($pengumumanList as $item)
            <div class="tr-card p-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                    <h2 class="h6 mb-0">{{ $item->judul }}</h2>
                    <span class="badge-status badge-menunggu">{{ $item->tanggal_publish->translatedFormat('d F Y') }}</span>
                </div>
                <p class="small text-muted-tr mb-0" style="white-space: pre-line;">{{ $item->isi }}</p>
            </div>
        @empty
            <div class="tr-card p-5 text-center text-muted-tr">Belum ada pengumuman terbaru.</div>
        @endforelse
    </div>
    <div class="mt-4">{{ $pengumumanList->links() }}</div>
@endsection
