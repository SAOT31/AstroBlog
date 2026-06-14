<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Blog;
use App\Models\User;
use App\Models\Post;
use App\Services\TenantManager;
use Illuminate\Support\Facades\Auth;

class SuperAdminController extends Controller
{
    public function index()
    {
        if (Auth::user()->role !== 'super_admin') {
            abort(403, 'Unauthorized access.');
        }

        $blogs = Blog::with('user')->get();
        $totalBlogs = $blogs->count();
        $totalUsers = User::where('role', 'blogger')->count();
        
        $totalPosts = 0;
        foreach ($blogs as $blog) {
            try {
                TenantManager::switchToTenant($blog);
                $totalPosts += Post::count();
            } catch (\Exception $e) {
                // Ignore if DB does not exist
            }
        }

        return view('admin.index', compact('blogs', 'totalBlogs', 'totalUsers', 'totalPosts'));
    }

    public function toggleStatus(Blog $blog)
    {
        if (Auth::user()->role !== 'super_admin') {
            abort(403, 'Acceso no autorizado.');
        }

        $blog->update([
            'is_active' => !$blog->is_active
        ]);

        $status = $blog->is_active ? 'activated' : 'deactivated';
        return redirect()->route('admin.dashboard')->with('success', "Blog '{$blog->name}' has been {$status} successfully.");
    }

    public function destroy(Blog $blog)
    {
        if (Auth::user()->role !== 'super_admin') {
            abort(403, 'Acceso no autorizado.');
        }

        $dbName = TenantManager::getTenantDatabaseName($blog->id);
        
        try {
            \Illuminate\Support\Facades\DB::connection('mysql')->statement("DROP DATABASE IF EXISTS `{$dbName}`");
        } catch (\Exception $e) {
            // Ignore if DB drop fails
        }

        $blog->delete();

        return redirect()->route('admin.dashboard')->with('success', "The blog and its database have been deleted successfully.");
    }
}
