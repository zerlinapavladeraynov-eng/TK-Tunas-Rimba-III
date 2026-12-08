@extends('layouts.public')

@section('title', 'Program Pembelajaran — TK Tunas Rimba')

@section('content')
    <x-page-header eyebrow="PROGRAM" title="Program Pembelajaran"
        subtitle="Program terstruktur untuk mendukung perkembangan kognitif, karakter, bahasa, dan motorik anak.">
        <x-slot:actions>
            <a href="{{ route('pendaftaran.create') }}" class="btn btn-tr-orange">Daftar Sekarang <x-icon name="arrow-right" /></a>
        </x-slot:actions>
    </x-page-header>

    <div class="tr-grid tr-grid-2">
        @forelse ($programs as $program)
            <article class="tr-card tr-card-hover tr-card-media">
                <div class="tr-thumb-wrap">
                    @if ($program->foto)
                        <img src="{{ asset('storage/' . $program->foto) }}" alt="{{ $program->nama_program }}" class="tr-thumb" style="aspect-ratio: 16 / 9;" loading="lazy">
                    @else
                        <div class="tr-thumb-placeholder" style="aspect-ratio: 16 / 9;"><x-icon name="book-open" /></div>
                    @endif
                </div>
                <div class="tr-card-body">
                    <span class="tr-meta"><x-icon name="book-open" /> Program Pembelajaran</span>
                    <h2>{{ $program->nama_program }}</h2>
                    <p>{{ $program->deskripsi }}</p>
                </div>
            </article>
        @empty
            <div class="tr-card tr-empty">Belum ada program pembelajaran yang ditampilkan.</div>
        @endforelse
    </div>
@endsection
