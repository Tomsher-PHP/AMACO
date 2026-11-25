<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FaqCategoryTranslation extends Model
{
    protected $fillable = [
        'faq_category_id',
        'lang',
        'name',
    ];

    public function faq_category()
    {
        return $this->belongsTo(FaqCategory::class);
    }
}
