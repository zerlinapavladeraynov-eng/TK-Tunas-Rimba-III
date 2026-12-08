@extends('layouts.admin')

@section('title', 'Profil Sekolah — Admin TK Tunas Rimba')
@section('page_title', 'Profil Sekolah')
@section('breadcrumb', 'Kelola identitas resmi, alamat, dan kontak sekolah')

@section('content')
    <div class="tr-card p-4" style="max-width: 900px;">
        <form method="POST" action="{{ route('admin.profil-sekolah.update') }}">
            @csrf
            @method('PUT')
            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label">Nama Sekolah</label>
                    <input type="text" name="nama_sekolah" class="form-control" value="{{ old('nama_sekolah', $profil->nama_sekolah) }}" required>
                </div>
                <div class="col-12">
                    <label class="form-label">Alamat Lengkap</label>
                    <textarea name="alamat" rows="2" class="form-control" required>{{ old('alamat', $profil->alamat) }}</textarea>
                </div>
                <div class="col-12">
                    <label class="form-label">Informasi Kontak (WhatsApp, Email, Jam Operasional, Instagram)</label>
                    <textarea name="kontak" rows="4" class="form-control" required>{{ old('kontak', $profil->kontak) }}</textarea>
                </div>
                <div class="col-12 pt-2">
                    <button type="submit" class="btn btn-tr-primary px-4">
                        <i class="bi bi-save me-1"></i> Simpan Perubahan Profil
                    </button>
                </div>
            </div>
        </form>
    </div>
@endsection
