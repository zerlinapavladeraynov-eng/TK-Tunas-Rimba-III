<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $table = 'users';

    protected $primaryKey = 'id_user';

    protected $fillable = [
        'nama',
        'email',
        'password',
        'no_whatsapp',
        'role',
        'status_akun',
        'google_id',
        'avatar',
        'email_verified_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin' && $this->status_akun === 'aktif';
    }

    public function isOrangTua(): bool
    {
        return $this->role === 'orang_tua';
    }

    public function pendaftaran(): HasMany
    {
        return $this->hasMany(Pendaftaran::class, 'id_user', 'id_user');
    }

    public function anakDiterima(): HasOne
    {
        return $this->hasOne(Pendaftaran::class, 'id_user', 'id_user')
            ->where('status_pendaftaran', 'Diterima');
    }

    public function pendaftaranDiproses(): HasMany
    {
        return $this->hasMany(Pendaftaran::class, 'id_admin', 'id_user');
    }

    public function riwayatStatus(): HasMany
    {
        return $this->hasMany(RiwayatStatusPendaftaran::class, 'id_admin', 'id_user');
    }

    public function kunjungan(): HasMany
    {
        return $this->hasMany(Kunjungan::class, 'id_admin', 'id_user');
    }

    public function hasVerifiedAcceptedChild(): bool
    {
        return $this->isOrangTua()
            && $this->status_akun === 'aktif'
            && $this->pendaftaran()->where('status_pendaftaran', 'Diterima')->exists();
    }
}
