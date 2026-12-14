<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Laporan — Sinar Darma Motor KM 5</title>
    <style>
        body { font-family: Arial, Helvetica, sans-serif; font-size: 12px; color: #111; margin: 24px; }
        .header { text-align: center; border-bottom: 2px solid #111; padding-bottom: 10px; margin-bottom: 18px; }
        .header h1 { margin: 0; font-size: 18px; }
        .header p { margin: 4px 0 0; font-size: 12px; color: #444; }
        h2 { font-size: 14px; margin: 18px 0 8px; border-bottom: 1px solid #ccc; padding-bottom: 4px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 14px; }
        th, td { border: 1px solid #999; padding: 6px 8px; text-align: left; }
        th { background: #f3f4f6; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .no-print { margin-bottom: 16px; }
        @media print { .no-print { display: none; } body { margin: 0; } }
    </style>
</head>
<body>
    <div class="no-print">
        <button onclick="window.print()">Cetak / Simpan PDF</button>
        <button onclick="window.close()">Tutup</button>
    </div>

    <div class="header">
        <h1>SINAR DARMA MOTOR KM 5</h1>
        <p>Laporan Pencatatan Barang Masuk &amp; Keluar — Periode {{ \Carbon\Carbon::parse($dari)->format('d/m/Y') }} s/d {{ \Carbon\Carbon::parse($sampai)->format('d/m/Y') }}</p>
    </div>

    @if (in_array($jenis, ['semua', 'masuk']))
        <h2>Riwayat Barang Masuk</h2>
        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Tanggal</th>
                    <th>Barang</th>
                    <th>Supplier</th>
                    <th class="text-right">Jumlah</th>
                    <th class="text-right">Harga Beli</th>
                    <th class="text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($riwayatMasuk as $item)
                    @php $total = $item->total_harga ?? ($item->jumlah * $item->harga_beli); @endphp
                    <tr>
                        <td>{{ $item->id_barang_masuk }}</td>
                        <td>{{ optional($item->tanggal)->format('d/m/Y') ?? $item->tanggal }}</td>
                        <td>{{ $item->barang->nama_barang ?? $item->id_barang }}</td>
                        <td>{{ $item->supplier->nama_supplier ?? $item->id_supplier }}</td>
                        <td class="text-right">{{ number_format($item->jumlah) }}</td>
                        <td class="text-right">Rp {{ number_format($item->harga_beli, 0, ',', '.') }}</td>
                        <td class="text-right">Rp {{ number_format($total, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center">Tidak ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    @endif

    @if (in_array($jenis, ['semua', 'keluar']))
        <h2>Riwayat Barang Keluar</h2>
        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Tanggal</th>
                    <th>Barang</th>
                    <th class="text-right">Jumlah</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($riwayatKeluar as $item)
                    <tr>
                        <td>{{ $item->id_barang_keluar }}</td>
                        <td>{{ optional($item->tanggal)->format('d/m/Y') ?? $item->tanggal }}</td>
                        <td>{{ $item->barang->nama_barang ?? $item->id_barang }}</td>
                        <td class="text-right">{{ number_format($item->jumlah) }}</td>
                        <td>{{ $item->keterangan ?? '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center">Tidak ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    @endif

    @if (in_array($jenis, ['semua', 'terlaris']))
        <h2>Barang Terlaris</h2>
        <table>
            <thead>
                <tr>
                    <th>Peringkat</th>
                    <th>Barang</th>
                    <th class="text-right">Total Keluar</th>
                    <th class="text-right">Jumlah Transaksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($barangTerlaris as $idx => $item)
                    <tr>
                        <td>{{ $idx + 1 }}</td>
                        <td>{{ $item->barang->nama_barang ?? $item->id_barang }}</td>
                        <td class="text-right">{{ number_format($item->total_keluar) }}</td>
                        <td class="text-right">{{ $item->jumlah_transaksi }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center">Tidak ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    @endif

    @if (in_array($jenis, ['semua', 'supplier']))
        <h2>Rekomendasi Supplier Termurah</h2>
        <table>
            <thead>
                <tr>
                    <th>Barang</th>
                    <th>Supplier Terbaik</th>
                    <th class="text-right">Harga Terendah</th>
                    <th class="text-right">Rata-rata Harga</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($rekomendasiSupplier as $rek)
                    <tr>
                        <td>{{ $rek->barang->nama_barang ?? $rek->id_barang }}</td>
                        <td>{{ $rek->supplier->nama_supplier ?? $rek->id_supplier }}</td>
                        <td class="text-right">Rp {{ number_format($rek->harga_terendah, 0, ',', '.') }}</td>
                        <td class="text-right">Rp {{ number_format($rek->rata_rata_harga, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center">Tidak ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    @endif

    @if (in_array($jenis, ['semua', 'stok']))
        <h2>Stok Akhir Barang</h2>
        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Barang</th>
                    <th>Merek</th>
                    <th>Kategori</th>
                    <th class="text-right">Stok Akhir</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($stokAkhir as $barang)
                    <tr>
                        <td>{{ $barang->id_barang }}</td>
                        <td>{{ $barang->nama_barang }}</td>
                        <td>{{ $barang->merek }}</td>
                        <td>{{ $barang->kategori }}</td>
                        <td class="text-right">{{ number_format($barang->stok) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center">Tidak ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    @endif
</body>
</html>