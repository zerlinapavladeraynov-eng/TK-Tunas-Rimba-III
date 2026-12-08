<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pendaftaran extends Model
{
    protected $table = 'pendaftaran';

    protected $primaryKey = 'id_pendaftaran';

    protected $fillable = [
        'kode_pendaftaran',
        'id_user',
        'id_kelas',
        'jenjang',
        'tahun_ajaran',
        'nama_anak',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'nama_orang_tua',
        'no_whatsapp',
        'alamat',
        'akta_kelahiran',
        'kartu_keluarga',
        'foto_anak',
        'status_pendaftaran',
        'catatan_admin',
        'id_admin',
        'kode_verifikasi',
        'kode_verifikasi_expired_at',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_lahir' => 'date',
            'kode_verifikasi_expired_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_admin', 'id_user');
    }

    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class, 'id_kelas', 'id_kelas');
    }

    public function riwayatStatus(): HasMany
    {
        return $this->hasMany(RiwayatStatusPendaftaran::class, 'id_pendaftaran', 'id_pendaftaran')
            ->latest('created_at');
    }

    public function kunjungan(): HasMany
    {
        return $this->hasMany(Kunjungan::class, 'id_pendaftaran', 'id_pendaftaran');
    }

    public static function normalizeWhatsapp(string $number): string
    {
        $digits = preg_replace('/\D+/', '', $number) ?? '';
        if (str_starts_with($digits, '62')) {
            return '0' . substr($digits, 2);
        }

        return $digits;
    }

    public function whatsappInternational(): string
    {
        $digits = preg_replace('/\D+/', '', $this->no_whatsapp) ?? '';
        if (str_starts_with($digits, '0')) {
            return '62' . substr($digits, 1);
        }

        return str_starts_with($digits, '62') ? $digits : '62' . $digits;
    }

    public function defaultAcceptedWhatsappMessage(): string
    {
        return "Assalamu'alaikum Bapak/Ibu {$this->nama_orang_tua},\n\n"
            . "Kami dari TK Tunas Rimba menginformasikan bahwa pendaftaran ananda *{$this->nama_anak}* "
            . "(No. Pendaftaran: {$this->kode_pendaftaran}) telah berstatus *DITERIMA* pada {$this->jenjang} Tahun Ajaran {$this->tahun_ajaran}.\n\n"
            . "Dimohon kesediaan Bapak/Ibu untuk menghubungi atau mengunjungi sekolah TK Tunas Rimba pada jam operasional guna proses administrasi lanjutan serta aktivasi akun portal orang tua.\n\n"
            . "Terima kasih.";
    }
}
