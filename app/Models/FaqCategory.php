<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FaqCategory extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug', 'is_active', 'sort_order'];

    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($category) {
            $category->faq_category_translations()->delete();
            $category->faqs()->delete();
        });
    }

    public function getTranslation($field = '', $lang = null)
    {
        $lang = $lang ?: app()->getLocale();
        $translations = $this->relationLoaded('faq_category_translations')
            ? $this->faq_category_translations
            : $this->faq_category_translations()->get();

        $translation = $translations->where('lang', $lang)->first();

        if ($translation && !empty($translation->$field)) {
            return $translation->$field;
        }

        return $this->$field;
    }

    public function faq_category_translations()
    {
        return $this->hasMany(FaqCategoryTranslation::class);
    }

    public function faqs()
    {
        return $this->hasMany(Faq::class);
    }

    public function faq_list()
    {
        return $this->hasMany(Faq::class)
            ->with('faq_translations')
            ->where('is_active', 1)
            ->orderBy('sort_order', 'ASC');
    }

    public function services()
    {
        return $this->hasMany(Service::class);
    }
}
