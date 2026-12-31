<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\BarangMasuk;
use App\Models\HargaSupplier;
use App\Models\Supplier;
use App\Models\LogAktivitas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class BarangMasukController extends Controller
{
    /**
     * Mengurutkan data barang untuk dropdown.
     */
    private function getDaftarBarang()
    {
        return Barang::orderBy('kategori')
            ->orderBy('merek')
            ->orderBy('nama_barang')
            ->get();
    }

    /**
     * Memperbarui harga supplier berdasarkan transaksi
     * barang masuk terbaru yang masih tersedia.
     */
    private function perbaruiHargaSupplier(
        string $idSupplier,
        string $idBarang
    ): void {
        $hargaTerbaru = DB::table('barang_masuk_detail as detail')
            ->join(
                'barang_masuk as masuk',
                'detail.id_barang_masuk',
                '=',
                'masuk.id_barang_masuk'
            )
            ->where('masuk.id_supplier', $idSupplier)
            ->where('detail.id_barang', $idBarang)
            ->orderByDesc('masuk.tanggal')
            ->orderByDesc('masuk.created_at')
            ->orderByDesc('masuk.id_barang_masuk')
            ->orderByDesc('detail.id_detail_masuk')
            ->select(
                'detail.harga_satuan',
                'masuk.tanggal'
            )
            ->first();

        if ($hargaTerbaru) {
            HargaSupplier::updateOrCreate(
                [
                    'id_supplier' => $idSupplier,
                    'id_barang' => $idBarang,
                ],
                [
                    'harga' => $hargaTerbaru->harga_satuan,
                    'tanggal_update' => $hargaTerbaru->tanggal,
                ]
            );
        } else {
            HargaSupplier::where('id_supplier', $idSupplier)
                ->where('id_barang', $idBarang)
                ->delete();
        }
    }

    /**
     * Menampilkan daftar transaksi barang masuk.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $tanggal = $request->input('tanggal');

        $query = BarangMasuk::with([
            'details.barang',
            'supplier',
            'pengguna',
        ]);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where(
                    'id_barang_masuk',
                    'like',
                    "%{$search}%"
                )
                    ->orWhereHas('supplier', function ($s) use ($search) {
                        $s->where(
                            'nama_supplier',
                            'like',
                            "%{$search}%"
                        );
                    })
                    ->orWhereHas('details.barang', function ($b) use ($search) {
                        $b->where('id_barang', 'like', "%{$search}%")
                            ->orWhere('nama_barang', 'like', "%{$search}%")
                            ->orWhere('merek', 'like', "%{$search}%")
                            ->orWhere('kategori', 'like', "%{$search}%");
                    });
            });
        }

        if ($tanggal) {
            $query->whereDate('tanggal', $tanggal);
        }

        $barangMasuks = $query
            ->orderByDesc('tanggal')
            ->orderByDesc('id_barang_masuk')
            ->paginate(10)
            ->withQueryString();

        return view('barang_masuk.index', compact('barangMasuks'));
    }

    /**
     * Menampilkan form tambah transaksi.
     */
    public function create()
    {
        $nextId = $this->generateTransactionId();

        $barangs = $this->getDaftarBarang();

        $suppliers = Supplier::orderBy('nama_supplier')->get();

        return view('barang_masuk.create', compact(
            'nextId',
            'barangs',
            'suppliers'
        ));
    }

    /**
     * Menyimpan transaksi barang masuk beserta detail barang.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_supplier' => [
                'required',
                'string',
                'exists:supplier,id_supplier',
            ],

            'tanggal' => [
                'required',
                'date_format:Y-m-d',
                'before_or_equal:today',
            ],

            'items' => [
                'required',
                'array',
                'min:1',
            ],

            'items.*.id_barang' => [
                'required',
                'string',
                'distinct',
                'exists:barang,id_barang',
            ],

            'items.*.jumlah' => [
                'required',
                'integer',
                'min:1',
            ],

            'items.*.harga_satuan' => [
                'required',
                'numeric',
                'gt:0',
            ],
        ], [
            'id_supplier.required' => 'Supplier wajib dipilih.',
            'id_supplier.exists' => 'Supplier tidak ditemukan.',

            'tanggal.required' => 'Tanggal transaksi wajib diisi.',
            'tanggal.date_format' => 'Format tanggal transaksi tidak valid.',
            'tanggal.before_or_equal' => 'Tanggal transaksi tidak boleh melebihi hari ini.',

            'items.required' => 'Minimal harus ada satu barang.',
            'items.min' => 'Minimal harus ada satu barang.',

            'items.*.id_barang.required' => 'Barang wajib dipilih.',
            'items.*.id_barang.distinct' => 'Barang yang sama tidak boleh ditambahkan lebih dari satu kali.',
            'items.*.id_barang.exists' => 'Barang tidak ditemukan.',

            'items.*.jumlah.required' => 'Jumlah masuk wajib diisi.',
            'items.*.jumlah.integer' => 'Jumlah masuk harus berupa bilangan bulat.',
            'items.*.jumlah.min' => 'Jumlah masuk minimal 1.',

            'items.*.harga_satuan.required' => 'Harga satuan wajib diisi.',
            'items.*.harga_satuan.numeric' => 'Harga satuan harus berupa angka.',
            'items.*.harga_satuan.gt' => 'Harga satuan harus lebih besar dari 0.',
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

            $idTransaksi = $this->generateTransactionId();

            $barangMasuk = BarangMasuk::create([
                'id_barang_masuk' => $idTransaksi,
                'id_supplier' => $validated['id_supplier'],
                'id_pengguna' => Auth::id(),
                'tanggal' => $validated['tanggal'],
            ]);

            foreach ($validated['items'] as $item) {

                $barang = $barangs->get($item['id_barang']);

                if (!$barang) {
                    throw new RuntimeException(
                        'Barang tidak ditemukan.'
                    );
                }

                $barangMasuk->details()->create([
                    'id_barang' => $item['id_barang'],
                    'jumlah' => $item['jumlah'],
                    'harga_satuan' => $item['harga_satuan'],
                ]);

                // Menambah stok barang.
                $barang->increment('stok', $item['jumlah']);

                // Memperbarui harga supplier.
                $this->perbaruiHargaSupplier(
                    $validated['id_supplier'],
                    $item['id_barang']
                );
            }

            $dataBaru = $barangMasuk->fresh()->load([
                'details.barang',
                'supplier',
                'pengguna',
            ])->toArray();

            LogAktivitas::catat(
                'Create',
                'Barang Masuk',
                'Mencatat transaksi barang masuk ' . $barangMasuk->id_barang_masuk,
                null,
                $dataBaru
            );
        });

        return redirect()
            ->route('barang-masuk.index')
            ->with(
                'success',
                'Transaksi barang masuk berhasil dicatat dan stok bertambah.'
            );
    }

    /**
     * Menampilkan detail transaksi.
     */
    public function show(string $id)
    {
        $barangMasuk = BarangMasuk::with([
            'details.barang',
            'supplier',
            'pengguna',
        ])->findOrFail($id);

        return view('barang_masuk.show', compact('barangMasuk'));
    }

    /**
     * Menampilkan form edit transaksi.
     */
    public function edit(string $id)
    {
        $barangMasuk = BarangMasuk::with([
            'details.barang',
            'supplier',
        ])->findOrFail($id);

        $barangs = $this->getDaftarBarang();

        $suppliers = Supplier::orderBy('nama_supplier')->get();

        return view('barang_masuk.edit', compact(
            'barangMasuk',
            'barangs',
            'suppliers'
        ));
    }

    /**
     * Memperbarui transaksi dan menyesuaikan stok.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'id_supplier' => [
                'required',
                'string',
                'exists:supplier,id_supplier',
            ],

            'tanggal' => [
                'required',
                'date_format:Y-m-d',
                'before_or_equal:today',
            ],

            'items' => [
                'required',
                'array',
                'min:1',
            ],

            'items.*.id_barang' => [
                'required',
                'string',
                'distinct',
                'exists:barang,id_barang',
            ],

            'items.*.jumlah' => [
                'required',
                'integer',
                'min:1',
            ],

            'items.*.harga_satuan' => [
                'required',
                'numeric',
                'gt:0',
            ],
        ], [
            'id_supplier.required' => 'Supplier wajib dipilih.',
            'id_supplier.exists' => 'Supplier tidak ditemukan.',

            'tanggal.required' => 'Tanggal transaksi wajib diisi.',
            'tanggal.date_format' => 'Format tanggal transaksi tidak valid.',
            'tanggal.before_or_equal' => 'Tanggal transaksi tidak boleh melebihi hari ini.',

            'items.required' => 'Minimal harus ada satu barang.',
            'items.min' => 'Minimal harus ada satu barang.',

            'items.*.id_barang.required' => 'Barang wajib dipilih.',
            'items.*.id_barang.distinct' => 'Barang yang sama tidak boleh ditambahkan lebih dari satu kali.',
            'items.*.id_barang.exists' => 'Barang tidak ditemukan.',

            'items.*.jumlah.required' => 'Jumlah masuk wajib diisi.',
            'items.*.jumlah.integer' => 'Jumlah masuk harus berupa bilangan bulat.',
            'items.*.jumlah.min' => 'Jumlah masuk minimal 1.',

            'items.*.harga_satuan.required' => 'Harga satuan wajib diisi.',
            'items.*.harga_satuan.numeric' => 'Harga satuan harus berupa angka.',
            'items.*.harga_satuan.gt' => 'Harga satuan harus lebih besar dari 0.',
        ]);

        try {
            DB::transaction(function () use ($validated, $id) {

                $transaksi = BarangMasuk::where(
                    'id_barang_masuk',
                    $id
                )
                    ->lockForUpdate()
                    ->firstOrFail();

                $idSupplierLama = $transaksi->id_supplier;

                $dataLama = $transaksi->load([
                    'details.barang',
                    'supplier',
                    'pengguna',
                ])->toArray();

                $detailLama = $transaksi->details()->get();

                $idBarangLama = $detailLama
                    ->pluck('id_barang')
                    ->unique()
                    ->values();

                $idBarangBaru = collect($validated['items'])
                    ->pluck('id_barang')
                    ->unique()
                    ->values();

                // Menggabungkan barang lama dan barang baru.
                $idBarangs = $idBarangLama
                    ->merge($idBarangBaru)
                    ->unique()
                    ->sort()
                    ->values();

                $barangs = Barang::whereIn('id_barang', $idBarangs)
                    ->orderBy('id_barang')
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id_barang');

                // Mengembalikan stok dari detail lama.
                foreach ($detailLama as $detail) {

                    $barangLama = $barangs->get($detail->id_barang);

                    if (!$barangLama) {
                        throw new RuntimeException(
                            'Data barang pada transaksi sebelumnya tidak ditemukan.'
                        );
                    }

                    if ($barangLama->stok < $detail->jumlah) {
                        throw new RuntimeException(
                            "Stok {$barangLama->nama_barang} tidak mencukupi untuk merevisi transaksi ini. Sisa stok: {$barangLama->stok}."
                        );
                    }

                    $barangLama->decrement(
                        'stok',
                        $detail->jumlah
                    );
                }

                // Menghapus detail lama.
                $transaksi->details()->delete();

                // Menyimpan detail baru dan menambah stok.
                foreach ($validated['items'] as $item) {

                    $barangBaru = $barangs->get($item['id_barang']);

                    if (!$barangBaru) {
                        throw new RuntimeException(
                            'Barang tidak ditemukan.'
                        );
                    }

                    $transaksi->details()->create([
                        'id_barang' => $item['id_barang'],
                        'jumlah' => $item['jumlah'],
                        'harga_satuan' => $item['harga_satuan'],
                    ]);

                    $barangBaru->increment(
                        'stok',
                        $item['jumlah']
                    );
                }

                // Memperbarui informasi transaksi.
                $transaksi->update([
                    'id_supplier' => $validated['id_supplier'],
                    'tanggal' => $validated['tanggal'],
                ]);

                // Memperbarui harga supplier lama.
                foreach ($idBarangLama as $idBarang) {
                    $this->perbaruiHargaSupplier(
                        $idSupplierLama,
                        $idBarang
                    );
                }

                // Memperbarui harga supplier baru.
                foreach ($idBarangBaru as $idBarang) {
                    $this->perbaruiHargaSupplier(
                        $validated['id_supplier'],
                        $idBarang
                    );
                }

                $dataBaru = $transaksi->fresh()->load([
                    'details.barang',
                    'supplier',
                    'pengguna',
                ])->toArray();

                LogAktivitas::catat(
                    'Update',
                    'Barang Masuk',
                    'Memperbarui transaksi barang masuk ' . $transaksi->id_barang_masuk,
                    $dataLama,
                    $dataBaru
                );
            });

        } catch (RuntimeException $e) {

            return back()
                ->withErrors([
                    'items' => $e->getMessage(),
                ])
                ->withInput();
        }

        return redirect()
            ->route('barang-masuk.index')
            ->with(
                'success',
                'Transaksi barang masuk berhasil diperbarui dan stok disesuaikan.'
            );
    }

    /**
     * Menghapus transaksi dan mengurangi stok.
     */
    public function destroy(string $id)
    {
        try {
            DB::transaction(function () use ($id) {

                $transaksi = BarangMasuk::where(
                    'id_barang_masuk',
                    $id
                )
                    ->lockForUpdate()
                    ->firstOrFail();

                $idSupplier = $transaksi->id_supplier;

                $dataLama = $transaksi->load([
                    'details.barang',
                    'supplier',
                    'pengguna',
                ])->toArray();

                $detailBarang = $transaksi->details()->get();

                $idBarangTerkait = $detailBarang
                    ->pluck('id_barang')
                    ->unique()
                    ->sort()
                    ->values();

                $barangs = Barang::whereIn(
                    'id_barang',
                    $idBarangTerkait
                )
                    ->orderBy('id_barang')
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id_barang');

                // Memastikan stok masih mencukupi.
                foreach ($detailBarang as $detail) {

                    $barang = $barangs->get($detail->id_barang);

                    if (!$barang) {
                        throw new RuntimeException(
                            'Data barang pada transaksi tidak ditemukan.'
                        );
                    }

                    if ($barang->stok < $detail->jumlah) {
                        throw new RuntimeException(
                            "Transaksi tidak dapat dihapus karena stok {$barang->nama_barang} sudah terpakai. Sisa stok: {$barang->stok}."
                        );
                    }
                }

                // Mengurangi stok barang.
                foreach ($detailBarang as $detail) {

                    $barang = $barangs->get($detail->id_barang);

                    $barang->decrement(
                        'stok',
                        $detail->jumlah
                    );
                }

                // Menghapus transaksi.
                $transaksi->delete();

                // Memperbarui harga supplier setelah penghapusan.
                foreach ($idBarangTerkait as $idBarang) {
                    $this->perbaruiHargaSupplier(
                        $idSupplier,
                        $idBarang
                    );
                }

                LogAktivitas::catat(
                    'Delete',
                    'Barang Masuk',
                    'Menghapus transaksi barang masuk ' . $transaksi->id_barang_masuk,
                    $dataLama,
                    null
                );
            });

        } catch (RuntimeException $e) {

            return redirect()
                ->route('barang-masuk.index')
                ->with('error', $e->getMessage());
        }

        return redirect()
            ->route('barang-masuk.index')
            ->with(
                'success',
                'Transaksi barang masuk berhasil dihapus dan stok disesuaikan.'
            );
    }

    /**
     * Membuat kode transaksi berikutnya.
     *
     * Format: BM0001, BM0002, dan seterusnya.
     */
    private function generateTransactionId(): string
    {
        $last = BarangMasuk::query()
            ->where('id_barang_masuk', 'like', 'BM%')
            ->orderByDesc('id_barang_masuk')
            ->lockForUpdate()
            ->first();

        $num = $last
            ? ((int) substr($last->id_barang_masuk, 2)) + 1
            : 1;

        if ($num > 9999) {
            throw new RuntimeException(
                'Nomor transaksi barang masuk sudah mencapai batas maksimum.'
            );
        }

        return 'BM' . str_pad(
            $num,
            4,
            '0',
            STR_PAD_LEFT
        );
    }
}