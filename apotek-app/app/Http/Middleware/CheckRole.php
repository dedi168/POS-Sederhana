<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // Cek apakah user memiliki salah satu role yang diizinkan
        $userRole = optional(auth()->user()->employee)->role;

        if (in_array($userRole, $roles)) {
            return $next($request);
        }

        // Jika tidak punya akses, lempar ke halaman 403 atau redirect dengan pesan error
        abort(403, 'Anda tidak memiliki hak akses ke halaman ini.');
    }
}
