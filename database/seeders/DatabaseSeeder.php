<?php

namespace Database\Seeders;

use App\Models\Fasilitas;
use App\Models\Galeri;
use App\Models\GuruStaff;
use App\Models\Jadwal;
use App\Models\Kegiatan;
use App\Models\Kelas;
use App\Models\Kunjungan;
use App\Models\Pendaftaran;
use App\Models\Pengumuman;
use App\Models\ProfilSekolah;
use App\Models\Program;
use App\Models\RiwayatStatusPendaftaran;
use App\Models\User;
use App\Services\PendaftaranExcelService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedSampleVisualAssets();

        $admin = User::updateOrCreate(
            ['email' => 'admin@tktunasrimba.sch.id'],
            [
                'nama' => 'Admin TK Tunas Rimba',
                'password' => Hash::make('Admin123!'),
                'no_whatsapp' => '081234567890',
                'role' => 'admin',
                'status_akun' => 'aktif',
                'email_verified_at' => now(),
            ]
        );

        $parentVerified = User::updateOrCreate(
            ['email' => 'orangtua@tktunasrimba.sch.id'],
            [
                'nama' => 'Budi Santoso',
                'password' => Hash::make('Ortu1234!'),
                'no_whatsapp' => '081298765432',
                'role' => 'orang_tua',
                'status_akun' => 'aktif',
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'siti.ortu@tktunasrimba.sch.id'],
            [
                'nama' => 'Siti Aminah',
                'password' => Hash::make('Ortu1234!'),
                'no_whatsapp' => '081355667788',
                'role' => 'orang_tua',
                'status_akun' => 'menunggu_verifikasi',
                'email_verified_at' => now(),
            ]
        );

        ProfilSekolah::updateOrCreate(
            ['id_profil' => 1],
            [
                'nama_sekolah' => 'TK Tunas Rimba III',
                'alamat' => 'Jl. Rimba 2 No.19, RT.04/RW.06, Tajur, Kec. Bogor Tim., Kota Bogor, Jawa Barat 16119',
                'visi_misi' => "Visi:\nMenjadi lembaga pendidikan anak usia dini yang unggul, berkarakter, ramah anak, dan menumbuhkan kesiapan belajar sepanjang hayat.\n\nMisi:\n1. Menyelenggarakan pembelajaran aktif, kreatif, dan menyenangkan sesuai tahap perkembangan anak.\n2. Menanamkan nilai moral, kemandirian, disiplin, serta kepedulian sosial sejak dini.\n3. Mengembangkan potensi kognitif, bahasa, motorik, dan seni anak melalui lingkungan belajar yang aman dan tertata.\n4. Membangun kemitraan komunikasi yang transparan dan harmonis antara sekolah dan orang tua.",
                'kontak' => "WhatsApp: 0858-1053-0705\nEmail: rimba3.tajur@gmail.com\nJam Operasional: Senin – Jumat, 08.00 – 14.00 WIB\nInstagram: @rimba3_tajur",
                'deskripsi' => 'TK Tunas Rimba III adalah satuan pendidikan anak usia dini yang berkomitmen menghadirkan layanan pendidikan formal yang terstruktur, aman, dan penuh kehangatan bagi anak usia 4 hingga 6 tahun.',
            ]
        );

        $guruData = [
            ['nama' => 'Ratna Sari, S.Pd.AUD', 'jabatan' => 'Kepala Sekolah', 'foto' => 'guru/guru-1.svg'],
            ['nama' => 'Dewi Lestari, S.Pd', 'jabatan' => 'Wali Kelas Kelompok A', 'foto' => 'guru/guru-2.svg'],
            ['nama' => 'Nanda Kartika, S.Pd', 'jabatan' => 'Wali Kelas Kelompok B', 'foto' => 'guru/guru-3.svg'],
            ['nama' => 'Hendra Wijaya, S.Or', 'jabatan' => 'Guru Pendidikan Jasmani & Seni', 'foto' => 'guru/guru-4.svg'],
        ];

        $guruModels = [];
        foreach ($guruData as $item) {
            $guruModels[] = GuruStaff::updateOrCreate(
                ['nama' => $item['nama']],
                $item
            );
        }

        $kelasA1 = Kelas::updateOrCreate(
            ['nama_kelas' => 'Kelompok A - Melati'],
            ['kelompok' => 'Kelompok A (Usia 4–5 Tahun)', 'kapasitas' => 20, 'id_guru' => $guruModels[1]->id_guru]
        );

        $kelasA2 = Kelas::updateOrCreate(
            ['nama_kelas' => 'Kelompok A - Anggrek'],
            ['kelompok' => 'Kelompok A (Usia 4–5 Tahun)', 'kapasitas' => 20, 'id_guru' => $guruModels[0]->id_guru]
        );

        $kelasB1 = Kelas::updateOrCreate(
            ['nama_kelas' => 'Kelompok B - Cendana'],
            ['kelompok' => 'Kelompok B (Usia 5–6 Tahun)', 'kapasitas' => 22, 'id_guru' => $guruModels[2]->id_guru]
        );

        $jadwalData = [
            ['nama_jadwal' => 'Bahasa Indonesia & Literasi Dini', 'hari' => 'Senin', 'jam_mulai' => '07:30:00', 'jam_selesai' => '09:00:00', 'id_kelas' => $kelasA1->id_kelas, 'id_guru' => $guruModels[1]->id_guru],
            ['nama_jadwal' => 'Seni & Kreativitas Anak', 'hari' => 'Senin', 'jam_mulai' => '09:30:00', 'jam_selesai' => '11:00:00', 'id_kelas' => $kelasA1->id_kelas, 'id_guru' => $guruModels[3]->id_guru],
            ['nama_jadwal' => 'Matematika Dasar & Logika', 'hari' => 'Selasa', 'jam_mulai' => '07:30:00', 'jam_selesai' => '09:00:00', 'id_kelas' => $kelasA1->id_kelas, 'id_guru' => $guruModels[1]->id_guru],
            ['nama_jadwal' => 'Pendidikan Karakter & Kemandirian', 'hari' => 'Rabu', 'jam_mulai' => '07:30:00', 'jam_selesai' => '09:00:00', 'id_kelas' => $kelasA1->id_kelas, 'id_guru' => $guruModels[1]->id_guru],
            ['nama_jadwal' => 'Bahasa Inggris Dasar', 'hari' => 'Kamis', 'jam_mulai' => '07:30:00', 'jam_selesai' => '09:00:00', 'id_kelas' => $kelasB1->id_kelas, 'id_guru' => $guruModels[2]->id_guru],
            ['nama_jadwal' => 'Senam & Motorik Kasar', 'hari' => 'Jumat', 'jam_mulai' => '07:30:00', 'jam_selesai' => '09:00:00', 'id_kelas' => $kelasA1->id_kelas, 'id_guru' => $guruModels[3]->id_guru],
            ['nama_jadwal' => 'Persiapan Membaca & Menulis', 'hari' => 'Selasa', 'jam_mulai' => '07:30:00', 'jam_selesai' => '09:00:00', 'id_kelas' => $kelasB1->id_kelas, 'id_guru' => $guruModels[2]->id_guru],
            ['nama_jadwal' => 'Eksplorasi Sains Sederhana', 'hari' => 'Rabu', 'jam_mulai' => '09:30:00', 'jam_selesai' => '11:00:00', 'id_kelas' => $kelasA2->id_kelas, 'id_guru' => $guruModels[0]->id_guru],
        ];

        foreach ($jadwalData as $item) {
            Jadwal::firstOrCreate(
                [
                    'nama_jadwal' => $item['nama_jadwal'],
                    'hari' => $item['hari'],
                    'id_kelas' => $item['id_kelas'],
                ],
                $item
            );
        }

        $programs = [
            [
                'nama_program' => 'Literasi & Numerasi Awal',
                'deskripsi' => 'Pembelajaran pengenalan huruf, kosakata, berhitung konsep dasar, dan komunikasi dua arah yang terstruktur sesuai usia anak.',
                'foto' => 'program/program-1.svg',
            ],
            [
                'nama_program' => 'Pengembangan Karakter & Kemandirian',
                'deskripsi' => 'Pembiasaan sikap santun, tanggung jawab, antre, merapikan perlengkapan pribadi, serta kerja sama dalam kelompok.',
                'foto' => 'program/program-2.svg',
            ],
            [
                'nama_program' => 'Seni, Musik & Kreativitas',
                'deskripsi' => 'Stimulasi imajinasi dan koordinasi motorik halus melalui menggambar, kerajinan kertas, bernyanyi, dan pertunjukan sederhana.',
                'foto' => 'program/program-3.svg',
            ],
            [
                'nama_program' => 'Motorik & Kebugaran Jasmani',
                'deskripsi' => 'Aktivitas senam pagi, permainan keseimbangan, dan olahraga terarah untuk mendukung pertumbuhan fisik yang sehat.',
                'foto' => 'program/program-4.svg',
            ],
        ];

        foreach ($programs as $item) {
            Program::updateOrCreate(
                ['nama_program' => $item['nama_program']],
                array_merge($item, ['id_user' => $admin->id_user])
            );
        }

        $kegiatanList = [
            [
                'judul' => 'Field Trip Museum Pendidikan Anak',
                'tanggal' => now()->addDays(10)->toDateString(),
                'deskripsi' => 'Kunjungan edukatif untuk memperkenalkan sejarah, profesi, dan alat peraga sains interaktif kepada siswa Kelompok A dan B.',
            ],
            [
                'judul' => 'Pekan Kreativitas & Pameran Karya Siswa',
                'tanggal' => now()->addDays(18)->toDateString(),
                'deskripsi' => 'Pameran hasil karya lukis, kolase, dan proyek kelas yang dapat disaksikan langsung oleh orang tua/wali siswa.',
            ],
            [
                'judul' => 'Pemeriksaan Kesehatan & Gigi Berkala',
                'tanggal' => now()->subDays(5)->toDateString(),
                'deskripsi' => 'Kegiatan pemeriksaan tumbuh kembang serta edukasi cara menyikat gigi yang benar bekerja sama dengan tenaga kesehatan.',
            ],
            [
                'judul' => 'Pertemuan Awal Orang Tua & Wali Murid',
                'tanggal' => now()->subDays(14)->toDateString(),
                'deskripsi' => 'Sosialisasi kalender akademik semester berjalan, tata tertib sekolah, serta pengenalan wali kelas.',
            ],
        ];

        $kegiatanModels = [];
        foreach ($kegiatanList as $item) {
            $kegiatanModels[] = Kegiatan::updateOrCreate(
                ['judul' => $item['judul']],
                array_merge($item, ['id_user' => $admin->id_user])
            );
        }

        $galeriData = [
            ['judul' => 'Kegiatan Belajar Kelompok di Kelas', 'foto' => 'galeri/galeri-1.svg', 'id_kegiatan' => $kegiatanModels[1]->id_kegiatan],
            ['judul' => 'Praktik Seni Menggambar & Mewarnai', 'foto' => 'galeri/galeri-2.svg', 'id_kegiatan' => $kegiatanModels[1]->id_kegiatan],
            ['judul' => 'Senam Pagi Bersama di Halaman Sekolah', 'foto' => 'galeri/galeri-3.svg', 'id_kegiatan' => $kegiatanModels[2]->id_kegiatan],
            ['judul' => 'Kunjungan Edukasi Museum Anak', 'foto' => 'galeri/galeri-4.svg', 'id_kegiatan' => $kegiatanModels[0]->id_kegiatan],
            ['judul' => 'Membaca Buku di Pojok Literasi', 'foto' => 'galeri/galeri-5.svg', 'id_kegiatan' => $kegiatanModels[3]->id_kegiatan],
            ['judul' => 'Permainan Konstruksi Balok Edukatif', 'foto' => 'galeri/galeri-6.svg', 'id_kegiatan' => $kegiatanModels[1]->id_kegiatan],
        ];

        foreach ($galeriData as $item) {
            Galeri::updateOrCreate(
                ['judul' => $item['judul']],
                array_merge($item, ['id_user' => $admin->id_user])
            );
        }

        $fasilitasData = [
            ['nama_fasilitas' => 'Ruang Kelas Ber-AC & Pencahayaan Optimal', 'foto' => 'fasilitas/fasilitas-1.svg'],
            ['nama_fasilitas' => 'Perpustakaan Mini & Pojok Baca Anak', 'foto' => 'fasilitas/fasilitas-2.svg'],
            ['nama_fasilitas' => 'Area Bermain Terbuka Aman & Terawasi', 'foto' => 'fasilitas/fasilitas-3.svg'],
            ['nama_fasilitas' => 'Ruang UKS & Pemeriksaan Kesehatan', 'foto' => 'fasilitas/fasilitas-4.svg'],
        ];

        foreach ($fasilitasData as $item) {
            Fasilitas::updateOrCreate(
                ['nama_fasilitas' => $item['nama_fasilitas']],
                array_merge($item, ['id_user' => $admin->id_user])
            );
        }

        $pengumumanData = [
            [
                'judul' => 'Pembukaan Pendaftaran Peserta Didik Baru Gelombang 1',
                'isi' => 'Pendaftaran peserta didik baru Tahun Ajaran 2026/2027 untuk Kelompok A dan Kelompok B telah resmi dibuka secara daring melalui halaman Pendaftaran TK Tunas Rimba.',
                'tanggal_publish' => now()->subDays(2)->toDateString(),
            ],
            [
                'judul' => 'Jadwal Kegiatan Outbound & Kunjungan Edukasi',
                'isi' => 'Diinformasikan kepada seluruh orang tua/wali bahwa kegiatan kunjungan edukasi akan dilaksanakan pada pertengahan bulan ini. Informasi perlengkapan telah dibagikan pada jadwal kelas.',
                'tanggal_publish' => now()->subDays(5)->toDateString(),
            ],
            [
                'judul' => 'Libur Nasional & Penyesuaian Jam Belajar',
                'isi' => 'Kegiatan belajar mengajar diliburkan pada tanggal merah nasional dan kembali aktif seperti biasa pada hari berikutnya pukul 07.30 WIB.',
                'tanggal_publish' => now()->subDays(9)->toDateString(),
            ],
        ];

        foreach ($pengumumanData as $item) {
            Pengumuman::updateOrCreate(
                ['judul' => $item['judul']],
                array_merge($item, ['id_user' => $admin->id_user])
            );
        }

        $pendaftaranSamples = [
            [
                'kode_pendaftaran' => 'PPDB-2026-0001',
                'id_user' => $parentVerified->id_user,
                'id_kelas' => $kelasA1->id_kelas,
                'jenjang' => 'Kelompok A (TK A)',
                'tahun_ajaran' => '2026/2027',
                'nama_anak' => 'Ananda Putri',
                'tempat_lahir' => 'Bogor',
                'tanggal_lahir' => '2021-05-14',
                'jenis_kelamin' => 'Perempuan',
                'nama_orang_tua' => 'Budi Santoso',
                'no_whatsapp' => '081298765432',
                'alamat' => 'Jl. Cempaka No. 12, Sukamaju, Bogor',
                'status_pendaftaran' => 'Diterima',
                'catatan_admin' => 'Berkas lengkap dan memenuhi kriteria usia Kelompok A.',
                'id_admin' => $admin->id_user,
                'kode_verifikasi' => null,
                'kode_verifikasi_expired_at' => null,
            ],
            [
                'kode_pendaftaran' => 'PPDB-2026-0002',
                'id_user' => null,
                'id_kelas' => $kelasB1->id_kelas,
                'jenjang' => 'Kelompok B (TK B)',
                'tahun_ajaran' => '2026/2027',
                'nama_anak' => 'Raka Pratama',
                'tempat_lahir' => 'Depok',
                'tanggal_lahir' => '2020-08-21',
                'jenis_kelamin' => 'Laki-laki',
                'nama_orang_tua' => 'Siti Aminah',
                'no_whatsapp' => '081355667788',
                'alamat' => 'Perumahan Griya Asri Blok B4, Bogor',
                'status_pendaftaran' => 'Diterima',
                'catatan_admin' => 'Diterima di Kelompok B - Cendana. Silakan verifikasi akun orang tua.',
                'id_admin' => $admin->id_user,
                'kode_verifikasi' => 'VERIF2026',
                'kode_verifikasi_expired_at' => now()->addMonths(3),
            ],
            [
                'kode_pendaftaran' => 'PPDB-2026-0003',
                'id_user' => null,
                'id_kelas' => $kelasA1->id_kelas,
                'jenjang' => 'Kelompok A (TK A)',
                'tahun_ajaran' => '2026/2027',
                'nama_anak' => 'Nadia Azzahra',
                'tempat_lahir' => 'Bogor',
                'tanggal_lahir' => '2021-11-03',
                'jenis_kelamin' => 'Perempuan',
                'nama_orang_tua' => 'Rahmawati',
                'no_whatsapp' => '081277889900',
                'alamat' => 'Jl. Kenanga No. 5, Bogor',
                'status_pendaftaran' => 'Menunggu',
                'catatan_admin' => null,
                'id_admin' => null,
                'kode_verifikasi' => null,
                'kode_verifikasi_expired_at' => null,
            ],
            [
                'kode_pendaftaran' => 'PPDB-2026-0004',
                'id_user' => null,
                'id_kelas' => $kelasA2->id_kelas,
                'jenjang' => 'Kelompok A (TK A)',
                'tahun_ajaran' => '2026/2027',
                'nama_anak' => 'Daffa Ramadhan',
                'tempat_lahir' => 'Jakarta',
                'tanggal_lahir' => '2021-03-19',
                'jenis_kelamin' => 'Laki-laki',
                'nama_orang_tua' => 'Andi Wijaya',
                'no_whatsapp' => '085611223344',
                'alamat' => 'Jl. Melati Raya No. 8, Bogor',
                'status_pendaftaran' => 'Menunggu',
                'catatan_admin' => null,
                'id_admin' => null,
                'kode_verifikasi' => null,
                'kode_verifikasi_expired_at' => null,
            ],
            [
                'kode_pendaftaran' => 'PPDB-2026-0005',
                'id_user' => null,
                'id_kelas' => $kelasB1->id_kelas,
                'jenjang' => 'Kelompok B (TK B)',
                'tahun_ajaran' => '2026/2027',
                'nama_anak' => 'Cahaya Dewi',
                'tempat_lahir' => 'Bogor',
                'tanggal_lahir' => '2023-02-10',
                'jenis_kelamin' => 'Perempuan',
                'nama_orang_tua' => 'Agus Setiawan',
                'no_whatsapp' => '081944556677',
                'alamat' => 'Jl. Flamboyan No. 22, Bogor',
                'status_pendaftaran' => 'Ditolak',
                'catatan_admin' => 'Usia calon peserta didik belum memenuhi syarat minimal Kelompok B.',
                'id_admin' => $admin->id_user,
                'kode_verifikasi' => null,
                'kode_verifikasi_expired_at' => null,
            ],
        ];

        $pendaftaranModels = [];
        foreach ($pendaftaranSamples as $item) {
            $pendaftaranModels[] = Pendaftaran::updateOrCreate(
                ['kode_pendaftaran' => $item['kode_pendaftaran']],
                $item
            );
        }

        if (RiwayatStatusPendaftaran::count() === 0) {
            RiwayatStatusPendaftaran::create([
                'id_pendaftaran' => $pendaftaranModels[0]->id_pendaftaran,
                'id_admin' => $admin->id_user,
                'status_sebelumnya' => 'Menunggu',
                'status_baru' => 'Diterima',
                'keterangan' => 'Verifikasi dokumen dan usia terpenuhi untuk Kelompok A - Melati.',
                'created_at' => now()->subDays(4),
            ]);
            RiwayatStatusPendaftaran::create([
                'id_pendaftaran' => $pendaftaranModels[1]->id_pendaftaran,
                'id_admin' => $admin->id_user,
                'status_sebelumnya' => 'Menunggu',
                'status_baru' => 'Diterima',
                'keterangan' => 'Diterima di Kelompok B - Cendana. Kode verifikasi diterbitkan.',
                'created_at' => now()->subDays(2),
            ]);
            RiwayatStatusPendaftaran::create([
                'id_pendaftaran' => $pendaftaranModels[4]->id_pendaftaran,
                'id_admin' => $admin->id_user,
                'status_sebelumnya' => 'Menunggu',
                'status_baru' => 'Ditolak',
                'keterangan' => 'Usia belum memenuhi syarat minimal Kelompok B.',
                'created_at' => now()->subDays(1),
            ]);
        }

        if (Kunjungan::count() === 0) {
            Kunjungan::create([
                'id_pendaftaran' => $pendaftaranModels[2]->id_pendaftaran,
                'id_admin' => $admin->id_user,
                'tanggal_kunjungan' => now()->addDays(1)->toDateString(),
                'jam_kunjungan' => '09:00:00',
                'status_kunjungan' => 'Dijadwalkan',
                'catatan' => 'Observasi ruang kelas dan konsultasi jadwal bersama orang tua Nadia.',
            ]);
            Kunjungan::create([
                'id_pendaftaran' => $pendaftaranModels[3]->id_pendaftaran,
                'id_admin' => $admin->id_user,
                'tanggal_kunjungan' => now()->toDateString(),
                'jam_kunjungan' => '10:30:00',
                'status_kunjungan' => 'Selesai',
                'catatan' => 'Kunjungan pengenalan lingkungan sekolah telah selesai dilaksanakan.',
            ]);
        }

        app(PendaftaranExcelService::class)->syncMasterRecapFile();
    }

    private function seedSampleVisualAssets(): void
    {
        $assets = [
            'guru/guru-1.svg' => ['RS', 'Kepala Sekolah', '#355C36', '#E8EFDF'],
            'guru/guru-2.svg' => ['DL', 'Wali Kelas A', '#607D46', '#E8EFDF'],
            'guru/guru-3.svg' => ['NK', 'Wali Kelas B', '#355C36', '#F8F5EC'],
            'guru/guru-4.svg' => ['HW', 'Pend. Jasmani', '#F39A45', '#F8F5EC'],
            'program/program-1.svg' => ['LITERASI', 'Literasi & Numerasi', '#355C36', '#E8EFDF'],
            'program/program-2.svg' => ['KARAKTER', 'Karakter & Mandiri', '#607D46', '#F8F5EC'],
            'program/program-3.svg' => ['SENI', 'Seni & Kreativitas', '#F39A45', '#F8F5EC'],
            'program/program-4.svg' => ['JASMANI', 'Motorik & Kebugaran', '#355C36', '#F8F5EC'],
            'galeri/galeri-1.svg' => ['KELAS', 'Kegiatan Belajar Kelompok', '#355C36', '#E8EFDF'],
            'galeri/galeri-2.svg' => ['SENI', 'Menggambar & Mewarnai', '#F39A45', '#F8F5EC'],
            'galeri/galeri-3.svg' => ['SENAM', 'Senam Pagi Bersama', '#607D46', '#E8EFDF'],
            'galeri/galeri-4.svg' => ['EDUKASI', 'Kunjungan Museum Anak', '#355C36', '#F8F5EC'],
            'galeri/galeri-5.svg' => ['PUSTAKA', 'Pojok Literasi Anak', '#607D46', '#F8F5EC'],
            'galeri/galeri-6.svg' => ['PROYEK', 'Konstruksi Balok Edukatif', '#F39A45', '#E8EFDF'],
            'fasilitas/fasilitas-1.svg' => ['RUANG KELAS', 'Kelas Nyaman & Bersih', '#355C36', '#E8EFDF'],
            'fasilitas/fasilitas-2.svg' => ['PERPUSTAKAAN', 'Pojok Baca Anak', '#607D46', '#F8F5EC'],
            'fasilitas/fasilitas-3.svg' => ['PLAYGROUND', 'Area Bermain Aman', '#F39A45', '#F8F5EC'],
            'fasilitas/fasilitas-4.svg' => ['UKS', 'Unit Kesehatan Sekolah', '#355C36', '#F8F5EC'],
        ];

        foreach ($assets as $path => [$badge, $title, $accent, $bg]) {
            if (!Storage::disk('public')->exists($path)) {
                $svg = $this->buildCleanCardSvg($badge, $title, $accent, $bg);
                Storage::disk('public')->put($path, $svg);
            }
        }
    }

    private function buildCleanCardSvg(string $badge, string $title, string $accent, string $bg): string
    {
        $badgeEsc = htmlspecialchars($badge, ENT_XML1);
        $titleEsc = htmlspecialchars($title, ENT_XML1);

        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="800" height="520" viewBox="0 0 800 520">
  <rect width="800" height="520" fill="{$bg}"/>
  <rect x="36" y="36" width="728" height="448" rx="18" fill="#FFFFFF" stroke="#DCE3D4" stroke-width="2"/>
  <rect x="72" y="76" width="160" height="36" rx="8" fill="{$accent}"/>
  <text x="152" y="100" font-family="Poppins, Arial, sans-serif" font-size="15" font-weight="600" fill="#FFFFFF" text-anchor="middle">{$badgeEsc}</text>
  <rect x="72" y="144" width="656" height="210" rx="12" fill="{$bg}" stroke="#E2E6DC" stroke-width="1.5"/>
  <rect x="112" y="182" width="180" height="134" rx="10" fill="#FFFFFF" stroke="{$accent}" stroke-width="2"/>
  <rect x="136" y="210" width="132" height="18" rx="4" fill="{$accent}" opacity="0.85"/>
  <rect x="136" y="242" width="96" height="12" rx="4" fill="#607D46" opacity="0.45"/>
  <rect x="136" y="266" width="114" height="12" rx="4" fill="#607D46" opacity="0.3"/>
  <rect x="322" y="182" width="366" height="60" rx="10" fill="#FFFFFF" stroke="#E2E6DC" stroke-width="1.5"/>
  <rect x="344" y="203" width="220" height="16" rx="4" fill="#355C36" opacity="0.75"/>
  <rect x="322" y="256" width="174" height="60" rx="10" fill="#FFFFFF" stroke="#E2E6DC" stroke-width="1.5"/>
  <rect x="514" y="256" width="174" height="60" rx="10" fill="{$accent}" opacity="0.16"/>
  <text x="72" y="405" font-family="Poppins, Arial, sans-serif" font-size="26" font-weight="600" fill="#355C36">{$titleEsc}</text>
  <text x="72" y="438" font-family="Inter, Arial, sans-serif" font-size="16" fill="#555555">TK Tunas Rimba • Dokumentasi Resmi Sekolah</text>
</svg>
SVG;
    }
}
