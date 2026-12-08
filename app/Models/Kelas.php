<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kelas extends Model
{
    protected $table = 'kelas';

    protected $primaryKey = 'id_kelas';

    protected $fillable = [
        'nama_kelas',
        'kelompok',
        'kapasitas',
        'id_guru',
    ];

    public function guru(): BelongsTo
    {
        return $this->belongsTo(GuruStaff::class, 'id_guru', 'id_guru');
    }

    public function pendaftaran(): HasMany
    {
        return $this->hasMany(Pendaftaran::class, 'id_kelas', 'id_kelas');
    }

    public function jadwal(): HasMany
    {
        return $this->hasMany(Jadwal::class, 'id_kelas', 'id_kelas');
    }
}
