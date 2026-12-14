<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\BarangKeluar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BarangKeluarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $tanggal = $request->input('tanggal');

        $query = BarangKeluar::with(['barang', 'pengguna']);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('id_barang_keluar', 'like', "%{$search}%")
                  ->orWhere('id_barang', 'like', "%{$search}%")
                  ->orWhere('keterangan', 'like', "%{$search}%")
                  ->orWhereHas('barang', function ($b) use ($search) {
                      $b->where('nama_barang', 'like', "%{$search}%")
                        ->orWhere('merek', 'like', "%{$search}%");
                  });
            });
        }

        if ($tanggal) {
            $query->whereDate('tanggal', $tanggal);
        }

        $barangKeluars = $query->orderBy('tanggal', 'desc')
            ->orderBy('id_barang_keluar', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('barang_keluar.index', compact('barangKeluars'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $last = BarangKeluar::orderBy('id_barang_keluar', 'desc')->first();
        $num = $last ? ((int) substr($last->id_barang_keluar, 2)) + 1 : 1;
        $nextId = 'BK' . str_pad($num, 3, '0', STR_PAD_LEFT);

        $barangs = Barang::where('stok', '>', 0)->orderBy('nama_barang')->get();

        return view('barang_keluar.create', compact('nextId', 'barangs'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_barang_keluar' => ['nullable', 'string', 'max:5', 'unique:barang_keluar,id_barang_keluar'],
            'id_barang'        => ['required', 'string', 'exists:barang,id_barang'],
            'jumlah'           => ['required', 'integer', 'min:1'],
            'tanggal'          => ['required', 'date'],
            'keterangan'       => ['nullable', 'string', 'max:255'],
        ], [
            'id_barang_keluar.max'    => 'Kode transaksi maksimal 5 karakter.',
            'id_barang_keluar.unique' => 'Kode transaksi barang keluar sudah digunakan.',
            'id_barang.required'      => 'Barang wajib dipilih.',
            'id_barang.exists'        => 'Barang tidak ditemukan.',
            'jumlah.required'         => 'Jumlah keluar wajib diisi.',
            'jumlah.min'              => 'Jumlah keluar minimal 1.',
            'tanggal.required'        => 'Tanggal transaksi wajib diisi.',
            'tanggal.date'            => 'Format tanggal transaksi tidak valid.',
        ]);

        DB::beginTransaction();

        try {
            $barang = Barang::where('id_barang', $validated['id_barang'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($barang->stok < $validated['jumlah']) {
                throw new \RuntimeException(
                    "Stok {$barang->nama_barang} tidak mencukupi. Sisa stok: {$barang->stok}."
                );
            }

            $idTransaksi = !empty($validated['id_barang_keluar'])
                ? strtoupper($validated['id_barang_keluar'])
                : null;

            if (!$idTransaksi) {
                $last = BarangKeluar::orderBy('id_barang_keluar', 'desc')
                    ->lockForUpdate()
                    ->first();
                $num = $last ? ((int) substr($last->id_barang_keluar, 2)) + 1 : 1;
                $idTransaksi = 'BK' . str_pad($num, 3, '0', STR_PAD_LEFT);
            }

            BarangKeluar::create([
                'id_barang_keluar' => $idTransaksi,
                'id_barang'        => $barang->id_barang,
                'id_pengguna'      => Auth::id(),
                'jumlah'           => $validated['jumlah'],
                'tanggal'          => $validated['tanggal'],
                'keterangan'       => $validated['keterangan'] ?? null,
            ]);

            $barang->decrement('stok', $validated['jumlah']);

            DB::commit();
        } catch (\RuntimeException $e) {
            DB::rollBack();

            return back()->withErrors(['jumlah' => $e->getMessage()])->withInput();
        }

        return redirect()->route('barang-keluar.index')
            ->with('success', 'Transaksi barang keluar berhasil dicatat dan stok diperbarui.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $barangKeluar = BarangKeluar::with(['barang', 'pengguna'])->findOrFail($id);

        return view('barang_keluar.show', compact('barangKeluar'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $barangKeluar = BarangKeluar::with('barang')->findOrFail($id);
        $barangs = Barang::orderBy('nama_barang')->get();

        return view('barang_keluar.edit', compact('barangKeluar', 'barangs'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'id_barang'  => ['required', 'string', 'exists:barang,id_barang'],
            'jumlah'     => ['required', 'integer', 'min:1'],
            'tanggal'    => ['required', 'date'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ], [
            'id_barang.required' => 'Barang wajib dipilih.',
            'id_barang.exists'   => 'Barang tidak ditemukan.',
            'jumlah.required'    => 'Jumlah keluar wajib diisi.',
            'jumlah.min'         => 'Jumlah keluar minimal 1.',
            'tanggal.required'   => 'Tanggal transaksi wajib diisi.',
            'tanggal.date'       => 'Format tanggal transaksi tidak valid.',
        ]);

        DB::beginTransaction();

        try {
            $transaksi = BarangKeluar::where('id_barang_keluar', $id)
                ->lockForUpdate()
                ->firstOrFail();

            // Kembalikan stok lama terlebih dahulu
            $barangLama = Barang::where('id_barang', $transaksi->id_barang)
                ->lockForUpdate()
                ->firstOrFail();
            $barangLama->increment('stok', $transaksi->jumlah);

            // Cek & kurangi stok barang baru
            $barangBaru = Barang::where('id_barang', $validated['id_barang'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($barangBaru->stok < $validated['jumlah']) {
                throw new \RuntimeException(
                    "Stok {$barangBaru->nama_barang} tidak mencukupi. Tersedia: {$barangBaru->stok}."
                );
            }

            $barangBaru->decrement('stok', $validated['jumlah']);

            $transaksi->update([
                'id_barang'  => $validated['id_barang'],
                'jumlah'     => $validated['jumlah'],
                'tanggal'    => $validated['tanggal'],
                'keterangan' => $validated['keterangan'] ?? null,
            ]);

            DB::commit();
        } catch (\RuntimeException $e) {
            DB::rollBack();

            return back()->withErrors(['jumlah' => $e->getMessage()])->withInput();
        }

        return redirect()->route('barang-keluar.index')
            ->with('success', 'Transaksi barang keluar berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        DB::transaction(function () use ($id) {
            $transaksi = BarangKeluar::where('id_barang_keluar', $id)
                ->lockForUpdate()
                ->firstOrFail();

            $barang = Barang::where('id_barang', $transaksi->id_barang)
                ->lockForUpdate()
                ->firstOrFail();

            // Kembalikan jumlah stok saat transaksi dihapus
            $barang->increment('stok', $transaksi->jumlah);
            $transaksi->delete();
        });

        return redirect()->route('barang-keluar.index')
            ->with('success', 'Transaksi barang keluar dihapus dan stok dikembalikan.');
    }
}