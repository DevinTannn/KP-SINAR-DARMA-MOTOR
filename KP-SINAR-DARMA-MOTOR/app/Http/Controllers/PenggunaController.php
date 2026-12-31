<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Database\QueryException;

class PenggunaController extends Controller
{
    /**
     * Menampilkan daftar pengguna.
     */
    public function index(Request $request)
    {
        $penggunas = Pengguna::query()
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = trim($request->search);

                $query->where(function ($q) use ($search) {
                    $q->where('id_pengguna', 'like', "%{$search}%")
                        ->orWhere('username', 'like', "%{$search}%")
                        ->orWhere('nama_lengkap', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('role'), function ($query) use ($request) {
                $query->where('role', $request->role);
            })
            ->orderBy('id_pengguna', 'asc')
            ->paginate(10)
            ->withQueryString();

        return view('pengguna.index', compact('penggunas'));
    }

    /**
     * Menampilkan form tambah pengguna.
     */
    public function create()
    {
        $last = Pengguna::query()
            ->where('id_pengguna', 'like', 'PG%')
            ->orderByRaw('CAST(SUBSTRING(id_pengguna, 3) AS UNSIGNED) DESC')
            ->first();

        $num = $last
            ? ((int) substr($last->id_pengguna, 2)) + 1
            : 1;

        $nextId = 'PG' . str_pad($num, 4, '0', STR_PAD_LEFT);

        return view('pengguna.create', compact('nextId'));
    }

    /**
     * Menyimpan pengguna baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_pengguna' => [
                'required',
                'string',
                'size:6',
                'regex:/^PG[0-9]{4}$/',
                'unique:pengguna,id_pengguna',
            ],
            'username' => [
                'required',
                'string',
                'max:50',
                'alpha_dash',
                'unique:pengguna,username',
            ],
            'password' => [
                'required',
                'string',
                'min:6',
                'confirmed',
            ],
            'nama_lengkap' => [
                'required',
                'string',
                'max:100',
            ],
            'role' => [
                'required',
                Rule::in(['Pemilik', 'Gudang']),
            ],
            'is_active' => [
                'nullable',
                'boolean',
            ],
        ], [
            'id_pengguna.required' => 'ID pengguna wajib diisi.',
            'id_pengguna.size' => 'ID pengguna harus terdiri dari 6 karakter.',
            'id_pengguna.regex' => 'Format ID pengguna harus seperti PG0001.',
            'id_pengguna.unique' => 'ID pengguna sudah digunakan.',
            'username.required' => 'Username wajib diisi.',
            'username.alpha_dash' => 'Username hanya boleh berisi huruf, angka, tanda hubung (-), atau garis bawah (_).',
            'username.unique' => 'Username sudah digunakan.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'role.required' => 'Role wajib dipilih.',
            'role.in' => 'Role yang dipilih tidak valid.',
        ]);

        Pengguna::create([
            'id_pengguna' => strtoupper($validated['id_pengguna']),
            'username' => $validated['username'],
            'password' => Hash::make($validated['password']),
            'nama_lengkap' => $validated['nama_lengkap'],
            'role' => $validated['role'],
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()
            ->route('pengguna.index')
            ->with('success', 'Akun pengguna berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail pengguna.
     */
    public function show(string $id)
    {
        $pengguna = Pengguna::findOrFail($id);

        return view('pengguna.show', compact('pengguna'));
    }

    /**
     * Menampilkan form edit pengguna.
     */
    public function edit(string $id)
    {
        $pengguna = Pengguna::findOrFail($id);

        return view('pengguna.edit', compact('pengguna'));
    }

    /**
     * Memperbarui data pengguna.
     */
    public function update(Request $request, string $id)
    {
        $pengguna = Pengguna::findOrFail($id);

        $validated = $request->validate([
            'username' => [
                'required',
                'string',
                'max:50',
                'alpha_dash',
                Rule::unique('pengguna', 'username')
                    ->ignore($pengguna->id_pengguna, 'id_pengguna'),
            ],
            'password' => [
                'nullable',
                'string',
                'min:6',
                'confirmed',
            ],
            'nama_lengkap' => [
                'required',
                'string',
                'max:100',
            ],
            'role' => [
                'required',
                Rule::in(['Pemilik', 'Gudang']),
            ],
            'is_active' => [
                'nullable',
                'boolean',
            ],
        ], [
            'username.required' => 'Username wajib diisi.',
            'username.alpha_dash' => 'Username hanya boleh berisi huruf, angka, tanda hubung (-), atau garis bawah (_).',
            'username.unique' => 'Username sudah digunakan.',
            'password.min' => 'Password baru minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'role.required' => 'Role wajib dipilih.',
            'role.in' => 'Role yang dipilih tidak valid.',
        ]);

        $isActive = $request->boolean('is_active');

        // Mencegah akun sendiri dinonaktifkan.
        if (
            $pengguna->id_pengguna === Auth::id()
            && !$isActive
        ) {
            return back()
                ->withInput()
                ->with('error', 'Anda tidak dapat menonaktifkan akun yang sedang digunakan.');
        }

        $data = [
            'username' => $validated['username'],
            'nama_lengkap' => $validated['nama_lengkap'],
            'role' => $validated['role'],
            'is_active' => $isActive,
        ];

        // Password hanya diperbarui jika diisi.
        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $pengguna->update($data);

        return redirect()
            ->route('pengguna.index')
            ->with('success', 'Data akun pengguna berhasil diperbarui.');
    }

    /**
     * Mengubah status aktif/nonaktif pengguna.
     */
    public function toggleStatus(string $id)
    {
        $pengguna = Pengguna::findOrFail($id);

        if ($pengguna->id_pengguna === Auth::id()) {
            return back()->with(
                'error',
                'Anda tidak dapat menonaktifkan akun yang sedang digunakan.'
            );
        }

        $pengguna->update([
            'is_active' => !$pengguna->is_active,
        ]);

        $status = $pengguna->is_active
            ? 'diaktifkan'
            : 'dinonaktifkan';

        return back()->with(
            'success',
            "Akun pengguna berhasil {$status}."
        );
    }

    /**
     * Menghapus pengguna.
     */
    public function destroy(string $id)
    {
        $pengguna = Pengguna::findOrFail($id);

        if ($pengguna->id_pengguna === Auth::id()) {
            return redirect()
                ->route('pengguna.index')
                ->with('error', 'Anda tidak dapat menghapus akun yang sedang login.');
        }

        try {
            $pengguna->delete();

            return redirect()
                ->route('pengguna.index')
                ->with('success', 'Akun pengguna berhasil dihapus.');
        } catch (QueryException $e) {
            return redirect()
                ->route('pengguna.index')
                ->with(
                    'error',
                    'Akun tidak dapat dihapus karena sudah tercatat pada riwayat transaksi.'
                );
        }
    }
}