<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiwayatStatusPendaftaran extends Model
{
    protected $table = 'riwayat_status_pendaftaran';

    protected $primaryKey = 'id_riwayat';

    public const UPDATED_AT = null;

    protected $fillable = [
        'id_pendaftaran',
        'id_admin',
        'status_sebelumnya',
        'status_baru',
        'keterangan',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
        ];
    }

    public function pendaftaran(): BelongsTo
    {
        return $this->belongsTo(Pendaftaran::class, 'id_pendaftaran', 'id_pendaftaran');
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_admin', 'id_user');
    }
}
