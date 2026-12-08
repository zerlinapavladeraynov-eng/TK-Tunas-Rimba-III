<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Galeri;
use App\Models\Kegiatan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GaleriController extends Controller
{
    public function index(): View
    {
        $galeriList = Galeri::with('kegiatan')->latest('id_galeri')->paginate(12);
        $kegiatanList = Kegiatan::orderByDesc('tanggal')->get();

        return view('admin.galeri.index', compact('galeriList', 'kegiatanList'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:160'],
            'foto' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'id_kegiatan' => ['nullable', 'exists:kegiatan,id_kegiatan'],
        ]);

        $fotoPath = $this->replacePublicImage($request->file('foto'), 'galeri');

        Galeri::create([
            'judul' => $validated['judul'],
            'foto' => $fotoPath,
            'id_kegiatan' => $validated['id_kegiatan'] ?? null,
            'id_user' => $request->user()->id_user,
        ]);

        return redirect()->route('admin.galeri.index')
            ->with('success', 'Foto galeri berhasil diunggah.');
    }

    public function update(Request $request, Galeri $galeri): RedirectResponse
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:160'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'id_kegiatan' => ['nullable', 'exists:kegiatan,id_kegiatan'],
        ]);

        $fotoPath = $this->replacePublicImage($request->file('foto'), 'galeri', $galeri->foto);

        $galeri->update([
            'judul' => $validated['judul'],
            'foto' => $fotoPath,
            'id_kegiatan' => $validated['id_kegiatan'] ?? null,
        ]);

        return redirect()->route('admin.galeri.index')
            ->with('success', 'Data foto galeri berhasil diperbarui.');
    }

    public function destroy(Galeri $galeri): RedirectResponse
    {
        $this->deletePublicImage($galeri->foto);
        $galeri->delete();

        return redirect()->route('admin.galeri.index')
            ->with('success', 'Foto galeri berhasil dihapus.');
    }
}
