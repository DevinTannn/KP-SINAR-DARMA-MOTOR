<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class PenggunaSeeder extends Seeder
{
    public function run(): void
    {
        // Akun Pemilik
        DB::table('pengguna')->updateOrInsert(
            [
                'id_pengguna' => 'PG0001',
            ],
            [
                'username' => 'pemilik',
                'password' => Hash::make('password123'),
                'nama_lengkap' => 'Pemilik',
                'role' => 'Pemilik',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );

        // Akun Gudang
        DB::table('pengguna')->updateOrInsert(
            [
                'id_pengguna' => 'PG0002',
            ],
            [
                'username' => 'gudang',
                'password' => Hash::make('password123'),
                'nama_lengkap' => 'Admin Gudang',
                'role' => 'Gudang',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        );
    }
}