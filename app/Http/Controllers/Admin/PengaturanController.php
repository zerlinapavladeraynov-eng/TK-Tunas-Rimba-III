<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PengaturanController extends Controller
{
    public function index(Request $request): View
    {
        $oauthConfigured = filled(config('services.google.client_id')) && filled(config('services.google.client_secret'));

        return view('admin.pengaturan.index', [
            'user' => $request->user(),
            'oauthConfigured' => $oauthConfigured,
            'redirectUri' => config('services.google.redirect'),
        ]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:120'],
            'no_whatsapp' => ['nullable', 'string', 'max:30'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $user = $request->user();
        $data = [
            'nama' => $validated['nama'],
            'no_whatsapp' => $validated['no_whatsapp'] ? Pendaftaran::normalizeWhatsapp($validated['no_whatsapp']) : null,
        ];

        if (! empty($validated['password'])) {
            $data['password'] = $validated['password'];
        }

        $user->update($data);

        return redirect()->route('admin.pengaturan.index')
            ->with('success', 'Pengaturan akun administrator berhasil diperbarui.');
    }
}
