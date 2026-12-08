<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GuruStaff;
use App\Models\Jadwal;
use App\Models\Kelas;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JadwalController extends Controller
{
    public function index(Request $request): View
    {
        $query = Jadwal::with(['kelas', 'guru'])->orderByHariJam();

        if ($request->filled('kelas')) {
            $query->where('id_kelas', $request->integer('kelas'));
        }

        $jadwalList = $query->paginate(12)->withQueryString();
        $kelasList = Kelas::orderBy('nama_kelas')->get();
        $guruList = GuruStaff::orderBy('nama')->get();

        return view('admin.jadwal.index', compact('jadwalList', 'kelasList', 'guruList'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_jadwal' => ['required', 'string', 'max:150'],
            'hari' => ['required', 'in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu'],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'jam_selesai' => ['required', 'date_format:H:i', 'after:jam_mulai'],
            'id_kelas' => ['required', 'exists:kelas,id_kelas'],
            'id_guru' => ['nullable', 'exists:guru_staff,id_guru'],
        ]);

        Jadwal::create([
            'nama_jadwal' => $validated['nama_jadwal'],
            'hari' => $validated['hari'],
            'jam_mulai' => $validated['jam_mulai'] . ':00',
            'jam_selesai' => $validated['jam_selesai'] . ':00',
            'id_kelas' => $validated['id_kelas'],
            'id_guru' => ($validated['id_guru'] ?? null) ?: null,
        ]);

        return redirect()->route('admin.jadwal.index')
            ->with('success', 'Jadwal sekolah berhasil ditambahkan.');
    }

    public function update(Request $request, Jadwal $jadwal): RedirectResponse
    {
        $validated = $request->validate([
            'nama_jadwal' => ['required', 'string', 'max:150'],
            'hari' => ['required', 'in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu'],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'jam_selesai' => ['required', 'date_format:H:i', 'after:jam_mulai'],
            'id_kelas' => ['required', 'exists:kelas,id_kelas'],
            'id_guru' => ['nullable', 'exists:guru_staff,id_guru'],
        ]);

        $jadwal->update([
            'nama_jadwal' => $validated['nama_jadwal'],
            'hari' => $validated['hari'],
            'jam_mulai' => $validated['jam_mulai'] . ':00',
            'jam_selesai' => $validated['jam_selesai'] . ':00',
            'id_kelas' => $validated['id_kelas'],
            'id_guru' => ($validated['id_guru'] ?? null) ?: null,
        ]);

        return redirect()->route('admin.jadwal.index')
            ->with('success', 'Jadwal sekolah berhasil diperbarui.');
    }

    public function destroy(Jadwal $jadwal): RedirectResponse
    {
        $jadwal->delete();

        return redirect()->route('admin.jadwal.index')
            ->with('success', 'Jadwal sekolah berhasil dihapus.');
    }
}
