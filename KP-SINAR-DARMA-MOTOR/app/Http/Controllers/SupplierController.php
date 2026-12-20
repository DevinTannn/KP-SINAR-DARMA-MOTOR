<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $query = Supplier::query();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('id_supplier', 'like', "%{$search}%")
                    ->orWhere('nama_supplier', 'like', "%{$search}%")
                    ->orWhere('nomor_telepon', 'like', "%{$search}%")
                    ->orWhere('alamat', 'like', "%{$search}%");
            });
        }

        $suppliers = $query->orderBy('id_supplier', 'asc')
            ->paginate(10)
            ->withQueryString();

        return view('supplier.index', compact('suppliers'));
    }

    public function create()
    {
        $last = Supplier::where('id_supplier', 'like', 'SP%')
            ->orderByRaw('CAST(SUBSTRING(id_supplier, 3) AS UNSIGNED) DESC')
            ->first();

        $num = $last
            ? ((int) substr($last->id_supplier, 2)) + 1
            : 1;

        $nextId = 'SP' . str_pad($num, 4, '0', STR_PAD_LEFT);

        return view('supplier.create', compact('nextId'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_supplier'   => ['required', 'string', 'max:6', 'unique:supplier,id_supplier'],
            'nama_supplier' => ['required', 'string', 'max:50'],
            'no_telp'       => ['nullable', 'string', 'max:20'],
            'alamat'        => ['nullable', 'string', 'max:255'],
        ], [
            'id_supplier.required'   => 'Kode supplier wajib diisi.',
            'id_supplier.max'        => 'Kode supplier maksimal 6 karakter.',
            'id_supplier.unique'     => 'Kode supplier sudah digunakan.',
            'nama_supplier.required' => 'Nama supplier wajib diisi.',
            'nama_supplier.max'      => 'Nama supplier maksimal 50 karakter.',
        ]);

        Supplier::create([
            'id_supplier'   => strtoupper($validated['id_supplier']),
            'nama_supplier' => $validated['nama_supplier'],
            'nomor_telepon' => $validated['no_telp'] ?? null,
            'alamat'        => $validated['alamat'] ?? null,
        ]);

        return redirect()->route('supplier.index')
            ->with('success', 'Data supplier berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        $supplier = Supplier::with(['barangMasuks.barang'])
            ->findOrFail($id);

        return view('supplier.show', compact('supplier'));
    }

    public function edit(string $id)
    {
        $supplier = Supplier::findOrFail($id);

        return view('supplier.edit', compact('supplier'));
    }

    public function update(Request $request, string $id)
    {
        $supplier = Supplier::findOrFail($id);

        $validated = $request->validate([
            'nama_supplier' => ['required', 'string', 'max:50'],
            'no_telp'       => ['nullable', 'string', 'max:20'],
            'alamat'        => ['nullable', 'string', 'max:255'],
        ], [
            'nama_supplier.required' => 'Nama supplier wajib diisi.',
            'nama_supplier.max'      => 'Nama supplier maksimal 50 karakter.',
        ]);

        $supplier->update([
            'nama_supplier' => $validated['nama_supplier'],
            'nomor_telepon' => $validated['no_telp'] ?? null,
            'alamat'        => $validated['alamat'] ?? null,
        ]);

        return redirect()->route('supplier.index')
            ->with('success', 'Data supplier berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $supplier = Supplier::findOrFail($id);

        try {
            $supplier->delete();

            return redirect()->route('supplier.index')
                ->with('success', 'Data supplier berhasil dihapus.');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->route('supplier.index')
                ->with(
                    'error',
                    'Supplier tidak dapat dihapus karena sudah tercatat pada transaksi barang masuk.'
                );
        }
    }
}