<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\BarangKeluar;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BarangKeluarController extends Controller
{
    /**
     * Menampilkan daftar transaksi barang keluar.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $tanggal = $request->input('tanggal');

        $query = BarangKeluar::with([
            'details.barang',
            'pengguna'
        ]);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('id_barang_keluar', 'like', "%{$search}%")
                    ->orWhere('keterangan', 'like', "%{$search}%")
                    ->orWhereHas('details.barang', function ($b) use ($search) {
                        $b->where('nama_barang', 'like', "%{$search}%")
                            ->orWhere('merek', 'like', "%{$search}%");
                    });
            });
        }

        if ($tanggal) {
            $query->whereDate('tanggal', $tanggal);
        }

        $barangKeluars = $query
            ->orderByDesc('tanggal')
            ->orderByDesc('id_barang_keluar')
            ->paginate(10)
            ->withQueryString();

        return view('barang_keluar.index', compact('barangKeluars'));
    }

    /**
     * Menampilkan form tambah transaksi.
     */
    public function create()
    {
        $nextId = $this->generateTransactionId();

        $barangs = Barang::where('stok', '>', 0)
            ->orderBy('nama_barang')
            ->get();

        return view('barang_keluar.create', compact(
            'nextId',
            'barangs'
        ));
    }

    /**
     * Menyimpan transaksi barang keluar.
     */
    public function store(Request $request)
    {
        if ($request->filled('id_barang_keluar')) {
            $request->merge([
                'id_barang_keluar' => strtoupper(
                    trim($request->input('id_barang_keluar'))
                )
            ]);
        }

        $validated = $request->validate([
            'id_barang_keluar' => [
                'nullable',
                'string',
                'size:6',
                'unique:barang_keluar,id_barang_keluar'
            ],

            'items' => [
                'required',
                'array',
                'min:1'
            ],

            'items.*.id_barang' => [
                'required',
                'string',
                'exists:barang,id_barang',
                'distinct'
            ],

            'items.*.jumlah' => [
                'required',
                'integer',
                'min:1'
            ],

            'tanggal' => [
                'required',
                'date'
            ],

            'keterangan' => [
                'nullable',
                'string',
                'max:255'
            ],
        ], [
            'id_barang_keluar.size' => 'Kode transaksi harus terdiri dari 6 karakter.',
            'id_barang_keluar.unique' => 'Kode transaksi sudah digunakan.',

            'items.required' => 'Minimal tambahkan satu barang.',
            'items.min' => 'Minimal tambahkan satu barang.',
            'items.*.id_barang.required' => 'Barang wajib dipilih.',
            'items.*.id_barang.exists' => 'Barang tidak ditemukan.',
            'items.*.id_barang.distinct' => 'Barang yang sama tidak boleh ditambahkan dua kali.',
            'items.*.jumlah.required' => 'Jumlah barang wajib diisi.',
            'items.*.jumlah.integer' => 'Jumlah barang harus berupa bilangan bulat.',
            'items.*.jumlah.min' => 'Jumlah barang minimal 1.',

            'tanggal.required' => 'Tanggal transaksi wajib diisi.',
            'tanggal.date' => 'Format tanggal tidak valid.',

            'keterangan.max' => 'Keterangan maksimal 255 karakter.',
        ]);

        DB::transaction(function () use ($validated) {

            $idBarangs = collect($validated['items'])
                ->pluck('id_barang')
                ->unique()
                ->sort()
                ->values();

            $barangs = Barang::whereIn('id_barang', $idBarangs)
                ->orderBy('id_barang')
                ->lockForUpdate()
                ->get()
                ->keyBy('id_barang');

            // Memastikan barang tersedia dan stok mencukupi.
            foreach ($validated['items'] as $item) {
                $barang = $barangs->get($item['id_barang']);

                if (!$barang) {
                    throw ValidationException::withMessages([
                        'items' => 'Salah satu barang tidak ditemukan.'
                    ]);
                }

                if ($barang->stok < $item['jumlah']) {
                    throw ValidationException::withMessages([
                        'items' => "Stok {$barang->nama_barang} tidak mencukupi. Stok tersedia: {$barang->stok}."
                    ]);
                }
            }

            $idTransaksi = $validated['id_barang_keluar']
                ?? $this->generateTransactionId();

            $transaksi = BarangKeluar::create([
                'id_barang_keluar' => $idTransaksi,
                'id_pengguna' => Auth::id(),
                'tanggal' => $validated['tanggal'],
                'keterangan' => $validated['keterangan'] ?? null,
            ]);

            // Menyimpan detail dan mengurangi stok.
            foreach ($validated['items'] as $item) {
                $transaksi->details()->create([
                    'id_barang' => $item['id_barang'],
                    'jumlah' => $item['jumlah'],
                ]);

                $barangs->get($item['id_barang'])
                    ->decrement('stok', $item['jumlah']);
            }

            // Mengambil data transaksi beserta detail barang.
            $dataBaru = $transaksi->fresh()->load([
                'details.barang',
                'pengguna'
            ])->toArray();

            // Mencatat aktivitas Create.
            LogAktivitas::catat(
                'Create',
                'Barang Keluar',
                'Mencatat transaksi barang keluar ' . $transaksi->id_barang_keluar,
                null,
                $dataBaru
            );
        });

        return redirect()
            ->route('barang-keluar.index')
            ->with('success', 'Transaksi barang keluar berhasil dicatat dan stok diperbarui.');
    }

    /**
     * Menampilkan detail transaksi.
     */
    public function show(string $id)
    {
        $barangKeluar = BarangKeluar::with([
            'details.barang',
            'pengguna'
        ])->findOrFail($id);

        return view('barang_keluar.show', compact('barangKeluar'));
    }

    /**
     * Menampilkan form edit transaksi.
     */
    public function edit(string $id)
    {
        $barangKeluar = BarangKeluar::with([
            'details.barang'
        ])->findOrFail($id);

        $barangs = Barang::orderBy('nama_barang')->get();

        return view('barang_keluar.edit', compact(
            'barangKeluar',
            'barangs'
        ));
    }

    /**
     * Memperbarui transaksi barang keluar.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'items' => [
                'required',
                'array',
                'min:1'
            ],

            'items.*.id_barang' => [
                'required',
                'string',
                'exists:barang,id_barang',
                'distinct'
            ],

            'items.*.jumlah' => [
                'required',
                'integer',
                'min:1'
            ],

            'tanggal' => [
                'required',
                'date'
            ],

            'keterangan' => [
                'nullable',
                'string',
                'max:255'
            ],
        ], [
            'items.required' => 'Minimal tambahkan satu barang.',
            'items.min' => 'Minimal tambahkan satu barang.',
            'items.*.id_barang.required' => 'Barang wajib dipilih.',
            'items.*.id_barang.exists' => 'Barang tidak ditemukan.',
            'items.*.id_barang.distinct' => 'Barang yang sama tidak boleh ditambahkan dua kali.',
            'items.*.jumlah.required' => 'Jumlah barang wajib diisi.',
            'items.*.jumlah.integer' => 'Jumlah barang harus berupa bilangan bulat.',
            'items.*.jumlah.min' => 'Jumlah barang minimal 1.',

            'tanggal.required' => 'Tanggal transaksi wajib diisi.',
            'tanggal.date' => 'Format tanggal tidak valid.',

            'keterangan.max' => 'Keterangan maksimal 255 karakter.',
        ]);

        DB::transaction(function () use ($validated, $id) {

            $transaksi = BarangKeluar::where(
                'id_barang_keluar',
                $id
            )
                ->lockForUpdate()
                ->firstOrFail();

            // Mengambil data transaksi sebelum diperbarui.
            $dataLama = $transaksi->load([
                'details.barang',
                'pengguna'
            ])->toArray();

            $transaksi->load('details');

            $idBarangs = $transaksi->details
                ->pluck('id_barang')
                ->merge(
                    collect($validated['items'])->pluck('id_barang')
                )
                ->unique()
                ->sort()
                ->values();

            $barangs = Barang::whereIn('id_barang', $idBarangs)
                ->orderBy('id_barang')
                ->lockForUpdate()
                ->get()
                ->keyBy('id_barang');

            // Mengembalikan stok dari detail transaksi lama.
            foreach ($transaksi->details as $detail) {
                $barangLama = $barangs->get($detail->id_barang);

                if (!$barangLama) {
                    throw ValidationException::withMessages([
                        'items' => 'Barang pada transaksi sebelumnya tidak ditemukan.'
                    ]);
                }

                $barangLama->increment('stok', $detail->jumlah);
            }

            // Memeriksa stok untuk detail transaksi baru.
            foreach ($validated['items'] as $item) {
                $barangBaru = $barangs->get($item['id_barang']);

                if (!$barangBaru) {
                    throw ValidationException::withMessages([
                        'items' => 'Barang yang dipilih tidak ditemukan.'
                    ]);
                }

                if ($barangBaru->stok < $item['jumlah']) {
                    throw ValidationException::withMessages([
                        'items' => "Stok {$barangBaru->nama_barang} tidak mencukupi. Stok tersedia: {$barangBaru->stok}."
                    ]);
                }
            }

            // Menghapus detail lama.
            $transaksi->details()->delete();

            // Menyimpan detail baru dan mengurangi stok.
            foreach ($validated['items'] as $item) {
                $transaksi->details()->create([
                    'id_barang' => $item['id_barang'],
                    'jumlah' => $item['jumlah'],
                ]);

                $barangs->get($item['id_barang'])
                    ->decrement('stok', $item['jumlah']);
            }

            $transaksi->update([
                'tanggal' => $validated['tanggal'],
                'keterangan' => $validated['keterangan'] ?? null,
            ]);

            // Mengambil data transaksi setelah diperbarui.
            $dataBaru = $transaksi->fresh()->load([
                'details.barang',
                'pengguna'
            ])->toArray();

            // Mencatat aktivitas Update.
            LogAktivitas::catat(
                'Update',
                'Barang Keluar',
                'Memperbarui transaksi barang keluar ' . $transaksi->id_barang_keluar,
                $dataLama,
                $dataBaru
            );
        });

        return redirect()
            ->route('barang-keluar.index')
            ->with('success', 'Transaksi barang keluar berhasil diperbarui.');
    }

    /**
     * Menghapus transaksi dan mengembalikan stok.
     */
    public function destroy(string $id)
    {
        DB::transaction(function () use ($id) {

            $transaksi = BarangKeluar::where(
                'id_barang_keluar',
                $id
            )
                ->lockForUpdate()
                ->firstOrFail();

            // Mengambil data transaksi sebelum dihapus.
            $dataLama = $transaksi->load([
                'details.barang',
                'pengguna'
            ])->toArray();

            $transaksi->load('details');

            $idBarangs = $transaksi->details
                ->pluck('id_barang')
                ->unique()
                ->sort()
                ->values();

            $barangs = Barang::whereIn('id_barang', $idBarangs)
                ->orderBy('id_barang')
                ->lockForUpdate()
                ->get()
                ->keyBy('id_barang');

            // Mengembalikan stok barang.
            foreach ($transaksi->details as $detail) {
                $barang = $barangs->get($detail->id_barang);

                if ($barang) {
                    $barang->increment('stok', $detail->jumlah);
                }
            }

            $transaksi->delete();

            // Mencatat aktivitas Delete.
            LogAktivitas::catat(
                'Delete',
                'Barang Keluar',
                'Menghapus transaksi barang keluar ' . $transaksi->id_barang_keluar,
                $dataLama,
                null
            );
        });

        return redirect()
            ->route('barang-keluar.index')
            ->with('success', 'Transaksi barang keluar dihapus dan seluruh stok dikembalikan.');
    }

    /**
     * Membuat ID transaksi berikutnya.
     */
    private function generateTransactionId(): string
    {
        $last = BarangKeluar::where('id_barang_keluar', 'like', 'BK%')
            ->orderByRaw('CAST(SUBSTRING(id_barang_keluar, 3) AS UNSIGNED) DESC')
            ->lockForUpdate()
            ->first();

        $num = $last
            ? ((int) substr($last->id_barang_keluar, 2)) + 1
            : 1;

        if ($num > 9999) {
            throw ValidationException::withMessages([
                'id_barang_keluar' => 'Nomor transaksi barang keluar sudah mencapai batas.'
            ]);
        }

        return 'BK' . str_pad($num, 4, '0', STR_PAD_LEFT);
    }
}