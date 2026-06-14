<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PublicBlogController extends Controller
{
    public function index()
    {
        $blog = app('current_blog');
        $settings = $blog->settings;
        
        // El TenantScope NO se aplica automáticamente al usar $blog->posts() si no estamos autenticados?
        // Sí se aplica, pero con el blog_id correcto. 
        $posts = $blog->posts()->where('is_published', true)->latest()->paginate(10);
        
        return view('public.index', compact('blog', 'settings', 'posts'));
    }

    public function show($subdomain, $slug)
    {
        $blog = app('current_blog');
        $settings = $blog->settings;
        
        $post = $blog->posts()->where('slug', $slug)->where('is_published', true)->firstOrFail();
        
        return view('public.show', compact('blog', 'settings', 'post'));
    }
}
