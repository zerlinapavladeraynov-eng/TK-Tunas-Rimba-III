<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\Pendaftaran;
use App\Models\RiwayatStatusPendaftaran;
use App\Models\User;
use App\Services\PendaftaranExcelService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PendaftaranController extends Controller
{
    public function index(Request $request): View
    {
        $query = Pendaftaran::with(['kelas', 'user'])->latest('created_at');

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('nama_anak', 'like', "%{$search}%")
                    ->orWhere('nama_orang_tua', 'like', "%{$search}%")
                    ->orWhere('kode_pendaftaran', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status') && in_array($request->input('status'), ['Menunggu', 'Diterima', 'Ditolak'], true)) {
            $query->where('status_pendaftaran', $request->input('status'));
        }

        if ($request->filled('jenjang')) {
            $query->where('jenjang', $request->input('jenjang'));
        }

        if ($request->filled('tahun_ajaran')) {
            $query->where('tahun_ajaran', $request->input('tahun_ajaran'));
        }

        $pendaftaranList = $query->paginate(10)->withQueryString();
        $kelasList = Kelas::orderBy('nama_kelas')->get();
        $tahunAjaranList = Pendaftaran::select('tahun_ajaran')->distinct()->orderByDesc('tahun_ajaran')->pluck('tahun_ajaran');

        return view('admin.pendaftaran.index', compact('pendaftaranList', 'kelasList', 'tahunAjaranList'));
    }

    public function exportExcel(Request $request, PendaftaranExcelService $excelService): StreamedResponse
    {
        $spreadsheet = $excelService->buildSpreadsheet($request->only(['tahun_ajaran', 'jenjang', 'status']));
        $filename = 'rekap-pendaftaran-tk-tunas-rimba-' . now()->format('Ymd-His') . '.xlsx';

        return response()->streamDownload(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    public function downloadBerkas(Pendaftaran $pendaftaran, string $jenis): BinaryFileResponse
    {
        $column = match ($jenis) {
            'akta' => 'akta_kelahiran',
            'kk' => 'kartu_keluarga',
            'foto' => 'foto_anak',
            default => abort(404),
        };

        $path = $pendaftaran->{$column};
        if (! $path) {
            abort(404, 'Berkas tidak tersedia.');
        }

        if (Storage::disk('local')->exists($path)) {
            return response()->file(Storage::disk('local')->path($path));
        }

        if (Storage::disk('public')->exists($path)) {
            return response()->file(Storage::disk('public')->path($path));
        }

        abort(404, 'File berkas tidak ditemukan.');
    }

    public function store(Request $request, PendaftaranExcelService $excelService): RedirectResponse
    {
        $validated = $request->validate([
            'nama_anak' => ['required', 'string', 'max:120'],
            'tempat_lahir' => ['required', 'string', 'max:100'],
            'tanggal_lahir' => ['required', 'date', 'before:today'],
            'jenis_kelamin' => ['required', 'in:Laki-laki,Perempuan'],
            'jenjang' => ['required', 'in:Kelompok A (TK A),Kelompok B (TK B)'],
            'tahun_ajaran' => ['required', 'string', 'max:20'],
            'nama_orang_tua' => ['required', 'string', 'max:120'],
            'no_whatsapp' => ['required', 'string', 'min:9', 'max:20'],
            'alamat' => ['required', 'string', 'max:500'],
            'id_kelas' => ['required', 'exists:kelas,id_kelas'],
            'akta_kelahiran' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png'],
            'kartu_keluarga' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png'],
            'foto_anak' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png'],
            'catatan_admin' => ['nullable', 'string', 'max:500'],
        ]);

        $aktaPath = $this->replaceDiskFile($request->file('akta_kelahiran'), 'berkas_pendaftaran/akta', null, 'local');
        $kkPath = $this->replaceDiskFile($request->file('kartu_keluarga'), 'berkas_pendaftaran/kk', null, 'local');
        $fotoPath = $this->replaceDiskFile($request->file('foto_anak'), 'berkas_pendaftaran/foto', null, 'local');

        DB::transaction(function () use ($validated, $aktaPath, $kkPath, $fotoPath, $request) {
            $nextNumber = (int) (Pendaftaran::max('id_pendaftaran') ?? 0) + 1;
            $kode = sprintf('PPDB-%s-%04d', date('Y'), $nextNumber);
            while (Pendaftaran::where('kode_pendaftaran', $kode)->exists()) {
                $nextNumber++;
                $kode = sprintf('PPDB-%s-%04d', date('Y'), $nextNumber);
            }

            Pendaftaran::create([
                'kode_pendaftaran' => $kode,
                'id_kelas' => $validated['id_kelas'],
                'jenjang' => $validated['jenjang'],
                'tahun_ajaran' => $validated['tahun_ajaran'],
                'nama_anak' => $validated['nama_anak'],
                'tempat_lahir' => $validated['tempat_lahir'],
                'tanggal_lahir' => $validated['tanggal_lahir'],
                'jenis_kelamin' => $validated['jenis_kelamin'],
                'nama_orang_tua' => $validated['nama_orang_tua'],
                'no_whatsapp' => Pendaftaran::normalizeWhatsapp($validated['no_whatsapp']),
                'alamat' => $validated['alamat'],
                'akta_kelahiran' => $aktaPath,
                'kartu_keluarga' => $kkPath,
                'foto_anak' => $fotoPath,
                'status_pendaftaran' => 'Menunggu',
                'catatan_admin' => $validated['catatan_admin'] ?? null,
                'id_admin' => $request->user()->id_user,
            ]);
        });

        $excelService->syncMasterRecapFile();

        return redirect()->route('admin.pendaftaran.index')
            ->with('success', 'Data pendaftaran berhasil ditambahkan dan rekap Excel telah diperbarui.');
    }

    public function show(Pendaftaran $pendaftaran): View
    {
        $pendaftaran->load(['kelas.guru', 'user', 'admin', 'riwayatStatus.admin']);
        $kelasList = Kelas::orderBy('nama_kelas')->get();
        $parentUsers = User::where('role', 'orang_tua')
            ->where('status_akun', '!=', 'nonaktif')
            ->orderBy('nama')
            ->get();

        return view('admin.pendaftaran.show', compact('pendaftaran', 'kelasList', 'parentUsers'));
    }

    public function edit(Pendaftaran $pendaftaran): View
    {
        $kelasList = Kelas::orderBy('nama_kelas')->get();

        return view('admin.pendaftaran.edit', compact('pendaftaran', 'kelasList'));
    }

    public function update(Request $request, Pendaftaran $pendaftaran, PendaftaranExcelService $excelService): RedirectResponse
    {
        $validated = $request->validate([
            'nama_anak' => ['required', 'string', 'max:120'],
            'tempat_lahir' => ['required', 'string', 'max:100'],
            'tanggal_lahir' => ['required', 'date', 'before:today'],
            'jenis_kelamin' => ['required', 'in:Laki-laki,Perempuan'],
            'jenjang' => ['required', 'in:Kelompok A (TK A),Kelompok B (TK B)'],
            'tahun_ajaran' => ['required', 'string', 'max:20'],
            'nama_orang_tua' => ['required', 'string', 'max:120'],
            'no_whatsapp' => ['required', 'string', 'min:9', 'max:20'],
            'alamat' => ['required', 'string', 'max:500'],
            'id_kelas' => ['required', 'exists:kelas,id_kelas'],
            'akta_kelahiran' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png'],
            'kartu_keluarga' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png'],
            'foto_anak' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png'],
            'catatan_admin' => ['nullable', 'string', 'max:500'],
        ]);

        $aktaPath = $this->replaceDiskFile($request->file('akta_kelahiran'), 'berkas_pendaftaran/akta', $pendaftaran->akta_kelahiran, 'local');
        $kkPath = $this->replaceDiskFile($request->file('kartu_keluarga'), 'berkas_pendaftaran/kk', $pendaftaran->kartu_keluarga, 'local');
        $fotoPath = $this->replaceDiskFile($request->file('foto_anak'), 'berkas_pendaftaran/foto', $pendaftaran->foto_anak, 'local');

        $pendaftaran->update([
            'id_kelas' => $validated['id_kelas'],
            'jenjang' => $validated['jenjang'],
            'tahun_ajaran' => $validated['tahun_ajaran'],
            'nama_anak' => $validated['nama_anak'],
            'tempat_lahir' => $validated['tempat_lahir'],
            'tanggal_lahir' => $validated['tanggal_lahir'],
            'jenis_kelamin' => $validated['jenis_kelamin'],
            'nama_orang_tua' => $validated['nama_orang_tua'],
            'no_whatsapp' => Pendaftaran::normalizeWhatsapp($validated['no_whatsapp']),
            'alamat' => $validated['alamat'],
            'akta_kelahiran' => $aktaPath,
            'kartu_keluarga' => $kkPath,
            'foto_anak' => $fotoPath,
            'catatan_admin' => $validated['catatan_admin'] ?? null,
        ]);

        $excelService->syncMasterRecapFile();

        return redirect()->route('admin.pendaftaran.show', $pendaftaran)
            ->with('success', 'Data calon siswa berhasil diperbarui.');
    }

    public function updateStatus(Request $request, Pendaftaran $pendaftaran, PendaftaranExcelService $excelService): RedirectResponse
    {
        $validated = $request->validate([
            'status_pendaftaran' => ['required', 'in:Menunggu,Diterima,Ditolak'],
            'keterangan' => ['nullable', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($request, $pendaftaran, $validated) {
            $locked = Pendaftaran::where('id_pendaftaran', $pendaftaran->id_pendaftaran)
                ->lockForUpdate()
                ->firstOrFail();

            $statusSebelumnya = $locked->status_pendaftaran;
            $statusBaru = $validated['status_pendaftaran'];

            $updateData = [
                'status_pendaftaran' => $statusBaru,
                'id_admin' => $request->user()->id_user,
                'catatan_admin' => $validated['keterangan'] ?? $locked->catatan_admin,
            ];

            if ($statusBaru === 'Diterima' && $locked->id_user === null) {
                $updateData['kode_verifikasi'] = $locked->kode_verifikasi ?: strtoupper(Str::random(8));
                $updateData['kode_verifikasi_expired_at'] = now()->addMonths(3);
            } elseif ($statusBaru !== 'Diterima') {
                $updateData['kode_verifikasi'] = null;
                $updateData['kode_verifikasi_expired_at'] = null;

                if ($locked->id_user !== null) {
                    $linkedUser = User::find($locked->id_user);
                    $updateData['id_user'] = null;
                    if ($linkedUser && ! $linkedUser->pendaftaran()->where('id_pendaftaran', '!=', $locked->id_pendaftaran)->where('status_pendaftaran', 'Diterima')->exists()) {
                        $linkedUser->update(['status_akun' => 'menunggu_verifikasi']);
                    }
                }
            }

            $locked->update($updateData);

            RiwayatStatusPendaftaran::create([
                'id_pendaftaran' => $locked->id_pendaftaran,
                'id_admin' => $request->user()->id_user,
                'status_sebelumnya' => $statusSebelumnya,
                'status_baru' => $statusBaru,
                'keterangan' => $validated['keterangan'] ?: 'Status diperbarui menjadi ' . $statusBaru,
                'created_at' => now(),
            ]);
        });

        $excelService->syncMasterRecapFile();

        return redirect()->route('admin.pendaftaran.show', $pendaftaran)
            ->with('success', 'Status pendaftaran berhasil diperbarui, tercatat di riwayat status, dan rekap Excel disinkronkan.');
    }

    public function linkParent(Request $request, Pendaftaran $pendaftaran): RedirectResponse
    {
        if ($pendaftaran->status_pendaftaran !== 'Diterima') {
            return back()->with('error', 'Penautan akun orang tua hanya diizinkan untuk pendaftaran berstatus Diterima.');
        }

        $validated = $request->validate([
            'id_user' => ['required', 'exists:users,id_user'],
        ]);

        $parent = User::where('id_user', $validated['id_user'])
            ->where('role', 'orang_tua')
            ->firstOrFail();

        DB::transaction(function () use ($pendaftaran, $parent) {
            $locked = Pendaftaran::where('id_pendaftaran', $pendaftaran->id_pendaftaran)
                ->lockForUpdate()
                ->firstOrFail();

            $locked->update([
                'id_user' => $parent->id_user,
                'kode_verifikasi' => null,
                'kode_verifikasi_expired_at' => null,
            ]);

            $parent->update(['status_akun' => 'aktif']);
        });

        return redirect()->route('admin.pendaftaran.show', $pendaftaran)
            ->with('success', 'Akun orang tua berhasil dihubungkan dan diaktifkan.');
    }

    public function destroy(Pendaftaran $pendaftaran, PendaftaranExcelService $excelService): RedirectResponse
    {
        $this->deleteDiskFile($pendaftaran->akta_kelahiran, 'local');
        $this->deleteDiskFile($pendaftaran->kartu_keluarga, 'local');
        $this->deleteDiskFile($pendaftaran->foto_anak, 'local');
        $this->deletePublicImage($pendaftaran->foto_anak);

        $pendaftaran->delete();
        $excelService->syncMasterRecapFile();

        return redirect()->route('admin.pendaftaran.index')
            ->with('success', 'Data pendaftaran berhasil dihapus dan rekap Excel diperbarui.');
    }
}
