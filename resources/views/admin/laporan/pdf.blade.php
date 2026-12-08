<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan TK Tunas Rimba</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #222; }
        h1 { color: #145C43; font-size: 16px; margin-bottom: 4px; }
        h2 { color: #145C43; font-size: 13px; margin: 18px 0 6px; }
        .meta { color: #555; font-size: 10px; margin-bottom: 14px; }
        .summary-table { width: 100%; border-collapse: collapse; margin-bottom: 14px; }
        .summary-table td { border: 1px solid #D8DFCF; padding: 6px 8px; background: #F2EEE3; }
        table.data { width: 100%; border-collapse: collapse; }
        table.data th { background: #145C43; color: #fff; text-align: left; padding: 6px; font-size: 10px; }
        table.data td { border: 1px solid #DCE2D5; padding: 6px; font-size: 10px; }
    </style>
</head>
<body>
    <h1>LAPORAN PENDAFTARAN &amp; KUNJUNGAN — TK TUNAS RIMBA</h1>
    <div class="meta">
        Dicetak pada: {{ now()->format('d/m/Y H:i') }} WIB
        @if ($tanggalMulai || $tanggalSelesai)
            | Periode: {{ $tanggalMulai ?: '-' }} s/d {{ $tanggalSelesai ?: '-' }}
        @endif
        @if ($status)
            | Status: {{ $status }}
        @endif
    </div>

    <table class="summary-table">
        <tr>
            <td><strong>Total Pendaftar:</strong> {{ $rekap['total'] }}</td>
            <td><strong>Diterima:</strong> {{ $rekap['diterima'] }}</td>
            <td><strong>Menunggu:</strong> {{ $rekap['menunggu'] }}</td>
            <td><strong>Ditolak:</strong> {{ $rekap['ditolak'] }}</td>
            <td><strong>Kunjungan:</strong> {{ $rekap['kunjungan'] }}</td>
        </tr>
    </table>

    <h2>Rekap Data Pendaftaran</h2>
    <table class="data">
        <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Nama Anak</th>
                <th>Orang Tua</th>
                <th>WhatsApp</th>
                <th>Kelas</th>
                <th>Status</th>
                <th>Tanggal</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($pendaftaranList as $idx => $item)
                <tr>
                    <td>{{ $idx + 1 }}</td>
                    <td>{{ $item->kode_pendaftaran }}</td>
                    <td>{{ $item->nama_anak }}</td>
                    <td>{{ $item->nama_orang_tua }}</td>
                    <td>{{ $item->no_whatsapp }}</td>
                    <td>{{ $item->kelas?->nama_kelas ?? '-' }}</td>
                    <td>{{ $item->status_pendaftaran }}</td>
                    <td>{{ $item->created_at?->format('d/m/Y') }}</td>
                </tr>
            @empty
                <tr><td colspan="8">Tidak ada data pendaftaran.</td></tr>
            @endforelse
        </tbody>
    </table>

    <h2>Rekap Data Kunjungan</h2>
    <table class="data">
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Jam</th>
                <th>Calon Siswa / Pengunjung</th>
                <th>Status</th>
                <th>Catatan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($kunjunganList as $idx => $k)
                <tr>
                    <td>{{ $idx + 1 }}</td>
                    <td>{{ $k->tanggal_kunjungan?->format('d/m/Y') }}</td>
                    <td>{{ substr((string) $k->jam_kunjungan, 0, 5) }}</td>
                    <td>{{ $k->pendaftaran?->nama_anak ?? 'Pengunjung Umum' }}</td>
                    <td>{{ $k->status_kunjungan }}</td>
                    <td>{{ $k->catatan ?? '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="6">Tidak ada data kunjungan.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
