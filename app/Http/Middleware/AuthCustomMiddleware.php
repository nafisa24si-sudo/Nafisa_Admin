<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AuthCustomMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!session()->has('username')) {
            return redirect()->route('auth.login.form')->with('error', 'Silakan login terlebih dahulu!');
        }
        
        return $next($request);
    }
}