@extends('layouts.public')

@section('title', 'Jadwal Sekolah — TK Tunas Rimba')

@section('content')
    <x-page-header eyebrow="JADWAL" title="Jadwal Sekolah"
        subtitle="Informasi jadwal kegiatan pembelajaran mingguan sesuai kelompok kelas.">
        <x-slot:actions>
            <form method="GET" action="{{ route('public.jadwal') }}" class="d-flex gap-2">
                <select name="kelas" class="form-select form-select-sm" style="min-width: 220px;" aria-label="Filter kelas">
                    <option value="">Semua Kelas</option>
                    @foreach ($kelasList as $kelas)
                        <option value="{{ $kelas->id_kelas }}" @selected(request('kelas') == $kelas->id_kelas)>{{ $kelas->nama_kelas }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-tr-primary btn-sm">Tampilkan</button>
            </form>
        </x-slot:actions>
    </x-page-header>

    <div class="tr-card overflow-hidden">
        <div class="table-responsive">
            <table class="table tr-table">
                <thead>
                    <tr><th>No</th><th>Hari</th><th>Jam Mulai</th><th>Jam Selesai</th><th>Nama Jadwal</th><th>Kelas</th><th>Guru Pengampu</th></tr>
                </thead>
                <tbody>
                    @forelse ($jadwalList as $index => $jadwal)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td class="fw-semibold">{{ $jadwal->hari }}</td>
                            <td>{{ substr($jadwal->jam_mulai, 0, 5) }} WIB</td>
                            <td>{{ substr($jadwal->jam_selesai, 0, 5) }} WIB</td>
                            <td>{{ $jadwal->nama_jadwal }}</td>
                            <td><span class="badge-status badge-diterima">{{ $jadwal->kelas?->nama_kelas ?? '-' }}</span></td>
                            <td>{{ $jadwal->guru?->nama ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted-tr py-4">Belum ada data jadwal tersedia.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
