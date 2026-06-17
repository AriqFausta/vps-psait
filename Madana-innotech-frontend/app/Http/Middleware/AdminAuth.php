<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AdminAuth
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        // Get token key dari config
        $tokenKey = config('api.session.token_key');
        $expiresKey = config('api.session.expires_key');

        // Check if token exists in session
        $token = session($tokenKey);

        if (!$token) {
            return redirect()->route('admin.login')
                ->with('message', 'Silakan login terlebih dahulu.');
        }

        // Check if token has expired
        $expiresAt = session($expiresKey);
        
        if ($expiresAt && Carbon::now()->isAfter($expiresAt)) {
            // Token expired, clear session
            session()->forget([$tokenKey, config('api.session.user_key'), $expiresKey]);
            
            return redirect()->route('admin.login')
                ->with('message', 'Sesi Anda telah berakhir. Silakan login kembali.');
        }

        return $next($request);
    }
}

