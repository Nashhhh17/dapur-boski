<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class IsAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
{
    // Cek apakah dia Admin? (Pastikan di database kolomnya 'role', isinya 'admin')
    if (auth()->check() && auth()->user()->role === 'admin') {
        return $next($request); // Silakan masuk bos
    }

    // Kalau User biasa, tendang ke halaman depan (Landing Page)
    return redirect('/'); 
}
}