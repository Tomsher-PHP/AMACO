<?php

use App\Models\BusinessSetting;
use App\Utility\CategoryUtility;
use App\Models\ProductAttributes;
use App\Models\Service;
use App\Models\Page;
use App\Models\Wishlist;

use App\Models\RecentlyViewedProduct;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Request;
use App\Notifications\CommonNotification;
// use DB;

function is_active($route, $output = 'menu-active') {
    if (is_array($route)) {
        return in_array(Route::currentRouteName(), $route) ? $output : '';
    }
    return Route::currentRouteName() === $route ? $output : '';
}

function getBannerUrl($banner)
{
     switch ($banner->link_type) {
        case 'external':
            $url = $banner->link;
            break;
        default:
            $url = '#';
    }

    return $url;
}


if (!function_exists('getBaseURL')) {
    function getBaseURL()
    {
        $root = '//' . $_SERVER['HTTP_HOST'];
        $root .= str_replace(basename($_SERVER['SCRIPT_NAME']), '', $_SERVER['SCRIPT_NAME']);

        return $root;
    }
}


if (!function_exists('getFileBaseURL')) {
    function getFileBaseURL()
    {
        if (env('FILESYSTEM_DRIVER') == 's3') {
            return env('AWS_URL') . '/';
        } else {
            return app('url')->asset('storage') . '/';
            // return getBaseURL();
        }
    }
}


if (!function_exists('get_setting')) {
    function get_setting($key, $default = null, $lang = null)
    {
        $lang = $lang ?: (function_exists('getActiveLanguage') ? getActiveLanguage() : 'en');

        // 1. Check cached settings for requested language
        $settings = Cache::remember('business_settings_' . $lang, 86400, function () use ($lang) {
            $specific = BusinessSetting::where('lang', $lang)->pluck('value', 'type')->toArray();
            $general = BusinessSetting::whereNull('lang')->orWhere('lang', '')->pluck('value', 'type')->toArray();
            return array_merge($general, $specific);
        });

        if ($lang === 'ar' && isset($settings['ar_' . $key]) && $settings['ar_' . $key] !== null && $settings['ar_' . $key] !== '') {
            return $settings['ar_' . $key];
        }

        if (isset($settings[$key]) && $settings[$key] !== null && $settings[$key] !== '') {
            return $settings[$key];
        }

        // 2. Fallback to English if requested language value is missing
        if ($lang !== 'en') {
            $enSettings = Cache::remember('business_settings_en', 86400, function () {
                $specific = BusinessSetting::where('lang', 'en')->pluck('value', 'type')->toArray();
                $general = BusinessSetting::whereNull('lang')->orWhere('lang', '')->pluck('value', 'type')->toArray();
                return array_merge($general, $specific);
            });

            if (isset($enSettings[$key]) && $enSettings[$key] !== null && $enSettings[$key] !== '') {
                return $enSettings[$key];
            }
        }

        // 3. Fallback to legacy un-languaged settings cache
        $legacy = Cache::remember('business_settings', 86400, function () {
            return BusinessSetting::pluck('value', 'type')->toArray();
        });

        if ($lang === 'ar' && isset($legacy['ar_' . $key]) && $legacy['ar_' . $key] !== null && $legacy['ar_' . $key] !== '') {
            return $legacy['ar_' . $key];
        }

        return $legacy[$key] ?? $default;
    }
}

if (!function_exists('frontend_label')) {
    /**
     * Get a localized frontend label with fallback.
     *
     * @param string $key
     * @param string|null $default
     * @param string|null $lang
     * @return string
     */
    function frontend_label(string $key, ?string $default = null, ?string $lang = null): string
    {
        $lang = $lang ?: (function_exists('getActiveLanguage') ? getActiveLanguage() : 'en');
        $settingKey = 'fl_' . $key;

        // Check if value is saved in database
        $value = get_setting($settingKey, null, $lang);

        if ($value !== null && $value !== '') {
            return (string) $value;
        }

        // Check configured defaults in config/frontend_labels.php
        $configured = config('frontend_labels.' . $key);
        if (is_array($configured)) {
            if ($lang === 'ar') {
                $valAr = $configured['ar'] ?? $configured['default_ar'] ?? null;
                if (!empty($valAr)) {
                    return (string) $valAr;
                }
            }
            $valEn = $configured['en'] ?? $configured['default_en'] ?? null;
            if (!empty($valEn)) {
                return (string) $valEn;
            }
        }

        return (string) ($default ?? $key);
    }
}

if (!function_exists('static_asset')) {
    /**
     * Generate an asset path for the application.
     *
     * @param string $path
     * @param bool|null $secure
     * @return string
     */
    function static_asset($path, $secure = null)
    {
        return app('url')->asset($path, $secure);
    }
}

//return file uploaded via uploader
if (!function_exists('uploaded_asset')) {
    function uploaded_asset($id)
    {
        if ($id && ($asset = \App\Models\Upload::find($id)) != null) {
            return $asset->external_link == null ? storage_asset($asset->file_name) : $asset->external_link;
        }

        return app('url')->asset('assets/img/placeholder.jpg');
    }
}

//highlights the selected navigation on admin panel
if (!function_exists('areActiveRoutes')) {
    function areActiveRoutes(array $routes, $output = "active")
    {
        foreach ($routes as $route) {
            if (Route::currentRouteName() == $route) return $output;
        }
    }
}

if (!function_exists('storage_asset')) {
    /**
     * Generate an asset path for the application.
     *
     * @param string $path
     * @param bool|null $secure
     * @return string
     */
    function storage_asset($path, $secure = null)
    {
        return app('url')->asset('storage/' . $path, $secure);
    }
}

if (!function_exists('formatBytes')) {
    function formatBytes($bytes, $precision = 2)
    {
        $units = array('B', 'KB', 'MB', 'GB', 'TB');

        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);

        // Uncomment one of the following alternatives
        $bytes /= pow(1024, $pow);
        // $bytes /= (1 << (10 * $pow));

        return round($bytes, $precision) . ' ' . $units[$pow];
    }
}

function uploadImage($type, $imageUrl, $filename = null){
    $data_url = '';

    // try {
    $ext = $imageUrl->getClientOriginalExtension();

    if($type == 'page'){
        $path = 'pages/';
    }else{
        $path = 'others/';
    }

    $filename = $path . $filename . '.' . $ext;

    $imageContents = file_get_contents($imageUrl);

    // Save the original image in the storage folder
    Storage::disk('public')->put($filename, $imageContents);
    $data_url = Storage::url($filename);

    return $data_url;
}

function getDirection()
{
    if (getActiveLanguage() == 'ar') {
        return 'rtl';
    }
    return 'ltr';
}

function getActiveLanguage()
{
    if (Session::exists('locale')) {
        return Session::get('locale');
    }
    return 'en';
}

function getPageData($type){
    $page = Page::where('type',$type)->first();
    return $page;
}

if (!function_exists('shape_arabic_html')) {
    function shape_arabic_html($html)
    {
        if (class_exists('ArPHP\I18N\Arabic')) {
            try {
                $arabic = new \ArPHP\I18N\Arabic('Glyphs');
                $p = $arabic->arIdentify($html);
                for ($i = count($p) - 1; $i >= 0; $i -= 2) {
                    $utf8ar = $arabic->utf8Glyphs(substr($html, $p[$i - 1], $p[$i] - $p[$i - 1]));
                    $html = substr_replace($html, $utf8ar, $p[$i - 1], $p[$i] - $p[$i - 1]);
                }
            } catch (\Exception $e) {
                // Fallback to unshaped html if there is an exception
            }
        }
        return $html;
    }
}


