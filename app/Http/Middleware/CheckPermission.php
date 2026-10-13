<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckPermission
{
    public function handle(Request $request, Closure $next)
    {
        if (!session()->has('userId')) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['status' => 401, 'message' => 'Unauthenticated.'], 401);
            }
            return redirect()->route('login');
        }

        $routeName = $request->route()->getName();
        
        $publicRoutes = ['dashboard', 'logout', 'unauthorized']; 
        
        if (in_array($routeName, $publicRoutes) || !$routeName) {
            return $next($request);
        }

        if (!hasPermission($routeName)) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['status' => 403, 'message' => 'Unauthorized Access!'], 403);
            }
            
            return redirect()->route('unauthorized');
        }

        return $next($request);
    }
}