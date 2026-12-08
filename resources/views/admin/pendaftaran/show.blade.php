@extends('layouts.admin')

@section('title', 'Detail Pendaftaran — Admin TK Tunas Rimba')
@section('page_title', 'Detail Pendaftaran')
@section('breadcrumb', $pendaftaran->kode_pendaftaran . ' • ' . $pendaftaran->nama_anak)

@section('content')
    <div class="mb-3 d-flex justify-content-between align-items-center">
        <a href="{{ route('admin.pendaftaran.index') }}" class="btn btn-sm btn-tr-outline">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar
        </a>
        <a href="{{ route('admin.pendaftaran.edit', $pendaftaran) }}" class="btn btn-sm btn-tr-primary">
            <i class="bi bi-pencil me-1"></i> Edit Data Siswa
        </a>
    </div>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="tr-card p-4 mb-4">
                <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                    <div>
                        <small class="text-muted-tr d-block">Nomor Pendaftaran</small>
                        <h2 class="h4 mb-0">{{ $pendaftaran->kode_pendaftaran }}</h2>
                    </div>
                    <span class="badge-status badge-{{ strtolower($pendaftaran->status_pendaftaran) }}">
                        Status: {{ $pendaftaran->status_pendaftaran }}
                    </span>
                </div>

                @if ($pendaftaran->foto_anak && ! str_ends_with(strtolower($pendaftaran->foto_anak), '.pdf'))
                    <div class="mb-3">
                        <img src="{{ route('admin.pendaftaran.berkas', [$pendaftaran, 'foto']) }}" alt="{{ $pendaftaran->nama_anak }}" class="rounded-3 border" style="height: 135px; width: 115px; object-fit: cover;">
                    </div>
                @endif

                <div class="row g-3 small mb-4">
                    <div class="col-sm-6">
                        <div class="text-muted-tr">Nama Lengkap Anak</div>
                        <div class="fw-semibold fs-6">{{ $pendaftaran->nama_anak }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted-tr">Tempat, Tanggal Lahir</div>
                        <div class="fw-semibold">{{ $pendaftaran->tempat_lahir }}, {{ $pendaftaran->tanggal_lahir?->translatedFormat('d F Y') }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted-tr">Jenis Kelamin</div>
                        <div class="fw-semibold">{{ $pendaftaran->jenis_kelamin }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted-tr">Jenjang &amp; Tahun Ajaran</div>
                        <div class="fw-semibold">{{ $pendaftaran->jenjang }} ({{ $pendaftaran->tahun_ajaran }})</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted-tr">Nama Orang Tua / Wali</div>
                        <div class="fw-semibold">{{ $pendaftaran->nama_orang_tua }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted-tr">Nomor WhatsApp</div>
                        <div class="fw-semibold">{{ $pendaftaran->no_whatsapp }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted-tr">Penempatan Kelas</div>
                        <div class="fw-semibold">{{ $pendaftaran->kelas?->nama_kelas ?? '-' }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted-tr">Wali Kelas</div>
                        <div class="fw-semibold">{{ $pendaftaran->kelas?->guru?->nama ?? '-' }}</div>
                    </div>
                    <div class="col-12">
                        <div class="text-muted-tr">Alamat</div>
                        <div class="fw-semibold">{{ $pendaftaran->alamat }}</div>
                    </div>
                    <div class="col-12">
                        <div class="text-muted-tr">Catatan Admin</div>
                        <div>{{ $pendaftaran->catatan_admin ?: '-' }}</div>
                    </div>
                </div>

                <div class="p-3 rounded-3" style="background-color: var(--tr-cream); border: 1px solid var(--tr-border);">
                    <div class="small fw-semibold mb-2">Berkas Lampiran Pendaftaran</div>
                    <div class="d-flex flex-wrap gap-2">
                        @if ($pendaftaran->akta_kelahiran)
                            <a href="{{ route('admin.pendaftaran.berkas', [$pendaftaran, 'akta']) }}" target="_blank" class="btn btn-sm btn-tr-outline">
                                <i class="bi bi-file-earmark-text me-1"></i> Akta Kelahiran
                            </a>
                        @else
                            <span class="badge-status badge-info-soft">Akta: Belum diunggah</span>
                        @endif

                        @if ($pendaftaran->kartu_keluarga)
                            <a href="{{ route('admin.pendaftaran.berkas', [$pendaftaran, 'kk']) }}" target="_blank" class="btn btn-sm btn-tr-outline">
                                <i class="bi bi-file-earmark-text me-1"></i> Kartu Keluarga
                            </a>
                        @else
                            <span class="badge-status badge-info-soft">KK: Belum diunggah</span>
                        @endif

                        @if ($pendaftaran->foto_anak)
                            <a href="{{ route('admin.pendaftaran.berkas', [$pendaftaran, 'foto']) }}" target="_blank" class="btn btn-sm btn-tr-outline">
                                <i class="bi bi-image me-1"></i> Pas Foto Anak
                            </a>
                        @else
                            <span class="badge-status badge-info-soft">Pas Foto: Belum diunggah</span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="tr-card overflow-hidden">
                <div class="p-3 px-4 border-bottom">
                    <h3 class="h6 mb-0">Riwayat Perubahan Status</h3>
                </div>
                <div class="table-responsive">
                    <table class="table tr-table">
                        <thead>
                            <tr>
                                <th>Waktu</th>
                                <th>Perubahan</th>
                                <th>Admin</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($pendaftaran->riwayatStatus as $log)
                                <tr>
                                    <td class="small">{{ $log->created_at?->format('d/m/Y H:i') }}</td>
                                    <td class="small">{{ $log->status_sebelumnya }} &rarr; <strong>{{ $log->status_baru }}</strong></td>
                                    <td class="small">{{ $log->admin?->nama ?? '-' }}</td>
                                    <td class="small">{{ $log->keterangan ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-muted-tr py-3">Belum ada riwayat perubahan status.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="tr-card p-4 mb-4">
                <h3 class="h6 mb-3">Ubah Status Pendaftaran</h3>
                <form method="POST" action="{{ route('admin.pendaftaran.status', $pendaftaran) }}">
                    @csrf
                    @method('PATCH')
                    <div class="mb-3">
                        <label class="form-label">Status Baru</label>
                        <select name="status_pendaftaran" class="form-select" required>
                            <option value="Menunggu" @selected($pendaftaran->status_pendaftaran === 'Menunggu')>Menunggu</option>
                            <option value="Diterima" @selected($pendaftaran->status_pendaftaran === 'Diterima')>Diterima</option>
                            <option value="Ditolak" @selected($pendaftaran->status_pendaftaran === 'Ditolak')>Ditolak</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Keterangan / Catatan Admin</label>
                        <textarea name="keterangan" rows="3" class="form-control" placeholder="Tuliskan catatan pemeriksaan, alasan penerimaan, atau alasan penolakan...">{{ old('keterangan', $pendaftaran->catatan_admin) }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-tr-primary w-100">Simpan Perubahan Status</button>
                </form>
            </div>

            @if ($pendaftaran->status_pendaftaran === 'Diterima')
                <div class="tr-card p-4 mb-4" style="border-color: #B7CE9E;">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h3 class="h6 mb-0"><i class="bi bi-whatsapp text-success me-1"></i> Undangan WhatsApp Orang Tua</h3>
                        <span class="badge-status badge-diterima">{{ $pendaftaran->no_whatsapp }}</span>
                    </div>
                    <p class="small text-muted-tr mb-2">
                        Sesuaikan pesan undangan kunjungan sekolah di bawah ini sebelum mengirim melalui WhatsApp.
                    </p>
                    <div class="mb-3">
                        <label for="waMessage" class="form-label small">Isi Pesan WhatsApp</label>
                        <textarea id="waMessage" rows="6" class="form-control form-control-sm">{{ $pendaftaran->defaultAcceptedWhatsappMessage() }}</textarea>
                    </div>
                    <a id="waSendBtn"
                       href="https://wa.me/{{ $pendaftaran->whatsappInternational() }}?text={{ rawurlencode($pendaftaran->defaultAcceptedWhatsappMessage()) }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="btn btn-tr-primary w-100">
                        <i class="bi bi-whatsapp me-1"></i> Kirim WhatsApp
                    </a>
                </div>
            @endif

            <div class="tr-card p-4">
                <h3 class="h6 mb-3">Aktivasi &amp; Akun Portal Orang Tua</h3>
                @if ($pendaftaran->user)
                    <div class="tr-card-soft p-3 mb-0 small">
                        <div class="fw-semibold mb-1" style="color: var(--tr-green-dark);">
                            <i class="bi bi-check-circle-fill me-1"></i> Sudah Terhubung dengan Akun Orang Tua
                        </div>
                        <div>Nama Akun: <strong>{{ $pendaftaran->user->nama }}</strong></div>
                        <div>Email: {{ $pendaftaran->user->email }}</div>
                        <div>Status Akun: <span class="badge-status badge-diterima mt-1">{{ $pendaftaran->user->status_akun }}</span></div>
                    </div>
                @elseif ($pendaftaran->status_pendaftaran === 'Diterima')
                    <div class="p-3 rounded-3 mb-3 border" style="background-color: var(--tr-cream);">
                        <div class="small text-muted-tr mb-1">Kode Verifikasi Aktivasi Orang Tua:</div>
                        <div class="h5 fw-bold mb-1" style="color: var(--tr-green-dark);">{{ $pendaftaran->kode_verifikasi ?? '-' }}</div>
                        <small class="text-muted-tr">Berikan nomor pendaftaran (<strong>{{ $pendaftaran->kode_pendaftaran }}</strong>) dan kode verifikasi ini setelah verifikasi kunjungan/dokumen orang tua.</small>
                    </div>

                    <form method="POST" action="{{ route('admin.pendaftaran.link-parent', $pendaftaran) }}">
                        @csrf
                        <label class="form-label small">Bantuan Tautkan Akun Orang Tua Secara Langsung</label>
                        <select name="id_user" class="form-select form-select-sm mb-2" required>
                            <option value="">-- Pilih Akun Orang Tua Terdaftar --</option>
                            @foreach ($parentUsers as $parent)
                                <option value="{{ $parent->id_user }}">{{ $parent->nama }} ({{ $parent->email }})</option>
                            @endforeach
                        </select>
                        <button type="submit" class="btn btn-sm btn-tr-orange w-100">Tautkan &amp; Aktifkan Akun</button>
                    </form>
                @else
                    <p class="small text-muted-tr mb-0">
                        Akses aktivasi akun orang tua tidak diberikan karena status pendaftaran saat ini adalah <strong>{{ $pendaftaran->status_pendaftaran }}</strong>.
                    </p>
                @endif
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const waInput = document.getElementById('waMessage');
    const waBtn = document.getElementById('waSendBtn');
    if (!waInput || !waBtn) return;

    const waPhone = @json($pendaftaran->whatsappInternational());
    waInput.addEventListener('input', function () {
        waBtn.href = 'https://wa.me/' + waPhone + '?text=' + encodeURIComponent(waInput.value);
    });
});
</script>
@endpush
