<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    protected $connection = 'mysql';
    protected $fillable = ['user_id', 'name', 'subdomain', 'is_active'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function settings()
    {
        return $this->hasOne(BlogSetting::class);
    }

    public function posts()
    {
        return $this->hasMany(Post::class);
    }
}
