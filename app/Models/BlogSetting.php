<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class BlogSetting extends Model
{
    protected $connection = 'tenant';

    protected $fillable = [
        'blog_id',
        'primary_color',
        'bg_color',
        'text_color',
        'accent_color',
        'font_family',
        'author_bio',
        'logo_path',
        'avatar_path'
    ];

    public function blog()
    {
        return $this->belongsTo(Blog::class);
    }
}
