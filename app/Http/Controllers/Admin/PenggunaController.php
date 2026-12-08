<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pendaftaran;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PenggunaController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::orderBy('role')->orderBy('nama');

        if ($request->filled('role') && in_array($request->input('role'), ['admin', 'orang_tua'], true)) {
            $query->where('role', $request->input('role'));
        }

        $users = $query->paginate(12)->withQueryString();

        return view('admin.pengguna.index', compact('users'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'no_whatsapp' => ['nullable', 'string', 'max:30'],
            'role' => ['required', 'in:admin,orang_tua'],
            'status_akun' => ['required', 'in:menunggu_verifikasi,aktif,nonaktif'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        User::create([
            'nama' => $validated['nama'],
            'email' => strtolower($validated['email']),
            'no_whatsapp' => ! empty($validated['no_whatsapp']) ? Pendaftaran::normalizeWhatsapp($validated['no_whatsapp']) : null,
            'role' => $validated['role'],
            'status_akun' => $validated['status_akun'],
            'password' => $validated['password'],
            'email_verified_at' => now(),
        ]);

        return redirect()->route('admin.pengguna.index')
            ->with('success', 'Pengguna baru berhasil ditambahkan.');
    }

    public function update(Request $request, User $pengguna): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($pengguna->id_user, 'id_user')],
            'no_whatsapp' => ['nullable', 'string', 'max:30'],
            'role' => ['required', 'in:admin,orang_tua'],
            'status_akun' => ['required', 'in:menunggu_verifikasi,aktif,nonaktif'],
            'password' => ['nullable', 'string', 'min:8'],
        ]);

        if ($pengguna->id_user === $request->user()->id_user && ($validated['role'] !== 'admin' || $validated['status_akun'] !== 'aktif')) {
            return back()->with('error', 'Anda tidak dapat menurunkan role atau menonaktifkan akun Anda sendiri.');
        }

        $data = [
            'nama' => $validated['nama'],
            'email' => strtolower($validated['email']),
            'no_whatsapp' => ! empty($validated['no_whatsapp']) ? Pendaftaran::normalizeWhatsapp($validated['no_whatsapp']) : null,
            'role' => $validated['role'],
            'status_akun' => $validated['status_akun'],
        ];

        if (! empty($validated['password'])) {
            $data['password'] = $validated['password'];
        }

        $pengguna->update($data);

        return redirect()->route('admin.pengguna.index')
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function destroy(Request $request, User $pengguna): RedirectResponse
    {
        if ($pengguna->id_user === $request->user()->id_user) {
            return back()->with('error', 'Anda tidak dapat menghapus akun yang sedang aktif digunakan.');
        }

        $pengguna->delete();

        return redirect()->route('admin.pengguna.index')
            ->with('success', 'Pengguna berhasil dihapus.');
    }
}
