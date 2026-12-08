<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Fasilitas;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FasilitasController extends Controller
{
    public function index(): View
    {
        $fasilitasList = Fasilitas::orderBy('id_fasilitas')->get();

        return view('admin.fasilitas.index', compact('fasilitasList'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_fasilitas' => ['required', 'string', 'max:150'],
            'foto' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $fotoPath = $this->replacePublicImage($request->file('foto'), 'fasilitas');

        Fasilitas::create([
            'nama_fasilitas' => $validated['nama_fasilitas'],
            'foto' => $fotoPath,
            'id_user' => $request->user()->id_user,
        ]);

        return redirect()->route('admin.fasilitas.index')
            ->with('success', 'Fasilitas sekolah berhasil ditambahkan.');
    }

    public function update(Request $request, Fasilitas $fasilita): RedirectResponse
    {
        $validated = $request->validate([
            'nama_fasilitas' => ['required', 'string', 'max:150'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $fotoPath = $this->replacePublicImage($request->file('foto'), 'fasilitas', $fasilita->foto);

        $fasilita->update([
            'nama_fasilitas' => $validated['nama_fasilitas'],
            'foto' => $fotoPath,
        ]);

        return redirect()->route('admin.fasilitas.index')
            ->with('success', 'Data fasilitas berhasil diperbarui.');
    }

    public function destroy(Fasilitas $fasilita): RedirectResponse
    {
        $this->deletePublicImage($fasilita->foto);
        $fasilita->delete();

        return redirect()->route('admin.fasilitas.index')
            ->with('success', 'Data fasilitas berhasil dihapus.');
    }
}
