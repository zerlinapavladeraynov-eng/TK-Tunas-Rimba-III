@extends('layouts.admin')

@section('title', 'Pengumuman — Admin TK Tunas Rimba')
@section('page_title', 'Pengumuman Sekolah')
@section('breadcrumb', 'Kelola pengumuman resmi untuk publik dan portal orang tua')

@section('content')
    <div class="d-flex justify-content-end mb-3">
        <button type="button" class="btn btn-tr-orange" data-bs-toggle="modal" data-bs-target="#addPengumumanModal">
            <i class="bi bi-plus-lg me-1"></i> Tambah Pengumuman
        </button>
    </div>

    <div class="tr-card overflow-hidden">
        <div class="table-responsive">
            <table class="table tr-table">
                <thead>
                    <tr>
                        <th>Judul Pengumuman</th>
                        <th>Tanggal Publish</th>
                        <th>Isi Singkat</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pengumumanList as $item)
                        <tr>
                            <td class="fw-semibold">{{ $item->judul }}</td>
                            <td class="text-nowrap">{{ $item->tanggal_publish->translatedFormat('d M Y') }}</td>
                            <td class="small">{{ Str::limit($item->isi, 125) }}</td>
                            <td class="text-end text-nowrap">
                                <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#editPengumuman{{ $item->id_pengumuman }}">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <form method="POST" action="{{ route('admin.pengumuman.destroy', $item) }}" class="d-inline" onsubmit="return confirm('Hapus pengumuman ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>

                        <div class="modal fade" id="editPengumuman{{ $item->id_pengumuman }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form method="POST" action="{{ route('admin.pengumuman.update', $item) }}">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-header">
                                            <h5 class="modal-title">Edit Pengumuman</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body d-grid gap-3">
                                            <div>
                                                <label class="form-label">Judul</label>
                                                <input type="text" name="judul" class="form-control" value="{{ $item->judul }}" required>
                                            </div>
                                            <div>
                                                <label class="form-label">Tanggal Publikasi</label>
                                                <input type="date" name="tanggal_publish" class="form-control" value="{{ $item->tanggal_publish->format('Y-m-d') }}" required>
                                            </div>
                                            <div>
                                                <label class="form-label">Isi Pengumuman</label>
                                                <textarea name="isi" rows="4" class="form-control" required>{{ $item->isi }}</textarea>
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
                        <tr><td colspan="4" class="text-center text-muted-tr py-4">Belum ada pengumuman.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($pengumumanList->hasPages())
            <div class="p-3 border-top">{{ $pengumumanList->links() }}</div>
        @endif
    </div>

    <div class="modal fade" id="addPengumumanModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST" action="{{ route('admin.pengumuman.store') }}">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">Tambah Pengumuman</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body d-grid gap-3">
                        <div>
                            <label class="form-label">Judul</label>
                            <input type="text" name="judul" class="form-control" required>
                        </div>
                        <div>
                            <label class="form-label">Tanggal Publikasi</label>
                            <input type="date" name="tanggal_publish" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div>
                            <label class="form-label">Isi Pengumuman</label>
                            <textarea name="isi" rows="4" class="form-control" required></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-tr-primary">Publikasikan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
