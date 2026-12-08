<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route($role === 'admin' ? 'login.admin' : 'login.orang-tua');
        }

        if ($user->status_akun === 'nonaktif') {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login.orang-tua')
                ->with('error', 'Akun Anda sedang dinonaktifkan. Silakan hubungi administrator sekolah.');
        }

        if ($user->role !== $role) {
            abort(403, 'Anda tidak memiliki hak akses untuk halaman ini.');
        }

        if ($role === 'admin' && $user->status_akun !== 'aktif') {
            abort(403, 'Akun admin belum diaktifkan.');
        }

        return $next($request);
    }
}
