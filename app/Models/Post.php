<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\Tenantable;

class Post extends Model
{
    use Tenantable;

    protected $fillable = ['blog_id', 'title', 'slug', 'content', 'cover_image_path', 'is_published'];

    public function blog()
    {
        return $this->belongsTo(Blog::class);
    }
}
