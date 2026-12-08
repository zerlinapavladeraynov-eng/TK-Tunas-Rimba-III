@extends('layouts.admin')

@section('title', 'Galeri Sekolah — Admin TK Tunas Rimba')
@section('page_title', 'Galeri Dokumentasi')
@section('breadcrumb', 'Kelola foto kegiatan dan dokumentasi resmi sekolah')

@section('content')
    <div class="d-flex justify-content-end mb-3">
        <button type="button" class="btn btn-tr-orange" data-bs-toggle="modal" data-bs-target="#addGaleriModal">
            <i class="bi bi-plus-lg me-1"></i> Tambah Foto
        </button>
    </div>

    <div class="row g-4">
        @forelse ($galeriList as $foto)
            <div class="col-sm-6 col-lg-4">
                <div class="tr-card h-100 overflow-hidden d-flex flex-column">
                    <img src="{{ asset('storage/' . $foto->foto) }}" alt="{{ $foto->judul }}" class="tr-img-cover">
                    <div class="p-3 flex-grow-1 d-flex flex-column justify-content-between">
                        <div>
                            <h2 class="h6 mb-1">{{ $foto->judul }}</h2>
                            <small class="text-muted-tr">{{ $foto->kegiatan?->judul ?? 'Dokumentasi Umum' }}</small>
                        </div>
                        <div class="d-flex justify-content-end gap-2 mt-3 pt-2 border-top">
                            <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#editGaleri{{ $foto->id_galeri }}">
                                <i class="bi bi-pencil me-1"></i> Edit
                            </button>
                            <form method="POST" action="{{ route('admin.galeri.destroy', $foto) }}" onsubmit="return confirm('Hapus foto ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="editGaleri{{ $foto->id_galeri }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <form method="POST" action="{{ route('admin.galeri.update', $foto) }}" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="modal-header">
                                <h5 class="modal-title">Edit Foto Galeri</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body d-grid gap-3">
                                <div>
                                    <label class="form-label">Judul Foto</label>
                                    <input type="text" name="judul" class="form-control" value="{{ $foto->judul }}" required>
                                </div>
                                <div>
                                    <label class="form-label">Terkait Kegiatan (Opsional)</label>
                                    <select name="id_kegiatan" class="form-select">
                                        <option value="">-- Dokumentasi Umum --</option>
                                        @foreach ($kegiatanList as $keg)
                                            <option value="{{ $keg->id_kegiatan }}" @selected($foto->id_kegiatan == $keg->id_kegiatan)>{{ $keg->judul }}</option>
                                        @endforeach
                                    </select>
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
                <div class="tr-card p-5 text-center text-muted-tr">Belum ada foto di galeri.</div>
            </div>
        @endforelse
    </div>

    <div class="mt-4">{{ $galeriList->links() }}</div>

    <div class="modal fade" id="addGaleriModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST" action="{{ route('admin.galeri.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title">Tambah Foto Galeri</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body d-grid gap-3">
                        <div>
                            <label class="form-label">Judul Foto</label>
                            <input type="text" name="judul" class="form-control" required>
                        </div>
                        <div>
                            <label class="form-label">Hubungkan ke Kegiatan (Opsional)</label>
                            <select name="id_kegiatan" class="form-select">
                                <option value="">-- Dokumentasi Umum --</option>
                                @foreach ($kegiatanList as $keg)
                                    <option value="{{ $keg->id_kegiatan }}">{{ $keg->judul }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="form-label">File Foto (JPG/PNG/WEBP, maks 2MB)</label>
                            <input type="file" name="foto" class="form-control" accept="image/*" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light border" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-tr-primary">Unggah Foto</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
