<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'title',
        'short_description',
        'description',
        'image',
        'banner_image',
        'gallery_images',
        'subsidiary_id',
        'faq_category_id',
        'status',
        'show_in_main_list',
        'sort_order',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'og_title',
        'og_description',
        'twitter_title',
        'twitter_description',
    ];

    protected $casts = [
        'status' => 'boolean',
        'show_in_main_list' => 'boolean',
    ];

    public function subsidiary()
    {
        return $this->belongsTo(SubsidiaryCompany::class, 'subsidiary_id');
    }

    public function subsidiaries()
    {
        return $this->belongsToMany(
            SubsidiaryCompany::class,
            'service_subsidiaries',
            'service_id',
            'subsidiary_company_id'
        );
    }

    public function faq_category()
    {
        return $this->belongsTo(FaqCategory::class, 'faq_category_id');
    }

    public function getFaqsListAttribute()
    {
        return $this->faq_category ? $this->faq_category->faq_list : collect();
    }

    public function getGalleryListAttribute(): array
    {
        return $this->gallery_images ? array_values(array_filter(explode(',', $this->gallery_images))) : [];
    }

    /**
     * Automatically generate slug if not supplied.
     */
    protected static function booted(): void
    {
        static::creating(function ($service) {
            if (empty($service->slug)) {
                $service->slug = static::generateUniqueSlug($service->name);
            }
        });

        static::updating(function ($service) {
            if (empty($service->slug)) {
                $service->slug = static::generateUniqueSlug(
                    $service->name,
                    $service->id
                );
            }
        });

        static::deleting(function ($service) {
            $service->service_translations()->delete();
        });
    }

    public static function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $slug = Str::slug($name);
        $originalSlug = $slug;
        $counter = 1;

        while (
            static::query()
                ->where('slug', $slug)
                ->when($ignoreId, function ($query) use ($ignoreId) {
                    $query->where('id', '!=', $ignoreId);
                })
                ->exists()
        ) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    public function subsidiaryCompany()
    {
        return $this->belongsTo(
            SubsidiaryCompany::class,
            'subsidiary_company_id'
        );
    }

    public function service_translations()
    {
        return $this->hasMany(ServiceTranslation::class);
    }

    public function getTranslation($field = '', $lang = false)
    {
        $lang = $lang ?: \Illuminate\Support\Facades\App::getLocale();
        $translation = $this->relationLoaded('service_translations')
            ? $this->service_translations->where('lang', $lang)->first()
            : $this->service_translations()->where('lang', $lang)->first();

        return ($translation != null && !empty($translation->$field)) ? $translation->$field : $this->$field;
    }
}
