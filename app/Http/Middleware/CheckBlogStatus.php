<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Blog;

class CheckBlogStatus
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $subdomain = $request->route('subdomain');
        
        if (!$subdomain) {
            abort(404);
        }

        $blog = Blog::where('subdomain', $subdomain)->first();

        if (!$blog || !$blog->is_active) {
            abort(404, 'Blog not found or inactive.');
        }

        // Switch connection to tenant database
        \App\Services\TenantManager::switchToTenant($blog);

        // Store the active blog in the container for easy access anywhere
        app()->instance('current_blog', $blog);

        return $next($request);
    }
}
