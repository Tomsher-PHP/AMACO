<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BannerTranslation extends Model
{
    protected $fillable = [
        'banner_id',
        'lang',
        'name',
        'title',
        'sub_title',
        'description',
        'btn_text',
        'image',
        'mobile_image',
        'video',
        'mobile_video',
        'vimeo_url',
        'mobile_vimeo_url',
    ];

    public function banner()
    {
        return $this->belongsTo(Banner::class);
    }
}
