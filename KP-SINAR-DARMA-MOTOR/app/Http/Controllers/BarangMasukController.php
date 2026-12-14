<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\BarangMasuk;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BarangMasukController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $tanggal = $request->input('tanggal');

        $query = BarangMasuk::with(['barang', 'supplier', 'pengguna']);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('id_barang_masuk', 'like', "%{$search}%")
                  ->orWhere('id_barang', 'like', "%{$search}%")
                  ->orWhere('id_supplier', 'like', "%{$search}%")
                  ->orWhereHas('barang', function ($b) use ($search) {
                      $b->where('nama_barang', 'like', "%{$search}%")
                        ->orWhere('merek', 'like', "%{$search}%")
                        ->orWhere('kategori', 'like', "%{$search}%");
                  })
                  ->orWhereHas('supplier', function ($s) use ($search) {
                      $s->where('nama_supplier', 'like', "%{$search}%");
                  });
            });
        }

        if ($tanggal) {
            $query->whereDate('tanggal', $tanggal);
        }

        $barangMasuks = $query->orderBy('tanggal', 'desc')
            ->orderBy('id_barang_masuk', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('barang_masuk.index', compact('barangMasuks'));
    }

    public function create()
    {
        $last = BarangMasuk::orderBy('id_barang_masuk', 'desc')->first();
        $num = $last ? ((int) substr($last->id_barang_masuk, 2)) + 1 : 1;
        $nextId = 'BM' . str_pad($num, 3, '0', STR_PAD_LEFT);

        $barangs = Barang::orderBy('nama_barang')->get();
        $suppliers = Supplier::orderBy('nama_supplier')->get();

        return view('barang_masuk.create', compact('nextId', 'barangs', 'suppliers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_barang_masuk' => ['nullable', 'string', 'max:5', 'unique:barang_masuk,id_barang_masuk'],
            'id_barang'       => ['required', 'string', 'exists:barang,id_barang'],
            'id_supplier'     => ['required', 'string', 'exists:supplier,id_supplier'],
            'jumlah'          => ['required', 'integer', 'min:1'],
            'tanggal'         => ['required', 'date'],
            'harga_satuan'    => ['required', 'numeric', 'min:0'],
        ], [
            'id_barang_masuk.max'    => 'Kode transaksi maksimal 5 karakter.',
            'id_barang_masuk.unique' => 'Kode transaksi barang masuk sudah digunakan.',
            'id_barang.required'     => 'Barang wajib dipilih.',
            'id_barang.exists'       => 'Barang tidak ditemukan.',
            'id_supplier.required'   => 'Supplier wajib dipilih.',
            'id_supplier.exists'     => 'Supplier tidak ditemukan.',
            'jumlah.required'        => 'Jumlah masuk wajib diisi.',
            'jumlah.min'             => 'Jumlah masuk minimal 1.',
            'tanggal.required'       => 'Tanggal transaksi wajib diisi.',
            'tanggal.date'           => 'Format tanggal transaksi tidak valid.',
            'harga_satuan.required'  => 'Harga satuan wajib diisi.',
            'harga_satuan.min'       => 'Harga satuan tidak boleh kurang dari 0.',
        ]);

        DB::transaction(function () use ($validated) {
            $barang = Barang::where('id_barang', $validated['id_barang'])
                ->lockForUpdate()
                ->firstOrFail();

            $idTransaksi = !empty($validated['id_barang_masuk'])
                ? strtoupper($validated['id_barang_masuk'])
                : null;

            if (!$idTransaksi) {
                $last = BarangMasuk::orderBy('id_barang_masuk', 'desc')
                    ->lockForUpdate()
                    ->first();
                $num = $last ? ((int) substr($last->id_barang_masuk, 2)) + 1 : 1;
                $idTransaksi = 'BM' . str_pad($num, 3, '0', STR_PAD_LEFT);
            }

            BarangMasuk::create([
                'id_barang_masuk' => $idTransaksi,
                'id_barang'       => $barang->id_barang,
                'id_supplier'     => $validated['id_supplier'],
                'id_pengguna'     => Auth::id(),
                'jumlah'          => $validated['jumlah'],
                'tanggal'         => $validated['tanggal'],
                'harga_satuan'    => $validated['harga_satuan'],
            ]);

            $barang->increment('stok', $validated['jumlah']);
        });

        return redirect()->route('barang-masuk.index')
            ->with('success', 'Transaksi barang masuk berhasil dicatat dan stok bertambah.');
    }

    public function show(string $id)
    {
        $barangMasuk = BarangMasuk::with(['barang', 'supplier', 'pengguna'])->findOrFail($id);

        return view('barang_masuk.show', compact('barangMasuk'));
    }

    public function edit(string $id)
    {
        $barangMasuk = BarangMasuk::with(['barang', 'supplier'])->findOrFail($id);
        $barangs = Barang::orderBy('nama_barang')->get();
        $suppliers = Supplier::orderBy('nama_supplier')->get();

        return view('barang_masuk.edit', compact('barangMasuk', 'barangs', 'suppliers'));
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'id_barang'    => ['required', 'string', 'exists:barang,id_barang'],
            'id_supplier'  => ['required', 'string', 'exists:supplier,id_supplier'],
            'jumlah'       => ['required', 'integer', 'min:1'],
            'tanggal'      => ['required', 'date'],
            'harga_satuan' => ['required', 'numeric', 'min:0'],
        ], [
            'id_barang.required'   => 'Barang wajib dipilih.',
            'id_barang.exists'     => 'Barang tidak ditemukan.',
            'id_supplier.required' => 'Supplier wajib dipilih.',
            'id_supplier.exists'   => 'Supplier tidak ditemukan.',
            'jumlah.required'      => 'Jumlah masuk wajib diisi.',
            'jumlah.min'           => 'Jumlah masuk minimal 1.',
            'tanggal.required'     => 'Tanggal transaksi wajib diisi.',
            'tanggal.date'         => 'Format tanggal transaksi tidak valid.',
            'harga_satuan.required'=> 'Harga satuan wajib diisi.',
            'harga_satuan.min'     => 'Harga satuan tidak boleh kurang dari 0.',
        ]);

        try {
            DB::transaction(function () use ($validated, $id) {
                $transaksi = BarangMasuk::where('id_barang_masuk', $id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $barangLama = Barang::where('id_barang', $transaksi->id_barang)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($barangLama->stok < $transaksi->jumlah) {
                    throw new \RuntimeException(
                        "Stok {$barangLama->nama_barang} tidak mencukupi untuk merevisi transaksi ini (sisa stok: {$barangLama->stok})."
                    );
                }

                $barangLama->decrement('stok', $transaksi->jumlah);

                $barangBaru = Barang::where('id_barang', $validated['id_barang'])
                    ->lockForUpdate()
                    ->firstOrFail();

                $barangBaru->increment('stok', $validated['jumlah']);

                $transaksi->update([
                    'id_barang'    => $validated['id_barang'],
                    'id_supplier'  => $validated['id_supplier'],
                    'jumlah'       => $validated['jumlah'],
                    'tanggal'      => $validated['tanggal'],
                    'harga_satuan' => $validated['harga_satuan'],
                ]);
            });
        } catch (\RuntimeException $e) {
            return back()->withErrors(['jumlah' => $e->getMessage()])->withInput();
        }

        return redirect()->route('barang-masuk.index')
            ->with('success', 'Transaksi barang masuk berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        try {
            DB::transaction(function () use ($id) {
                $transaksi = BarangMasuk::where('id_barang_masuk', $id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $barang = Barang::where('id_barang', $transaksi->id_barang)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($barang->stok < $transaksi->jumlah) {
                    throw new \RuntimeException(
                        "Transaksi tidak dapat dihapus karena stok {$barang->nama_barang} sudah terpakai (sisa stok: {$barang->stok})."
                    );
                }

                $barang->decrement('stok', $transaksi->jumlah);
                $transaksi->delete();
            });
        } catch (\RuntimeException $e) {
            return redirect()->route('barang-masuk.index')
                ->with('error', $e->getMessage());
        }

        return redirect()->route('barang-masuk.index')
            ->with('success', 'Transaksi barang masuk dihapus dan stok disesuaikan.');
    }
}