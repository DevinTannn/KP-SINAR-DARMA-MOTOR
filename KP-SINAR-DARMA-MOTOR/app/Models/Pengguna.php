<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Pengguna extends Authenticatable
{
    use Notifiable;

    protected $table = 'pengguna';

    protected $primaryKey = 'id_pengguna';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'id_pengguna',
        'username',
        'password',
        'nama_lengkap',
        'role',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Memeriksa role pengguna.
     */
    public function hasRole(string $role): bool
    {
        return $this->role === $role;
    }

    /**
     * Relasi transaksi barang masuk.
     */
    public function barangMasuks(): HasMany
    {
        return $this->hasMany(
            BarangMasuk::class,
            'id_pengguna',
            'id_pengguna'
        );
    }

    /**
     * Relasi transaksi barang keluar.
     */
    public function barangKeluars(): HasMany
    {
        return $this->hasMany(
            BarangKeluar::class,
            'id_pengguna',
            'id_pengguna'
        );
    }

    /**
     * Relasi log aktivitas pengguna.
     */
    public function logAktivitas(): HasMany
    {
        return $this->hasMany(
            LogAktivitas::class,
            'id_pengguna',
            'id_pengguna'
        );
    }
}