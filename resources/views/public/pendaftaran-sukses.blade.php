@extends('layouts.public')

@section('title', 'Pendaftaran Berhasil — TK Tunas Rimba')

@section('content')
    <section>
        <div style="max-width: 720px; margin: 1rem auto;">
            <div class="tr-card p-4 p-md-5 text-center">
                <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3" style="width: 64px; height: 64px; background-color: var(--tr-green-light); color: var(--tr-green-dark);">
                    <i class="bi bi-check-lg fs-2"></i>
                </div>
                <h1 class="h3 mb-2">Pendaftaran Berhasil Dikirim</h1>
                <p class="text-muted-tr mb-4">
                    Data pendaftaran dan berkas lampiran telah tersimpan. Status pendaftaran saat ini adalah <strong>Menunggu</strong> pemeriksaan oleh admin sekolah.
                </p>

                <div class="tr-card-soft p-4 text-start mb-4">
                    <div class="small text-uppercase fw-semibold text-muted-tr mb-1">Nomor Pendaftaran</div>
                    <div class="h4 fw-bold mb-3" style="color: var(--tr-green-dark);">{{ $summary['kode_pendaftaran'] }}</div>
                    <div class="row g-2 small">
                        <div class="col-sm-6">
                            <span class="text-muted-tr">Nama Anak:</span><br>
                            <strong>{{ $summary['nama_anak'] }}</strong>
                        </div>
                        <div class="col-sm-6">
                            <span class="text-muted-tr">Tempat &amp; Tanggal Lahir:</span><br>
                            <strong>{{ $summary['tempat_tanggal_lahir'] }}</strong>
                        </div>
                        <div class="col-sm-6">
                            <span class="text-muted-tr">Jenis Kelamin:</span><br>
                            <strong>{{ $summary['jenis_kelamin'] }}</strong>
                        </div>
                        <div class="col-sm-6">
                            <span class="text-muted-tr">Orang Tua / Wali:</span><br>
                            <strong>{{ $summary['nama_orang_tua'] }}</strong>
                        </div>
                        <div class="col-sm-6">
                            <span class="text-muted-tr">Jenjang / Tahun Ajaran:</span><br>
                            <strong>{{ $summary['jenjang'] }} ({{ $summary['tahun_ajaran'] }})</strong>
                        </div>
                        <div class="col-sm-6">
                            <span class="text-muted-tr">Status Pendaftaran:</span><br>
                            <span class="badge-status badge-menunggu mt-1">{{ $summary['status'] }}</span>
                        </div>
                    </div>
                </div>

                <div class="alert border-0 text-start small mb-4" style="background-color:#FFF3E5;color:#8D4608;">
                    <i class="bi bi-info-circle me-1"></i>
                    Simpan nomor pendaftaran di atas. Akses portal orang tua baru dapat diaktifkan setelah anak dinyatakan <strong>Diterima</strong> oleh admin dan proses verifikasi selesai.
                </div>

                <div class="d-flex flex-wrap justify-content-center gap-2">
                    <a href="{{ route('home') }}" class="btn btn-tr-primary">Kembali ke Beranda</a>
                    <a href="{{ route('pendaftaran.create') }}" class="btn btn-tr-outline">Daftarkan Anak Lain</a>
                </div>
            </div>
        </div>
    </section>
@endsection
