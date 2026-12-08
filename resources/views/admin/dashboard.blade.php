@extends('layouts.admin')

@section('title', 'Dashboard Admin — TK Tunas Rimba')
@section('page_title', 'Dashboard')
@section('breadcrumb', 'Ringkasan Data & Aktivitas Sistem Informasi TK Tunas Rimba')

@section('content')
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="tr-stat-card d-flex justify-content-between align-items-start">
                <div>
                    <div class="small text-muted-tr mb-1">Total Pendaftar</div>
                    <div class="h3 fw-bold mb-0">{{ $stats['total_pendaftar'] }}</div>
                </div>
                <span class="tr-stat-icon"><i class="bi bi-people"></i></span>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="tr-stat-card d-flex justify-content-between align-items-start">
                <div>
                    <div class="small text-muted-tr mb-1">Siswa Diterima</div>
                    <div class="h3 fw-bold mb-0" style="color: var(--tr-green-dark);">{{ $stats['total_diterima'] }}</div>
                </div>
                <span class="tr-stat-icon"><i class="bi bi-person-check"></i></span>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="tr-stat-card d-flex justify-content-between align-items-start">
                <div>
                    <div class="small text-muted-tr mb-1">Pendaftar Menunggu</div>
                    <div class="h3 fw-bold mb-0" style="color: #B55D0D;">{{ $stats['total_menunggu'] }}</div>
                </div>
                <span class="tr-stat-icon tr-stat-icon-orange"><i class="bi bi-hourglass-split"></i></span>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="tr-stat-card d-flex justify-content-between align-items-start">
                <div>
                    <div class="small text-muted-tr mb-1">Siswa Ditolak</div>
                    <div class="h3 fw-bold mb-0 text-danger">{{ $stats['total_ditolak'] }}</div>
                </div>
                <span class="tr-stat-icon" style="background:#FDECEC;color:#A62626;"><i class="bi bi-person-x"></i></span>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="tr-stat-card d-flex justify-content-between align-items-center">
                <div>
                    <div class="small text-muted-tr">Total Kelas Aktif</div>
                    <div class="h4 fw-bold mb-0">{{ $stats['total_kelas'] }}</div>
                </div>
                <span class="tr-stat-icon"><i class="bi bi-door-open"></i></span>
            </div>
        </div>
        <div class="col-md-4">
            <div class="tr-stat-card d-flex justify-content-between align-items-center">
                <div>
                    <div class="small text-muted-tr">Total Guru &amp; Staff</div>
                    <div class="h4 fw-bold mb-0">{{ $stats['total_guru'] }}</div>
                </div>
                <span class="tr-stat-icon"><i class="bi bi-person-workspace"></i></span>
            </div>
        </div>
        <div class="col-md-4">
            <div class="tr-stat-card d-flex justify-content-between align-items-center">
                <div>
                    <div class="small text-muted-tr">Total Kunjungan</div>
                    <div class="h4 fw-bold mb-0">{{ $stats['total_kunjungan'] }}</div>
                </div>
                <span class="tr-stat-icon tr-stat-icon-orange"><i class="bi bi-calendar-check"></i></span>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-lg-8">
            <div class="tr-card p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h2 class="h6 mb-0">Statistik Pendaftaran (6 Bulan Terakhir)</h2>
                        <small class="text-muted-tr">Jumlah pendaftar masuk per bulan</small>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.pendaftaran.excel') }}" class="btn btn-sm btn-tr-primary">
                            <i class="bi bi-file-earmark-excel me-1"></i> Unduh Excel
                        </a>
                        <a href="{{ route('admin.laporan.index') }}" class="btn btn-sm btn-tr-outline">Buka Laporan</a>
                    </div>
                </div>
                <div style="height: 255px;">
                    <canvas id="registrationChart"></canvas>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="tr-card p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h6 mb-0">Ringkasan Status</h2>
                    <a href="{{ route('admin.pendaftaran.index') }}" class="small text-decoration-none" style="color: var(--tr-green-dark);">Kelola</a>
                </div>
                @php
                    $total = max($stats['total_pendaftar'], 1);
                    $pctDiterima = round(($stats['total_diterima'] / $total) * 100);
                    $pctMenunggu = round(($stats['total_menunggu'] / $total) * 100);
                    $pctDitolak = round(($stats['total_ditolak'] / $total) * 100);
                @endphp
                <div class="d-grid gap-3 mb-4">
                    <div>
                        <div class="d-flex justify-content-between small mb-1">
                            <span>Diterima</span>
                            <strong>{{ $stats['total_diterima'] }} ({{ $pctDiterima }}%)</strong>
                        </div>
                        <div class="progress" style="height: 8px; background-color: var(--tr-cream);">
                            <div class="progress-bar" style="width: {{ $pctDiterima }}%; background-color: var(--tr-green-dark);"></div>
                        </div>
                    </div>
                    <div>
                        <div class="d-flex justify-content-between small mb-1">
                            <span>Menunggu</span>
                            <strong>{{ $stats['total_menunggu'] }} ({{ $pctMenunggu }}%)</strong>
                        </div>
                        <div class="progress" style="height: 8px; background-color: var(--tr-cream);">
                            <div class="progress-bar" style="width: {{ $pctMenunggu }}%; background-color: var(--tr-orange);"></div>
                        </div>
                    </div>
                    <div>
                        <div class="d-flex justify-content-between small mb-1">
                            <span>Ditolak</span>
                            <strong>{{ $stats['total_ditolak'] }} ({{ $pctDitolak }}%)</strong>
                        </div>
                        <div class="progress" style="height: 8px; background-color: var(--tr-cream);">
                            <div class="progress-bar bg-danger" style="width: {{ $pctDitolak }}%;"></div>
                        </div>
                    </div>
                </div>

                <h3 class="h6 mb-2">Pengumuman Terbaru</h3>
                <div class="d-grid gap-2">
                    @forelse ($pengumumanTerbaru as $item)
                        <div class="p-2 rounded-2 border" style="background-color: var(--tr-cream); border-color: var(--tr-border) !important;">
                            <div class="small fw-semibold">{{ Str::limit($item->judul, 46) }}</div>
                            <small class="text-muted-tr">{{ $item->tanggal_publish->translatedFormat('d M Y') }}</small>
                        </div>
                    @empty
                        <small class="text-muted-tr">Belum ada pengumuman.</small>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="tr-card overflow-hidden">
                <div class="p-3 px-4 border-bottom d-flex justify-content-between align-items-center">
                    <h2 class="h6 mb-0">Pendaftaran Terbaru</h2>
                    <a href="{{ route('admin.pendaftaran.index') }}" class="small text-decoration-none" style="color: var(--tr-green-dark);">Lihat Semua</a>
                </div>
                <div class="table-responsive">
                    <table class="table tr-table">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Nama Anak</th>
                                <th>Kelas</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($pendaftaranTerbaru as $p)
                                <tr>
                                    <td class="small fw-semibold">{{ $p->kode_pendaftaran }}</td>
                                    <td>
                                        <a href="{{ route('admin.pendaftaran.show', $p) }}" class="text-decoration-none fw-semibold" style="color: var(--tr-green-dark);">
                                            {{ $p->nama_anak }}
                                        </a>
                                    </td>
                                    <td class="small">{{ $p->kelas?->nama_kelas ?? '-' }}</td>
                                    <td>
                                        <span class="badge-status badge-{{ strtolower($p->status_pendaftaran) }}">
                                            {{ $p->status_pendaftaran }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-muted-tr py-4">Belum ada data pendaftaran.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="tr-card p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h2 class="h6 mb-0">Aktivitas Terbaru</h2>
                    <a href="{{ route('admin.riwayat-status.index') }}" class="small text-decoration-none" style="color: var(--tr-green-dark);">Riwayat</a>
                </div>
                <div class="d-grid gap-3">
                    @forelse ($riwayatTerbaru as $log)
                        <div class="d-flex align-items-start gap-2 pb-2 border-bottom">
                            <span class="badge-status badge-{{ strtolower($log->status_baru) }}">{{ $log->status_baru }}</span>
                            <div class="small">
                                <div class="fw-semibold">{{ $log->pendaftaran?->nama_anak ?? '-' }}</div>
                                <div class="text-muted-tr">{{ $log->status_sebelumnya }} &rarr; {{ $log->status_baru }}</div>
                                <small class="text-muted-tr">{{ $log->created_at?->diffForHumans() }}</small>
                            </div>
                        </div>
                    @empty
                        <div class="text-muted-tr small">Belum ada riwayat perubahan status.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const ctx = document.getElementById('registrationChart');
    if (!ctx) return;

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: @json($chartLabels),
            datasets: [{
                label: 'Pendaftar',
                data: @json($chartCounts),
                borderColor: '#145C43',
                backgroundColor: 'rgba(232, 239, 223, 0.75)',
                borderWidth: 2.5,
                tension: 0.35,
                fill: true,
                pointBackgroundColor: '#F5A044',
                pointBorderColor: '#145C43',
                pointRadius: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, ticks: { precision: 0 } },
                x: { grid: { display: false } }
            }
        }
    });
});
</script>
@endpush
