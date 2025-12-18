<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserHasStore
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        // Kalau belum login atau belum punya store, lempar keluar
        if (! $user || ! $user->store()->exists()) {
            return redirect()
                ->route('company')
                ->with('error', 'Kamu harus punya toko dulu untuk mengakses halaman seller.');
        }

        return $next($request);
    }
}
