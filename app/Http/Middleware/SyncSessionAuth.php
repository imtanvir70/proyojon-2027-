<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class SyncSessionAuth
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (session()->has('user_id') && !Auth::check()) {
            Auth::loginUsingId(session('user_id'));
        } elseif (Auth::check() && !session()->has('user_id')) {
            session(['user_id' => Auth::id()]);
        }

        return $next($request);
    }
}

