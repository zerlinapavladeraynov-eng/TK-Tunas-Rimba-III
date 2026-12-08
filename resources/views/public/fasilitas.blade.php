@extends('layouts.public')

@section('title', 'Fasilitas Sekolah — TK Tunas Rimba')

@section('content')
    <x-page-header eyebrow="FASILITAS" title="Fasilitas Sekolah"
        subtitle="Sarana dan prasarana penunjang belajar yang aman, bersih, dan nyaman untuk anak." />

    <div class="tr-grid tr-grid-4">
        @forelse ($fasilitasList as $item)
            <article class="tr-card tr-card-hover tr-card-media">
                <div class="tr-thumb-wrap">
                    @if ($item->foto)
                        <img src="{{ asset('storage/' . $item->foto) }}" alt="{{ $item->nama_fasilitas }}" class="tr-thumb" loading="lazy">
                    @else
                        <div class="tr-thumb-placeholder"><x-icon name="building-2" /></div>
                    @endif
                </div>
                <div class="tr-card-body">
                    <h2>{{ $item->nama_fasilitas }}</h2>
                    @if (! empty($item->deskripsi))<p>{{ $item->deskripsi }}</p>@endif
                </div>
            </article>
        @empty
            <div class="tr-card tr-empty">Data fasilitas belum tersedia.</div>
        @endforelse
    </div>
@endsection
