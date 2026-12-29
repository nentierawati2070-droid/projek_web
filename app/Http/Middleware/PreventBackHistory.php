<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse; // Pastikan namespace ini ada

class PreventBackHistory
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        // Jangan terapkan header cache-control jika respons berupa streaming file (unduhan)
        if ($response instanceof StreamedResponse) {
            return $response;
        }

        // Terapkan header pencegah back history hanya untuk respons biasa
        return $response->header('Cache-Control', 'nocache, no-store, max-age=0, must-revalidate')
                        ->header('Pragma', 'no-cache')
                        ->header('Expires', 'Sat, 01 Jan 1990 00:00:00 GMT');
    }
}
