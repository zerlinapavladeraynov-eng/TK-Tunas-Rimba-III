<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kunjungan;
use App\Models\Pendaftaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KunjunganController extends Controller
{
    public function index(): View
    {
        $kunjunganList = Kunjungan::with(['pendaftaran', 'admin'])
            ->orderByDesc('tanggal_kunjungan')
            ->orderBy('jam_kunjungan')
            ->paginate(10);

        $pendaftaranList = Pendaftaran::orderBy('nama_anak')->get();

        return view('admin.kunjungan.index', compact('kunjunganList', 'pendaftaranList'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'id_pendaftaran' => ['nullable', 'exists:pendaftaran,id_pendaftaran'],
            'tanggal_kunjungan' => ['required', 'date'],
            'jam_kunjungan' => ['required', 'date_format:H:i'],
            'status_kunjungan' => ['required', 'in:Dijadwalkan,Selesai,Dibatalkan,Menunggu'],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ]);

        Kunjungan::create([
            'id_pendaftaran' => ($validated['id_pendaftaran'] ?? null) ?: null,
            'id_admin' => $request->user()->id_user,
            'tanggal_kunjungan' => $validated['tanggal_kunjungan'],
            'jam_kunjungan' => $validated['jam_kunjungan'] . ':00',
            'status_kunjungan' => $validated['status_kunjungan'],
            'catatan' => $validated['catatan'] ?? null,
        ]);

        return redirect()->route('admin.kunjungan.index')
            ->with('success', 'Data kunjungan berhasil ditambahkan.');
    }

    public function update(Request $request, Kunjungan $kunjungan): RedirectResponse
    {
        $validated = $request->validate([
            'id_pendaftaran' => ['nullable', 'exists:pendaftaran,id_pendaftaran'],
            'tanggal_kunjungan' => ['required', 'date'],
            'jam_kunjungan' => ['required', 'date_format:H:i'],
            'status_kunjungan' => ['required', 'in:Dijadwalkan,Selesai,Dibatalkan,Menunggu'],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ]);

        $kunjungan->update([
            'id_pendaftaran' => ($validated['id_pendaftaran'] ?? null) ?: null,
            'id_admin' => $request->user()->id_user,
            'tanggal_kunjungan' => $validated['tanggal_kunjungan'],
            'jam_kunjungan' => $validated['jam_kunjungan'] . ':00',
            'status_kunjungan' => $validated['status_kunjungan'],
            'catatan' => $validated['catatan'] ?? null,
        ]);

        return redirect()->route('admin.kunjungan.index')
            ->with('success', 'Data kunjungan berhasil diperbarui.');
    }

    public function destroy(Kunjungan $kunjungan): RedirectResponse
    {
        $kunjungan->delete();

        return redirect()->route('admin.kunjungan.index')
            ->with('success', 'Data kunjungan berhasil dihapus.');
    }
}
