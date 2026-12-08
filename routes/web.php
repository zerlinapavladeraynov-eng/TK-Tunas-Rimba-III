<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FasilitasController;
use App\Http\Controllers\Admin\GaleriController;
use App\Http\Controllers\Admin\GuruStaffController;
use App\Http\Controllers\Admin\JadwalController;
use App\Http\Controllers\Admin\KegiatanController;
use App\Http\Controllers\Admin\KelasController;
use App\Http\Controllers\Admin\KunjunganController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\PendaftaranController;
use App\Http\Controllers\Admin\PengaturanController;
use App\Http\Controllers\Admin\PenggunaController;
use App\Http\Controllers\Admin\PengumumanController;
use App\Http\Controllers\Admin\ProfilSekolahController;
use App\Http\Controllers\Admin\ProgramController;
use App\Http\Controllers\Admin\RiwayatStatusController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\OrangTua\PortalController;
use App\Http\Controllers\PendaftaranPublicController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

// Website Publik (halaman pertama = Beranda; Masuk & Daftar ada di topbar)
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::redirect('/beranda', '/');
Route::get('/profil-sekolah', [PublicController::class, 'profil'])->name('public.profil');
Route::get('/program', [PublicController::class, 'program'])->name('public.program');
Route::get('/kegiatan', [PublicController::class, 'kegiatan'])->name('public.kegiatan');
Route::get('/galeri', [PublicController::class, 'galeri'])->name('public.galeri');
Route::get('/pengumuman', [PublicController::class, 'pengumuman'])->name('public.pengumuman');
Route::get('/fasilitas', [PublicController::class, 'fasilitas'])->name('public.fasilitas');
Route::get('/jadwal', [PublicController::class, 'jadwal'])->name('public.jadwal');
Route::get('/kontak', [PublicController::class, 'kontak'])->name('public.kontak');
Route::post('/kontak', [PublicController::class, 'kirimPesan'])->name('public.kontak.kirim');

// Pendaftaran Calon Siswa (Tanpa Login)
Route::get('/pendaftaran', [PendaftaranPublicController::class, 'create'])->name('pendaftaran.create');
Route::post('/pendaftaran', [PendaftaranPublicController::class, 'store'])->name('pendaftaran.store');
Route::get('/pendaftaran/berhasil', [PendaftaranPublicController::class, 'sukses'])->name('pendaftaran.sukses');

// Autentikasi & Google OAuth
Route::get('/login', fn () => redirect()->route('login.orang-tua'))->name('login');
Route::get('/login/admin', [AuthController::class, 'showAdminLogin'])->name('login.admin');
Route::get('/login/orang-tua', [AuthController::class, 'showParentLogin'])->name('login.orang-tua');
Route::post('/login', [AuthController::class, 'loginWithPassword'])->name('login.password');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'registerParent'])->name('register.store');

Route::get('/auth/google/redirect/{portal}', [AuthController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Verifikasi Akun Orang Tua
Route::middleware(['auth', 'role:orang_tua'])->group(function () {
    Route::get('/verifikasi-orang-tua', [AuthController::class, 'showVerificationForm'])->name('orang-tua.verifikasi');
    Route::post('/verifikasi-orang-tua', [AuthController::class, 'verifyParent'])->name('orang-tua.verifikasi.submit');
});

// Dashboard Admin (Akses Terproteksi)
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/pendaftaran', [PendaftaranController::class, 'index'])->name('pendaftaran.index');
    Route::get('/pendaftaran-export-excel', [PendaftaranController::class, 'exportExcel'])->name('pendaftaran.excel');
    Route::post('/pendaftaran', [PendaftaranController::class, 'store'])->name('pendaftaran.store');
    Route::get('/pendaftaran/{pendaftaran}', [PendaftaranController::class, 'show'])->name('pendaftaran.show');
    Route::get('/pendaftaran/{pendaftaran}/berkas/{jenis}', [PendaftaranController::class, 'downloadBerkas'])->name('pendaftaran.berkas');
    Route::get('/pendaftaran/{pendaftaran}/edit', [PendaftaranController::class, 'edit'])->name('pendaftaran.edit');
    Route::put('/pendaftaran/{pendaftaran}', [PendaftaranController::class, 'update'])->name('pendaftaran.update');
    Route::patch('/pendaftaran/{pendaftaran}/status', [PendaftaranController::class, 'updateStatus'])->name('pendaftaran.status');
    Route::post('/pendaftaran/{pendaftaran}/tautkan-orang-tua', [PendaftaranController::class, 'linkParent'])->name('pendaftaran.link-parent');
    Route::delete('/pendaftaran/{pendaftaran}', [PendaftaranController::class, 'destroy'])->name('pendaftaran.destroy');

    Route::get('/riwayat-status', [RiwayatStatusController::class, 'index'])->name('riwayat-status.index');

    Route::resource('kunjungan', KunjunganController::class)->except(['create', 'show', 'edit']);
    Route::resource('kelas', KelasController::class)->except(['create', 'show', 'edit']);
    Route::resource('guru-staff', GuruStaffController::class)->except(['create', 'show', 'edit']);
    Route::resource('pengguna', PenggunaController::class)->except(['create', 'show', 'edit']);
    Route::resource('jadwal', JadwalController::class)->except(['create', 'show', 'edit']);
    Route::resource('kegiatan', KegiatanController::class)->except(['create', 'show', 'edit']);
    Route::resource('galeri', GaleriController::class)->except(['create', 'show', 'edit']);
    Route::resource('program', ProgramController::class)->except(['create', 'show', 'edit']);
    Route::resource('fasilitas', FasilitasController::class)->except(['create', 'show', 'edit']);
    Route::resource('pengumuman', PengumumanController::class)->except(['create', 'show', 'edit']);

    Route::get('/profil-sekolah', [ProfilSekolahController::class, 'edit'])->name('profil-sekolah.edit');
    Route::put('/profil-sekolah', [ProfilSekolahController::class, 'update'])->name('profil-sekolah.update');

    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/export-pdf', [LaporanController::class, 'exportPdf'])->name('laporan.pdf');
    Route::get('/laporan/export-excel', [LaporanController::class, 'exportExcel'])->name('laporan.excel');

    Route::get('/pengaturan', [PengaturanController::class, 'index'])->name('pengaturan.index');
    Route::put('/pengaturan', [PengaturanController::class, 'updateProfile'])->name('pengaturan.update');
});

// Dashboard Orang Tua / Wali (Hanya Anak Diterima & Terverifikasi, Read-Only)
Route::prefix('orang-tua')->name('orang-tua.')->middleware(['auth', 'role:orang_tua', 'parent.verified'])->group(function () {
    Route::get('/dashboard', [PortalController::class, 'dashboard'])->name('dashboard');
    Route::get('/anak', [PortalController::class, 'anak'])->name('anak');
    Route::get('/anak/foto', [PortalController::class, 'fotoAnak'])->name('foto-anak');
    Route::get('/jadwal', [PortalController::class, 'jadwal'])->name('jadwal');
    Route::get('/kelas', [PortalController::class, 'kelas'])->name('kelas');
    Route::get('/kegiatan', [PortalController::class, 'kegiatan'])->name('kegiatan');
    Route::get('/pengumuman', [PortalController::class, 'pengumuman'])->name('pengumuman');
    Route::get('/profil-sekolah', [PortalController::class, 'profilSekolah'])->name('profil-sekolah');
});
