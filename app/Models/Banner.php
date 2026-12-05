<?php

namespace App\Models;

use App\Models\Upload;
use Cache;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App;

class Banner extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'banner_type',
        'video_type',
        'image',
        'mobile_image',
        'video',
        'mobile_video',
        'vimeo_url',
        'mobile_vimeo_url',
        'title',
        'sub_title',
        'description',
        'btn_text',
        'link_type',
        'link_ref',
        'link_ref_id',
        'link',
        'status',
    ];



    public function getALink()
    {
        if ($this->link_ref == 'service' && $this->link_ref_id !== null) {
            $service = Service::find($this->link_ref_id);
            return $service ? url('/service/' . $service->slug) : '#';
        } elseif (($this->link_ref == 'subsidiary' || $this->link_ref == 'subsidiary_company') && $this->link_ref_id !== null) {
            $company = SubsidiaryCompany::find($this->link_ref_id);
            return $company ? ($company->website_url ?: url('/shares-and-investment/' . $company->slug)) : '#';
        } elseif ($this->link_ref == 'external' && $this->link !== null) {
            return $this->link;
        } elseif ($this->link_ref == 'product' && $this->link_ref_id !== null) {
            $product = Product::find($this->link_ref_id);
            return $product ? route('roducts.all', ['slug' => $product->slug]) : '#';
        } elseif ($this->link_ref == 'category' && $this->link_ref_id !== null) {
            $category = Category::find($this->link_ref_id);
            return $category ? route('roducts.all', ['category_slug' => $category->slug]) : '#';
        } else {
            return '#';
        }
    }

    public function getBannerLink()
    {
        if ($this->link_ref == 'service' && $this->link_ref_id !== null) {
            $service = Service::find($this->link_ref_id);
            return $service ? $service->slug : '#';
        } elseif (($this->link_ref == 'subsidiary' || $this->link_ref == 'subsidiary_company') && $this->link_ref_id !== null) {
            $company = SubsidiaryCompany::find($this->link_ref_id);
            return $company ? $company->slug : '#';
        } elseif ($this->link_ref == 'external' && $this->link !== null) {
            return $this->link;
        } else {
            return '#';
        }
    }

    public function getBannerSKU()
    {
        if ($this->link_ref == 'product' && $this->link_ref_id !== null) {
            $product = Product::where('id', $this->link_ref_id)->select('sku')->first();
            if($product){
                return $product->sku;
            }else{
                return '';
            }
        }
        return '';
    }

    public static function boot()
    {
        static::creating(function ($model) {
            Cache::forget('smallBanners');
            Cache::forget('ads_banners');
        });

        static::updating(function ($model) {
            Cache::forget('smallBanners');
            Cache::forget('ads_banners');
        });

        static::deleting(function ($model) {
            $model->banner_translations()->delete();
            Cache::forget('smallBanners');
            Cache::forget('ads_banners');
        });

        parent::boot();
    }

    public function banner_translations()
    {
        return $this->hasMany(BannerTranslation::class);
    }

    public function getTranslation($field = '', $lang = false)
    {
        $lang = $lang ?: (function_exists('getActiveLanguage') ? getActiveLanguage() : 'en');
        $translation = $this->relationLoaded('banner_translations')
            ? $this->banner_translations->where('lang', $lang)->first()
            : $this->banner_translations()->where('lang', $lang)->first();

        return ($translation != null && !empty($translation->$field)) ? $translation->$field : $this->$field;
    }

    public function getImage($lang = false)
    {
        return $this->getTranslation('image', $lang) ?: $this->image;
    }

    public function getMobileImage($lang = false)
    {
        return $this->getTranslation('mobile_image', $lang) ?: $this->mobile_image;
    }

    public function getVideo($lang = false)
    {
        return $this->getTranslation('video', $lang) ?: $this->video;
    }

    public function getMobileVideo($lang = false)
    {
        return $this->getTranslation('mobile_video', $lang) ?: $this->mobile_video;
    }

    public function getVideoType($lang = false)
    {
        return $this->video_type ?: 'upload';
    }

    public function getVimeoUrl($lang = false)
    {
        return $this->getTranslation('vimeo_url', $lang) ?: $this->vimeo_url;
    }

    public function getMobileVimeoUrl($lang = false)
    {
        return $this->getTranslation('mobile_vimeo_url', $lang) ?: ($this->mobile_vimeo_url ?: $this->getVimeoUrl($lang));
    }

    public function getVimeoId(?string $url = null): ?string
    {
        $target = $url ?: $this->getVimeoUrl();
        if (empty($target)) {
            return null;
        }

        if (preg_match('/(?:vimeo\.com\/(?:channels\/(?:\w+\/)?|groups\/[^\/]*\/videos\/|album\/(?:\d+\/)?video\/|video\/|)(\d+))/i', $target, $matches)) {
            return $matches[1];
        }

        if (is_numeric(trim($target))) {
            return trim($target);
        }

        return null;
    }

    public function getVimeoEmbedUrl($lang = false, $isMobile = false): ?string
    {
        $url = $isMobile ? $this->getMobileVimeoUrl($lang) : $this->getVimeoUrl($lang);
        $vimeoId = $this->getVimeoId($url);

        if (!$vimeoId) {
            return null;
        }

        return "https://player.vimeo.com/video/{$vimeoId}?autoplay=1&loop=1&muted=1&autopause=0&background=1";
    }

    public function mainImage()
    {
        return $this->hasOne(Upload::class, 'id', 'image');
    }
    public function mobileImage()
    {
        return $this->hasOne(Upload::class, 'id', 'mobile_image');
    }
    public function mainVideo()
    {
        return $this->hasOne(Upload::class, 'id', 'video');
    }
    public function mobileVideo()
    {
        return $this->hasOne(Upload::class, 'id', 'mobile_video');
    }
}
