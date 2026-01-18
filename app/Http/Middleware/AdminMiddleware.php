<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Cek apakah pengguna sudah login Dan memiliki peran 'Admin' 
if (Auth::check() && Auth::user()->role == 'admin') { 
// Jika ya, izinkan untuk melanjutkan ke halaman tujuan 
return $next($request); 
} 
// Jika tidak, paksa logout dan arahkan ke halaman login dengan pesan error 
Auth::logout(); 
return redirect()->route('login')->withErrors(['email' => 'Anda tidak memiliki 
hak akses untuk halaman ini.']);
    }
}
