<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BlogTranslation extends Model
{
    protected $fillable = [
        'blog_id',
        'lang',
        'name',
        'description',
        'meta_title',
        'meta_description',
        'og_title',
        'og_description',
        'twitter_title',
        'twitter_description',
        'keywords',
    ];

    public function blog()
    {
        return $this->belongsTo(Blog::class);
    }
}
