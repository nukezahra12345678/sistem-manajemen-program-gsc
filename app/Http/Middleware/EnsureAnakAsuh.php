<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAnakAsuh
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user() || ! $request->user()->isAnakAsuh()) {
            abort(403, 'Akses ditolak. Halaman ini khusus diperuntukkan bagi santri/anak asuh atau wali.');
        }

        return $next($request);
    }
}

