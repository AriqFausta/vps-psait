<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class LogAuthRequests
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        // Log incoming auth requests
        if ($request->is('api/auth/*')) {
            Log::channel('auth')->info('Auth Request', [
                'method' => $request->method(),
                'endpoint' => $request->path(),
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'email' => $request->input('email') ? 'provided' : 'none',
                'timestamp' => now()
            ]);
        }

        $response = $next($request);

        // Log response
        if ($request->is('api/auth/*')) {
            Log::channel('auth')->info('Auth Response', [
                'endpoint' => $request->path(),
                'status' => $response->status(),
                'timestamp' => now()
            ]);
        }

        return $response;
    }
}
