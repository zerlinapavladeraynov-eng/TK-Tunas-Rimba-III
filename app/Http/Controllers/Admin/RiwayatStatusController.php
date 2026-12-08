<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RiwayatStatusPendaftaran;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RiwayatStatusController extends Controller
{
    public function index(Request $request): View
    {
        $query = RiwayatStatusPendaftaran::with(['pendaftaran', 'admin'])
            ->latest('created_at');

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->whereHas('pendaftaran', function ($q) use ($search) {
                $q->where('nama_anak', 'like', "%{$search}%")
                    ->orWhere('kode_pendaftaran', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status') && in_array($request->input('status'), ['Menunggu', 'Diterima', 'Ditolak'], true)) {
            $query->where('status_baru', $request->input('status'));
        }

        $riwayatList = $query->paginate(12)->withQueryString();

        return view('admin.riwayat-status.index', compact('riwayatList'));
    }
}
