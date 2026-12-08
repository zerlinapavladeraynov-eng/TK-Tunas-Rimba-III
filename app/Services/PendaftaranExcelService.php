<?php

namespace App\Services;

use App\Models\Pendaftaran;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class PendaftaranExcelService
{
    public const MASTER_RELATIVE_PATH = 'rekap/rekap-pendaftaran.xlsx';

    /**
     * Build a filtered query for pendaftaran exports.
     */
    public function filteredQuery(array $filters = []): Builder
    {
        $query = Pendaftaran::query()->orderBy('id_pendaftaran');

        if (! empty($filters['tahun_ajaran'])) {
            $query->where('tahun_ajaran', $filters['tahun_ajaran']);
        }

        if (! empty($filters['jenjang'])) {
            $query->where('jenjang', $filters['jenjang']);
        }

        if (! empty($filters['status']) && in_array($filters['status'], ['Menunggu', 'Diterima', 'Ditolak'], true)) {
            $query->where('status_pendaftaran', $filters['status']);
        }

        if (! empty($filters['tanggal_mulai'])) {
            $query->whereDate('created_at', '>=', $filters['tanggal_mulai']);
        }

        if (! empty($filters['tanggal_selesai'])) {
            $query->whereDate('created_at', '<=', $filters['tanggal_selesai']);
        }

        return $query;
    }

    /**
     * Build a Spreadsheet instance from MySQL data with the 11 required columns.
     */
    public function buildSpreadsheet(array $filters = []): Spreadsheet
    {
        $rows = $this->filteredQuery($filters)->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Rekap Pendaftaran');

        $headers = [
            'Nomor Pendaftaran',
            'Nama Anak',
            'Tempat dan Tanggal Lahir',
            'Jenis Kelamin',
            'Alamat',
            'Nama Orang Tua',
            'Nomor WhatsApp',
            'Jenjang',
            'Tahun Ajaran',
            'Status Pendaftaran',
            'Tanggal Pendaftaran',
        ];

        foreach ($headers as $idx => $header) {
            $col = chr(65 + $idx);
            $cell = "{$col}1";
            $sheet->setCellValue($cell, $header);
            $sheet->getStyle($cell)->getFont()->setBold(true)->getColor()->setARGB('FFFFFFFF');
            $sheet->getStyle($cell)->getFill()
                ->setFillType(Fill::FILL_SOLID)
                ->getStartColor()->setARGB('FF355C36');
        }

        $rowNum = 1;
        foreach ($rows as $item) {
            $rowNum++;
            $ttl = trim($item->tempat_lahir . ', ' . ($item->tanggal_lahir?->format('d/m/Y') ?? '-'), ', ');

            $sheet->setCellValue("A{$rowNum}", $item->kode_pendaftaran);
            $sheet->setCellValue("B{$rowNum}", $item->nama_anak);
            $sheet->setCellValue("C{$rowNum}", $ttl);
            $sheet->setCellValue("D{$rowNum}", $item->jenis_kelamin);
            $sheet->setCellValue("E{$rowNum}", $item->alamat);
            $sheet->setCellValue("F{$rowNum}", $item->nama_orang_tua);
            $sheet->setCellValue("G{$rowNum}", $item->no_whatsapp);
            $sheet->setCellValue("H{$rowNum}", $item->jenjang);
            $sheet->setCellValue("I{$rowNum}", $item->tahun_ajaran);
            $sheet->setCellValue("J{$rowNum}", $item->status_pendaftaran);
            $sheet->setCellValue("K{$rowNum}", $item->created_at?->format('d/m/Y H:i') ?? '-');
        }

        foreach (range('A', 'K') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        return $spreadsheet;
    }

    /**
     * Synchronize the private master Excel recap directly from MySQL without duplicates.
     */
    public function syncMasterRecapFile(): string
    {
        $spreadsheet = $this->buildSpreadsheet();

        $disk = Storage::disk('local');
        $disk->makeDirectory('rekap');
        $fullPath = $disk->path(self::MASTER_RELATIVE_PATH);

        $writer = new Xlsx($spreadsheet);
        $writer->save($fullPath);

        return self::MASTER_RELATIVE_PATH;
    }
}
