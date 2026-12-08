@extends('layouts.admin')

@section('title', 'Kunjungan Sekolah — Admin TK Tunas Rimba')
@section('page_title', 'Data Kunjungan')
@section('breadcrumb', 'Kelola jadwal kunjungan calon orang tua & pesan pengunjung')

@section('content')
    <div class="d-flex justify-content-end mb-3">
        <button type="button" class="btn btn-tr-orange" data-bs-toggle="modal" data-bs-target="#addKunjunganModal">
            <i class="bi bi-plus-lg me-1"></i> Tambah Kunjungan
        </button>
    </div>

    <div class="tr-card overflow-hidden">
        <div class="table-responsive">
            <table class="table tr-table">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Jam</th>
                        <th>Calon Siswa / Pengunjung</th>
                        <th>Status</th>
                        <th>Catatan</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($kunjunganList as $item)
                        <tr>
                            <td class="fw-semibold">{{ $item->tanggal_kunjungan?->translatedFormat('d M Y') }}</td>
                            <td>{{ substr((string) $item->jam_kunjungan, 0, 5) }} WIB</td>
                            <td>{{ $item->pendaftaran?->nama_anak ?? 'Pengunjung Umum' }}</td>
                            <td>
                                @php
                                    $badgeClass = match ($item->status_kunjungan) {
                                        'Selesai' => 'badge-diterima',
                                        'Dibatalkan' => 'badge-ditolak',
                                        default => 'badge-menunggu',
                                    };
                                @endphp
                                <span class="badge-status {{ $badgeClass }}">{{ $item->status_kunjungan }}</span>
                            </td>
                            <td class="small">{{ $item->catatan ?? '-' }}</td>
                            <td class="text-end text-nowrap">
                                <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#editKunjungan{{ $item->id_kunjungan }}">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <form method="POST" action="{{ route('admin.kunjungan.destroy', $item) }}" class="d-inline" onsubmit="return confirm('Hapus data kunjungan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>

                        <div class="modal fade" id="editKunjungan{{ $item->id_kunjungan }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form method="POST" action="{{ route('admin.kunjungan.update', $item) }}">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-header">
                                            <h5 class="modal-title">Edit Kunjungan</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body d-grid gap-3">
                                            <div>
                                                <label class="form-label">Pendaftar Terkait (Opsional)</label>
                                                <select name="id_pendaftaran" class="form-select">
                                                    <option value="">-- Pengunjung Umum --</option>
                                                    @foreach ($pendaftaranList as $p)
                                                        <option value="{{ $p->id_pendaftaran }}" @selected($item->id_pendaftaran == $p->id_pendaftaran)>
                                                            {{ $p->nama_anak }} ({{ $p->kode_pendaftaran }})
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="row g-2">
                                                <div class="col-6">
                                                    <label class="form-label">Tanggal</label>
                                                    <input type="date" name="tanggal_kunjungan" class="form-control" value="{{ $item->tanggal_kunjungan?->format('Y-m-d') }}" required>
                                                </div>
                                                <div class="col-6">
                                                    <label class="form-label">Jam</label>
                                                    <input type="time" name="jam_kunjungan" class="form-control" value="{{ substr((string) $item->jam_kunjungan, 0, 5) }}" required>
                                                </div>
                                            </div>
                                            <div>
                                                <label class="form-label">Status Kunjungan</label>
                                                <select name="status_kunjungan" class="form-select" required>
                                                    @foreach (['Dijadwalkan', 'Menunggu', 'Selesai', 'Dibatalkan'] as $st)
                                                        <option value="{{ $st }}" @selected($item->status_kunjungan === $st)>{{ $st }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div>
                                                <label class="form-label">Catatan</label>
                                                <textarea name="catatan" rows="3" class="form-control">{{ $item->catatan }}</textarea>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-tr-primary">Simpan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted-tr py-4">Belum ada data kunjungan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($kunjunganList->hasPages())
            <div class="p-3 border-top">{{ $kunjunganList->links() }}</div>
        @endif
    </div>

    <div class="modal fade" id="addKunjunganModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST" action="{{ route('admin.kunjungan.store') }}">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">Tambah Kunjungan</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body d-grid gap-3">
                        <div>
                            <label class="form-label">Pendaftar Terkait (Opsional)</label>
                            <select name="id_pendaftaran" class="form-select">
                                <option value="">-- Pengunjung Umum --</option>
                                @foreach ($pendaftaranList as $p)
                                    <option value="{{ $p->id_pendaftaran }}">{{ $p->nama_anak }} ({{ $p->kode_pendaftaran }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="row g-2">
                            <div class="col-6">
                                <label class="form-label">Tanggal</label>
                                <input type="date" name="tanggal_kunjungan" class="form-control" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label">Jam</label>
                                <input type="time" name="jam_kunjungan" class="form-control" value="09:00" required>
                            </div>
                        </div>
                        <div>
                            <label class="form-label">Status Kunjungan</label>
                            <select name="status_kunjungan" class="form-select" required>
                                <option value="Dijadwalkan">Dijadwalkan</option>
                                <option value="Menunggu">Menunggu</option>
                                <option value="Selesai">Selesai</option>
                                <option value="Dibatalkan">Dibatalkan</option>
                            </select>
                        </div>
                        <div>
                            <label class="form-label">Catatan</label>
                            <textarea name="catatan" rows="3" class="form-control"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-tr-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
