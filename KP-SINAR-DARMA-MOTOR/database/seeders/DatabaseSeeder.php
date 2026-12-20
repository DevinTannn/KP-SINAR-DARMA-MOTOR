<?php

namespace Database\Seeders;

use App\Models\Pengguna;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Pengguna::updateOrCreate(
            ['id_pengguna' => 'USR01'],
            [
                'nama_lengkap' => 'Admin Gudang',
                'username'     => 'gudang',
                'password'     => 'password123',
                'role'         => 'Gudang',
                'is_active'    => true,
            ]
        );

        Pengguna::updateOrCreate(
            ['id_pengguna' => 'USR02'],
            [
                'nama_lengkap' => 'Hendra Wijaya',
                'username'     => 'pemilik',
                'password'     => 'password123',
                'role'         => 'Pemilik',
                'is_active'    => true,
            ]
        );
    }
}