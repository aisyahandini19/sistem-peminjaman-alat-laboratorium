<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Mengatur tipe data atribut pengguna.
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Relasi pengguna dengan transaksi peminjaman
     * yang ditangani sebagai petugas.
     */
    public function peminjaman(): HasMany
    {
        return $this->hasMany(
            Peminjaman::class,
            'petugas_id'
        );
    }

    /**
     * Relasi pengguna dengan transaksi pengembalian
     * yang ditangani sebagai petugas.
     */
    public function pengembalian(): HasMany
    {
        return $this->hasMany(
            Pengembalian::class,
            'petugas_id'
        );
    }
}
