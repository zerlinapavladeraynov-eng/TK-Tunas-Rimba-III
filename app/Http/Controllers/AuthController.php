<?php

namespace App\Http\Controllers;

use App\Models\Pendaftaran;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use Laravel\Socialite\Facades\Socialite;

class AuthController extends Controller
{
    public function showAdminLogin(): View|RedirectResponse
    {
        if (Auth::check() && Auth::user()->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        return $this->openLoginModal('admin');
    }

    public function showParentLogin(): View|RedirectResponse
    {
        if (Auth::check() && Auth::user()->isOrangTua()) {
            return Auth::user()->hasVerifiedAcceptedChild()
                ? redirect()->route('orang-tua.dashboard')
                : redirect()->route('orang-tua.verifikasi');
        }

        return $this->openLoginModal('orang_tua');
    }

    /**
     * Tidak ada halaman login terpisah: form Masuk berupa modal di topbar.
     * URL login lama tetap berfungsi dan membuka modal pada halaman Beranda.
     */
    private function openLoginModal(string $portal): RedirectResponse
    {
        session()->reflash();

        return redirect()->route('home')->with('open_login', $portal);
    }

    public function showRegister(): View|RedirectResponse
    {
        if (Auth::check() && Auth::user()->isOrangTua()) {
            return redirect()->route('orang-tua.verifikasi');
        }

        return view('auth.register');
    }

    public function redirectToGoogle(string $portal): RedirectResponse
    {
        if (! in_array($portal, ['admin', 'orang_tua', 'register'], true)) {
            abort(404);
        }

        if (blank(config('services.google.client_id')) || blank(config('services.google.client_secret'))) {
            $route = $portal === 'admin' ? 'login.admin' : ($portal === 'register' ? 'register' : 'login.orang-tua');

            return redirect()->route($route)->with(
                'warning',
                'Konfigurasi Google OAuth belum diisi pada environment (.env: GOOGLE_CLIENT_ID & GOOGLE_CLIENT_SECRET). Silakan lengkapi terlebih dahulu atau gunakan login email yang terdaftar.'
            );
        }

        session(['google_auth_portal' => $portal]);

        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback(Request $request): RedirectResponse
    {
        $portal = session('google_auth_portal', 'orang_tua');
        session()->forget('google_auth_portal');

        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Throwable) {
            $fallbackRoute = $portal === 'admin' ? 'login.admin' : 'login.orang-tua';

            return redirect()->route($fallbackRoute)
                ->with('error', 'Autentikasi Google gagal atau dibatalkan. Silakan coba kembali.');
        }

        $email = strtolower((string) $googleUser->getEmail());
        $googleId = (string) $googleUser->getId();

        $user = User::where('google_id', $googleId)
            ->orWhere('email', $email)
            ->first();

        if ($portal === 'admin') {
            if (! $user || $user->role !== 'admin') {
                return redirect()->route('login.admin')
                    ->with('error', 'Akun Google ini tidak memiliki hak akses Administrator. Akun admin hanya dapat ditetapkan oleh pengelola sistem.');
            }

            if ($user->status_akun !== 'aktif') {
                return redirect()->route('login.admin')
                    ->with('error', 'Akun administrator Anda berstatus nonaktif.');
            }

            $user->forceFill([
                'google_id' => $googleId,
                'avatar' => $googleUser->getAvatar(),
                'email_verified_at' => $user->email_verified_at ?? now(),
            ])->save();

            Auth::login($user, true);
            $request->session()->regenerate();

            return redirect()->intended(route('admin.dashboard'));
        }

        if ($user && $user->role === 'admin') {
            return redirect()->route('login.orang-tua')
                ->with('error', 'Akun pengelola/admin harus masuk melalui halaman Login Admin.');
        }

        if ($user && $user->status_akun === 'nonaktif') {
            return redirect()->route('login.orang-tua')
                ->with('error', 'Akun Anda sedang dinonaktifkan oleh pengelola sekolah.');
        }

        if (! $user) {
            $user = User::create([
                'nama' => $googleUser->getName() ?: 'Orang Tua / Wali',
                'email' => $email,
                'password' => null,
                'role' => 'orang_tua',
                'status_akun' => 'menunggu_verifikasi',
                'google_id' => $googleId,
                'avatar' => $googleUser->getAvatar(),
                'email_verified_at' => now(),
            ]);
        } else {
            $user->forceFill([
                'google_id' => $googleId,
                'avatar' => $googleUser->getAvatar() ?: $user->avatar,
                'email_verified_at' => $user->email_verified_at ?? now(),
            ])->save();
        }

        Auth::login($user, true);
        $request->session()->regenerate();

        return $user->hasVerifiedAcceptedChild()
            ? redirect()->route('orang-tua.dashboard')
            : redirect()->route('orang-tua.verifikasi');
    }

    public function loginWithPassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'portal' => ['required', 'in:admin,orang_tua'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $user = User::where('email', strtolower($validated['email']))->first();

        if (! $user || ! $user->password || ! Hash::check($validated['password'], $user->password)) {
            return back()->withInput($request->only('email'))
                ->with('error', 'Email atau password tidak sesuai.');
        }

        if ($user->role !== $validated['portal']) {
            $message = $validated['portal'] === 'admin'
                ? 'Akun ini tidak memiliki role Administrator.'
                : 'Akun Administrator wajib masuk melalui halaman Login Admin.';

            return back()->withInput($request->only('email'))->with('error', $message);
        }

        if ($user->status_akun === 'nonaktif') {
            return back()->withInput($request->only('email'))
                ->with('error', 'Akun Anda sedang dinonaktifkan.');
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        if ($user->role === 'admin') {
            return redirect()->intended(route('admin.dashboard'));
        }

        return $user->hasVerifiedAcceptedChild()
            ? redirect()->route('orang-tua.dashboard')
            : redirect()->route('orang-tua.verifikasi');
    }

    public function registerParent(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'no_whatsapp' => ['required', 'string', 'min:9', 'max:20', 'regex:/^[0-9+\-\s]+$/'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'nama.required' => 'Nama lengkap orang tua/wali wajib diisi.',
            'email.unique' => 'Email ini sudah terdaftar. Silakan login.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $user = User::create([
            'nama' => $validated['nama'],
            'email' => strtolower($validated['email']),
            'no_whatsapp' => Pendaftaran::normalizeWhatsapp($validated['no_whatsapp']),
            'password' => $validated['password'],
            'role' => 'orang_tua',
            'status_akun' => 'menunggu_verifikasi',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('orang-tua.verifikasi')
            ->with('info', 'Akun berhasil dibuat. Lakukan verifikasi pendaftaran anak yang sudah Diterima untuk mengaktifkan portal.');
    }

    public function showVerificationForm(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        if ($user->hasVerifiedAcceptedChild()) {
            return redirect()->route('orang-tua.dashboard');
        }

        return view('auth.verifikasi-orang-tua', [
            'user' => $user,
        ]);
    }

    public function verifyParent(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kode_pendaftaran' => ['required', 'string', 'max:40'],
            'kode_verifikasi' => ['required', 'string', 'max:32'],
            'no_whatsapp' => ['required', 'string', 'max:30'],
        ], [
            'kode_pendaftaran.required' => 'Kode pendaftaran anak wajib diisi.',
            'kode_verifikasi.required' => 'Kode verifikasi dari admin wajib diisi.',
            'no_whatsapp.required' => 'Nomor WhatsApp pendaftar wajib diisi.',
        ]);

        $user = $request->user();
        $kodePendaftaran = strtoupper(trim($validated['kode_pendaftaran']));
        $kodeVerifikasi = strtoupper(trim($validated['kode_verifikasi']));
        $waInput = Pendaftaran::normalizeWhatsapp($validated['no_whatsapp']);

        $result = DB::transaction(function () use ($user, $kodePendaftaran, $kodeVerifikasi, $waInput) {
            $pendaftaran = Pendaftaran::where('kode_pendaftaran', $kodePendaftaran)
                ->lockForUpdate()
                ->first();

            if (! $pendaftaran) {
                return ['ok' => false, 'message' => 'Kode pendaftaran tidak ditemukan.'];
            }

            if ($pendaftaran->status_pendaftaran === 'Menunggu') {
                return ['ok' => false, 'message' => 'Pendaftaran anak masih berstatus Menunggu pemeriksaan admin. Portal orang tua belum dapat diaktifkan.'];
            }

            if ($pendaftaran->status_pendaftaran === 'Ditolak') {
                return ['ok' => false, 'message' => 'Status pendaftaran adalah Ditolak. Akun portal orang tua tidak dapat diaktifkan.'];
            }

            if ($pendaftaran->id_user !== null && $pendaftaran->id_user !== $user->id_user) {
                return ['ok' => false, 'message' => 'Data penerimaan siswa ini sudah tertaut ke akun orang tua lain. Hubungi admin sekolah jika terjadi kekeliruan.'];
            }

            if (! $pendaftaran->kode_verifikasi || ! hash_equals(strtoupper($pendaftaran->kode_verifikasi), $kodeVerifikasi)) {
                return ['ok' => false, 'message' => 'Kode verifikasi tidak valid. Pastikan Anda memasukkan kode verifikasi resmi yang diberikan admin.'];
            }

            if ($pendaftaran->kode_verifikasi_expired_at && $pendaftaran->kode_verifikasi_expired_at->isPast()) {
                return ['ok' => false, 'message' => 'Kode verifikasi telah kedaluwarsa. Hubungi admin sekolah untuk penerbitan ulang.'];
            }

            if (Pendaftaran::normalizeWhatsapp($pendaftaran->no_whatsapp) !== $waInput) {
                return ['ok' => false, 'message' => 'Nomor WhatsApp tidak cocok dengan data pendaftaran siswa tersebut.'];
            }

            $pendaftaran->forceFill([
                'id_user' => $user->id_user,
                'kode_verifikasi' => null,
                'kode_verifikasi_expired_at' => null,
            ])->save();

            $user->forceFill([
                'status_akun' => 'aktif',
                'no_whatsapp' => $user->no_whatsapp ?: $waInput,
            ])->save();

            return ['ok' => true, 'anak' => $pendaftaran->nama_anak];
        });

        if (! $result['ok']) {
            return back()->withInput()->with('error', $result['message']);
        }

        return redirect()->route('orang-tua.dashboard')
            ->with('success', 'Verifikasi berhasil! Akun Anda kini terhubung dengan data ananda ' . $result['anak'] . '.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')
            ->with('success', 'Anda telah keluar dari sistem.');
    }
}
