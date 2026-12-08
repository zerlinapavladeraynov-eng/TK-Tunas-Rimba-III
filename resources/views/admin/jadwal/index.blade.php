@extends('layouts.admin')

@section('title', 'Jadwal Sekolah — Admin TK Tunas Rimba')
@section('page_title', 'Jadwal Pelajaran &amp; Kegiatan Kelas')
@section('breadcrumb', 'Kelola jadwal harian per kelas dan guru pengampu')

@section('content')
    <div class="tr-card p-3 p-md-4 mb-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
        <form method="GET" action="{{ route('admin.jadwal.index') }}" class="d-flex gap-2">
            <select name="kelas" class="form-select" style="max-width: 240px;">
                <option value="">Semua Kelas</option>
                @foreach ($kelasList as $kelas)
                    <option value="{{ $kelas->id_kelas }}" @selected(request('kelas') == $kelas->id_kelas)>{{ $kelas->nama_kelas }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-tr-primary">Filter</button>
        </form>
        <button type="button" class="btn btn-tr-orange" data-bs-toggle="modal" data-bs-target="#addJadwalModal">
            <i class="bi bi-plus-lg me-1"></i> Tambah Jadwal
        </button>
    </div>

    <div class="tr-card overflow-hidden">
        <div class="table-responsive">
            <table class="table tr-table">
                <thead>
                    <tr>
                        <th>Hari</th>
                        <th>Jam</th>
                        <th>Nama Jadwal</th>
                        <th>Kelas</th>
                        <th>Guru Pengampu</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($jadwalList as $item)
                        <tr>
                            <td class="fw-semibold">{{ $item->hari }}</td>
                            <td>{{ substr($item->jam_mulai, 0, 5) }} – {{ substr($item->jam_selesai, 0, 5) }} WIB</td>
                            <td>{{ $item->nama_jadwal }}</td>
                            <td><span class="badge-status badge-diterima">{{ $item->kelas?->nama_kelas ?? '-' }}</span></td>
                            <td>{{ $item->guru?->nama ?? '-' }}</td>
                            <td class="text-end text-nowrap">
                                <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#editJadwal{{ $item->id_jadwal }}">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <form method="POST" action="{{ route('admin.jadwal.destroy', $item) }}" class="d-inline" onsubmit="return confirm('Hapus jadwal ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>

                        <div class="modal fade" id="editJadwal{{ $item->id_jadwal }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form method="POST" action="{{ route('admin.jadwal.update', $item) }}">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-header">
                                            <h5 class="modal-title">Edit Jadwal</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body d-grid gap-3">
                                            <div>
                                                <label class="form-label">Nama Jadwal</label>
                                                <input type="text" name="nama_jadwal" class="form-control" value="{{ $item->nama_jadwal }}" required>
                                            </div>
                                            <div>
                                                <label class="form-label">Hari</label>
                                                <select name="hari" class="form-select" required>
                                                    @foreach (['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'] as $hari)
                                                        <option value="{{ $hari }}" @selected($item->hari === $hari)>{{ $hari }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="row g-2">
                                                <div class="col-6">
                                                    <label class="form-label">Jam Mulai</label>
                                                    <input type="time" name="jam_mulai" class="form-control" value="{{ substr($item->jam_mulai, 0, 5) }}" required>
                                                </div>
                                                <div class="col-6">
                                                    <label class="form-label">Jam Selesai</label>
                                                    <input type="time" name="jam_selesai" class="form-control" value="{{ substr($item->jam_selesai, 0, 5) }}" required>
                                                </div>
                                            </div>
                                            <div>
                                                <label class="form-label">Kelas</label>
                                                <select name="id_kelas" class="form-select" required>
                                                    @foreach ($kelasList as $kelas)
                                                        <option value="{{ $kelas->id_kelas }}" @selected($item->id_kelas == $kelas->id_kelas)>{{ $kelas->nama_kelas }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div>
                                                <label class="form-label">Guru Pengampu</label>
                                                <select name="id_guru" class="form-select">
                                                    <option value="">-- Pilih Guru --</option>
                                                    @foreach ($guruList as $guru)
                                                        <option value="{{ $guru->id_guru }}" @selected($item->id_guru == $guru->id_guru)>{{ $guru->nama }}</option>
                                                    @endforeach
                                                </select>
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
                        <tr><td colspan="6" class="text-center text-muted-tr py-4">Belum ada data jadwal.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($jadwalList->hasPages())
            <div class="p-3 border-top">{{ $jadwalList->links() }}</div>
        @endif
    </div>

    <div class="modal fade" id="addJadwalModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST" action="{{ route('admin.jadwal.store') }}">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">Tambah Jadwal Baru</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body d-grid gap-3">
                        <div>
                            <label class="form-label">Nama Jadwal</label>
                            <input type="text" name="nama_jadwal" class="form-control" placeholder="Contoh: Bahasa Indonesia & Literasi" required>
                        </div>
                        <div>
                            <label class="form-label">Hari</label>
                            <select name="hari" class="form-select" required>
                                @foreach (['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'] as $hari)
                                    <option value="{{ $hari }}">{{ $hari }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="row g-2">
                            <div class="col-6">
                                <label class="form-label">Jam Mulai</label>
                                <input type="time" name="jam_mulai" class="form-control" value="07:30" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label">Jam Selesai</label>
                                <input type="time" name="jam_selesai" class="form-control" value="09:00" required>
                            </div>
                        </div>
                        <div>
                            <label class="form-label">Kelas</label>
                            <select name="id_kelas" class="form-select" required>
                                @foreach ($kelasList as $kelas)
                                    <option value="{{ $kelas->id_kelas }}">{{ $kelas->nama_kelas }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="form-label">Guru Pengampu</label>
                            <select name="id_guru" class="form-select">
                                <option value="">-- Pilih Guru --</option>
                                @foreach ($guruList as $guru)
                                    <option value="{{ $guru->id_guru }}">{{ $guru->nama }}</option>
                                @endforeach
                            </select>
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
