<?php

namespace Database\Seeders;

use App\Models\BarangKeluar;
use App\Models\Pengguna;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BarangKeluarSeeder extends Seeder
{
    public function run(): void
    {
        $idPengguna = Pengguna::query()->value('id_pengguna');

        $transaksis = [
            [
                'id_barang_keluar' => 'BK0001',
                'tanggal'          => '2026-12-12',
                'keterangan'       => 'Penjualan harian bengkel & sparepart',
                'items'            => [
                    ['id_barang' => 'BR0001', 'jumlah' => 6],
                    ['id_barang' => 'BR0004', 'jumlah' => 10],
                ],
            ],
            [
                'id_barang_keluar' => 'BK0002',
                'tanggal'          => '2026-12-22',
                'keterangan'       => 'Pengeluaran servis rutin dan ganti oli',
                'items'            => [
                    ['id_barang' => 'BR0002', 'jumlah' => 4],
                    ['id_barang' => 'BR0003', 'jumlah' => 3],
                    ['id_barang' => 'BR0005', 'jumlah' => 5],
                ],
            ],
            [
                'id_barang_keluar' => 'BK0003',
                'tanggal'          => '2026-12-29',
                'keterangan'       => 'Penjualan akhir tahun (BR0007–BR0010 sengaja dikosongkan untuk uji deadstock)',
                'items'            => [
                    ['id_barang' => 'BR0006', 'jumlah' => 4],
                ],
            ],
        ];

        DB::transaction(function () use ($transaksis, $idPengguna) {
            foreach ($transaksis as $trx) {
                $header = BarangKeluar::updateOrCreate(
                    ['id_barang_keluar' => $trx['id_barang_keluar']],
                    [
                        'id_pengguna' => $idPengguna,
                        'tanggal'     => $trx['tanggal'],
                        'keterangan'  => $trx['keterangan'],
                    ]
                );

                $header->details()->delete();

                foreach ($trx['items'] as $item) {
                    $header->details()->create([
                        'id_barang' => $item['id_barang'],
                        'jumlah'    => $item['jumlah'],
                    ]);
                }
            }
        });
    }
}