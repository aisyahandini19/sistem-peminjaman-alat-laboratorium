<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RuangLaboratorium extends Model
{
    protected $table = 'ruang_laboratorium';

    protected $fillable = [
        'kode_ruang',
        'nama_ruang',
        'kelas',
        'lokasi',
        'keterangan',
    ];

    public function alat(): HasMany
    {
        return $this->hasMany(Alat::class, 'ruang_id');
    }
}

