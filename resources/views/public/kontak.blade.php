@extends('layouts.public')

@section('title', 'Kontak & Kunjungan — TK Tunas Rimba')

@php
    $kontakRaw = (string) ($profil?->kontak ?? '');
    $email = preg_match('/[A-Z0-9._%+\-]+@[A-Z0-9.\-]+\.[A-Z]{2,}/i', $kontakRaw, $m) ? $m[0] : null;

    // Ambil nomor telepon dari teks kontak; nomor berawalan 08/62/+62 dianggap dapat dihubungi via WhatsApp.
    preg_match_all('/(?:\+?62|0)[0-9][0-9\s\-]{7,14}[0-9]/', $kontakRaw, $nums);
    $telepon = collect($nums[0] ?? [])->map(fn ($n) => trim($n))->unique()->values();
    $wa = $telepon->first(fn ($n) => preg_match('/^(\+?62|08)/', preg_replace('/\s|-/', '', $n)));
    $waLink = null;
    if ($wa) {
        $d = preg_replace('/\D+/', '', $wa);
        $waLink = 'https://wa.me/' . (str_starts_with($d, '62') ? $d : '62' . ltrim($d, '0'));
    }
    $instagram = preg_match('/Instagram:\s*(@?[A-Za-z0-9_.]+)/i', $kontakRaw, $igMatch) ? $igMatch[1] : null;
    $instagramHandle = $instagram ? ltrim($instagram, '@') : null;
    $mapQuery = trim((string) ($profil?->alamat ?? ''));
    $hariBelajar = collect($jamBelajar['hari'] ?? []);
@endphp

@section('content')
    <x-page-header eyebrow="KONTAK" title="Kontak Sekolah"
        subtitle="Informasi kontak resmi serta formulir pesan dan permohonan kunjungan sekolah." />

    <div class="tr-grid" style="grid-template-columns: minmax(0, 5fr) minmax(0, 7fr);" id="kontakGrid">
        <div class="tr-grid" style="align-content: start;">
            <div class="tr-card p-4">
                <h2 class="h4 mb-3">Informasi Kontak</h2>
                <ul class="tr-info-list">
                    <li><span class="ico"><x-icon name="map-pin" /></span><div><div class="k">Alamat</div><div class="v">{{ $profil?->alamat ?? '-' }}</div></div></li>
                    <li><span class="ico"><x-icon name="message-circle" /></span>
                        <div><div class="k">WhatsApp</div>
                            <div class="v">@if ($waLink)<a href="{{ $waLink }}" target="_blank" rel="noopener">{{ $wa }}</a>@else - @endif</div></div></li>
                    <li><span class="ico"><x-icon name="mail" /></span>
                        <div><div class="k">Email</div>
                            <div class="v">@if ($email)<a href="mailto:{{ $email }}">{{ $email }}</a>@else - @endif</div></div></li>
                    <li><span class="ico"><x-icon name="instagram" /></span>
                        <div><div class="k">Instagram</div>
                            <div class="v">@if ($instagramHandle)<a href="https://instagram.com/{{ $instagramHandle }}" target="_blank" rel="noopener">{{ '@' . $instagramHandle }}</a>@else - @endif</div></div></li>
                    <li><span class="ico"><x-icon name="clock" /></span>
                        <div><div class="k">Jam Operasional</div>
                            <div class="v">@if ($jamBelajar['mulai'] && $jamBelajar['selesai'])
                                {{ $hariBelajar->isNotEmpty() ? $hariBelajar->first() . ' – ' . $hariBelajar->last() . ', ' : '' }}{{ substr($jamBelajar['mulai'], 0, 5) }} – {{ substr($jamBelajar['selesai'], 0, 5) }} WIB
                            @else Hubungi sekolah untuk informasi jam layanan. @endif</div></div></li>
                </ul>
            </div>

            <div class="tr-card p-4" style="background: var(--tr-green-light); border-color:#CADFCB;">
                <div class="fw-bold mb-1" style="color: var(--tr-green-dark);">Ingin mendaftarkan putra/putri Anda?</div>
                <p class="small text-muted-tr mb-3">Pendaftaran dapat dilakukan secara daring melalui formulir pendaftaran siswa baru.</p>
                <a href="{{ route('pendaftaran.create') }}" class="btn btn-tr-orange btn-sm">Buka Formulir Pendaftaran</a>
            </div>
        </div>

        <div class="tr-grid" style="align-content: start;">
            <div class="tr-card p-4 p-md-5">
                <h2 class="h4 mb-1">Formulir Pesan Pengunjung</h2>
                <p class="small text-muted-tr mb-4">Kirimkan pertanyaan atau ajukan jadwal kunjungan ke sekolah. Pesan akan diteruskan kepada admin.</p>

                <form method="POST" action="{{ route('public.kontak.kirim') }}">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="nama_pengirim" class="form-label">Nama Lengkap</label>
                            <input type="text" id="nama_pengirim" name="nama_pengirim" class="form-control @error('nama_pengirim') is-invalid @enderror" value="{{ old('nama_pengirim') }}" required>
                            @error('nama_pengirim')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label for="kontak_pengirim" class="form-label">Nomor WhatsApp / Email</label>
                            <input type="text" id="kontak_pengirim" name="kontak_pengirim" class="form-control @error('kontak_pengirim') is-invalid @enderror" value="{{ old('kontak_pengirim') }}" placeholder="Contoh: 081234567890" required>
                            @error('kontak_pengirim')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label for="tanggal_kunjungan" class="form-label">Rencana Tanggal Kunjungan (Opsional)</label>
                            <input type="date" id="tanggal_kunjungan" name="tanggal_kunjungan" class="form-control @error('tanggal_kunjungan') is-invalid @enderror" value="{{ old('tanggal_kunjungan') }}">
                            @error('tanggal_kunjungan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label for="jam_kunjungan" class="form-label">Jam Kunjungan (Opsional)</label>
                            <input type="time" id="jam_kunjungan" name="jam_kunjungan" class="form-control @error('jam_kunjungan') is-invalid @enderror" value="{{ old('jam_kunjungan', '09:00') }}">
                            @error('jam_kunjungan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label for="pesan" class="form-label">Pesan / Keperluan</label>
                            <textarea id="pesan" name="pesan" rows="4" class="form-control @error('pesan') is-invalid @enderror" required>{{ old('pesan') }}</textarea>
                            @error('pesan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-tr-primary px-4"><x-icon name="send" /> Kirim Pesan</button>
                        </div>
                    </div>
                </form>
            </div>

            @if ($mapQuery !== '')
                <div class="tr-card p-3">
                    <iframe class="tr-map" title="Peta lokasi TK Tunas Rimba" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
                            src="https://maps.google.com/maps?q={{ urlencode($mapQuery) }}&output=embed"></iframe>
                    <div class="px-2 pt-2 small">
                        <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($mapQuery) }}" target="_blank" rel="noopener" class="fw-semibold text-decoration-none">Buka di Google Maps &rarr;</a>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection

@push('styles')
<style>
    @media (max-width: 991.98px) { #kontakGrid { grid-template-columns: 1fr !important; } }
</style>
@endpush
