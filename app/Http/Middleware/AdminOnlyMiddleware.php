<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/**
 * Membatasi rute tertentu hanya untuk role "admin".
 * Petugas tetap bisa memakai dashboard, usulan buku, peminjaman, dan ulasan.
 */
class AdminOnlyMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        if (!auth()->user()->isAdmin()) {
            return redirect()->route('admin.dashboard')->with('error', 'Halaman ini hanya untuk admin.');
        }

        return $next($request);
    }
}
