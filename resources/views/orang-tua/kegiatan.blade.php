@extends('layouts.parent')

@section('title', 'Kegiatan Sekolah — Portal Orang Tua')
@section('page_title', 'Kegiatan Sekolah')
@section('breadcrumb', 'Agenda dan kegiatan sekolah dari pengelola TK Tunas Rimba')

@section('content')
    <div class="row g-4">
        @forelse ($kegiatanList as $item)
            <div class="col-md-6">
                <div class="tr-card p-4 h-100">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h2 class="h6 mb-0">{{ $item->judul }}</h2>
                        <span class="badge-status badge-info-soft">{{ $item->tanggal->translatedFormat('d M Y') }}</span>
                    </div>
                    <p class="small text-muted-tr mb-0">{{ $item->deskripsi }}</p>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="tr-card p-5 text-center text-muted-tr">Belum ada agenda kegiatan sekolah.</div>
            </div>
        @endforelse
    </div>
    <div class="mt-4">{{ $kegiatanList->links() }}</div>
@endsection
