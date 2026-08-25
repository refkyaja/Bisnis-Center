<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CekKasir
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        if (Auth::user()->role !== 'kasir' || !Auth::user()->aktif) {
            Auth::logout();
            return redirect()->route('login')->withErrors(['email' => 'Anda tidak memiliki hak akses kasir atau akun tidak aktif.']);
        }

        return $next($request);
    }
}
