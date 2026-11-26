<?php

namespace App\Models;
use App\Models\RuangLaboratorium;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Alat extends Model
{
    protected $table = 'alat';

    protected $fillable = [
        'category_id',
        'kode_alat',
        'nama_alat',
        'deskripsi',
        'stok',
        'kondisi',
        'status',
        'foto',
    ];

    public function ruang()
    {
    return $this->belongsTo(
        \App\Models\RuangLaboratorium::class,
        'ruang_id'
    );
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function detailPeminjaman(): HasMany
    {
        return $this->hasMany(
            DetailPeminjaman::class,
            'alat_id'
        );
    }

    public function ruangLaboratorium(): BelongsTo
    {
    return $this->belongsTo(RuangLaboratorium::class, 'ruang_id');
    }
}
