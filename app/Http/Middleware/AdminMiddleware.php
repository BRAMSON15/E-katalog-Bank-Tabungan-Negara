<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        if (!auth()->user()->isAdmin()) {
            return redirect()->route('user.katalog')->with('error', 'Akses ditolak. Halaman tersebut hanya bisa diakses oleh Admin.');
        }

        return $next($request);
    }
}   
