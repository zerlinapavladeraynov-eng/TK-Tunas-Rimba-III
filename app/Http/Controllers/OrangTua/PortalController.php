<?php

namespace App\Http\Controllers\OrangTua;

use App\Http\Controllers\Controller;
use App\Models\GuruStaff;
use App\Models\Jadwal;
use App\Models\Kegiatan;
use App\Models\Pendaftaran;
use App\Models\Pengumuman;
use App\Models\ProfilSekolah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class PortalController extends Controller
{
    private function getAcceptedChild(Request $request): Pendaftaran
    {
        return Pendaftaran::with(['kelas.guru'])
            ->where('id_user', $request->user()->id_user)
            ->where('status_pendaftaran', 'Diterima')
            ->firstOrFail();
    }

    public function dashboard(Request $request): View
    {
        $anak = $this->getAcceptedChild($request);

        $dayMap = [
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jumat',
            6 => 'Sabtu',
            7 => 'Minggu',
        ];
        $hariIni = $dayMap[now()->dayOfWeekIso] ?? 'Senin';

        $jadwalHariIni = Jadwal::with('guru')
            ->where('id_kelas', $anak->id_kelas)
            ->where('hari', $hariIni)
            ->orderBy('jam_mulai')
            ->get();

        $kegiatanTerbaru = Kegiatan::orderByDesc('tanggal')->take(3)->get();
        $pengumumanTerbaru = Pengumuman::orderByDesc('tanggal_publish')->take(3)->get();

        return view('orang-tua.dashboard', compact(
            'anak',
            'hariIni',
            'jadwalHariIni',
            'kegiatanTerbaru',
            'pengumumanTerbaru'
        ));
    }

    public function anak(Request $request): View
    {
        $anak = $this->getAcceptedChild($request);

        return view('orang-tua.anak', compact('anak'));
    }

    public function fotoAnak(Request $request): BinaryFileResponse
    {
        $anak = $this->getAcceptedChild($request);

        if (! $anak->foto_anak) {
            abort(404);
        }

        if (Storage::disk('local')->exists($anak->foto_anak)) {
            return response()->file(Storage::disk('local')->path($anak->foto_anak));
        }

        if (Storage::disk('public')->exists($anak->foto_anak)) {
            return response()->file(Storage::disk('public')->path($anak->foto_anak));
        }

        abort(404);
    }

    public function jadwal(Request $request): View
    {
        $anak = $this->getAcceptedChild($request);

        $jadwalList = Jadwal::with(['kelas', 'guru'])
            ->where('id_kelas', $anak->id_kelas)
            ->orderByHariJam()
            ->get();

        return view('orang-tua.jadwal', compact('anak', 'jadwalList'));
    }

    public function kelas(Request $request): View
    {
        $anak = $this->getAcceptedChild($request);

        return view('orang-tua.kelas', compact('anak'));
    }

    public function kegiatan(): View
    {
        $kegiatanList = Kegiatan::orderByDesc('tanggal')->paginate(8);

        return view('orang-tua.kegiatan', compact('kegiatanList'));
    }

    public function pengumuman(): View
    {
        $pengumumanList = Pengumuman::orderByDesc('tanggal_publish')->paginate(8);

        return view('orang-tua.pengumuman', compact('pengumumanList'));
    }

    public function profilSekolah(): View
    {
        $profil = ProfilSekolah::first();
        $guruStaff = GuruStaff::orderBy('id_guru')->get();

        return view('orang-tua.profil-sekolah', compact('profil', 'guruStaff'));
    }
}
