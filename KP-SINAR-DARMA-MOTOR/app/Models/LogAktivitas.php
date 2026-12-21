<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class LogAktivitas extends Model
{
    protected $table = 'log_aktivitas';

    protected $primaryKey = 'id_log';

    public $timestamps = false;

    protected $fillable = [
        'id_pengguna',
        'aktivitas',
        'modul',
        'deskripsi',
        'data_lama',
        'data_baru',
        'created_at',
    ];

    protected $casts = [
        'data_lama' => 'array',
        'data_baru' => 'array',
        'created_at' => 'datetime',
    ];

    public static function catat(
        $aktivitas,
        $modul,
        $deskripsi,
        $dataLama = null,
        $dataBaru = null
    ) {
        $pengguna = Auth::user();

        return self::create([
            'id_pengguna' => $pengguna?->id_pengguna,
            'aktivitas' => $aktivitas,
            'modul' => $modul,
            'deskripsi' => $deskripsi,
            'data_lama' => $dataLama,
            'data_baru' => $dataBaru,
            'created_at' => now(),
        ]);
    }

    public function pengguna()
    {
        return $this->belongsTo(
            Pengguna::class,
            'id_pengguna',
            'id_pengguna'
        );
    }
}