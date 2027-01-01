<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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
            'no_telp'       => ['required', 'string', 'max:20', 'regex:/^08[0-9]{8,13}$/'],
            'alamat'        => ['required', 'string', 'max:255'],
        ], [
            'id_supplier.required'   => 'Kode supplier wajib diisi.',
            'id_supplier.max'        => 'Kode supplier maksimal 6 karakter.',
            'id_supplier.unique'     => 'Kode supplier sudah digunakan.',
            'nama_supplier.required' => 'Nama supplier wajib diisi.',
            'nama_supplier.max'      => 'Nama supplier maksimal 50 karakter.',
            'no_telp.required'       => 'Nomor telepon wajib diisi.',
            'no_telp.max'            => 'Nomor telepon maksimal 20 karakter.',
            'no_telp.regex'          => 'Nomor telepon harus berformat 08XXXXXXXXXX (10-15 digit).',
            'alamat.required'        => 'Alamat supplier wajib diisi.',
            'alamat.max'             => 'Alamat maksimal 255 karakter.',
        ]);

        DB::transaction(function () use ($validated) {
            $supplier = Supplier::create([
                'id_supplier'   => strtoupper($validated['id_supplier']),
                'nama_supplier' => trim($validated['nama_supplier']),
                'nomor_telepon' => trim($validated['no_telp']),
                'alamat'        => trim($validated['alamat']),
            ]);

            LogAktivitas::catat(
                'Create',
                'Supplier',
                'Menambahkan supplier ' . $supplier->nama_supplier,
                null,
                $supplier->toArray()
            );
        });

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
            'no_telp'       => ['required', 'string', 'max:20', 'regex:/^08[0-9]{8,13}$/'],
            'alamat'        => ['required', 'string', 'max:255'],
        ], [
            'nama_supplier.required' => 'Nama supplier wajib diisi.',
            'nama_supplier.max'      => 'Nama supplier maksimal 50 karakter.',
            'no_telp.required'       => 'Nomor telepon wajib diisi.',
            'no_telp.max'            => 'Nomor telepon maksimal 20 karakter.',
            'no_telp.regex'          => 'Nomor telepon harus berformat 08XXXXXXXXXX (10-15 digit).',
            'alamat.required'        => 'Alamat supplier wajib diisi.',
            'alamat.max'             => 'Alamat maksimal 255 karakter.',
        ]);

        DB::transaction(function () use ($supplier, $validated) {
            $dataLama = $supplier->toArray();

            $supplier->update([
                'nama_supplier' => trim($validated['nama_supplier']),
                'nomor_telepon' => trim($validated['no_telp']),
                'alamat'        => trim($validated['alamat']),
            ]);

            LogAktivitas::catat(
                'Update',
                'Supplier',
                'Memperbarui data supplier ' . $supplier->nama_supplier,
                $dataLama,
                $supplier->fresh()->toArray()
            );
        });

        return redirect()->route('supplier.index')
            ->with('success', 'Data supplier berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $supplier = Supplier::findOrFail($id);

        try {
            DB::transaction(function () use ($supplier) {
                $dataLama = $supplier->toArray();

                $supplier->delete();

                LogAktivitas::catat(
                    'Delete',
                    'Supplier',
                    'Menghapus supplier ' . $dataLama['nama_supplier'],
                    $dataLama,
                    null
                );
            });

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