<?php

namespace App\Models\Traits;

use App\Models\Scopes\TenantScope;
use Illuminate\Support\Facades\Auth;

trait Tenantable
{
    protected static function bootTenantable()
    {
        static::addGlobalScope(new TenantScope);

        static::creating(function ($model) {
            if (!$model->blog_id) {
                if (app()->bound('current_blog')) {
                    $model->blog_id = app('current_blog')->id;
                } elseif (Auth::check() && Auth::user()->role !== 'super_admin') {
                    $blog = Auth::user()->blogs()->first();
                    if ($blog) {
                        $model->blog_id = $blog->id;
                    }
                }
            }
        });
    }
}
