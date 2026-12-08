@extends('layouts.admin')

@section('title', 'Riwayat Status Pendaftaran — Admin TK Tunas Rimba')
@section('page_title', 'Riwayat Status Pendaftaran')
@section('breadcrumb', 'Log perubahan status penerimaan siswa')

@section('content')
    <div class="tr-card p-3 p-md-4 mb-4">
        <form method="GET" action="{{ route('admin.riwayat-status.index') }}" class="d-flex flex-wrap gap-2">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control" style="max-width: 280px;" placeholder="Cari nama anak / kode pendaftaran...">
            <select name="status" class="form-select" style="max-width: 190px;">
                <option value="">Semua Status Baru</option>
                <option value="Menunggu" @selected(request('status') === 'Menunggu')>Menunggu</option>
                <option value="Diterima" @selected(request('status') === 'Diterima')>Diterima</option>
                <option value="Ditolak" @selected(request('status') === 'Ditolak')>Ditolak</option>
            </select>
            <button type="submit" class="btn btn-tr-primary">Filter</button>
            @if (request()->filled('search') || request()->filled('status'))
                <a href="{{ route('admin.riwayat-status.index') }}" class="btn btn-tr-outline">Reset</a>
            @endif
        </form>
    </div>

    <div class="tr-card overflow-hidden">
        <div class="table-responsive">
            <table class="table tr-table">
                <thead>
                    <tr>
                        <th>Nama Anak</th>
                        <th>Status Sebelumnya</th>
                        <th>Status Terbaru</th>
                        <th>Admin Pengubah</th>
                        <th>Keterangan</th>
                        <th>Waktu Perubahan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($riwayatList as $log)
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $log->pendaftaran?->nama_anak ?? '-' }}</div>
                                <small class="text-muted-tr">{{ $log->pendaftaran?->kode_pendaftaran ?? '-' }}</small>
                            </td>
                            <td>
                                <span class="badge-status badge-{{ strtolower($log->status_sebelumnya) }}">{{ $log->status_sebelumnya }}</span>
                            </td>
                            <td>
                                <span class="badge-status badge-{{ strtolower($log->status_baru) }}">{{ $log->status_baru }}</span>
                            </td>
                            <td>{{ $log->admin?->nama ?? '-' }}</td>
                            <td class="small">{{ $log->keterangan ?? '-' }}</td>
                            <td class="small">{{ $log->created_at?->translatedFormat('d M Y, H:i') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted-tr py-4">Belum ada riwayat perubahan status.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($riwayatList->hasPages())
            <div class="p-3 border-top">{{ $riwayatList->links() }}</div>
        @endif
    </div>
@endsection
