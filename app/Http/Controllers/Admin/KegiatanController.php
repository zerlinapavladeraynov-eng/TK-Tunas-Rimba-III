<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kegiatan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KegiatanController extends Controller
{
    public function index(): View
    {
        $kegiatanList = Kegiatan::with('user')->withCount('galeri')->orderByDesc('tanggal')->paginate(10);

        return view('admin.kegiatan.index', compact('kegiatanList'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:160'],
            'tanggal' => ['required', 'date'],
            'deskripsi' => ['required', 'string', 'max:2000'],
        ]);

        Kegiatan::create([
            'judul' => $validated['judul'],
            'tanggal' => $validated['tanggal'],
            'deskripsi' => $validated['deskripsi'],
            'id_user' => $request->user()->id_user,
        ]);

        return redirect()->route('admin.kegiatan.index')
            ->with('success', 'Kegiatan sekolah berhasil ditambahkan.');
    }

    public function update(Request $request, Kegiatan $kegiatan): RedirectResponse
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:160'],
            'tanggal' => ['required', 'date'],
            'deskripsi' => ['required', 'string', 'max:2000'],
        ]);

        $kegiatan->update($validated);

        return redirect()->route('admin.kegiatan.index')
            ->with('success', 'Kegiatan sekolah berhasil diperbarui.');
    }

    public function destroy(Kegiatan $kegiatan): RedirectResponse
    {
        $kegiatan->delete();

        return redirect()->route('admin.kegiatan.index')
            ->with('success', 'Kegiatan sekolah berhasil dihapus.');
    }
}
