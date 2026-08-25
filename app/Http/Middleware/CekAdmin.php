<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CekAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        if (Auth::user()->role !== 'admin' || !Auth::user()->aktif) {
            Auth::logout();
            return redirect()->route('login')->withErrors(['email' => 'Anda tidak memiliki hak akses admin atau akun tidak aktif.']);
        }

        return $next($request);
    }
}
