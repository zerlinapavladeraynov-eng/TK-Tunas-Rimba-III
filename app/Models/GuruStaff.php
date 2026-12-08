<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GuruStaff extends Model
{
    protected $table = 'guru_staff';

    protected $primaryKey = 'id_guru';

    protected $fillable = [
        'nama',
        'jabatan',
        'foto',
    ];

    public function kelas(): HasMany
    {
        return $this->hasMany(Kelas::class, 'id_guru', 'id_guru');
    }

    public function jadwal(): HasMany
    {
        return $this->hasMany(Jadwal::class, 'id_guru', 'id_guru');
    }
}
