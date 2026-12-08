@extends('layouts.admin')

@section('title', 'Kegiatan Sekolah — Admin TK Tunas Rimba')
@section('page_title', 'Kegiatan Sekolah')
@section('breadcrumb', 'Kelola agenda kegiatan akademik dan dokumentasi')

@section('content')
    <div class="d-flex justify-content-end mb-3">
        <button type="button" class="btn btn-tr-orange" data-bs-toggle="modal" data-bs-target="#addKegiatanModal">
            <i class="bi bi-plus-lg me-1"></i> Tambah Kegiatan
        </button>
    </div>

    <div class="tr-card overflow-hidden">
        <div class="table-responsive">
            <table class="table tr-table">
                <thead>
                    <tr>
                        <th>Judul Kegiatan</th>
                        <th>Tanggal</th>
                        <th>Deskripsi</th>
                        <th>Galeri</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($kegiatanList as $item)
                        <tr>
                            <td class="fw-semibold">{{ $item->judul }}</td>
                            <td class="text-nowrap">{{ $item->tanggal->translatedFormat('d M Y') }}</td>
                            <td class="small">{{ Str::limit($item->deskripsi, 110) }}</td>
                            <td>{{ $item->galeri_count }} foto</td>
                            <td class="text-end text-nowrap">
                                <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#editKegiatan{{ $item->id_kegiatan }}">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <form method="POST" action="{{ route('admin.kegiatan.destroy', $item) }}" class="d-inline" onsubmit="return confirm('Hapus kegiatan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>

                        <div class="modal fade" id="editKegiatan{{ $item->id_kegiatan }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form method="POST" action="{{ route('admin.kegiatan.update', $item) }}">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-header">
                                            <h5 class="modal-title">Edit Kegiatan</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body d-grid gap-3">
                                            <div>
                                                <label class="form-label">Judul Kegiatan</label>
                                                <input type="text" name="judul" class="form-control" value="{{ $item->judul }}" required>
                                            </div>
                                            <div>
                                                <label class="form-label">Tanggal</label>
                                                <input type="date" name="tanggal" class="form-control" value="{{ $item->tanggal->format('Y-m-d') }}" required>
                                            </div>
                                            <div>
                                                <label class="form-label">Deskripsi</label>
                                                <textarea name="deskripsi" rows="4" class="form-control" required>{{ $item->deskripsi }}</textarea>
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
                        <tr><td colspan="5" class="text-center text-muted-tr py-4">Belum ada kegiatan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($kegiatanList->hasPages())
            <div class="p-3 border-top">{{ $kegiatanList->links() }}</div>
        @endif
    </div>

    <div class="modal fade" id="addKegiatanModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST" action="{{ route('admin.kegiatan.store') }}">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">Tambah Kegiatan</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body d-grid gap-3">
                        <div>
                            <label class="form-label">Judul Kegiatan</label>
                            <input type="text" name="judul" class="form-control" required>
                        </div>
                        <div>
                            <label class="form-label">Tanggal</label>
                            <input type="date" name="tanggal" class="form-control" required>
                        </div>
                        <div>
                            <label class="form-label">Deskripsi</label>
                            <textarea name="deskripsi" rows="4" class="form-control" required></textarea>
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
