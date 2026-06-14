<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;
use App\Services\TenantManager;

class SwitchTenantConnection
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check() && Auth::user()->role !== 'super_admin') {
            $blog = Auth::user()->blogs()->first();
            if ($blog) {
                TenantManager::switchToTenant($blog);
                app()->instance('current_blog', $blog);
            }
        }
        return $next($request);
    }
}
