<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        // jika belum login → redirect login
        if (!Auth::check()) {
            return redirect('/login');
        }

        // jika login tapi bukan admin → redirect home
        if (Auth::user()->role !== 'admin') {
            return redirect('/home')->with('error', 'Anda tidak memiliki akses ke halaman admin.');
        }

        return $next($request);
    }
}
