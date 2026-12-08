@extends('layouts.public')

@section('title', 'Profil Sekolah — TK Tunas Rimba')

@section('content')
    <x-page-header eyebrow="PROFIL SEKOLAH" :title="$profil?->nama_sekolah ?? 'TK Tunas Rimba'"
        subtitle="Informasi kelembagaan, identitas sekolah, serta tenaga pendidik TK Tunas Rimba." />

    <div class="tr-grid tr-grid-side">
        <div class="tr-card p-4 p-md-5">
            <h2 class="h5 mb-3">Identitas Sekolah</h2>
            <ul class="tr-info-list">
                <li><span class="ico"><x-icon name="school" /></span><div><div class="k">Nama Sekolah</div><div class="v">{{ $profil?->nama_sekolah ?? 'TK Tunas Rimba' }}</div></div></li>
                <li><span class="ico"><x-icon name="map-pin" /></span><div><div class="k">Alamat</div><div class="v">{{ $profil?->alamat ?? '-' }}</div></div></li>
                <li><span class="ico"><x-icon name="phone" /></span><div><div class="k">Kontak</div><div class="v">{{ $profil?->kontak ?? '-' }}</div></div></li>
                <li><span class="ico"><x-icon name="layers" /></span><div><div class="k">Jenjang</div><div class="v">Kelompok A (TK A) &amp; Kelompok B (TK B)</div></div></li>
            </ul>
        </div>

        <aside class="tr-grid" style="align-content: start;">

            @if ($kepalaSekolah)
                <div class="tr-card p-4">
                    <h2 class="h5 mb-3">Kepala Sekolah</h2>
                    <div class="d-flex align-items-center gap-3">
                        @if ($kepalaSekolah->foto)
                            <img src="{{ asset('storage/' . $kepalaSekolah->foto) }}" alt="{{ $kepalaSekolah->nama }}" style="width:76px;height:76px;object-fit:cover;border-radius:18px;background:var(--tr-green-light);">
                        @endif
                        <div>
                            <div class="fw-bold" style="color: var(--tr-green-dark);">{{ $kepalaSekolah->nama }}</div>
                            <span class="badge-status badge-diterima mt-1">{{ $kepalaSekolah->jabatan }}</span>
                        </div>
                    </div>
                </div>
            @endif

            <div class="tr-card p-4" style="background: var(--tr-green-light); border-color:#CADFCB;">
                <h2 class="h5 mb-2">Ingin bergabung?</h2>
                <p class="small text-muted-tr">Daftarkan putra/putri Anda secara daring melalui formulir pendaftaran siswa baru.</p>
                <div class="d-grid gap-2">
                    <a href="{{ route('pendaftaran.create') }}" class="btn btn-tr-orange">Daftar Sekarang</a>
                    <a href="{{ route('public.kontak') }}" class="btn btn-tr-outline">Hubungi Sekolah</a>
                </div>
            </div>
        </aside>
    </div>

    @if ($fasilitasList->isNotEmpty())
        <section class="tr-section">
            <div class="tr-section-head">
                <div>
                    <h2 class="tr-section-title">Lingkungan Sekolah</h2>
                    <p class="tr-section-subtitle">Ruang belajar yang aman, bersih, dan nyaman untuk anak.</p>
                </div>
                <a href="{{ route('public.fasilitas') }}" class="btn btn-tr-outline btn-sm">Lihat Fasilitas</a>
            </div>
            <div class="tr-grid tr-grid-4">
                @foreach ($fasilitasList as $item)
                    <div class="tr-card tr-card-media">
                        <div class="tr-thumb-wrap">
                            @if ($item->foto)
                                <img src="{{ asset('storage/' . $item->foto) }}" alt="{{ $item->nama_fasilitas }}" class="tr-thumb" loading="lazy">
                            @else
                                <div class="tr-thumb-placeholder"><x-icon name="building-2" /></div>
                            @endif
                        </div>
                        <div class="tr-card-body"><h3>{{ $item->nama_fasilitas }}</h3></div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    <section class="tr-section">
        <div class="tr-section-head">
            <div>
                <h2 class="tr-section-title">Tenaga Pendidik &amp; Staf</h2>
                <p class="tr-section-subtitle">Guru dan staf yang mendampingi kegiatan belajar siswa.</p>
            </div>
        </div>
        <div class="tr-grid tr-grid-4">
            @forelse ($guruStaff as $guru)
                <div class="tr-card tr-card-hover tr-person">
                    @if ($guru->foto)
                        <img src="{{ asset('storage/' . $guru->foto) }}" alt="{{ $guru->nama }}" loading="lazy">
                    @endif
                    <h3>{{ $guru->nama }}</h3>
                    <span class="badge-status badge-diterima">{{ $guru->jabatan }}</span>
                </div>
            @empty
                <div class="tr-card tr-empty">Data guru dan staf belum tersedia.</div>
            @endforelse
        </div>
    </section>
@endsection
