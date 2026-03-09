<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class MitraMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::guard('mitra')->check()) {
            return redirect()->route('mitra.login')->with('error', 'Please login to access mitra area.');
        }

        $mitra = Auth::guard('mitra')->user();

        if ($mitra->status !== 'approved') {
            Auth::guard('mitra')->logout();
            return redirect()->route('mitra.login')->with('error', 'Your account is pending approval.');
        }

        return $next($request);
    }
}
