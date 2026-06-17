<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureFilamentAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->guest(route('login'));
        }

        if (Auth::user()->role !== 'admin') {
            Auth::logout();

            return redirect()->route('login')->withErrors([
                'email' => 'Hanya admin dapat mengakses halaman admin.',
            ]);
        }

        return $next($request);
    }
}
