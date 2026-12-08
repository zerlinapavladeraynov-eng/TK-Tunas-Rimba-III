@extends('layouts.public')

@section('title', 'Pendaftaran Calon Siswa — TK Tunas Rimba')

@section('content')
    <x-page-header eyebrow="PENDAFTARAN SISWA BARU" title="Formulir Pendaftaran"
        subtitle="Lengkapi keempat bagian formulir berikut dengan data yang akurat. Data hanya dapat diakses oleh admin sekolah." />

    <section>
        <div>
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="tr-card p-4 p-md-5">
                        <span class="badge-status badge-menunggu mb-3">PPDB Online TK Tunas Rimba</span>

                        @include('partials.alerts')

                        <form method="POST" action="{{ route('pendaftaran.store') }}" enctype="multipart/form-data">
                            @csrf

                            <!-- 1. Identitas Anak -->
                            <div class="p-3 p-md-4 mb-4 tr-form-block">
                                <h2 class="h6 mb-3"><span class="badge-status badge-diterima me-1">1</span> Identitas Anak</h2>
                                <div class="row g-3">
                                    <div class="col-12">
                                        <label for="nama_anak" class="form-label">Nama Lengkap Anak</label>
                                        <input type="text" id="nama_anak" name="nama_anak" class="form-control @error('nama_anak') is-invalid @enderror" value="{{ old('nama_anak') }}" placeholder="Masukkan nama lengkap calon siswa" required>
                                        @error('nama_anak')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                    <div class="col-md-5">
                                        <label for="tempat_lahir" class="form-label">Tempat Lahir</label>
                                        <input type="text" id="tempat_lahir" name="tempat_lahir" class="form-control @error('tempat_lahir') is-invalid @enderror" value="{{ old('tempat_lahir') }}" placeholder="Contoh: Bogor" required>
                                        @error('tempat_lahir')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                    <div class="col-md-4">
                                        <label for="tanggal_lahir" class="form-label">Tanggal Lahir</label>
                                        <input type="date" id="tanggal_lahir" name="tanggal_lahir" class="form-control @error('tanggal_lahir') is-invalid @enderror" value="{{ old('tanggal_lahir') }}" required>
                                        @error('tanggal_lahir')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                    <div class="col-md-3">
                                        <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
                                        <select id="jenis_kelamin" name="jenis_kelamin" class="form-select @error('jenis_kelamin') is-invalid @enderror" required>
                                            <option value="">-- Pilih --</option>
                                            <option value="Laki-laki" @selected(old('jenis_kelamin') === 'Laki-laki')>Laki-laki</option>
                                            <option value="Perempuan" @selected(old('jenis_kelamin') === 'Perempuan')>Perempuan</option>
                                        </select>
                                        @error('jenis_kelamin')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                    <div class="col-12">
                                        <label for="alamat" class="form-label">Alamat</label>
                                        <textarea id="alamat" name="alamat" rows="2" class="form-control @error('alamat') is-invalid @enderror" placeholder="Alamat lengkap tempat tinggal" required>{{ old('alamat') }}</textarea>
                                        @error('alamat')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                </div>
                            </div>

                            <!-- 2. Informasi Pendaftaran -->
                            <div class="p-3 p-md-4 mb-4 tr-form-block">
                                <h2 class="h6 mb-3"><span class="badge-status badge-diterima me-1">2</span> Informasi Pendaftaran</h2>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="jenjang" class="form-label">Jenjang</label>
                                        <select id="jenjang" name="jenjang" class="form-select @error('jenjang') is-invalid @enderror" required>
                                            <option value="">-- Pilih Jenjang --</option>
                                            <option value="Kelompok A (TK A)" @selected(old('jenjang') === 'Kelompok A (TK A)')>Kelompok A (TK A)</option>
                                            <option value="Kelompok B (TK B)" @selected(old('jenjang') === 'Kelompok B (TK B)')>Kelompok B (TK B)</option>
                                        </select>
                                        @error('jenjang')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label for="tahun_ajaran" class="form-label">Tahun Ajaran</label>
                                        <select id="tahun_ajaran" name="tahun_ajaran" class="form-select @error('tahun_ajaran') is-invalid @enderror" required>
                                            @foreach ($tahunAjaranOptions as $ta)
                                                <option value="{{ $ta }}" @selected(old('tahun_ajaran', $tahunAjaranOptions[0]) === $ta)>{{ $ta }}</option>
                                            @endforeach
                                        </select>
                                        @error('tahun_ajaran')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                </div>
                            </div>

                            <!-- 3. Identitas Orang Tua/Wali -->
                            <div class="p-3 p-md-4 mb-4 tr-form-block">
                                <h2 class="h6 mb-3"><span class="badge-status badge-diterima me-1">3</span> Identitas Orang Tua / Wali</h2>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="nama_orang_tua" class="form-label">Nama Orang Tua / Wali</label>
                                        <input type="text" id="nama_orang_tua" name="nama_orang_tua" class="form-control @error('nama_orang_tua') is-invalid @enderror" value="{{ old('nama_orang_tua') }}" placeholder="Nama lengkap orang tua/wali" required>
                                        @error('nama_orang_tua')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label for="no_whatsapp" class="form-label">Nomor WhatsApp Aktif</label>
                                        <input type="text" id="no_whatsapp" name="no_whatsapp" class="form-control @error('no_whatsapp') is-invalid @enderror" value="{{ old('no_whatsapp') }}" placeholder="Contoh: 081234567890" required>
                                        @error('no_whatsapp')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                </div>
                            </div>

                            <!-- 4. Berkas Lampiran -->
                            <div class="p-3 p-md-4 mb-4 tr-form-block">
                                <h2 class="h6 mb-1"><span class="badge-status badge-diterima me-1">4</span> Berkas Lampiran</h2>
                                <p class="small text-muted-tr mb-3">Unggah dokumen dalam format PDF, JPG, atau PNG.</p>
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <label for="akta_kelahiran" class="form-label">Akta Kelahiran</label>
                                        <input type="file" id="akta_kelahiran" name="akta_kelahiran" class="form-control @error('akta_kelahiran') is-invalid @enderror" accept=".pdf,.jpg,.jpeg,.png" required>
                                        @error('akta_kelahiran')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                    <div class="col-md-4">
                                        <label for="kartu_keluarga" class="form-label">Kartu Keluarga</label>
                                        <input type="file" id="kartu_keluarga" name="kartu_keluarga" class="form-control @error('kartu_keluarga') is-invalid @enderror" accept=".pdf,.jpg,.jpeg,.png" required>
                                        @error('kartu_keluarga')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                    <div class="col-md-4">
                                        <label for="foto_anak" class="form-label">Pas Foto Anak</label>
                                        <input type="file" id="foto_anak" name="foto_anak" class="form-control @error('foto_anak') is-invalid @enderror" accept=".pdf,.jpg,.jpeg,.png" required>
                                        @error('foto_anak')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                    </div>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-tr-orange px-4">
                                <i class="bi bi-check2-square"></i> Kirim Pendaftaran
                            </button>
                        </form>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="tr-card p-4 mb-4">
                        <h2 class="h6 mb-3">Alur Pendaftaran &amp; Penerimaan</h2>
                        <ol class="ps-3 d-grid gap-2 small text-muted-tr mb-0">
                            <li>Isi formulir pendaftaran dan unggah berkas persyaratan.</li>
                            <li>Sistem menerbitkan <strong>Nomor Pendaftaran</strong> dengan status awal <strong>Menunggu</strong>.</li>
                            <li>Admin memeriksa data dan kelengkapan berkas calon siswa.</li>
                            <li>Jika <strong>Diterima</strong>, admin mengirimkan informasi lanjutan dan kode aktivasi akun portal orang tua.</li>
                            <li>Orang tua membuat/masuk akun melalui Google OAuth setelah proses penerimaan &amp; verifikasi selesai.</li>
                        </ol>
                    </div>

                    <div class="tr-card-soft p-4">
                        <h3 class="h6 mb-2" style="color: var(--tr-green-dark);">Privasi &amp; Keamanan Berkas</h3>
                        <p class="small text-muted-tr mb-0">
                            Seluruh data pribadi dan berkas lampiran disimpan di ruang penyimpanan terproteksi dan hanya dapat dilihat serta dikelola oleh admin TK Tunas Rimba.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
