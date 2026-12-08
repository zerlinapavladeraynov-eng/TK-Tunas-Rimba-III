<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProfilSekolah;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfilSekolahController extends Controller
{
    public function edit(): View
    {
        $profil = ProfilSekolah::firstOrCreate(
            ['id_profil' => 1],
            [
                'nama_sekolah' => 'TK Tunas Rimba III',
                'alamat' => 'Jl. Rimba 2 No.19, RT.04/RW.06, Tajur, Kec. Bogor Tim., Kota Bogor, Jawa Barat 16119',
                'visi_misi' => 'Visi dan Misi TK Tunas Rimba III.',
                'kontak' => "WhatsApp: 0858-1053-0705\nEmail: rimba3.tajur@gmail.com\nJam Operasional: Senin – Jumat, 08.00 – 14.00 WIB\nInstagram: @rimba3_tajur",
                'deskripsi' => 'Profil TK Tunas Rimba III.',
            ]
        );

        return view('admin.profil-sekolah.edit', compact('profil'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_sekolah' => ['required', 'string', 'max:150'],
            'alamat' => ['required', 'string', 'max:500'],
            'kontak' => ['required', 'string', 'max:1000'],
        ]);

        $profil = ProfilSekolah::firstOrFail();
        $profil->update($validated);

        return redirect()->route('admin.profil-sekolah.edit')
            ->with('success', 'Profil sekolah berhasil diperbarui.');
    }
}
