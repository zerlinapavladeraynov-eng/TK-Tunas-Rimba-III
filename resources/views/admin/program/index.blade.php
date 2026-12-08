@extends('layouts.admin')

@section('title', 'Program Pembelajaran — Admin TK Tunas Rimba')
@section('page_title', 'Program Pembelajaran')
@section('breadcrumb', 'Kelola program unggulan sekolah')

@section('content')
    <div class="d-flex justify-content-end mb-3">
        <button type="button" class="btn btn-tr-orange" data-bs-toggle="modal" data-bs-target="#addProgramModal">
            <i class="bi bi-plus-lg me-1"></i> Tambah Program
        </button>
    </div>

    <div class="tr-card overflow-hidden">
        <div class="table-responsive">
            <table class="table tr-table">
                <thead>
                    <tr>
                        <th>Foto</th>
                        <th>Nama Program</th>
                        <th>Deskripsi</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($programs as $item)
                        <tr>
                            <td>
                                @if ($item->foto)
                                    <img src="{{ asset('storage/' . $item->foto) }}" alt="{{ $item->nama_program }}" class="rounded-2 border" style="width: 72px; height: 48px; object-fit: cover;">
                                @else
                                    <span class="text-muted-tr small">-</span>
                                @endif
                            </td>
                            <td class="fw-semibold">{{ $item->nama_program }}</td>
                            <td class="small">{{ Str::limit($item->deskripsi, 140) }}</td>
                            <td class="text-end text-nowrap">
                                <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#editProgram{{ $item->id_program }}">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <form method="POST" action="{{ route('admin.program.destroy', $item) }}" class="d-inline" onsubmit="return confirm('Hapus program ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>

                        <div class="modal fade" id="editProgram{{ $item->id_program }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form method="POST" action="{{ route('admin.program.update', $item) }}" enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-header">
                                            <h5 class="modal-title">Edit Program</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body d-grid gap-3">
                                            <div>
                                                <label class="form-label">Nama Program</label>
                                                <input type="text" name="nama_program" class="form-control" value="{{ $item->nama_program }}" required>
                                            </div>
                                            <div>
                                                <label class="form-label">Deskripsi</label>
                                                <textarea name="deskripsi" rows="4" class="form-control" required>{{ $item->deskripsi }}</textarea>
                                            </div>
                                            <div>
                                                <label class="form-label">Ganti Foto (Opsional)</label>
                                                <input type="file" name="foto" class="form-control" accept="image/*">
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
                        <tr><td colspan="4" class="text-center text-muted-tr py-4">Belum ada program pembelajaran.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="modal fade" id="addProgramModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST" action="{{ route('admin.program.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">Tambah Program Pembelajaran</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body d-grid gap-3">
                        <div>
                            <label class="form-label">Nama Program</label>
                            <input type="text" name="nama_program" class="form-control" required>
                        </div>
                        <div>
                            <label class="form-label">Deskripsi</label>
                            <textarea name="deskripsi" rows="4" class="form-control" required></textarea>
                        </div>
                        <div>
                            <label class="form-label">Foto Program (Opsional)</label>
                            <input type="file" name="foto" class="form-control" accept="image/*">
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
