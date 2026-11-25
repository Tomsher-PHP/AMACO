<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Blog extends Model
{
    protected $fillable = [
        'slug',
        'name',
        'description',
        'image',
        'status',
        'blog_date',
        'meta_title',
        'meta_description',
        'og_title',
        'og_description',
        'twitter_title',
        'twitter_description',
        'keywords',
    ];

    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($blog) {
            $blog->blog_translations()->delete();
        });
    }

    public function getTranslation($field = '', $lang = null)
    {
        $lang = $lang ?: app()->getLocale();
        $translations = $this->relationLoaded('blog_translations')
            ? $this->blog_translations
            : $this->blog_translations()->get();

        $translation = $translations->where('lang', $lang)->first();

        if ($translation && !empty($translation->$field)) {
            return $translation->$field;
        }

        return $this->$field;
    }

    public function blog_translations()
    {
        return $this->hasMany(BlogTranslation::class);
    }

    /**
     * Generate unique slug from string.
     */
    public static function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name, '-');
        $base = !empty($base) ? strtolower($base) : 'news-' . time();
        $slug = $base;
        $counter = 1;

        while (
            static::query()
                ->where('slug', $slug)
                ->when($ignoreId, fn($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
