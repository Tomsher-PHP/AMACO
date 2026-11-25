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
        'reading_time',
        'meta_title',
        'meta_description',
        'og_title',
        'og_description',
        'twitter_title',
        'twitter_description',
        'keywords',
    ];

    /**
     * Get formatted reading time (e.g. "3 Min Read" or "3 دقيقة للقراءة").
     * Uses manual reading_time if provided; otherwise calculates dynamically based on 200 wpm.
     */
    public function getReadingTimeAttribute(): string
    {
        $lang = app()->getLocale();
        $minutes = !empty($this->attributes['reading_time']) ? (int) $this->attributes['reading_time'] : null;

        if (!$minutes || $minutes < 1) {
            $text = strip_tags($this->getTranslation('description', $lang) ?: $this->description ?: '');
            $words = count(preg_split('/\s+/u', trim($text), -1, PREG_SPLIT_NO_EMPTY));
            $minutes = max(1, (int) ceil($words / 200));
        }

        if ($lang === 'ar') {
            return "{$minutes} دقيقة للقراءة";
        }

        return "{$minutes} Min Read";
    }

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
