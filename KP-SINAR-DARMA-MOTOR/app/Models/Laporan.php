<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Laporan extends Model
{
    protected $table = 'laporan';

    protected $primaryKey = 'id_laporan';

    protected $fillable = [
        'id_pengguna',
        'bulan',
        'tahun',
        'nama_laporan',
        'data_laporan',
        'status_verifikasi',
        'ditolak',
        'catatan_verifikasi',
        'diperiksa_oleh',
        'diperiksa_pada',
    ];

    protected $casts = [
        'bulan' => 'integer',
        'tahun' => 'integer',
        'data_laporan' => 'array',
        'status_verifikasi' => 'boolean',
        'ditolak' => 'boolean',
        'diperiksa_pada' => 'datetime',
    ];

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(
            Pengguna::class,
            'id_pengguna',
            'id_pengguna'
        );
    }

    public function pemeriksa(): BelongsTo
    {
        return $this->belongsTo(
            Pengguna::class,
            'diperiksa_oleh',
            'id_pengguna'
        );
    }
}