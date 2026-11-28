<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LoginCheck
{
    public function handle(Request $request, Closure $next): Response
    {
        if (session()->has('userId')) {
            return redirect('/dashboard');
        }
        
        return $next($request);
    }
}