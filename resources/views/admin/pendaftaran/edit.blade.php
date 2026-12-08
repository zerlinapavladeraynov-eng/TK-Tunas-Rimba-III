@extends('layouts.admin')

@section('title', 'Edit Pendaftaran — Admin TK Tunas Rimba')
@section('page_title', 'Edit Data Pendaftaran')
@section('breadcrumb', $pendaftaran->kode_pendaftaran)

@section('content')
    <div class="mb-3">
        <a href="{{ route('admin.pendaftaran.show', $pendaftaran) }}" class="btn btn-sm btn-tr-outline">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Detail
        </a>
    </div>

    <div class="tr-card p-4" style="max-width: 860px;">
        <form method="POST" action="{{ route('admin.pendaftaran.update', $pendaftaran) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Nama Lengkap Anak</label>
                    <input type="text" name="nama_anak" class="form-control" value="{{ old('nama_anak', $pendaftaran->nama_anak) }}" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Tempat Lahir</label>
                    <input type="text" name="tempat_lahir" class="form-control" value="{{ old('tempat_lahir', $pendaftaran->tempat_lahir) }}" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" class="form-control" value="{{ old('tanggal_lahir', $pendaftaran->tanggal_lahir?->format('Y-m-d')) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Jenis Kelamin</label>
                    <select name="jenis_kelamin" class="form-select" required>
                        <option value="Laki-laki" @selected(old('jenis_kelamin', $pendaftaran->jenis_kelamin) === 'Laki-laki')>Laki-laki</option>
                        <option value="Perempuan" @selected(old('jenis_kelamin', $pendaftaran->jenis_kelamin) === 'Perempuan')>Perempuan</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Jenjang</label>
                    <select name="jenjang" class="form-select" required>
                        <option value="Kelompok A (TK A)" @selected(old('jenjang', $pendaftaran->jenjang) === 'Kelompok A (TK A)')>Kelompok A (TK A)</option>
                        <option value="Kelompok B (TK B)" @selected(old('jenjang', $pendaftaran->jenjang) === 'Kelompok B (TK B)')>Kelompok B (TK B)</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Tahun Ajaran</label>
                    <input type="text" name="tahun_ajaran" class="form-control" value="{{ old('tahun_ajaran', $pendaftaran->tahun_ajaran) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Penempatan Kelas</label>
                    <select name="id_kelas" class="form-select" required>
                        @foreach ($kelasList as $kelas)
                            <option value="{{ $kelas->id_kelas }}" @selected(old('id_kelas', $pendaftaran->id_kelas) == $kelas->id_kelas)>
                                {{ $kelas->nama_kelas }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Nama Orang Tua / Wali</label>
                    <input type="text" name="nama_orang_tua" class="form-control" value="{{ old('nama_orang_tua', $pendaftaran->nama_orang_tua) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Nomor WhatsApp</label>
                    <input type="text" name="no_whatsapp" class="form-control" value="{{ old('no_whatsapp', $pendaftaran->no_whatsapp) }}" required>
                </div>
                <div class="col-12">
                    <label class="form-label">Alamat</label>
                    <textarea name="alamat" rows="2" class="form-control" required>{{ old('alamat', $pendaftaran->alamat) }}</textarea>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Ganti Akta Kelahiran (Opsional)</label>
                    <input type="file" name="akta_kelahiran" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Ganti Kartu Keluarga (Opsional)</label>
                    <input type="file" name="kartu_keluarga" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Ganti Pas Foto Anak (Opsional)</label>
                    <input type="file" name="foto_anak" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                </div>
                <div class="col-12">
                    <label class="form-label">Catatan Admin</label>
                    <textarea name="catatan_admin" rows="2" class="form-control">{{ old('catatan_admin', $pendaftaran->catatan_admin) }}</textarea>
                </div>
                <div class="col-12 pt-2">
                    <button type="submit" class="btn btn-tr-primary">Simpan Perubahan</button>
                </div>
            </div>
        </form>
    </div>
@endsection
