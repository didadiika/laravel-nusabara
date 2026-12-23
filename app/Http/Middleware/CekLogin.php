<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Halaman hanya untuk user yang sudah login (session "authenticated"). */
class CekLogin
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->session()->get('authenticated') != true) {
            return redirect('login');
        }

        return $next($request);
    }
}
