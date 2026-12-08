<?php

namespace App\Http\Controllers;

use App\Models\Fasilitas;
use App\Models\Galeri;
use App\Models\GuruStaff;
use App\Models\Jadwal;
use App\Models\Kegiatan;
use App\Models\Kelas;
use App\Models\Kunjungan;
use App\Models\Pendaftaran;
use App\Models\Pengumuman;
use App\Models\ProfilSekolah;
use App\Models\Program;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function home(): View
    {
        $profil = ProfilSekolah::first();
        $programs = Program::orderBy('id_program')->take(4)->get();
        $kegiatanTerbaru = Kegiatan::orderByDesc('tanggal')->take(3)->get();
        $galeriPilihan = Galeri::with('kegiatan')->latest('id_galeri')->take(6)->get();
        $pengumumanTerbaru = Pengumuman::orderByDesc('tanggal_publish')->take(3)->get();
        $jadwalRingkas = Jadwal::with(['kelas', 'guru'])
            ->orderByHariJam()
            ->take(6)
            ->get();

        // Statistik sekolah dari data asli database
        $stats = [
            'siswa' => Pendaftaran::where('status_pendaftaran', 'Diterima')->count(),
            'guru' => GuruStaff::count(),
            'kelas' => Kelas::count(),
            'program' => Program::count(),
        ];
        $kepalaSekolah = GuruStaff::where('jabatan', 'like', '%Kepala Sekolah%')->first();

        return view('public.home', compact(
            'stats',
            'kepalaSekolah',
            'profil',
            'programs',
            'kegiatanTerbaru',
            'galeriPilihan',
            'pengumumanTerbaru',
            'jadwalRingkas'
        ));
    }

    public function profil(): View
    {
        $profil = ProfilSekolah::first();
        $guruStaff = GuruStaff::orderBy('id_guru')->get();
        $kepalaSekolah = $guruStaff->first(fn ($g) => str_contains(strtolower($g->jabatan), 'kepala sekolah'));
        $fasilitasList = Fasilitas::orderBy('id_fasilitas')->take(4)->get();

        return view('public.profil', compact('profil', 'guruStaff', 'kepalaSekolah', 'fasilitasList'));
    }

    public function program(): View
    {
        $programs = Program::orderBy('id_program')->get();

        return view('public.program', compact('programs'));
    }

    public function kegiatan(): View
    {
        $kegiatanList = Kegiatan::withCount('galeri')->orderByDesc('tanggal')->paginate(9);

        return view('public.kegiatan', compact('kegiatanList'));
    }

    public function galeri(Request $request): View
    {
        $kegiatanOptions = Kegiatan::orderByDesc('tanggal')->get();
        $query = Galeri::with('kegiatan')->latest('id_galeri');

        if ($request->filled('kegiatan')) {
            $query->where('id_kegiatan', $request->integer('kegiatan'));
        }

        $galeriList = $query->paginate(9)->withQueryString();

        return view('public.galeri', compact('galeriList', 'kegiatanOptions'));
    }

    public function pengumuman(): View
    {
        $pengumumanList = Pengumuman::orderByDesc('tanggal_publish')->paginate(8);

        return view('public.pengumuman', compact('pengumumanList'));
    }

    public function fasilitas(): View
    {
        $fasilitasList = Fasilitas::orderBy('id_fasilitas')->get();

        return view('public.fasilitas', compact('fasilitasList'));
    }

    public function jadwal(Request $request): View
    {
        $kelasList = Kelas::orderBy('nama_kelas')->get();
        $query = Jadwal::with(['kelas', 'guru'])->orderByHariJam();

        if ($request->filled('kelas')) {
            $query->where('id_kelas', $request->integer('kelas'));
        }

        $jadwalList = $query->get();

        return view('public.jadwal', compact('jadwalList', 'kelasList'));
    }

    public function kontak(): View
    {
        $profil = ProfilSekolah::first();
        $jamBelajar = [
            'mulai' => Jadwal::min('jam_mulai'),
            'selesai' => Jadwal::max('jam_selesai'),
            'hari' => Jadwal::distinct()->pluck('hari')->all(),
        ];

        return view('public.kontak', compact('profil', 'jamBelajar'));
    }

    public function kirimPesan(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_pengirim' => ['required', 'string', 'max:120'],
            'kontak_pengirim' => ['required', 'string', 'max:60'],
            'tanggal_kunjungan' => ['nullable', 'date', 'after_or_equal:today'],
            'jam_kunjungan' => ['nullable', 'date_format:H:i'],
            'pesan' => ['required', 'string', 'max:1000'],
        ], [
            'nama_pengirim.required' => 'Nama lengkap wajib diisi.',
            'kontak_pengirim.required' => 'Nomor WhatsApp atau email wajib diisi.',
            'pesan.required' => 'Pesan atau keperluan kunjungan wajib diisi.',
        ]);

        Kunjungan::create([
            'id_pendaftaran' => null,
            'id_admin' => null,
            'tanggal_kunjungan' => $validated['tanggal_kunjungan'] ?? now()->addDays(1)->toDateString(),
            'jam_kunjungan' => ($validated['jam_kunjungan'] ?? '09:00') . ':00',
            'status_kunjungan' => 'Menunggu',
            'catatan' => sprintf(
                '[Pesan Pengunjung] %s (%s): %s',
                $validated['nama_pengirim'],
                $validated['kontak_pengirim'],
                $validated['pesan']
            ),
        ]);

        return redirect()->route('public.kontak')
            ->with('success', 'Pesan Anda telah berhasil dikirim. Pihak sekolah akan menindaklanjuti melalui kontak yang Anda berikan.');
    }
}
