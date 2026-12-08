@extends('layouts.admin')

@section('title', 'Laporan — Admin TK Tunas Rimba')
@section('page_title', 'Laporan Pendaftaran &amp; Kunjungan')
@section('breadcrumb', 'Filter periode, cetak, export Excel dan PDF dari data resmi database')

@section('content')
    <div class="tr-card p-3 p-md-4 mb-4 no-print">
        <form method="GET" action="{{ route('admin.laporan.index') }}" class="row g-3 align-items-end">
            <div class="col-sm-6 col-lg-2">
                <label class="form-label">Tahun Ajaran</label>
                <select name="tahun_ajaran" class="form-select">
                    <option value="">Semua</option>
                    @foreach ($tahunAjaranList as $ta)
                        <option value="{{ $ta }}" @selected($tahunAjaran === $ta)>{{ $ta }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-sm-6 col-lg-2">
                <label class="form-label">Jenjang</label>
                <select name="jenjang" class="form-select">
                    <option value="">Semua Jenjang</option>
                    <option value="Kelompok A (TK A)" @selected($jenjang === 'Kelompok A (TK A)')>Kelompok A (TK A)</option>
                    <option value="Kelompok B (TK B)" @selected($jenjang === 'Kelompok B (TK B)')>Kelompok B (TK B)</option>
                </select>
            </div>
            <div class="col-sm-6 col-lg-2">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="Menunggu" @selected($status === 'Menunggu')>Menunggu</option>
                    <option value="Diterima" @selected($status === 'Diterima')>Diterima</option>
                    <option value="Ditolak" @selected($status === 'Ditolak')>Ditolak</option>
                </select>
            </div>
            <div class="col-sm-6 col-lg-2">
                <label class="form-label">Tanggal Mulai</label>
                <input type="date" name="tanggal_mulai" value="{{ $tanggalMulai }}" class="form-control">
            </div>
            <div class="col-sm-6 col-lg-2">
                <label class="form-label">Tanggal Selesai</label>
                <input type="date" name="tanggal_selesai" value="{{ $tanggalSelesai }}" class="form-control">
            </div>
            <div class="col-sm-6 col-lg-2 d-flex gap-2">
                <button type="submit" class="btn btn-tr-primary flex-grow-1">Filter</button>
                <a href="{{ route('admin.laporan.index') }}" class="btn btn-tr-outline">Reset</a>
            </div>
        </form>

        <hr class="my-3">

        <div class="d-flex flex-wrap gap-2">
            <button type="button" onclick="window.print()" class="btn btn-tr-outline">
                <i class="bi bi-printer me-1"></i> Cetak Laporan
            </button>
            <a href="{{ route('admin.laporan.excel', request()->query()) }}" class="btn btn-tr-primary">
                <i class="bi bi-file-earmark-excel me-1"></i> Export Excel (.xlsx)
            </a>
            <a href="{{ route('admin.laporan.pdf', request()->query()) }}" class="btn btn-tr-orange">
                <i class="bi bi-file-earmark-pdf me-1"></i> Export PDF (.pdf)
            </a>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-md">
            <div class="tr-stat-card">
                <div class="small text-muted-tr">Total Pendaftar</div>
                <div class="h4 fw-bold mb-0">{{ $rekap['total'] }}</div>
            </div>
        </div>
        <div class="col-6 col-md">
            <div class="tr-stat-card">
                <div class="small text-muted-tr">Diterima</div>
                <div class="h4 fw-bold mb-0" style="color: var(--tr-green-dark);">{{ $rekap['diterima'] }}</div>
            </div>
        </div>
        <div class="col-6 col-md">
            <div class="tr-stat-card">
                <div class="small text-muted-tr">Menunggu</div>
                <div class="h4 fw-bold mb-0" style="color: #B55D0D;">{{ $rekap['menunggu'] }}</div>
            </div>
        </div>
        <div class="col-6 col-md">
            <div class="tr-stat-card">
                <div class="small text-muted-tr">Ditolak</div>
                <div class="h4 fw-bold mb-0 text-danger">{{ $rekap['ditolak'] }}</div>
            </div>
        </div>
        <div class="col-12 col-md">
            <div class="tr-stat-card">
                <div class="small text-muted-tr">Total Kunjungan</div>
                <div class="h4 fw-bold mb-0">{{ $rekap['kunjungan'] }}</div>
            </div>
        </div>
    </div>

    <div class="tr-card overflow-hidden mb-4">
        <div class="p-3 px-4 border-bottom">
            <h2 class="h6 mb-0">Rekap Data Pendaftaran Siswa</h2>
        </div>
        <div class="table-responsive">
            <table class="table tr-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>No. Pendaftaran</th>
                        <th>Nama Anak</th>
                        <th>Orang Tua</th>
                        <th>Jenjang</th>
                        <th>Tahun Ajaran</th>
                        <th>Status</th>
                        <th>Tanggal Daftar</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pendaftaranList as $idx => $item)
                        <tr>
                            <td>{{ $idx + 1 }}</td>
                            <td class="small fw-semibold">{{ $item->kode_pendaftaran }}</td>
                            <td class="fw-semibold">{{ $item->nama_anak }}</td>
                            <td>{{ $item->nama_orang_tua }}</td>
                            <td>{{ $item->jenjang }}</td>
                            <td>{{ $item->tahun_ajaran }}</td>
                            <td><span class="badge-status badge-{{ strtolower($item->status_pendaftaran) }}">{{ $item->status_pendaftaran }}</span></td>
                            <td class="small">{{ $item->created_at?->format('d/m/Y') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center text-muted-tr py-4">Tidak ada data pendaftaran pada rentang filter ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="tr-card overflow-hidden">
        <div class="p-3 px-4 border-bottom">
            <h2 class="h6 mb-0">Rekap Kunjungan Sekolah</h2>
        </div>
        <div class="table-responsive">
            <table class="table tr-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Jam</th>
                        <th>Calon Siswa / Pengunjung</th>
                        <th>Status</th>
                        <th>Catatan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($kunjunganList as $idx => $k)
                        <tr>
                            <td>{{ $idx + 1 }}</td>
                            <td>{{ $k->tanggal_kunjungan?->format('d/m/Y') }}</td>
                            <td>{{ substr((string) $k->jam_kunjungan, 0, 5) }} WIB</td>
                            <td>{{ $k->pendaftaran?->nama_anak ?? 'Pengunjung Umum' }}</td>
                            <td>{{ $k->status_kunjungan }}</td>
                            <td class="small">{{ $k->catatan ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted-tr py-4">Tidak ada data kunjungan pada rentang filter ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
