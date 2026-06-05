<?php

namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use Illuminate\Support\Facades\Auth;

class TenantScope implements Scope
{
    public function apply(Builder $builder, Model $model): void
    {
        if (app()->bound('current_blog')) {
            $builder->where('blog_id', app('current_blog')->id);
            return;
        }

        if (Auth::check() && Auth::user()->role !== 'super_admin') {
            $blog = Auth::user()->blogs()->first();
            if ($blog) {
                $builder->where('blog_id', $blog->id);
            }
        }
    }
}
