<?php

namespace Tests\Feature;

use App\Models\Pendaftaran;
use App\Models\RiwayatStatusPendaftaran;
use App\Models\User;
use App\Services\PendaftaranExcelService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Laravel\Socialite\Contracts\User as SocialiteUser;
use Laravel\Socialite\Facades\Socialite;
use Mockery;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Tests\TestCase;

class TunasRimbaSystemTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_all_public_pages_render_successfully(): void
    {
        $routes = [
            '/',
            '/profil-sekolah',
            '/program',
            '/kegiatan',
            '/galeri',
            '/pengumuman',
            '/fasilitas',
            '/jadwal',
            '/kontak',
            '/pendaftaran',
            '/register',
        ];

        foreach ($routes as $uri) {
            $response = $this->get($uri);
            $response->assertStatus(200);
        }
    }

    public function test_public_registration_stores_4_groups_attachments_and_syncs_excel_without_duplicates(): void
    {
        Storage::fake('local');

        $initialUsers = User::count();
        $tahunAjaran = date('Y') . '/' . (date('Y') + 1);

        $response = $this->post('/pendaftaran', [
            'nama_anak' => 'Zaki Pratama',
            'tempat_lahir' => 'Bogor',
            'tanggal_lahir' => '2021-04-10',
            'jenis_kelamin' => 'Laki-laki',
            'alamat' => 'Jl. Anggrek No. 7, Bogor',
            'jenjang' => 'Kelompok A (TK A)',
            'tahun_ajaran' => $tahunAjaran,
            'nama_orang_tua' => 'Hasan Pratama',
            'no_whatsapp' => '081211223344',
            'akta_kelahiran' => UploadedFile::fake()->create('akta.pdf', 300, 'application/pdf'),
            'kartu_keluarga' => UploadedFile::fake()->image('kk.png', 400, 300),
            'foto_anak' => UploadedFile::fake()->image('foto.jpg', 300, 400),
        ]);

        $response->assertRedirect('/pendaftaran/berhasil');
        $this->assertEquals($initialUsers, User::count());

        $pendaftaran = Pendaftaran::where('nama_anak', 'Zaki Pratama')->firstOrFail();
        $this->assertEquals('Menunggu', $pendaftaran->status_pendaftaran);
        $this->assertNull($pendaftaran->id_user);
        Storage::disk('local')->assertExists($pendaftaran->akta_kelahiran);
        Storage::disk('local')->assertExists($pendaftaran->kartu_keluarga);
        Storage::disk('local')->assertExists($pendaftaran->foto_anak);

        // Master Excel recap automatically synced on private local disk with exact 11 columns & no duplicate rows
        Storage::disk('local')->assertExists(PendaftaranExcelService::MASTER_RELATIVE_PATH);
        $spreadsheet = IOFactory::load(Storage::disk('local')->path(PendaftaranExcelService::MASTER_RELATIVE_PATH));
        $sheet = $spreadsheet->getActiveSheet();

        $this->assertEquals('Nomor Pendaftaran', $sheet->getCell('A1')->getValue());
        $this->assertEquals('Nama Anak', $sheet->getCell('B1')->getValue());
        $this->assertEquals('Tempat dan Tanggal Lahir', $sheet->getCell('C1')->getValue());
        $this->assertEquals('Jenis Kelamin', $sheet->getCell('D1')->getValue());
        $this->assertEquals('Alamat', $sheet->getCell('E1')->getValue());
        $this->assertEquals('Nama Orang Tua', $sheet->getCell('F1')->getValue());
        $this->assertEquals('Nomor WhatsApp', $sheet->getCell('G1')->getValue());
        $this->assertEquals('Jenjang', $sheet->getCell('H1')->getValue());
        $this->assertEquals('Tahun Ajaran', $sheet->getCell('I1')->getValue());
        $this->assertEquals('Status Pendaftaran', $sheet->getCell('J1')->getValue());
        $this->assertEquals('Tanggal Pendaftaran', $sheet->getCell('K1')->getValue());

        $this->assertEquals(Pendaftaran::count() + 1, $sheet->getHighestRow());

        // Reject invalid attachment file type
        $badResp = $this->post('/pendaftaran', [
            'nama_anak' => 'Invalid File',
            'tempat_lahir' => 'Bogor',
            'tanggal_lahir' => '2021-04-10',
            'jenis_kelamin' => 'Perempuan',
            'alamat' => 'Jl. Mawar',
            'jenjang' => 'Kelompok B (TK B)',
            'tahun_ajaran' => $tahunAjaran,
            'nama_orang_tua' => 'Wali',
            'no_whatsapp' => '081211223355',
            'akta_kelahiran' => UploadedFile::fake()->create('malware.exe', 100),
            'kartu_keluarga' => UploadedFile::fake()->image('kk.png'),
            'foto_anak' => UploadedFile::fake()->image('foto.jpg'),
        ]);
        $badResp->assertSessionHasErrors('akta_kelahiran');
    }

    public function test_public_contact_form_creates_kunjungan_request(): void
    {
        $response = $this->post('/kontak', [
            'nama_pengirim' => 'Ibu Sari',
            'kontak_pengirim' => '081299887766',
            'tanggal_kunjungan' => now()->addDays(2)->toDateString(),
            'jam_kunjungan' => '10:00',
            'pesan' => 'Ingin survei ruang kelas Kelompok A.',
        ]);

        $response->assertRedirect('/kontak');
        $this->assertDatabaseHas('kunjungan', [
            'status_kunjungan' => 'Menunggu',
        ]);
    }

    public function test_parent_and_guests_cannot_access_admin_excel_attachments_or_admin_routes(): void
    {
        $verifiedParent = User::where('email', 'orangtua@tktunasrimba.sch.id')->firstOrFail();
        $pendingParent = User::where('email', 'siti.ortu@tktunasrimba.sch.id')->firstOrFail();
        $pendaftaran = Pendaftaran::firstOrFail();

        $this->get('/admin/pendaftaran-export-excel')->assertRedirect('/login/admin');
        $this->get("/admin/pendaftaran/{$pendaftaran->id_pendaftaran}/berkas/akta")->assertRedirect('/login/admin');

        $this->actingAs($verifiedParent)->get('/admin/dashboard')->assertStatus(403);
        $this->actingAs($verifiedParent)->get('/admin/pendaftaran')->assertStatus(403);
        $this->actingAs($verifiedParent)->get('/admin/pendaftaran-export-excel')->assertStatus(403);
        $this->actingAs($verifiedParent)->get("/admin/pendaftaran/{$pendaftaran->id_pendaftaran}/berkas/akta")->assertStatus(403);

        $this->actingAs($pendingParent)->get('/orang-tua/dashboard')->assertRedirect('/verifikasi-orang-tua');
        $this->actingAs($pendingParent)->get('/orang-tua/jadwal')->assertRedirect('/verifikasi-orang-tua');
    }

    public function test_admin_accepts_shows_whatsapp_invitation_and_parent_verifies_securely(): void
    {
        $admin = User::where('email', 'admin@tktunasrimba.sch.id')->firstOrFail();
        $waitingPendaftaran = Pendaftaran::where('kode_pendaftaran', 'PPDB-2026-0003')->firstOrFail();
        $rejectedPendaftaran = Pendaftaran::where('kode_pendaftaran', 'PPDB-2026-0005')->firstOrFail();
        $pendingParent = User::where('email', 'siti.ortu@tktunasrimba.sch.id')->firstOrFail();

        // Attempting verification while still Menunggu must fail
        $this->actingAs($pendingParent)->post('/verifikasi-orang-tua', [
            'kode_pendaftaran' => $waitingPendaftaran->kode_pendaftaran,
            'kode_verifikasi' => 'ANYTHING',
            'no_whatsapp' => $waitingPendaftaran->no_whatsapp,
        ])->assertRedirect();

        $this->assertEquals('menunggu_verifikasi', $pendingParent->fresh()->status_akun);

        // Rejected registration shows no WhatsApp acceptance invitation and no verification code
        $this->actingAs($admin)->get("/admin/pendaftaran/{$rejectedPendaftaran->id_pendaftaran}")
            ->assertStatus(200)
            ->assertDontSee('Kirim WhatsApp');

        // Admin changes status to Diterima
        $this->actingAs($admin)->patch("/admin/pendaftaran/{$waitingPendaftaran->id_pendaftaran}/status", [
            'status_pendaftaran' => 'Diterima',
            'keterangan' => 'Diterima pada gelombang 1.',
        ])->assertRedirect();

        $waitingPendaftaran->refresh();
        $this->assertEquals('Diterima', $waitingPendaftaran->status_pendaftaran);
        $this->assertNotNull($waitingPendaftaran->kode_verifikasi);

        // Detail page displays WhatsApp invitation with child's name and wa.me link
        $this->actingAs($admin)->get("/admin/pendaftaran/{$waitingPendaftaran->id_pendaftaran}")
            ->assertStatus(200)
            ->assertSee('Kirim WhatsApp')
            ->assertSee('https://wa.me/6281277889900')
            ->assertSee($waitingPendaftaran->nama_anak);

        $this->assertTrue(
            RiwayatStatusPendaftaran::where('id_pendaftaran', $waitingPendaftaran->id_pendaftaran)
                ->where('status_sebelumnya', 'Menunggu')
                ->where('status_baru', 'Diterima')
                ->exists()
        );

        // Parent verifies with valid kode_pendaftaran + kode_verifikasi + no_whatsapp
        $this->actingAs($pendingParent)->post('/verifikasi-orang-tua', [
            'kode_pendaftaran' => $waitingPendaftaran->kode_pendaftaran,
            'kode_verifikasi' => $waitingPendaftaran->kode_verifikasi,
            'no_whatsapp' => $waitingPendaftaran->no_whatsapp,
        ])->assertRedirect('/orang-tua/dashboard');

        $pendingParent->refresh();
        $waitingPendaftaran->refresh();

        $this->assertEquals('aktif', $pendingParent->status_akun);
        $this->assertEquals($pendingParent->id_user, $waitingPendaftaran->id_user);
        $this->assertNull($waitingPendaftaran->kode_verifikasi);

        // Another parent cannot claim an already linked child
        $otherParent = User::factory()->create(['role' => 'orang_tua', 'status_akun' => 'menunggu_verifikasi']);
        $this->actingAs($otherParent)->post('/verifikasi-orang-tua', [
            'kode_pendaftaran' => $waitingPendaftaran->kode_pendaftaran,
            'kode_verifikasi' => 'FAKECODE',
            'no_whatsapp' => $waitingPendaftaran->no_whatsapp,
        ])->assertRedirect();

        $this->assertEquals($pendingParent->id_user, $waitingPendaftaran->fresh()->id_user);
    }

    public function test_verified_parent_can_view_all_parent_portal_pages_scoped_to_own_child(): void
    {
        $verifiedParent = User::where('email', 'orangtua@tktunasrimba.sch.id')->firstOrFail();

        $pages = [
            '/orang-tua/dashboard',
            '/orang-tua/anak',
            '/orang-tua/jadwal',
            '/orang-tua/kelas',
            '/orang-tua/kegiatan',
            '/orang-tua/pengumuman',
            '/orang-tua/profil-sekolah',
        ];

        foreach ($pages as $uri) {
            $this->actingAs($verifiedParent)->get($uri)->assertStatus(200);
        }

        $this->actingAs($verifiedParent)
            ->get('/orang-tua/anak')
            ->assertSee('Ananda Putri')
            ->assertDontSee('Nadia Azzahra');
    }

    public function test_admin_can_access_all_admin_pages_upload_gallery_and_export_filtered_reports(): void
    {
        Storage::fake('public');
        $admin = User::where('email', 'admin@tktunasrimba.sch.id')->firstOrFail();

        $adminPages = [
            '/admin/dashboard',
            '/admin/pendaftaran',
            '/admin/riwayat-status',
            '/admin/kunjungan',
            '/admin/kelas',
            '/admin/guru-staff',
            '/admin/pengguna',
            '/admin/jadwal',
            '/admin/kegiatan',
            '/admin/galeri',
            '/admin/program',
            '/admin/fasilitas',
            '/admin/pengumuman',
            '/admin/profil-sekolah',
            '/admin/laporan',
            '/admin/pengaturan',
        ];

        foreach ($adminPages as $uri) {
            $this->actingAs($admin)->get($uri)->assertStatus(200);
        }

        // Gallery upload
        $file = UploadedFile::fake()->image('kegiatan.jpg', 400, 300);
        $this->actingAs($admin)->post('/admin/galeri', [
            'judul' => 'Uji Upload Galeri',
            'foto' => $file,
        ])->assertRedirect('/admin/galeri');

        $this->assertDatabaseHas('galeri', ['judul' => 'Uji Upload Galeri']);

        // Filtered Excel export from Data Pendaftaran
        $pendaftaranExcel = $this->actingAs($admin)->get('/admin/pendaftaran-export-excel?jenjang=' . urlencode('Kelompok A (TK A)') . '&status=Diterima');
        $pendaftaranExcel->assertStatus(200);
        $this->assertStringContainsString(
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            (string) $pendaftaranExcel->headers->get('content-type')
        );

        // PDF & Excel exports from Laporan
        $pdfResp = $this->actingAs($admin)->get('/admin/laporan/export-pdf');
        $pdfResp->assertStatus(200);
        $this->assertStringContainsString('application/pdf', (string) $pdfResp->headers->get('content-type'));

        $excelResp = $this->actingAs($admin)->get('/admin/laporan/export-excel');
        $excelResp->assertStatus(200);
        $this->assertStringContainsString(
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            (string) $excelResp->headers->get('content-type')
        );
    }

    public function test_google_oauth_blocks_unauthorized_admin_and_creates_unverified_parent(): void
    {
        $mockSocialiteUser = Mockery::mock(SocialiteUser::class);
        $mockSocialiteUser->shouldReceive('getId')->andReturn('google-uid-12345');
        $mockSocialiteUser->shouldReceive('getEmail')->andReturn('calon.ortu@gmail.com');
        $mockSocialiteUser->shouldReceive('getName')->andReturn('Calon Orang Tua');
        $mockSocialiteUser->shouldReceive('getAvatar')->andReturn(null);

        $provider = Mockery::mock();
        $provider->shouldReceive('user')->andReturn($mockSocialiteUser);

        Socialite::shouldReceive('driver')->with('google')->andReturn($provider);

        $this->withSession(['google_auth_portal' => 'admin'])
            ->get('/auth/google/callback')
            ->assertRedirect('/login/admin')
            ->assertSessionHas('error');

        $this->assertGuest();

        $this->withSession(['google_auth_portal' => 'orang_tua'])
            ->get('/auth/google/callback')
            ->assertRedirect('/verifikasi-orang-tua');

        $this->assertDatabaseHas('users', [
            'email' => 'calon.ortu@gmail.com',
            'role' => 'orang_tua',
            'status_akun' => 'menunggu_verifikasi',
            'google_id' => 'google-uid-12345',
        ]);
    }
}
