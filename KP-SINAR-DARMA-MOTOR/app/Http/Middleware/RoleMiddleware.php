<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Memeriksa hak akses berdasarkan role pengguna.
     */
    public function handle(
        Request $request,
        Closure $next,
        ...$roles
    ): Response {

        // Memastikan pengguna sudah login.
        $user = $request->user();

        if (!$user) {
            abort(403, 'Anda tidak memiliki akses.');
        }

        // Menggabungkan seluruh role yang diizinkan.
        $allowedRoles = [];

        foreach ($roles as $role) {
            $allowedRoles = array_merge(
                $allowedRoles,
                explode(',', $role)
            );
        }

        // Membersihkan spasi pada setiap role.
        $allowedRoles = array_map(
            'trim',
            $allowedRoles
        );

        // Memeriksa apakah role pengguna termasuk
        // dalam daftar role yang diperbolehkan.
        if (!in_array($user->role, $allowedRoles, true)) {
            abort(403, 'Anda tidak memiliki akses.');
        }

        return $next($request);
    }
}