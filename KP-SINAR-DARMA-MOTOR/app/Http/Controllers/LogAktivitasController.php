<?php

namespace App\Http\Controllers;

use App\Models\LogAktivitas;
use App\Models\Pengguna;
use Illuminate\Http\Request;

class LogAktivitasController extends Controller
{
    public function index(Request $request)
    {
        // Mengambil daftar pengguna untuk pilihan filter
        $penggunaList = Pengguna::select(
                'id_pengguna',
                'nama_lengkap'
            )
            ->orderBy('nama_lengkap', 'asc')
            ->get();

        // Query utama log aktivitas
        $query = LogAktivitas::with('pengguna')
            ->orderBy('created_at', 'desc');

        // Filter berdasarkan nama pengguna
        if ($request->filled('pengguna')) {
            $query->where('id_pengguna', $request->pengguna);
        }

        // Filter berdasarkan aktivitas
        if ($request->filled('aktivitas')) {
            $query->where('aktivitas', $request->aktivitas);
        }

        // Filter berdasarkan modul
        if ($request->filled('modul')) {
            $query->where('modul', $request->modul);
        }

        // Filter berdasarkan tanggal
        if ($request->filled('tanggal')) {
            $query->whereDate('created_at', $request->tanggal);
        }

        // Pagination dengan mempertahankan filter
        $logAktivitas = $query
            ->paginate(10)
            ->withQueryString();

        return view('log-aktivitas.index', compact(
            'logAktivitas',
            'penggunaList'
        ));
    }

    public function show($id)
    {
        $log = LogAktivitas::with('pengguna')
            ->findOrFail($id);

        return view('log-aktivitas.show', compact('log'));
    }
}