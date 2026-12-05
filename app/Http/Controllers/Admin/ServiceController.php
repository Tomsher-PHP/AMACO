<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use App\Models\ServiceTranslation;
use App\Models\SubsidiaryCompany;
use App\Models\FaqCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class ServiceController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'permission:manage_services']);
    }

    /**
     * Admin listing.
     */
    public function index()
    {
        $services = Service::with(['subsidiary', 'subsidiaries', 'faq_category', 'service_translations'])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(20);

        return view('backend.services.index', compact('services'));
    }

    /**
     * Admin create page.
     */
    public function create()
    {
        $subsidiaries = SubsidiaryCompany::query()
            ->where(function ($q) {
                $q->where('status', 'published')->orWhere('status', 1);
            })
            ->orderBy('name')
            ->get();

        $faqCategories = FaqCategory::query()
            ->where('is_active', 1)
            ->orderBy('name')
            ->get();

        return view('backend.services.create', compact('subsidiaries', 'faqCategories'));
    }

    /**
     * Store service.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => [
                'required',
                'string',
                'max:255',
            ],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                'unique:services,slug',
            ],
            'title' => [
                'nullable',
                'string',
                'max:255',
            ],
            'short_description' => [
                'nullable',
                'string',
            ],
            'description' => [
                'nullable',
                'string',
            ],
            'image' => [
                'nullable',
                'string',
                'max:255',
            ],
            'banner_image' => [
                'nullable',
                'string',
                'max:255',
            ],
            'gallery_images' => [
                'nullable',
                'string',
            ],
            'subsidiary_ids' => [
                'nullable',
                'array',
            ],
            'subsidiary_ids.*' => [
                'integer',
                'exists:subsidiary_companies,id',
            ],
            'subsidiary_id' => [
                'nullable',
                'integer',
                'exists:subsidiary_companies,id',
            ],
            'faq_category_id' => [
                'nullable',
                'integer',
                'exists:faq_categories,id',
            ],
            'status' => [
                'nullable',
                'boolean',
            ],
            'sort_order' => [
                'nullable',
                'integer',
                'min:0',
            ],
            'meta_title' => [
                'nullable',
                'string',
                'max:255',
            ],
            'meta_description' => [
                'nullable',
                'string',
            ],
            'meta_keywords' => [
                'nullable',
                'string',
            ],
            'og_title' => [
                'nullable',
                'string',
                'max:255',
            ],
            'og_description' => [
                'nullable',
                'string',
            ],
            'twitter_title' => [
                'nullable',
                'string',
                'max:255',
            ],
            'twitter_description' => [
                'nullable',
                'string',
            ],

            // Arabic translation inputs
            'ar_name' => [
                'nullable',
                'string',
                'max:255',
            ],
            'ar_title' => [
                'nullable',
                'string',
                'max:255',
            ],
            'ar_short_description' => [
                'nullable',
                'string',
            ],
            'ar_description' => [
                'nullable',
                'string',
            ],
            'ar_meta_title' => [
                'nullable',
                'string',
                'max:255',
            ],
            'ar_meta_description' => [
                'nullable',
                'string',
            ],
            'ar_meta_keywords' => [
                'nullable',
                'string',
            ],
            'ar_og_title' => [
                'nullable',
                'string',
                'max:255',
            ],
            'ar_og_description' => [
                'nullable',
                'string',
            ],
            'ar_twitter_title' => [
                'nullable',
                'string',
                'max:255',
            ],
            'ar_twitter_description' => [
                'nullable',
                'string',
            ],
        ]);

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput();
        }

        $slug = $request->filled('slug')
            ? Str::slug($request->input('slug'))
            : Service::generateUniqueSlug($request->input('name'));

        $subsidiaryIds = $request->input('subsidiary_ids', []);
        if (empty($subsidiaryIds) && $request->filled('subsidiary_id')) {
            $subsidiaryIds = [$request->input('subsidiary_id')];
        }
        $primarySubsidiaryId = !empty($subsidiaryIds) ? $subsidiaryIds[0] : null;

        $service = Service::create([
            'name' => $request->input('name'),
            'slug' => $slug,
            'title' => $request->input('title'),
            'short_description' => $request->input('short_description'),
            'description' => $request->input('description'),
            'image' => $request->input('image'),
            'banner_image' => $request->input('banner_image'),
            'gallery_images' => $request->input('gallery_images'),
            'subsidiary_id' => $primarySubsidiaryId,
            'faq_category_id' => $request->input('faq_category_id'),
            'status' => $request->boolean('status') ? 1 : 0,
            'sort_order' => $request->input('sort_order', 0),
            'meta_title' => $request->input('meta_title'),
            'meta_description' => $request->input('meta_description'),
            'meta_keywords' => $request->input('meta_keywords'),
            'og_title' => $request->input('og_title'),
            'og_description' => $request->input('og_description'),
            'twitter_title' => $request->input('twitter_title'),
            'twitter_description' => $request->input('twitter_description'),
        ]);

        if (!empty($subsidiaryIds)) {
            $service->subsidiaries()->sync($subsidiaryIds);
        }

        // English translation
        ServiceTranslation::updateOrCreate(
            [
                'service_id' => $service->id,
                'lang' => 'en',
            ],
            [
                'name' => $request->input('name'),
                'title' => $request->input('title'),
                'short_description' => $request->input('short_description'),
                'description' => $request->input('description'),
                'meta_title' => $request->input('meta_title'),
                'meta_description' => $request->input('meta_description'),
                'meta_keywords' => $request->input('meta_keywords'),
                'og_title' => $request->input('og_title'),
                'og_description' => $request->input('og_description'),
                'twitter_title' => $request->input('twitter_title'),
                'twitter_description' => $request->input('twitter_description'),
            ]
        );

        // Arabic translation (create if any Arabic field has value)
        if (
            $request->filled('ar_name') ||
            $request->filled('ar_title') ||
            $request->filled('ar_short_description') ||
            $request->filled('ar_description') ||
            $request->filled('ar_meta_title') ||
            $request->filled('ar_meta_description') ||
            $request->filled('ar_meta_keywords') ||
            $request->filled('ar_og_title') ||
            $request->filled('ar_og_description') ||
            $request->filled('ar_twitter_title') ||
            $request->filled('ar_twitter_description')
        ) {
            ServiceTranslation::updateOrCreate(
                [
                    'service_id' => $service->id,
                    'lang' => 'ar',
                ],
                [
                    'name' => $request->input('ar_name'),
                    'title' => $request->input('ar_title'),
                    'short_description' => $request->input('ar_short_description'),
                    'description' => $request->input('ar_description'),
                    'meta_title' => $request->input('ar_meta_title'),
                    'meta_description' => $request->input('ar_meta_description'),
                    'meta_keywords' => $request->input('ar_meta_keywords'),
                    'og_title' => $request->input('ar_og_title'),
                    'og_description' => $request->input('ar_og_description'),
                    'twitter_title' => $request->input('ar_twitter_title'),
                    'twitter_description' => $request->input('ar_twitter_description'),
                ]
            );
        }

        flash('Service has been created successfully.')->success();

        return redirect()
            ->route('service.index')
            ->with('success', 'Service has been created successfully.');
    }

    /**
     * Admin edit page.
     */
    public function edit(Request $request, $id)
    {
        $service = Service::with(['subsidiary', 'subsidiaries', 'faq_category', 'service_translations'])->findOrFail($id);

        $subsidiaries = SubsidiaryCompany::query()
            ->where(function ($q) {
                $q->where('status', 'published')->orWhere('status', 1);
            })
            ->orderBy('name')
            ->get();

        $faqCategories = FaqCategory::query()
            ->where('is_active', 1)
            ->orderBy('name')
            ->get();

        $lang = $request->input('lang', 'en');

        return view('backend.services.edit', compact(
            'service',
            'subsidiaries',
            'faqCategories',
            'lang'
        ));
    }

    /**
     * Update service.
     */
    public function update(Request $request, $id)
    {
        $service = Service::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name' => [
                'required',
                'string',
                'max:255',
            ],
            'slug' => [
                'nullable',
                'string',
                'max:255',
                'unique:services,slug,' . $service->id,
            ],
            'title' => [
                'nullable',
                'string',
                'max:255',
            ],
            'short_description' => [
                'nullable',
                'string',
            ],
            'description' => [
                'nullable',
                'string',
            ],
            'image' => [
                'nullable',
                'string',
                'max:255',
            ],
            'banner_image' => [
                'nullable',
                'string',
                'max:255',
            ],
            'gallery_images' => [
                'nullable',
                'string',
            ],
            'subsidiary_ids' => [
                'nullable',
                'array',
            ],
            'subsidiary_ids.*' => [
                'integer',
                'exists:subsidiary_companies,id',
            ],
            'subsidiary_id' => [
                'nullable',
                'integer',
                'exists:subsidiary_companies,id',
            ],
            'faq_category_id' => [
                'nullable',
                'integer',
                'exists:faq_categories,id',
            ],
            'status' => [
                'nullable',
                'boolean',
            ],
            'sort_order' => [
                'nullable',
                'integer',
                'min:0',
            ],
            'meta_title' => [
                'nullable',
                'string',
                'max:255',
            ],
            'meta_description' => [
                'nullable',
                'string',
            ],
            'meta_keywords' => [
                'nullable',
                'string',
            ],
            'og_title' => [
                'nullable',
                'string',
                'max:255',
            ],
            'og_description' => [
                'nullable',
                'string',
            ],
            'twitter_title' => [
                'nullable',
                'string',
                'max:255',
            ],
            'twitter_description' => [
                'nullable',
                'string',
            ],

            // Arabic translation inputs
            'ar_name' => [
                'nullable',
                'string',
                'max:255',
            ],
            'ar_title' => [
                'nullable',
                'string',
                'max:255',
            ],
            'ar_short_description' => [
                'nullable',
                'string',
            ],
            'ar_description' => [
                'nullable',
                'string',
            ],
            'ar_meta_title' => [
                'nullable',
                'string',
                'max:255',
            ],
            'ar_meta_description' => [
                'nullable',
                'string',
            ],
            'ar_meta_keywords' => [
                'nullable',
                'string',
            ],
            'ar_og_title' => [
                'nullable',
                'string',
                'max:255',
            ],
            'ar_og_description' => [
                'nullable',
                'string',
            ],
            'ar_twitter_title' => [
                'nullable',
                'string',
                'max:255',
            ],
            'ar_twitter_description' => [
                'nullable',
                'string',
            ],
        ]);

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput();
        }

        $slug = $request->filled('slug')
            ? Str::slug($request->input('slug'))
            : Service::generateUniqueSlug(
                $request->input('name'),
                $service->id
            );

        $subsidiaryIds = $request->input('subsidiary_ids', []);
        if (empty($subsidiaryIds) && $request->filled('subsidiary_id')) {
            $subsidiaryIds = [$request->input('subsidiary_id')];
        }
        $primarySubsidiaryId = !empty($subsidiaryIds) ? $subsidiaryIds[0] : null;

        $service->update([
            'name' => $request->input('name'),
            'slug' => $slug,
            'title' => $request->input('title'),
            'short_description' => $request->input('short_description'),
            'description' => $request->input('description'),
            'image' => $request->input('image'),
            'banner_image' => $request->input('banner_image'),
            'gallery_images' => $request->input('gallery_images'),
            'subsidiary_id' => $primarySubsidiaryId,
            'faq_category_id' => $request->input('faq_category_id'),
            'status' => $request->boolean('status') ? 1 : 0,
            'sort_order' => $request->input('sort_order', 0),
            'meta_title' => $request->input('meta_title'),
            'meta_description' => $request->input('meta_description'),
            'meta_keywords' => $request->input('meta_keywords'),
            'og_title' => $request->input('og_title'),
            'og_description' => $request->input('og_description'),
            'twitter_title' => $request->input('twitter_title'),
            'twitter_description' => $request->input('twitter_description'),
        ]);

        $service->subsidiaries()->sync($subsidiaryIds);

        // English translation
        ServiceTranslation::updateOrCreate(
            [
                'service_id' => $service->id,
                'lang' => 'en',
            ],
            [
                'name' => $request->input('name'),
                'title' => $request->input('title'),
                'short_description' => $request->input('short_description'),
                'description' => $request->input('description'),
                'meta_title' => $request->input('meta_title'),
                'meta_description' => $request->input('meta_description'),
                'meta_keywords' => $request->input('meta_keywords'),
                'og_title' => $request->input('og_title'),
                'og_description' => $request->input('og_description'),
                'twitter_title' => $request->input('twitter_title'),
                'twitter_description' => $request->input('twitter_description'),
            ]
        );

        // Arabic translation
        ServiceTranslation::updateOrCreate(
            [
                'service_id' => $service->id,
                'lang' => 'ar',
            ],
            [
                'name' => $request->input('ar_name'),
                'title' => $request->input('ar_title'),
                'short_description' => $request->input('ar_short_description'),
                'description' => $request->input('ar_description'),
                'meta_title' => $request->input('ar_meta_title'),
                'meta_description' => $request->input('ar_meta_description'),
                'meta_keywords' => $request->input('ar_meta_keywords'),
                'og_title' => $request->input('ar_og_title'),
                'og_description' => $request->input('ar_og_description'),
                'twitter_title' => $request->input('ar_twitter_title'),
                'twitter_description' => $request->input('ar_twitter_description'),
            ]
        );

        flash('Service has been updated successfully.')->success();

        return redirect()
            ->route('service.index')
            ->with('success', 'Service has been updated successfully.');
    }

    /**
     * Delete service.
     */
    public function destroy($id)
    {
        $service = Service::findOrFail($id);
        $service->delete();

        flash('Service has been deleted successfully.')->success();

        return redirect()
            ->route('service.index')
            ->with('success', 'Service has been deleted successfully.');
    }

    /**
     * Toggle service active status.
     */
    public function updateStatus(Request $request)
    {
        $service = Service::findOrFail($request->id);
        $service->status = $request->status;
        $service->save();

        return 1;
    }

    /**
     * Toggle whether service appears in the main frontend service list.
     */
    public function updateMainListStatus(Request $request)
    {
        $service = Service::findOrFail($request->id);
        $service->show_in_main_list = (bool) $request->input('show_in_main_list');
        $service->save();

        return 1;
    }

    /**
     * Public service listing.
     */
    public function publicIndex()
    {
        $services = Service::with(['subsidiary', 'service_translations'])
            ->where('status', 1)
            ->where('show_in_main_list', 1)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('frontend.services.index', compact('services'));
    }

    /**
     * Public service detail.
     */
    public function show(string $slug)
    {
        $service = Service::with(['subsidiary', 'service_translations'])
            ->where('slug', $slug)
            ->where('status', 1)
            ->firstOrFail();

        return view('frontend.services.show', compact('service'));
    }
}
