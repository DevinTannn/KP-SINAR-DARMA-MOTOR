<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BarangController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $kategori = $request->input('kategori');

        $query = Barang::query();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('id_barang', 'like', "%{$search}%")
                  ->orWhere('nama_barang', 'like', "%{$search}%")
                  ->orWhere('merek', 'like', "%{$search}%");
            });
        }

        if ($kategori) {
            $query->where('kategori', $kategori);
        }

        $barangs = $query->orderBy('id_barang', 'asc')->paginate(10)->withQueryString();
        $kategoris = Barang::select('kategori')->distinct()->whereNotNull('kategori')->pluck('kategori');

        return view('barang.index', compact('barangs', 'kategoris'));
    }

    public function create()
    {
        $last = Barang::orderBy('id_barang', 'desc')->first();
        $num = $last ? ((int) substr($last->id_barang, 2)) + 1 : 1;
        $nextId = 'BR' . str_pad($num, 3, '0', STR_PAD_LEFT);

        return view('barang.create', compact('nextId'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_barang'   => ['required', 'string', 'max:5', 'unique:barang,id_barang'],
            'nama_barang' => ['required', 'string', 'max:50'],
            'merek'       => ['required', 'string', 'max:50'],
            'kategori'    => ['required', 'string', 'max:50'],
            'stok'        => ['required', 'integer', 'min:0'],
        ], [
            'id_barang.required' => 'Kode barang wajib diisi.',
            'id_barang.unique'   => 'Kode barang sudah digunakan.',
            'stok.min'           => 'Stok awal tidak boleh kurang dari 0.',
        ]);

        Barang::create($validated);

        return redirect()->route('barang.index')->with('success', 'Data barang berhasil ditambahkan.');
    }

    public function edit(Barang $barang)
    {
        return view('barang.edit', compact('barang'));
    }

    public function update(Request $request, Barang $barang)
    {
        $validated = $request->validate([
            'nama_barang' => ['required', 'string', 'max:50'],
            'merek'       => ['required', 'string', 'max:50'],
            'kategori'    => ['required', 'string', 'max:50'],
            'stok'        => ['required', 'integer', 'min:0'],
        ], [
            'nama_barang.required' => 'Nama barang wajib diisi.',
            'stok.min'             => 'Stok tidak boleh kurang dari 0.',
        ]);

        $barang->update($validated);

        return redirect()->route('barang.index')->with('success', 'Data barang berhasil diperbarui.');
    }

    public function destroy(Barang $barang)
    {
        try {
            DB::transaction(function () use ($barang) {
                $barang->delete();
            });

            return redirect()->route('barang.index')->with('success', 'Data barang berhasil dihapus.');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->route('barang.index')->with(
                'error',
                'Barang tidak dapat dihapus karena sudah tercatat pada transaksi barang masuk/keluar.'
            );
        }
    }
}