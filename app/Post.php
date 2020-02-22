<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasRobots;

    protected $table = 'posts';
    protected $guarded = ['id'];
    protected $casts = [
        'id' => 'integer',
        'robots_noindex' => 'boolean',
        'robots_nofollow' => 'boolean',
        'category_id' => 'integer',
    ];

    public function getUrlAttribute()
    {
        return url('/blog/' . ltrim($this->attributes['slug'], '/'));
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
