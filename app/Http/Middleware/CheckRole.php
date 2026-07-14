<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // Cek: Kalo user belum login ATAU role user tersebut gak ada di daftar role yang diizinkan:
        if (! $request->user() || !in_array($request->user()->role, $roles)) {
            // Tolak aksesnya & kirim pesan error (403 Forbidden)
            return response()->json([
                'message'=>'Kamu Tidak Memiliki Akses ke Resource Ini',
            ], 403);
        }

        // Kalo role-nya cocok, izinkan request lanjut ke Controller
        return $next($request);
    }
}
