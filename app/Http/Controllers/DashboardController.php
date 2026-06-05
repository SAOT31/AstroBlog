<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Blog;
use App\Models\BlogSetting;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $blog = $user->blogs()->first();

        if (!$blog) {
            return view('dashboard.create_blog');
        }

        $postsCount = $blog->posts()->count();
        return view('dashboard.index', compact('blog', 'postsCount'));
    }

    public function storeBlog(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'subdomain' => 'required|string|max:50|unique:blogs,subdomain|regex:/^[a-z0-9\-]+$/i',
        ]);

        $blog = Auth::user()->blogs()->create([
            'name' => $request->input('name'),
            'subdomain' => strtolower($request->input('subdomain')),
            'is_active' => true,
        ]);

        BlogSetting::create([
            'blog_id' => $blog->id,
            'primary_color' => '#3b82f6',
            'font_family' => 'Inter',
            'author_bio' => '¡Hola! Bienvenido a mi nuevo blog.',
        ]);

        return redirect()->route('dashboard')->with('success', 'Blog creado exitosamente.');
    }
}
