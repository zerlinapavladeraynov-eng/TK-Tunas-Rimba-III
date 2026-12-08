<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GuruStaff;
use App\Models\Kelas;
use App\Models\Kunjungan;
use App\Models\Pendaftaran;
use App\Models\Pengumuman;
use App\Models\RiwayatStatusPendaftaran;
use Carbon\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total_pendaftar' => Pendaftaran::count(),
            'total_diterima' => Pendaftaran::where('status_pendaftaran', 'Diterima')->count(),
            'total_menunggu' => Pendaftaran::where('status_pendaftaran', 'Menunggu')->count(),
            'total_ditolak' => Pendaftaran::where('status_pendaftaran', 'Ditolak')->count(),
            'total_kelas' => Kelas::count(),
            'total_guru' => GuruStaff::count(),
            'total_kunjungan' => Kunjungan::count(),
        ];

        $chartLabels = [];
        $chartCounts = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $chartLabels[] = $month->translatedFormat('M Y');
            $chartCounts[] = Pendaftaran::whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->count();
        }

        $pendaftaranTerbaru = Pendaftaran::with('kelas')
            ->latest('created_at')
            ->take(5)
            ->get();

        $riwayatTerbaru = RiwayatStatusPendaftaran::with(['pendaftaran', 'admin'])
            ->latest('created_at')
            ->take(5)
            ->get();

        $pengumumanTerbaru = Pengumuman::orderByDesc('tanggal_publish')
            ->take(4)
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'chartLabels',
            'chartCounts',
            'pendaftaranTerbaru',
            'riwayatTerbaru',
            'pengumumanTerbaru'
        ));
    }
}
