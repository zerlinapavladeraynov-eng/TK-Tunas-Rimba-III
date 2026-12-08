@extends('layouts.public')

@section('title', 'Beranda — TK Tunas Rimba')

@section('content')
    {{-- ================= HERO ================= --}}
    <section class="tr-hero">
        <div class="tr-hero-bg" aria-hidden="true"></div>
        <div class="tr-hero-copy">
            <span class="tr-hero-badge"><span class="dot"></span> Pendaftaran dibuka · TA {{ date('Y') }}/{{ date('Y') + 1 }}</span>
            <h1>Tempat <span class="hl">tumbuh</span>, belajar, dan bermain bersama.</h1>
            <p class="tr-hero-lead">TK Tunas Rimba menjadi tempat bagi anak-anak untuk mengenal dunia, mengembangkan kreativitas, membangun karakter, dan belajar melalui pengalaman yang menyenangkan.</p>
            <div class="tr-hero-actions">
                <a href="{{ route('pendaftaran.create') }}" class="btn btn-tr-orange btn-lg-tr">Daftar Sekarang <x-icon name="arrow-right" /></a>
                <a href="{{ route('public.profil') }}" class="btn btn-tr-ghost btn-lg-tr">Kenali Sekolah</a>
            </div>
            <ul class="tr-hero-points">
                <li><x-icon name="shield-check" /> Aman &amp; nyaman</li>
                <li><x-icon name="graduation-cap" /> {{ $stats['guru'] }} guru &amp; staf</li>
                <li><x-icon name="sprout" /> Kelompok A &amp; B</li>
            </ul>
        </div>

        <div class="tr-hero-art">
            <div class="tr-tilt" data-tilt>
                <x-hero-building />
                <div class="tr-chip tr-chip-a"><span class="ico"><x-icon name="users" /></span><div><strong>Portal Orang Tua</strong><small>Pantau pendaftaran &amp; jadwal</small></div></div>
                <div class="tr-chip tr-chip-b"><span class="ico"><x-icon name="smile" /></span><div><strong>Belajar sambil bermain</strong><small>Usia dini yang menyenangkan</small></div></div>
            </div>
        </div>
    </section>

    {{-- ================= STATISTIK (data asli database) ================= --}}
    <section class="tr-stats" aria-label="Statistik sekolah">
        <div class="tr-stat">
            <span class="ico"><x-icon name="baby" /></span>
            <div><div class="num" data-count="{{ $stats['siswa'] }}">{{ number_format($stats['siswa'], 0, ',', '.') }}</div><div class="lbl">Siswa Diterima</div></div>
        </div>
        <div class="tr-stat">
            <span class="ico"><x-icon name="graduation-cap" /></span>
            <div><div class="num" data-count="{{ $stats['guru'] }}">{{ number_format($stats['guru'], 0, ',', '.') }}</div><div class="lbl">Guru &amp; Staf</div></div>
        </div>
        <div class="tr-stat">
            <span class="ico"><x-icon name="door-open" /></span>
            <div><div class="num" data-count="{{ $stats['kelas'] }}">{{ number_format($stats['kelas'], 0, ',', '.') }}</div><div class="lbl">Kelas</div></div>
        </div>
        <div class="tr-stat">
            <span class="ico"><x-icon name="book-open" /></span>
            <div><div class="num" data-count="{{ $stats['program'] }}">{{ number_format($stats['program'], 0, ',', '.') }}</div><div class="lbl">Program Pembelajaran</div></div>
        </div>
    </section>

    {{-- ================= PROGRAM ================= --}}
    <section class="tr-section">
        <div class="tr-section-head">
            <div>
                <h2 class="tr-section-title">Program Pembelajaran</h2>
                <p class="tr-section-subtitle">Kurikulum terarah yang dirancang sesuai tahap perkembangan anak usia dini.</p>
            </div>
            <a href="{{ route('public.program') }}" class="btn btn-tr-outline btn-sm">Lihat Semua Program</a>
        </div>

        <div class="tr-grid tr-grid-4">
            @forelse ($programs as $program)
                <article class="tr-card tr-card-hover tr-card-media">
                    <div class="tr-thumb-wrap">
                        @if ($program->foto)
                            <img src="{{ asset('storage/' . $program->foto) }}" alt="{{ $program->nama_program }}" class="tr-thumb" loading="lazy">
                        @else
                            <div class="tr-thumb-placeholder"><x-icon name="book-open" /></div>
                        @endif
                    </div>
                    <div class="tr-card-body">
                        <h3>{{ $program->nama_program }}</h3>
                        <p>{{ Str::limit($program->deskripsi, 110) }}</p>
                    </div>
                </article>
            @empty
                <div class="tr-card tr-empty">Data program pembelajaran belum tersedia.</div>
            @endforelse
        </div>
    </section>

    {{-- ================= KEGIATAN & PENGUMUMAN ================= --}}
    <section class="tr-section">
        <div class="tr-grid tr-grid-2">
            <div class="tr-col">
                <div class="tr-section-head">
                    <div>
                        <h2 class="tr-section-title">Kegiatan Terbaru</h2>
                        <p class="tr-section-subtitle">Aktivitas siswa TK Tunas Rimba.</p>
                    </div>
                    <a href="{{ route('public.kegiatan') }}" class="tr-link-arrow" style="margin:0;padding:0;white-space:nowrap;">Semua <x-icon name="arrow-right" /></a>
                </div>
                <div class="tr-stack">
                    @forelse ($kegiatanTerbaru as $kegiatan)
                        <div class="tr-card tr-card-hover tr-note" style="background: var(--tr-cream);">
                            <span class="tr-meta"><x-icon name="calendar" /> {{ $kegiatan->tanggal->translatedFormat('d F Y') }}</span>
                            <h3>{{ $kegiatan->judul }}</h3>
                            <p>{{ Str::limit($kegiatan->deskripsi, 140) }}</p>
                        </div>
                    @empty
                        <div class="tr-card tr-empty">Belum ada kegiatan terjadwal.</div>
                    @endforelse
                </div>
            </div>

            <div class="tr-col">
                <div class="tr-section-head">
                    <div>
                        <h2 class="tr-section-title">Pengumuman Terbaru</h2>
                        <p class="tr-section-subtitle">Informasi resmi dari sekolah.</p>
                    </div>
                    <a href="{{ route('public.pengumuman') }}" class="tr-link-arrow" style="margin:0;padding:0;white-space:nowrap;">Semua <x-icon name="arrow-right" /></a>
                </div>
                <div class="tr-stack">
                    @forelse ($pengumumanTerbaru as $pengumuman)
                        <div class="tr-card tr-card-hover tr-note">
                            <span class="tr-meta"><x-icon name="megaphone" /> {{ $pengumuman->tanggal_publish->translatedFormat('d F Y') }}</span>
                            <h3>{{ $pengumuman->judul }}</h3>
                            <p>{{ Str::limit($pengumuman->isi, 140) }}</p>
                        </div>
                    @empty
                        <div class="tr-card tr-empty">Belum ada pengumuman terbaru.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </section>

    {{-- ================= GALERI ================= --}}
    <section class="tr-section">
        <div class="tr-section-head">
            <div>
                <h2 class="tr-section-title">Galeri Sekolah</h2>
                <p class="tr-section-subtitle">Dokumentasi kegiatan pembelajaran dan aktivitas siswa.</p>
            </div>
            <a href="{{ route('public.galeri') }}" class="btn btn-tr-outline btn-sm">Buka Galeri Lengkap</a>
        </div>
        <div class="tr-grid tr-grid-3">
            @forelse ($galeriPilihan as $item)
                <button type="button" class="tr-gallery-item tr-card tr-card-hover tr-card-media"
                        data-lightbox data-src="{{ asset('storage/' . $item->foto) }}"
                        data-title="{{ $item->judul }}" data-caption="{{ $item->kegiatan?->judul ?? 'Dokumentasi Sekolah' }}">
                    <div class="tr-thumb-wrap"><img src="{{ asset('storage/' . $item->foto) }}" alt="{{ $item->judul }}" class="tr-thumb" loading="lazy"></div>
                    <div class="tr-card-body">
                        <h3>{{ $item->judul }}</h3>
                        <span class="tr-meta"><x-icon name="calendar" /> {{ $item->kegiatan?->judul ?? 'Dokumentasi Sekolah' }}</span>
                    </div>
                </button>
            @empty
                <div class="tr-card tr-empty">Belum ada foto galeri.</div>
            @endforelse
        </div>
    </section>

    {{-- ================= JADWAL ================= --}}
    <section class="tr-section">
        <div class="tr-section-head">
            <div>
                <h2 class="tr-section-title">Informasi Jadwal Sekolah</h2>
                <p class="tr-section-subtitle">Gambaran jadwal kegiatan belajar mengajar setiap kelompok kelas.</p>
            </div>
            <a href="{{ route('public.jadwal') }}" class="btn btn-tr-outline btn-sm">Lihat Jadwal Lengkap</a>
        </div>
        <div class="tr-card overflow-hidden">
            <div class="table-responsive">
                <table class="table tr-table">
                    <thead><tr><th>Hari</th><th>Jam</th><th>Nama Jadwal</th><th>Kelas</th><th>Guru Pengampu</th></tr></thead>
                    <tbody>
                        @forelse ($jadwalRingkas as $jadwal)
                            <tr>
                                <td class="fw-semibold">{{ $jadwal->hari }}</td>
                                <td>{{ substr($jadwal->jam_mulai, 0, 5) }} – {{ substr($jadwal->jam_selesai, 0, 5) }} WIB</td>
                                <td>{{ $jadwal->nama_jadwal }}</td>
                                <td><span class="badge-status badge-diterima">{{ $jadwal->kelas?->nama_kelas ?? '-' }}</span></td>
                                <td>{{ $jadwal->guru?->nama ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted-tr py-4">Belum ada data jadwal tersedia.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    {{-- ================= CTA ================= --}}
    <section class="tr-section">
        <div class="tr-cta">
            <div>
                <h2>Siap bergabung bersama TK Tunas Rimba?</h2>
                <p>Daftarkan putra-putri Anda secara daring dan pantau perkembangan prosesnya melalui Portal Orang Tua.</p>
            </div>
            <div class="tr-cta-actions">
                <a href="{{ route('pendaftaran.create') }}" class="btn btn-tr-orange btn-lg-tr">Daftar Sekarang <x-icon name="arrow-right" /></a>
                <a href="{{ route('public.kontak') }}" class="btn btn-tr-ghost btn-lg-tr">Hubungi Kami</a>
            </div>
        </div>
    </section>

    @include('partials.lightbox')
@endsection
