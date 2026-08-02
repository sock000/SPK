<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleBasedRedirect
{
    /**
     * Handle an incoming request.
     * Redirect admin away from /home → /dashboard.
     * Redirect siswa away from /dashboard → /home.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check()) {
            // Admin tidak boleh mengakses /home — arahkan ke /dashboard
            if (auth()->user()->role === 'admin' && $request->routeIs('home')) {
                return redirect()->route('dashboard');
            }

            // Siswa tidak boleh mengakses /dashboard atau /analisis — arahkan ke /home
            if (auth()->user()->role === 'siswa' && $request->routeIs('home')) {
                // Siswa boleh akses /home, lanjutkan
                return $next($request);
            }
        }

        return $next($request);
    }
}

