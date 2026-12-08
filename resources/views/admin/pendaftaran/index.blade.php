@extends('layouts.admin')

@section('title', 'Data Pendaftaran — Admin TK Tunas Rimba')
@section('page_title', 'Data Pendaftaran')
@section('breadcrumb', 'Kelola calon siswa, filter jenjang/tahun ajaran/status, dan unduh rekap Excel')

@section('content')
    <div class="tr-card p-3 p-md-4 mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <form method="GET" action="{{ route('admin.pendaftaran.index') }}" class="d-flex flex-wrap gap-2 flex-grow-1">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control" style="max-width: 230px;" placeholder="Cari nama anak / nomor...">
                <select name="tahun_ajaran" class="form-select" style="max-width: 155px;">
                    <option value="">Semua Tahun</option>
                    @foreach ($tahunAjaranList as $ta)
                        <option value="{{ $ta }}" @selected(request('tahun_ajaran') === $ta)>{{ $ta }}</option>
                    @endforeach
                </select>
                <select name="jenjang" class="form-select" style="max-width: 195px;">
                    <option value="">Semua Jenjang</option>
                    <option value="Kelompok A (TK A)" @selected(request('jenjang') === 'Kelompok A (TK A)')>Kelompok A (TK A)</option>
                    <option value="Kelompok B (TK B)" @selected(request('jenjang') === 'Kelompok B (TK B)')>Kelompok B (TK B)</option>
                </select>
                <select name="status" class="form-select" style="max-width: 160px;">
                    <option value="">Semua Status</option>
                    <option value="Menunggu" @selected(request('status') === 'Menunggu')>Menunggu</option>
                    <option value="Diterima" @selected(request('status') === 'Diterima')>Diterima</option>
                    <option value="Ditolak" @selected(request('status') === 'Ditolak')>Ditolak</option>
                </select>
                <button type="submit" class="btn btn-tr-primary"><i class="bi bi-search me-1"></i> Filter</button>
                @if (request()->anyFilled(['search', 'status', 'jenjang', 'tahun_ajaran']))
                    <a href="{{ route('admin.pendaftaran.index') }}" class="btn btn-tr-outline">Reset</a>
                @endif
            </form>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.pendaftaran.excel', request()->only(['tahun_ajaran', 'jenjang', 'status'])) }}" class="btn btn-tr-primary">
                    <i class="bi bi-file-earmark-excel me-1"></i> Unduh Excel (.xlsx)
                </a>
                <button type="button" class="btn btn-tr-orange" data-bs-toggle="modal" data-bs-target="#addPendaftaranModal">
                    <i class="bi bi-plus-lg me-1"></i> Tambah Data
                </button>
            </div>
        </div>
    </div>

    <div class="tr-card overflow-hidden">
        <div class="table-responsive">
            <table class="table tr-table">
                <thead>
                    <tr>
                        <th>No. Pendaftaran</th>
                        <th>Nama Anak</th>
                        <th>Orang Tua</th>
                        <th>Jenjang &amp; Tahun</th>
                        <th>Tanggal Daftar</th>
                        <th>Status</th>
                        <th>Akun Portal</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pendaftaranList as $item)
                        <tr>
                            <td class="small fw-semibold">{{ $item->kode_pendaftaran }}</td>
                            <td>
                                <div class="fw-semibold">{{ $item->nama_anak }}</div>
                                <small class="text-muted-tr">{{ $item->jenis_kelamin }}</small>
                            </td>
                            <td>
                                <div>{{ $item->nama_orang_tua }}</div>
                                <small class="text-muted-tr">{{ $item->no_whatsapp }}</small>
                            </td>
                            <td class="small">
                                <div class="fw-semibold">{{ $item->jenjang }}</div>
                                <small class="text-muted-tr">TA {{ $item->tahun_ajaran }}</small>
                            </td>
                            <td class="small">{{ $item->created_at?->translatedFormat('d M Y') }}</td>
                            <td>
                                <span class="badge-status badge-{{ strtolower($item->status_pendaftaran) }}">
                                    {{ $item->status_pendaftaran }}
                                </span>
                            </td>
                            <td class="small">
                                @if ($item->user)
                                    <span class="badge-status badge-diterima"><i class="bi bi-link-45deg"></i> Terhubung</span>
                                @elseif ($item->status_pendaftaran === 'Diterima')
                                    <span class="badge-status badge-info-soft">Kode: {{ $item->kode_verifikasi ?? '-' }}</span>
                                @else
                                    <span class="text-muted-tr">Belum aktif</span>
                                @endif
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('admin.pendaftaran.show', $item) }}" class="btn btn-sm btn-tr-outline" title="Detail &amp; Ubah Status">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('admin.pendaftaran.edit', $item) }}" class="btn btn-sm btn-outline-secondary" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form method="POST" action="{{ route('admin.pendaftaran.destroy', $item) }}" class="d-inline" onsubmit="return confirm('Hapus data pendaftaran ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted-tr py-4">Tidak ada data pendaftaran yang sesuai.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($pendaftaranList->hasPages())
            <div class="p-3 border-top">{{ $pendaftaranList->links() }}</div>
        @endif
    </div>

    <!-- Modal Tambah Pendaftaran -->
    <div class="modal fade" id="addPendaftaranModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form method="POST" action="{{ route('admin.pendaftaran.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">Tambah Data Pendaftaran</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Nama Lengkap Anak</label>
                                <input type="text" name="nama_anak" class="form-control" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Tempat Lahir</label>
                                <input type="text" name="tempat_lahir" class="form-control" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Tanggal Lahir</label>
                                <input type="date" name="tanggal_lahir" class="form-control" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Jenis Kelamin</label>
                                <select name="jenis_kelamin" class="form-select" required>
                                    <option value="Laki-laki">Laki-laki</option>
                                    <option value="Perempuan">Perempuan</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Jenjang</label>
                                <select name="jenjang" class="form-select" required>
                                    <option value="Kelompok A (TK A)">Kelompok A (TK A)</option>
                                    <option value="Kelompok B (TK B)">Kelompok B (TK B)</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Tahun Ajaran</label>
                                <input type="text" name="tahun_ajaran" class="form-control" value="{{ date('Y') . '/' . (date('Y') + 1) }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Penempatan Kelas</label>
                                <select name="id_kelas" class="form-select" required>
                                    @foreach ($kelasList as $kelas)
                                        <option value="{{ $kelas->id_kelas }}">{{ $kelas->nama_kelas }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Nama Orang Tua / Wali</label>
                                <input type="text" name="nama_orang_tua" class="form-control" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Nomor WhatsApp</label>
                                <input type="text" name="no_whatsapp" class="form-control" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Alamat</label>
                                <textarea name="alamat" rows="2" class="form-control" required></textarea>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Akta Kelahiran (PDF/JPG/PNG)</label>
                                <input type="file" name="akta_kelahiran" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Kartu Keluarga (PDF/JPG/PNG)</label>
                                <input type="file" name="kartu_keluarga" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Pas Foto Anak (PDF/JPG/PNG)</label>
                                <input type="file" name="foto_anak" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Catatan Admin (Opsional)</label>
                                <textarea name="catatan_admin" rows="2" class="form-control"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-tr-primary">Simpan Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
