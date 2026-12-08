<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GuruStaff;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GuruStaffController extends Controller
{
    public function index(): View
    {
        $guruList = GuruStaff::orderBy('nama')->get();

        return view('admin.guru-staff.index', compact('guruList'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:120'],
            'jabatan' => ['required', 'string', 'max:120'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $fotoPath = $this->replacePublicImage($request->file('foto'), 'guru');

        GuruStaff::create([
            'nama' => $validated['nama'],
            'jabatan' => $validated['jabatan'],
            'foto' => $fotoPath,
        ]);

        return redirect()->route('admin.guru-staff.index')
            ->with('success', 'Data guru & staff berhasil ditambahkan.');
    }

    public function update(Request $request, GuruStaff $guruStaff): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:120'],
            'jabatan' => ['required', 'string', 'max:120'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $fotoPath = $this->replacePublicImage($request->file('foto'), 'guru', $guruStaff->foto);

        $guruStaff->update([
            'nama' => $validated['nama'],
            'jabatan' => $validated['jabatan'],
            'foto' => $fotoPath,
        ]);

        return redirect()->route('admin.guru-staff.index')
            ->with('success', 'Data guru & staff berhasil diperbarui.');
    }

    public function destroy(GuruStaff $guruStaff): RedirectResponse
    {
        $this->deletePublicImage($guruStaff->foto);
        $guruStaff->delete();

        return redirect()->route('admin.guru-staff.index')
            ->with('success', 'Data guru & staff berhasil dihapus.');
    }
}
