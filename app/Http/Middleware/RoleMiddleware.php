<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth; // Mengimpor Facade Auth resmi

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string  ...$roles
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // 1. Cek apakah pengguna sudah login atau belum
        if (!Auth::check()) {
            return redirect()->route('login'); // Jika belum login, dilempar ke halaman login bawaan Breeze
        }

        /** @var \App\Models\User $user */
        $user = Auth::user();

        // 2. Cek apakah role user saat ini ada di dalam daftar route yang diizinkan
        if (!in_array($user->role, $roles)) {
            abort(403, 'Anda tidak memiliki hak akses menuju halaman ini.');
        }

        return $next($request);
    }
}
