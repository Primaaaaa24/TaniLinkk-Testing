<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckAuth
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if auth token exists in session
        if (!session()->has('auth_token')) {
            // If AJAX request, return JSON
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'message' => 'Unauthenticated',
                    'redirect' => route('login')
                ], 401);
            }
            
            // Otherwise redirect to login
            return redirect()->route('login')
                ->withErrors(['error' => 'Silakan login terlebih dahulu']);
        }

        return $next($request);
    }
}
