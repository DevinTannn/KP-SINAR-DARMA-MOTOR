<?php

namespace App\Http\Controllers;

use App\Models\LogAktivitas;
use App\Models\Pengguna;
use Illuminate\Http\Request;

class LogAktivitasController extends Controller
{
    public function index(Request $request)
    {
        $penggunaList = Pengguna::select(
            'id_pengguna',
            'nama_lengkap'
        )
            ->orderBy('nama_lengkap', 'asc')
            ->get();

        $query = LogAktivitas::with('pengguna')
            ->orderByDesc('created_at')
            ->orderByDesc('id_log');

        if ($request->filled('pengguna')) {
            $query->where('id_pengguna', $request->pengguna);
        }

        if ($request->filled('aktivitas')) {
            $query->where('aktivitas', $request->aktivitas);
        }

        if ($request->filled('modul')) {
            $query->where('modul', $request->modul);
        }

        if ($request->filled('tanggal')) {
            $query->whereDate('created_at', $request->tanggal);
        }

        $logAktivitas = $query->paginate(10)->withQueryString();

        return view('log-aktivitas.index', compact(
            'logAktivitas',
            'penggunaList'
        ));
    }

    public function show($id)
    {
        $log = LogAktivitas::with('pengguna')
            ->where('id_log', $id)
            ->firstOrFail();

        return view('log-aktivitas.show', compact('log'));
    }
}