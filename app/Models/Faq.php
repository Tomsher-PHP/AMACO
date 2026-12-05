<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    use HasFactory;

    protected $fillable = [
        'faq_category_id',
        'question',
        'answer',
        'is_active',
        'sort_order',
    ];

    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($faq) {
            $faq->faq_translations()->delete();
        });
    }

    public function getTranslation($field = '', $lang = null)
    {
        $lang = $lang ?: app()->getLocale();
        $translations = $this->relationLoaded('faq_translations')
            ? $this->faq_translations
            : $this->faq_translations()->get();

        $translation = $translations->where('lang', $lang)->first();

        if ($translation && !empty($translation->$field)) {
            return $translation->$field;
        }

        return $this->$field;
    }

    public function faq_translations()
    {
        return $this->hasMany(FaqTranslation::class);
    }

    public function faq_category()
    {
        return $this->belongsTo(FaqCategory::class);
    }
}
