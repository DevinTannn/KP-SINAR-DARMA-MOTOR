<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class PenggunaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $role = $request->input('role');

        $query = Pengguna::query();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('id_pengguna', 'like', "%{$search}%")
                  ->orWhere('username', 'like', "%{$search}%")
                  ->orWhere('nama_lengkap', 'like', "%{$search}%");
            });
        }

        if ($role) {
            $query->where('role', $role);
        }

        $penggunas = $query->orderBy('id_pengguna', 'asc')
            ->paginate(10)
            ->withQueryString();

        return view('pengguna.index', compact('penggunas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $last = Pengguna::orderBy('id_pengguna', 'desc')->first();
        $num = $last ? ((int) substr($last->id_pengguna, 2)) + 1 : 1;
        $nextId = 'PG' . str_pad($num, 3, '0', STR_PAD_LEFT);

        return view('pengguna.create', compact('nextId'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_pengguna'  => ['required', 'string', 'max:5', 'unique:pengguna,id_pengguna'],
            'username'     => ['required', 'string', 'max:30', 'alpha_dash', 'unique:pengguna,username'],
            'password'     => ['required', 'string', 'min:6', 'confirmed'],
            'nama_lengkap' => ['required', 'string', 'max:50'],
            'role'         => ['required', Rule::in(['Pemilik', 'Gudang'])],
            'is_active'    => ['nullable', 'boolean'],
        ], [
            'id_pengguna.required'  => 'ID pengguna wajib diisi.',
            'id_pengguna.unique'    => 'ID pengguna sudah digunakan.',
            'username.required'     => 'Username wajib diisi.',
            'username.alpha_dash'   => 'Username hanya boleh berisi huruf, angka, tanda hubung (-), atau garis bawah (_).',
            'username.unique'       => 'Username sudah digunakan.',
            'password.required'     => 'Password wajib diisi.',
            'password.min'          => 'Password minimal 6 karakter.',
            'password.confirmed'    => 'Konfirmasi password tidak cocok.',
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'role.required'         => 'Role wajib dipilih.',
        ]);

        Pengguna::create([
            'id_pengguna'  => strtoupper($validated['id_pengguna']),
            'username'     => $validated['username'],
            'password'     => Hash::make($validated['password']),
            'nama_lengkap' => $validated['nama_lengkap'],
            'role'         => $validated['role'],
            'is_active'    => $request->boolean('is_active', true),
        ]);

        return redirect()->route('pengguna.index')
            ->with('success', 'Akun pengguna berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $pengguna = Pengguna::findOrFail($id);

        return view('pengguna.show', compact('pengguna'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $pengguna = Pengguna::findOrFail($id);

        return view('pengguna.edit', compact('pengguna'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $pengguna = Pengguna::findOrFail($id);

        $validated = $request->validate([
            'username'     => [
                'required',
                'string',
                'max:30',
                'alpha_dash',
                Rule::unique('pengguna', 'username')->ignore($pengguna->id_pengguna, 'id_pengguna'),
            ],
            'password'     => ['nullable', 'string', 'min:6', 'confirmed'],
            'nama_lengkap' => ['required', 'string', 'max:50'],
            'role'         => ['required', Rule::in(['Pemilik', 'Gudang'])],
            'is_active'    => ['nullable', 'boolean'],
        ], [
            'username.required'     => 'Username wajib diisi.',
            'username.unique'       => 'Username sudah digunakan.',
            'password.min'          => 'Password baru minimal 6 karakter.',
            'password.confirmed'    => 'Konfirmasi password baru tidak cocok.',
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'role.required'         => 'Role wajib dipilih.',
        ]);

        $data = [
            'username'     => $validated['username'],
            'nama_lengkap' => $validated['nama_lengkap'],
            'role'         => $validated['role'],
            'is_active'    => $request->boolean('is_active', $pengguna->is_active),
        ];

        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $pengguna->update($data);

        return redirect()->route('pengguna.index')
            ->with('success', 'Data akun pengguna berhasil diperbarui.');
    }

    /**
     * Toggle status aktif/nonaktif akun pengguna.
     */
    public function toggleStatus(string $id)
    {
        $pengguna = Pengguna::findOrFail($id);

        if ($pengguna->id_pengguna === Auth::id()) {
            return back()->with('error', 'Anda tidak dapat menonaktifkan akun yang sedang digunakan.');
        }

        $pengguna->update([
            'is_active' => !$pengguna->is_active,
        ]);

        return back()->with('success', 'Status akun pengguna berhasil diubah.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $pengguna = Pengguna::findOrFail($id);

        if ($pengguna->id_pengguna === Auth::id()) {
            return redirect()->route('pengguna.index')
                ->with('error', 'Anda tidak dapat menghapus akun yang sedang login.');
        }

        try {
            $pengguna->delete();

            return redirect()->route('pengguna.index')
                ->with('success', 'Akun pengguna berhasil dihapus.');
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()->route('pengguna.index')
                ->with('error', 'Akun tidak dapat dihapus karena sudah tercatat pada riwayat transaksi.');
        }
    }
}