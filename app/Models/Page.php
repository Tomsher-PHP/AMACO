<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App;

class Page extends Model
{
    protected $fillable = [
        'slug', 'status', 'type', 'page_key', 'data'
    ];

    /**
     * Get content value with automatic Arabic translation support.
     * When locale is Arabic ('ar' or 'ae'), it checks for 'ar_' . $key first,
     * then falls back to $key.
     *
     * @param string $key
     * @param string|null $lang
     * @return mixed
     */
    public function getContent($key, $lang = null)
    {
        $lang = $lang ?: App::getLocale();
        $settings = json_decode($this->data, true) ?: [];

        if (in_array(strtolower($lang), ['ar', 'ae'])) {
            if (!empty($settings['ar_' . $key])) {
                return $settings['ar_' . $key];
            }
        }

        return $settings[$key] ?? null;
    }

    /**
     * Alias for getContent()
     *
     * @param string $key
     * @param string|null $lang
     * @return mixed
     */
    public function getData($key, $lang = null)
    {
        return $this->getContent($key, $lang);
    }

    /**
     * Legacy helper used across views - now reads dynamically from $this->data.
     *
     * @param string $field
     * @param string|false $lang
     * @return mixed
     */
    public function getTranslation($field = '', $lang = false)
    {
        $lang = $lang == false ? App::getLocale() : $lang;
        return $this->getContent($field, $lang) ?? ($this->$field ?? null);
    }
}
