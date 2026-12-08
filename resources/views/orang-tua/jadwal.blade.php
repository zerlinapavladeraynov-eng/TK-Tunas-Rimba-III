@extends('layouts.parent')

@section('title', 'Jadwal Sekolah — Portal Orang Tua')
@section('page_title', 'Jadwal Sekolah')
@section('breadcrumb', 'Jadwal kegiatan kelas ' . ($anak->kelas?->nama_kelas ?? '-'))

@section('content')
    <div class="tr-card overflow-hidden">
        <div class="p-3 px-4 border-bottom d-flex justify-content-between align-items-center">
            <div>
                <h2 class="h6 mb-0">Jadwal Mingguan Kelas {{ $anak->kelas?->nama_kelas ?? '-' }}</h2>
                <small class="text-muted-tr">Menampilkan jadwal khusus kelas ananda {{ $anak->nama_anak }}</small>
            </div>
            <span class="badge-status badge-info-soft">Hanya Lihat</span>
        </div>
        <div class="table-responsive">
            <table class="table tr-table">
                <thead>
                    <tr>
                        <th>Hari</th>
                        <th>Jam Mulai</th>
                        <th>Jam Selesai</th>
                        <th>Nama Jadwal</th>
                        <th>Nama Guru</th>
                        <th>Kelas</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($jadwalList as $item)
                        <tr>
                            <td class="fw-semibold">{{ $item->hari }}</td>
                            <td>{{ substr($item->jam_mulai, 0, 5) }} WIB</td>
                            <td>{{ substr($item->jam_selesai, 0, 5) }} WIB</td>
                            <td>{{ $item->nama_jadwal }}</td>
                            <td>{{ $item->guru?->nama ?? '-' }}</td>
                            <td><span class="badge-status badge-diterima">{{ $item->kelas?->nama_kelas ?? '-' }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted-tr py-4">Belum ada jadwal untuk kelas ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
