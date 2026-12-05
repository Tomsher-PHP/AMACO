<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contacts;
use App\Models\JobApplication;
use App\Models\SubsidiaryCompany;
use App\Models\SubsidiaryEnquiry;
use Artisan;
use Cache;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function admin_dashboard(Request $request)
    {
        $stats = [
            'subsidiaries_total' => SubsidiaryCompany::count(),
            'subsidiaries_published' => SubsidiaryCompany::where('status', 'published')->count(),
            'applications_total' => JobApplication::count(),
            'applications_pending' => JobApplication::whereIn('status', ['submitted', 'under_review'])->count(),
            'contact_enquiries_total' => Contacts::count(),
            'contact_enquiries_today' => Contacts::whereDate('created_at', today())->count(),
            'company_enquiries_total' => SubsidiaryEnquiry::count(),
            'company_enquiries_new' => SubsidiaryEnquiry::where('status', 'new')->count(),
        ];

        $recentCompanyEnquiries = SubsidiaryEnquiry::with('company')
            ->latest()
            ->limit(5)
            ->get();

        $recentContactEnquiries = Contacts::latest()
            ->limit(5)
            ->get();

        $recentApplications = JobApplication::with('vacancy')
            ->latest()
            ->limit(5)
            ->get();

        return view('backend.dashboard', compact(
            'stats',
            'recentCompanyEnquiries',
            'recentContactEnquiries',
            'recentApplications'
        ));
    }

    public function clearCache(Request $request)
    {
        Artisan::call('cache:clear');
        $keys = [
            'footer_categories',
            'footer_services',
            'business_settings',
            'categoriesTree',
            'header_categories',
            'header_brands',
            'home_categories',
            'home_products',
            'home_services',
            'home_blogs',
            'brandsWithCount',
        ];

        foreach ($keys as $key) {
            Cache::forget($key);
        }

        Cache::flush();

        flash(trans('messages.cache_cleared_successfully'))->success();
        return back();
    }
}
