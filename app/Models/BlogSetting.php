<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Traits\Tenantable;

class BlogSetting extends Model
{
    use Tenantable;

    protected $fillable = ['blog_id', 'primary_color', 'font_family', 'author_bio', 'logo_path'];

    public function blog()
    {
        return $this->belongsTo(Blog::class);
    }
}
