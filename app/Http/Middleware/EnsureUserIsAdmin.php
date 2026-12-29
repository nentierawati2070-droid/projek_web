<?php

namespace App\Http\Middleware;

use App\Models\Admin;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Semua baris di tabel `admins` adalah admin, jadi cukup memastikan pengguna yang login
 * benar-benar akun Admin. Selain itu: JSON -> 403, halaman web -> keluar + kembali ke login.
 */
class EnsureUserIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user() instanceof Admin && $request->user()->isApproved()) {
            return $next($request);
        }

        if ($request->expectsJson()) {
            abort(403);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')
            ->with('status', 'Akun ini tidak punya akses ke panel admin.');
    }
}
