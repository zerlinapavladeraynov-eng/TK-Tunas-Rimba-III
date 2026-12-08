@extends('layouts.admin')

@section('title', 'Fasilitas Sekolah — Admin TK Tunas Rimba')
@section('page_title', 'Fasilitas Sekolah')
@section('breadcrumb', 'Kelola sarana dan prasarana sekolah')

@section('content')
    <div class="d-flex justify-content-end mb-3">
        <button type="button" class="btn btn-tr-orange" data-bs-toggle="modal" data-bs-target="#addFasilitasModal">
            <i class="bi bi-plus-lg me-1"></i> Tambah Fasilitas
        </button>
    </div>

    <div class="row g-4">
        @forelse ($fasilitasList as $item)
            <div class="col-sm-6 col-lg-3">
                <div class="tr-card h-100 overflow-hidden d-flex flex-column">
                    @if ($item->foto)
                        <img src="{{ asset('storage/' . $item->foto) }}" alt="{{ $item->nama_fasilitas }}" class="tr-img-cover" style="height: 175px;">
                    @endif
                    <div class="p-3 flex-grow-1 d-flex flex-column justify-content-between">
                        <h2 class="h6 mb-3">{{ $item->nama_fasilitas }}</h2>
                        <div class="d-flex justify-content-end gap-2 pt-2 border-top">
                            <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#editFasilitas{{ $item->id_fasilitas }}">
                                <i class="bi bi-pencil"></i>
                            </button>
                            <form method="POST" action="{{ route('admin.fasilitas.destroy', $item) }}" onsubmit="return confirm('Hapus fasilitas ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="editFasilitas{{ $item->id_fasilitas }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <form method="POST" action="{{ route('admin.fasilitas.update', $item) }}" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="modal-header">
                                <h5 class="modal-title">Edit Fasilitas</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body d-grid gap-3">
                                <div>
                                    <label class="form-label">Nama Fasilitas</label>
                                    <input type="text" name="nama_fasilitas" class="form-control" value="{{ $item->nama_fasilitas }}" required>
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
            <div class="col-12">
                <div class="tr-card p-5 text-center text-muted-tr">Belum ada data fasilitas.</div>
            </div>
        @endforelse
    </div>

    <div class="modal fade" id="addFasilitasModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST" action="{{ route('admin.fasilitas.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">Tambah Fasilitas</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body d-grid gap-3">
                        <div>
                            <label class="form-label">Nama Fasilitas</label>
                            <input type="text" name="nama_fasilitas" class="form-control" required>
                        </div>
                        <div>
                            <label class="form-label">Foto Fasilitas (JPG/PNG/WEBP, maks 2MB)</label>
                            <input type="file" name="foto" class="form-control" accept="image/*" required>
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
