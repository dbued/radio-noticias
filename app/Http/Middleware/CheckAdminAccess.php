<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckAdminAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            if ($request->is('admin/login') || $request->is('admin/authenticate')) {
                return $next($request);
            }
            return redirect()->route('admin.login');
        }
        
        return $next($request);
    }
}
