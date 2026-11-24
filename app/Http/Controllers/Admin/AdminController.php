<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Artisan;
use Cache;

class AdminController extends Controller
{
    public function admin_dashboard(Request $request)
    {
        return view('backend.dashboard');
    }

    function clearCache(Request $request)
    {
        Artisan::call('cache:clear');
        $keys = [
            'footer_categories',
            'footer_services',
            'business_settings',
            'categoriesTree',
            'header_categories',
            'header_brands',
            'homeSlider',
            'home_categories',
            'home_products',
            'home_products',
            'home_services',
            'home_blogs',
            'brandsWithCount'
        ];

        foreach ($keys as $key) {
            Cache::forget($key);
        }

        Cache::flush();

        flash(trans('messages.cache_cleared_successfully'))->success();
        return back();
    }
}
