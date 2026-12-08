<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureVerifiedParent
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || $user->role !== 'orang_tua') {
            abort(403, 'Akses khusus orang tua/wali siswa.');
        }

        if (! $user->hasVerifiedAcceptedChild()) {
            return redirect()->route('orang-tua.verifikasi')
                ->with('warning', 'Akun orang tua hanya aktif setelah pendaftaran anak berstatus Diterima dan berhasil diverifikasi.');
        }

        return $next($request);
    }
}
