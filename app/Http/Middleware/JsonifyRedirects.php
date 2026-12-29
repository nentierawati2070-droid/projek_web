<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Form admin yang dikirim lewat fetch/XHR (Accept: application/json) tidak perlu mengikuti redirect:
 * controller tetap menulis `back()->with('success', ...)`, middleware ini mengubahnya jadi JSON.
 */
class JsonifyRedirects
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if ($request->expectsJson() && $response instanceof RedirectResponse) {
            return response()->json([
                'ok' => true,
                'message' => $request->session()->pull('success') ?? $request->session()->pull('status', 'Tersimpan.'),
                'redirect' => $response->getTargetUrl(),
            ]);
        }

        return $response;
    }
}
