<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Program;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProgramController extends Controller
{
    public function index(): View
    {
        $programs = Program::orderBy('id_program')->get();

        return view('admin.program.index', compact('programs'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_program' => ['required', 'string', 'max:150'],
            'deskripsi' => ['required', 'string', 'max:2000'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $fotoPath = $this->replacePublicImage($request->file('foto'), 'program');

        Program::create([
            'nama_program' => $validated['nama_program'],
            'deskripsi' => $validated['deskripsi'],
            'foto' => $fotoPath,
            'id_user' => $request->user()->id_user,
        ]);

        return redirect()->route('admin.program.index')
            ->with('success', 'Program pembelajaran berhasil ditambahkan.');
    }

    public function update(Request $request, Program $program): RedirectResponse
    {
        $validated = $request->validate([
            'nama_program' => ['required', 'string', 'max:150'],
            'deskripsi' => ['required', 'string', 'max:2000'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $fotoPath = $this->replacePublicImage($request->file('foto'), 'program', $program->foto);

        $program->update([
            'nama_program' => $validated['nama_program'],
            'deskripsi' => $validated['deskripsi'],
            'foto' => $fotoPath,
        ]);

        return redirect()->route('admin.program.index')
            ->with('success', 'Program pembelajaran berhasil diperbarui.');
    }

    public function destroy(Program $program): RedirectResponse
    {
        $this->deletePublicImage($program->foto);
        $program->delete();

        return redirect()->route('admin.program.index')
            ->with('success', 'Program pembelajaran berhasil dihapus.');
    }
}
