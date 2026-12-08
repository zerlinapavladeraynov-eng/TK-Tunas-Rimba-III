@extends('layouts.admin')

@section('title', 'Data Kelas — Admin TK Tunas Rimba')
@section('page_title', 'Data Kelas')
@section('breadcrumb', 'Kelola kelompok kelas, kapasitas, dan guru pengampu')

@section('content')
    <div class="d-flex justify-content-end mb-3">
        <button type="button" class="btn btn-tr-orange" data-bs-toggle="modal" data-bs-target="#addKelasModal">
            <i class="bi bi-plus-lg me-1"></i> Tambah Kelas
        </button>
    </div>

    <div class="tr-card overflow-hidden">
        <div class="table-responsive">
            <table class="table tr-table">
                <thead>
                    <tr>
                        <th>Nama Kelas</th>
                        <th>Kelompok</th>
                        <th>Kapasitas</th>
                        <th>Pendaftar</th>
                        <th>Guru Pengampu</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($kelasList as $kelas)
                        <tr>
                            <td class="fw-semibold">{{ $kelas->nama_kelas }}</td>
                            <td>{{ $kelas->kelompok }}</td>
                            <td>{{ $kelas->kapasitas }} siswa</td>
                            <td>{{ $kelas->pendaftaran_count }} pendaftar</td>
                            <td>{{ $kelas->guru?->nama ?? '-' }}</td>
                            <td class="text-end text-nowrap">
                                <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#editKelas{{ $kelas->id_kelas }}">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <form method="POST" action="{{ route('admin.kelas.destroy', $kelas) }}" class="d-inline" onsubmit="return confirm('Hapus kelas ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>

                        <div class="modal fade" id="editKelas{{ $kelas->id_kelas }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form method="POST" action="{{ route('admin.kelas.update', $kelas) }}">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-header">
                                            <h5 class="modal-title">Edit Kelas</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body d-grid gap-3">
                                            <div>
                                                <label class="form-label">Nama Kelas</label>
                                                <input type="text" name="nama_kelas" class="form-control" value="{{ $kelas->nama_kelas }}" required>
                                            </div>
                                            <div>
                                                <label class="form-label">Kelompok</label>
                                                <input type="text" name="kelompok" class="form-control" value="{{ $kelas->kelompok }}" required>
                                            </div>
                                            <div>
                                                <label class="form-label">Kapasitas</label>
                                                <input type="number" name="kapasitas" class="form-control" min="1" value="{{ $kelas->kapasitas }}" required>
                                            </div>
                                            <div>
                                                <label class="form-label">Guru Pengampu</label>
                                                <select name="id_guru" class="form-select">
                                                    <option value="">-- Belum Ditentukan --</option>
                                                    @foreach ($guruList as $guru)
                                                        <option value="{{ $guru->id_guru }}" @selected($kelas->id_guru == $guru->id_guru)>{{ $guru->nama }}</option>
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
                        <tr><td colspan="6" class="text-center text-muted-tr py-4">Belum ada data kelas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="modal fade" id="addKelasModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST" action="{{ route('admin.kelas.store') }}">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">Tambah Kelas Baru</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body d-grid gap-3">
                        <div>
                            <label class="form-label">Nama Kelas</label>
                            <input type="text" name="nama_kelas" class="form-control" placeholder="Contoh: Kelompok A - Kenanga" required>
                        </div>
                        <div>
                            <label class="form-label">Kelompok</label>
                            <input type="text" name="kelompok" class="form-control" placeholder="Contoh: Kelompok A (Usia 4-5 Tahun)" required>
                        </div>
                        <div>
                            <label class="form-label">Kapasitas</label>
                            <input type="number" name="kapasitas" class="form-control" min="1" value="20" required>
                        </div>
                        <div>
                            <label class="form-label">Guru Pengampu</label>
                            <select name="id_guru" class="form-select">
                                <option value="">-- Belum Ditentukan --</option>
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
