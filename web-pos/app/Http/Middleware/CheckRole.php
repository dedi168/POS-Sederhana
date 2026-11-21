<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!auth()->check()) {
            return redirect('/login');
        }

        $user = auth()->user();

        // Jika role user termasuk dalam daftar yang diizinkan
        if (in_array($user->role, $roles)) {
            return $next($request);
        }

        // Jika kasir mencoba akses menu terlarang, arahkan kembali ke menu kasir
        if ($user->role === 'kasir') {
            return redirect()->route('transactions.index')->with('error', 'Akses ditolak! Anda hanya dapat mengakses menu Kasir dan Pembelian.');
        }

        abort(403, 'Unauthorized action.');
    }
}
