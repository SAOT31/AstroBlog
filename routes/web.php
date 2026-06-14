<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\PublicBlogController;
use App\Http\Controllers\BlogSettingController;
use App\Http\Controllers\SuperAdminController;
use App\Http\Controllers\CategoryController;
use Illuminate\Support\Facades\Route;

// Tenant (Public Blog) Routes
Route::domain('{subdomain}.localhost')->middleware('check.blog.status')->group(function () {
    Route::get('/', [PublicBlogController::class, 'index'])->name('public.blog.index');
    Route::get('/post/{slug}', [PublicBlogController::class, 'show'])->name('public.blog.post.show');
});

// Central Platform Routes
Route::domain('localhost')->group(function () {
    Route::get('/', function () {
        return view('welcome');
    });

    Route::middleware(['auth', 'verified'])->group(function () {
        // Super Admin Dashboard & Moderation
        Route::get('/admin', [SuperAdminController::class, 'index'])->name('admin.dashboard');
        Route::post('/admin/blogs/{blog}/toggle', [SuperAdminController::class, 'toggleStatus'])->name('admin.blogs.toggle');
        Route::delete('/admin/blogs/{blog}', [SuperAdminController::class, 'destroy'])->name('admin.blogs.destroy');

        // Blogger routes (wrapped with switch.tenant to automatically connect to correct database)
        Route::middleware(['switch.tenant'])->group(function () {
            Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
            Route::post('/dashboard/blog', [DashboardController::class, 'storeBlog'])->name('dashboard.blog.store');
            
            Route::resource('posts', PostController::class);
            Route::resource('categories', CategoryController::class);
            
            Route::get('/settings', [BlogSettingController::class, 'edit'])->name('settings.edit');
            Route::patch('/settings', [BlogSettingController::class, 'update'])->name('settings.update');
        });

        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    });

    Route::get('/logout', [App\Http\Controllers\Auth\AuthenticatedSessionController::class, 'destroy'])->name('logout.get');

    require __DIR__.'/auth.php';
});

// Ruta global de escape para servir imágenes sin necesidad de enlace simbólico (storage:link)
Route::get('storage/{path}', function ($path) {
    $filePath = storage_path('app/public/' . $path);
    if (!file_exists($filePath)) {
        abort(404);
    }
    return response()->file($filePath);
})->where('path', '.*');
