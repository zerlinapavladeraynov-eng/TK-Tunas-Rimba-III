<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Pendaftaran;
use App\Services\PendaftaranExcelService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PendaftaranPublicController extends Controller
{
    public function create(): View
    {
        $tahunAjaranOptions = [
            date('Y') . '/' . (date('Y') + 1),
            (date('Y') + 1) . '/' . (date('Y') + 2),
        ];

        return view('public.pendaftaran', compact('tahunAjaranOptions'));
    }

    public function store(Request $request, PendaftaranExcelService $excelService): RedirectResponse
    {
        $validated = $request->validate([
            'nama_anak' => ['required', 'string', 'max:120'],
            'tempat_lahir' => ['required', 'string', 'max:100'],
            'tanggal_lahir' => ['required', 'date', 'before:today'],
            'jenis_kelamin' => ['required', 'in:Laki-laki,Perempuan'],
            'alamat' => ['required', 'string', 'max:500'],
            'jenjang' => ['required', 'in:Kelompok A (TK A),Kelompok B (TK B)'],
            'tahun_ajaran' => ['required', 'string', 'max:20', 'regex:/^\d{4}\/\d{4}$/'],
            'nama_orang_tua' => ['required', 'string', 'max:120'],
            'no_whatsapp' => ['required', 'string', 'min:9', 'max:20', 'regex:/^[0-9+\-\s]+$/'],
            'akta_kelahiran' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png'],
            'kartu_keluarga' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png'],
            'foto_anak' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png'],
        ], [
            'nama_anak.required' => 'Nama lengkap anak wajib diisi.',
            'tempat_lahir.required' => 'Tempat lahir anak wajib diisi.',
            'tanggal_lahir.required' => 'Tanggal lahir anak wajib diisi.',
            'tanggal_lahir.before' => 'Tanggal lahir harus sebelum hari ini.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'alamat.required' => 'Alamat wajib diisi.',
            'jenjang.required' => 'Jenjang pendaftaran wajib dipilih.',
            'tahun_ajaran.required' => 'Tahun ajaran wajib diisi.',
            'tahun_ajaran.regex' => 'Format tahun ajaran harus seperti 2026/2027.',
            'nama_orang_tua.required' => 'Nama orang tua/wali wajib diisi.',
            'no_whatsapp.required' => 'Nomor WhatsApp aktif wajib diisi.',
            'no_whatsapp.regex' => 'Format nomor WhatsApp hanya boleh berisi angka, spasi, + atau -.',
            'akta_kelahiran.required' => 'Berkas akta kelahiran wajib diunggah.',
            'akta_kelahiran.mimes' => 'Akta kelahiran harus berformat PDF, JPG, atau PNG.',
            'kartu_keluarga.required' => 'Berkas Kartu Keluarga wajib diunggah.',
            'kartu_keluarga.mimes' => 'Kartu Keluarga harus berformat PDF, JPG, atau PNG.',
            'foto_anak.required' => 'Pas foto anak wajib diunggah.',
            'foto_anak.mimes' => 'Pas foto anak harus berformat PDF, JPG, atau PNG.',
        ]);

        $aktaPath = $this->replaceDiskFile($request->file('akta_kelahiran'), 'berkas_pendaftaran/akta', null, 'local');
        $kkPath = $this->replaceDiskFile($request->file('kartu_keluarga'), 'berkas_pendaftaran/kk', null, 'local');
        $fotoPath = $this->replaceDiskFile($request->file('foto_anak'), 'berkas_pendaftaran/foto', null, 'local');

        $keyword = str_contains($validated['jenjang'], 'Kelompok B') ? '%Kelompok B%' : '%Kelompok A%';
        $defaultKelas = Kelas::where('kelompok', 'like', $keyword)->orderBy('id_kelas')->first()
            ?? Kelas::orderBy('id_kelas')->firstOrFail();

        $pendaftaran = DB::transaction(function () use ($validated, $defaultKelas, $aktaPath, $kkPath, $fotoPath) {
            $nextNumber = (int) (Pendaftaran::max('id_pendaftaran') ?? 0) + 1;
            $kodePendaftaran = sprintf('PPDB-%s-%04d', date('Y'), $nextNumber);

            while (Pendaftaran::where('kode_pendaftaran', $kodePendaftaran)->exists()) {
                $nextNumber++;
                $kodePendaftaran = sprintf('PPDB-%s-%04d', date('Y'), $nextNumber);
            }

            return Pendaftaran::create([
                'kode_pendaftaran' => $kodePendaftaran,
                'id_user' => null,
                'id_kelas' => $defaultKelas->id_kelas,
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
                'catatan_admin' => null,
                'id_admin' => null,
            ]);
        });

        $excelService->syncMasterRecapFile();

        return redirect()->route('pendaftaran.sukses')
            ->with('pendaftaran_sukses', [
                'kode_pendaftaran' => $pendaftaran->kode_pendaftaran,
                'nama_anak' => $pendaftaran->nama_anak,
                'tempat_tanggal_lahir' => $pendaftaran->tempat_lahir . ', ' . $pendaftaran->tanggal_lahir->translatedFormat('d F Y'),
                'jenis_kelamin' => $pendaftaran->jenis_kelamin,
                'nama_orang_tua' => $pendaftaran->nama_orang_tua,
                'jenjang' => $pendaftaran->jenjang,
                'tahun_ajaran' => $pendaftaran->tahun_ajaran,
                'status' => $pendaftaran->status_pendaftaran,
            ]);
    }

    public function sukses(): View|RedirectResponse
    {
        $summary = session('pendaftaran_sukses');
        if (! $summary) {
            return redirect()->route('pendaftaran.create');
        }

        return view('public.pendaftaran-sukses', compact('summary'));
    }
}
