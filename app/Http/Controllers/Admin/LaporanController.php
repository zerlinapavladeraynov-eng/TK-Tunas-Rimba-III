<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kunjungan;
use App\Models\Pendaftaran;
use App\Services\PendaftaranExcelService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\View\View;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

class LaporanController extends Controller
{
    public function index(Request $request, PendaftaranExcelService $excelService): View
    {
        return view('admin.laporan.index', $this->buildReportData($request, $excelService));
    }

    public function exportPdf(Request $request, PendaftaranExcelService $excelService)
    {
        $data = $this->buildReportData($request, $excelService);
        $pdf = Pdf::loadView('admin.laporan.pdf', $data)->setPaper('a4', 'portrait');

        return $pdf->download('laporan-tk-tunas-rimba-' . now()->format('Ymd-His') . '.pdf');
    }

    public function exportExcel(Request $request, PendaftaranExcelService $excelService): StreamedResponse
    {
        $spreadsheet = $excelService->buildSpreadsheet($request->only([
            'tahun_ajaran',
            'jenjang',
            'status',
            'tanggal_mulai',
            'tanggal_selesai',
        ]));

        $data = $this->buildReportData($request, $excelService);
        $visitSheet = $spreadsheet->createSheet();
        $visitSheet->setTitle('Rekap Kunjungan');
        $visitHeaders = ['No', 'Tanggal', 'Jam', 'Terkait Pendaftar', 'Status', 'Catatan'];
        foreach ($visitHeaders as $colIndex => $header) {
            $colLetter = chr(65 + $colIndex);
            $visitSheet->setCellValue("{$colLetter}1", $header);
            $visitSheet->getStyle("{$colLetter}1")->getFont()->setBold(true);
        }

        $visitRow = 1;
        foreach ($data['kunjunganList'] as $idx => $kunjungan) {
            $visitRow++;
            $visitSheet->setCellValue("A{$visitRow}", $idx + 1);
            $visitSheet->setCellValue("B{$visitRow}", $kunjungan->tanggal_kunjungan?->format('d/m/Y') ?? '-');
            $visitSheet->setCellValue("C{$visitRow}", substr((string) $kunjungan->jam_kunjungan, 0, 5));
            $visitSheet->setCellValue("D{$visitRow}", $kunjungan->pendaftaran?->nama_anak ?? 'Pengunjung Umum');
            $visitSheet->setCellValue("E{$visitRow}", $kunjungan->status_kunjungan);
            $visitSheet->setCellValue("F{$visitRow}", $kunjungan->catatan ?? '-');
        }

        foreach (range('A', 'F') as $col) {
            $visitSheet->getColumnDimension($col)->setAutoSize(true);
        }

        $filename = 'laporan-tk-tunas-rimba-' . now()->format('Ymd-His') . '.xlsx';

        return response()->streamDownload(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    private function buildReportData(Request $request, PendaftaranExcelService $excelService): array
    {
        $tanggalMulai = $request->input('tanggal_mulai');
        $tanggalSelesai = $request->input('tanggal_selesai');
        $status = $request->input('status');
        $jenjang = $request->input('jenjang');
        $tahunAjaran = $request->input('tahun_ajaran');

        $pendaftaranList = $excelService->filteredQuery([
            'tanggal_mulai' => $tanggalMulai,
            'tanggal_selesai' => $tanggalSelesai,
            'status' => $status,
            'jenjang' => $jenjang,
            'tahun_ajaran' => $tahunAjaran,
        ])->with('kelas')->latest('created_at')->get();

        $kunjunganQuery = Kunjungan::with('pendaftaran')->orderByDesc('tanggal_kunjungan');
        if ($tanggalMulai) {
            $kunjunganQuery->whereDate('tanggal_kunjungan', '>=', $tanggalMulai);
        }
        if ($tanggalSelesai) {
            $kunjunganQuery->whereDate('tanggal_kunjungan', '<=', $tanggalSelesai);
        }
        $kunjunganList = $kunjunganQuery->get();

        $rekap = [
            'total' => $pendaftaranList->count(),
            'diterima' => $pendaftaranList->where('status_pendaftaran', 'Diterima')->count(),
            'menunggu' => $pendaftaranList->where('status_pendaftaran', 'Menunggu')->count(),
            'ditolak' => $pendaftaranList->where('status_pendaftaran', 'Ditolak')->count(),
            'kunjungan' => $kunjunganList->count(),
        ];

        $tahunAjaranList = Pendaftaran::select('tahun_ajaran')->distinct()->orderByDesc('tahun_ajaran')->pluck('tahun_ajaran');

        return compact(
            'pendaftaranList',
            'kunjunganList',
            'rekap',
            'tanggalMulai',
            'tanggalSelesai',
            'status',
            'jenjang',
            'tahunAjaran',
            'tahunAjaranList'
        );
    }
}
