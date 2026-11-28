<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class CheckProductAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        Log::info('CheckProductAccess middleware ran', [
            'url' => $request->fullUrl(),
            'ip' => $request->ip(),
        ]);

        if ($request->query('key') !== 'week07') {
            abort(403, 'Access denied. Missing or invalid key.');
        }

        return $next($request);
    }
}