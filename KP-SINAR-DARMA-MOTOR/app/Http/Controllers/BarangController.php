<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\LogAktivitas;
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

        $barangs = $query->orderBy('id_barang', 'asc')
            ->paginate(10)
            ->withQueryString();

        $kategoris = Barang::select('kategori')
            ->distinct()
            ->whereNotNull('kategori')
            ->pluck('kategori');

        return view('barang.index', compact('barangs', 'kategoris'));
    }

    public function create()
    {
        $nextId = $this->generateIdBarang();

        return view('barang.create', compact('nextId'));
    }

    private function generateIdBarang(bool $lock = false): string
    {
        $query = Barang::where('id_barang', 'like', 'BR%')
            ->orderByRaw('CAST(SUBSTRING(id_barang, 3) AS UNSIGNED) DESC');

        if ($lock) {
            $query->lockForUpdate();
        }

        $last = $query->first();

        $num = $last
            ? ((int) substr($last->id_barang, 2)) + 1
            : 1;

        return 'BR' . str_pad($num, 4, '0', STR_PAD_LEFT);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_barang' => ['required', 'string', 'max:50'],
            'merek'       => ['required', 'string', 'max:50'],
            'kategori'    => ['required', 'string', 'max:50'],
            'stok'        => ['required', 'integer', 'min:0'],
        ], [
            'nama_barang.required' => 'Nama barang wajib diisi.',
            'nama_barang.max'      => 'Nama barang maksimal 50 karakter.',
            'merek.required'       => 'Merek barang wajib diisi.',
            'merek.max'            => 'Merek barang maksimal 50 karakter.',
            'kategori.required'    => 'Kategori barang wajib diisi.',
            'kategori.max'         => 'Kategori barang maksimal 50 karakter.',
            'stok.required'        => 'Stok barang wajib diisi.',
            'stok.integer'         => 'Stok awal harus berupa angka bulat.',
            'stok.min'             => 'Stok awal tidak boleh kurang dari 0.',
        ]);

        DB::transaction(function () use ($validated) {
            $nextId = $this->generateIdBarang(true);

            $barang = Barang::create([
                'id_barang'   => $nextId,
                'nama_barang' => trim($validated['nama_barang']),
                'merek'       => trim($validated['merek']),
                'kategori'    => trim($validated['kategori']),
                'stok'        => (int) $validated['stok'],
            ]);

            LogAktivitas::catat(
                'Create',
                'Barang',
                'Menambahkan barang ' . $barang->nama_barang,
                null,
                $barang->toArray()
            );
        });

        return redirect()->route('barang.index')
            ->with('success', 'Data barang berhasil ditambahkan.');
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
            'nama_barang.max'      => 'Nama barang maksimal 50 karakter.',
            'merek.required'       => 'Merek barang wajib diisi.',
            'merek.max'            => 'Merek barang maksimal 50 karakter.',
            'kategori.required'    => 'Kategori barang wajib diisi.',
            'kategori.max'         => 'Kategori barang maksimal 50 karakter.',
            'stok.required'        => 'Stok barang wajib diisi.',
            'stok.integer'         => 'Stok harus berupa angka bulat.',
            'stok.min'             => 'Stok tidak boleh kurang dari 0.',
        ]);

        DB::transaction(function () use ($barang, $validated) {
            $dataLama = $barang->getOriginal();

            $barang->update([
                'nama_barang' => trim($validated['nama_barang']),
                'merek'       => trim($validated['merek']),
                'kategori'    => trim($validated['kategori']),
                'stok'        => (int) $validated['stok'],
            ]);

            LogAktivitas::catat(
                'Update',
                'Barang',
                'Memperbarui data barang ' . $barang->nama_barang,
                $dataLama,
                $barang->fresh()->toArray()
            );
        });

        return redirect()->route('barang.index')
            ->with('success', 'Data barang berhasil diperbarui.');
    }

    public function destroy(Barang $barang)
    {
        try {
            DB::transaction(function () use ($barang) {
                $dataLama = $barang->toArray();

                $barang->delete();

                LogAktivitas::catat(
                    'Delete',
                    'Barang',
                    'Menghapus barang ' . $dataLama['nama_barang'],
                    $dataLama,
                    null
                );
            });

            return redirect()->route('barang.index')
                ->with('success', 'Data barang berhasil dihapus.');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->route('barang.index')->with(
                'error',
                'Barang tidak dapat dihapus karena sudah tercatat pada transaksi barang masuk/keluar.'
            );
        }
    }
}