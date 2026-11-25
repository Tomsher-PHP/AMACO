<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App;

class Blog extends Model
{

  protected $fillable = ['slug', 'name', 'description', 'image', 'status', 'blog_date', 'meta_title', 'meta_description', 'og_title', 'og_description', 'twitter_title', 'twitter_description', 'keywords'];

  public function getTranslation($field = '', $lang = false)
  {
      $lang = $lang ?: App::getLocale();
      $translation = $this->blog_translations->where('lang', $lang)->first();
      return $translation != null ? $translation->$field : $this->$field;
  }

  public function blog_translations()
  {
      return $this->hasMany(BlogTranslation::class);
  }

}
