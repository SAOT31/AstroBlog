<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Post extends Model
{
    protected $connection = 'tenant';

    protected $fillable = ['blog_id', 'category_id', 'title', 'slug', 'content', 'cover_image_path', 'is_published'];

    public function blog()
    {
        return $this->belongsTo(Blog::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
