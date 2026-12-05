<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Contacts;
use App\Models\Faq;
use App\Models\JobApplication;
use App\Models\JobVacancy;
use App\Models\Page;
use Illuminate\Support\Facades\Storage;
use App\Models\Service;
use App\Models\SubsidiaryCompany;
use Illuminate\Http\Request;
use Artesaos\SEOTools\Facades\JsonLd;
use Artesaos\SEOTools\Facades\OpenGraph;
use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Facades\SEOTools;
use Artesaos\SEOTools\Facades\TwitterCard;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Http;
use App\Mail\ContactEnquiry;
use Mail;

class HomeController extends Controller
{
    public function loadSEO($model)
    {
        $title = $model['title'] ?? '';
        if (!empty($title)) {
            SEOTools::setTitle($title);
            SEOMeta::setTitle($title);
            JsonLd::setTitle($title);
        }
        if (!empty($model['og_title'] ?: $title)) {
            OpenGraph::setTitle($model['og_title'] ?: $title);
        }
        if (!empty($model['twitter_title'] ?: $title)) {
            TwitterCard::setTitle($model['twitter_title'] ?: $title);
        }

        if (!empty($model['meta_description'])) {
            SEOMeta::setDescription($model['meta_description']);
            JsonLd::setDescription($model['meta_description']);
        }
        if (!empty($model['keywords'])) {
            SEOMeta::addKeyword($model['keywords']);
        }

        if (!empty($model['og_description'])) {
            OpenGraph::setDescription($model['og_description']);
        }
        OpenGraph::setUrl(URL::full());
        OpenGraph::addProperty('locale', app()->getLocale() === 'ar' ? 'ar_AE' : 'en_US');
        OpenGraph::addProperty('type', $model['og_type'] ?? 'website');

        $ogImage = !empty($model['meta_image'])
            ? uploaded_asset($model['meta_image'])
            : (!empty(get_setting('default_seo_og_image')) ? uploaded_asset(get_setting('default_seo_og_image')) : null);
        if (!empty($ogImage)) {
            OpenGraph::addImage($ogImage);
        }

        JsonLd::setType('WebPage');

        if (!empty($model['twitter_description'])) {
            TwitterCard::setDescription($model['twitter_description']);
        }
    }

    private function resolvePageContext(string $type, ?string $fallbackSlug = null): array
    {
        $locale = app()->getLocale() ?: (function_exists('getActiveLanguage') ? getActiveLanguage() : 'en');
        $query = Page::where('type', $type);
        $page = $query->first();
        if (!$page && $fallbackSlug !== null) {
            $page = Page::where('slug', $fallbackSlug)->first();
        }
        $page_content = $page ? (json_decode($page->data, true) ?? []) : [];

        $getLocalized = function (string $key, $default = '') use ($page, $page_content, $locale) {
            if ($page) {
                $val = $page->getContent($key, $locale);
                if (!empty($val)) {
                    return $val;
                }
            }
            return $page_content[$key] ?? $default;
        };

        $seoContents = [
            'title' => $getLocalized('meta_title', ''),
            'meta_description' => $getLocalized('meta_description', ''),
            'keywords' => $getLocalized('keywords', ''),
            'og_title' => $getLocalized('og_title', $getLocalized('meta_title', '')),
            'og_description' => $getLocalized('og_description', $getLocalized('meta_description', '')),
            'twitter_title' => $getLocalized('twitter_title', $getLocalized('meta_title', '')),
            'twitter_description' => $getLocalized('twitter_description', $getLocalized('meta_description', '')),
            'meta_image' => $page_content['meta_image'] ?? null,
        ];

        $this->loadSEO($seoContents);

        return [$locale, $page, $page_content];
    }

    public function index()
    {
        [$locale, $page, $page_content] = $this->resolvePageContext('home', 'Home');

        // Subsidiaries
        $subsidiaries = SubsidiaryCompany::published()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        // Services (Selected on Home Page, or empty if none selected/present)
        $selectedServiceIds = array_values(array_filter((array) ($page_content['selected_services'] ?? ($page_content['services'] ?? []))));
        if (!empty($selectedServiceIds)) {
            $servicesMap = Service::with('service_translations')
                ->whereIn('id', $selectedServiceIds)
                ->where('status', 1)
                ->get()
                ->keyBy('id');
            $services = collect($selectedServiceIds)
                ->map(fn ($id) => $servicesMap->get($id))
                ->filter()
                ->values();
        } else {
            $services = Service::with('service_translations')
                ->where('status', 1)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get();
        }

        // Latest News & Events (1 featured + up to 3 vertical list)
        $blogs = Blog::with('blog_translations')
            ->where('status', 1)
            ->orderByDesc('blog_date')
            ->orderByDesc('id')
            ->take(4)
            ->get();

        // FAQs filtered by selected category if set
        $faqCategoryId = $page_content['faq_category_id'] ?? null;
        $faqs = Faq::with('faq_translations')
            ->where('is_active', 1)
            ->when(!empty($faqCategoryId), fn ($q) => $q->where('faq_category_id', $faqCategoryId))
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('frontend.home', compact(
            'page',
            'page_content',
            'subsidiaries',
            'services',
            'blogs',
            'faqs'
        ));
    }

    public function about()
    {
        [, $page, $page_content] = $this->resolvePageContext('about_us', 'About Us');

        $blogs = Blog::with('blog_translations')
            ->where('status', 1)
            ->orderByDesc('blog_date')
            ->orderByDesc('id')
            ->take(4)
            ->get();

        return view('frontend.about', compact('page', 'page_content', 'blogs'));
    }

    public function subsidiaries()
    {
        [, $page, $page_content] = $this->resolvePageContext('subsidiary_listing', 'Subsidiary Listing');

        $subsidiaries = SubsidiaryCompany::published()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $faqCategoryId = $page_content['faq_category_id'] ?? null;
        $faqs = Faq::with('faq_translations')
            ->where('is_active', 1)
            ->when(!empty($faqCategoryId), fn ($q) => $q->where('faq_category_id', $faqCategoryId))
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $blogs = Blog::with('blog_translations')
            ->where('status', 1)
            ->orderByDesc('blog_date')
            ->orderByDesc('id')
            ->take(4)
            ->get();

        return view('frontend.subsidiaries', compact(
            'page',
            'page_content',
            'subsidiaries',
            'faqs',
            'blogs'
        ));
    }

    public function subsidiaryDetail(string $slug)
    {
        $locale = app()->getLocale() ?: (function_exists('getActiveLanguage') ? getActiveLanguage() : 'en');
        $isAr = in_array(strtolower($locale), ['ar', 'ae'], true);

        $company = SubsidiaryCompany::published()
            ->where('slug', $slug)
            ->firstOrFail();

        $cData = $company->data ?? [];

        $companyName = ($isAr && !empty($cData['ar_name'])) ? $cData['ar_name'] : $company->name;
        $metaTitle = ($isAr && !empty($cData['ar_meta_title']))
            ? $cData['ar_meta_title']
            : ($company->meta_title ?: $companyName);
        $metaDesc = ($isAr && !empty($cData['ar_meta_description']))
            ? $cData['ar_meta_description']
            : ($company->meta_description ?: ($company->short_description ?: $company->tagline));

        $this->loadSEO([
            'title' => $metaTitle,
            'meta_description' => $metaDesc,
            'keywords' => $cData['keywords'] ?? '',
            'og_title' => $cData['og_title'] ?? $metaTitle,
            'og_description' => $cData['og_description'] ?? $metaDesc,
            'twitter_title' => $cData['twitter_title'] ?? $metaTitle,
            'twitter_description' => $cData['twitter_description'] ?? $metaDesc,
            'meta_image' => $cData['image'] ?? $cData['banner_image'] ?? $company->banner_image,
        ]);

        $companyServices = Service::with('service_translations')
            ->where('status', 1)
            ->where(function ($q) use ($company) {
                $q->where('subsidiary_id', $company->id)
                    ->orWhereHas('subsidiaries', function ($sq) use ($company) {
                        $sq->where('subsidiary_company_id', $company->id);
                    });
            })
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $faqCategoryId = $company->faq_category_id;
        $faqs = Faq::with('faq_translations')
            ->where('is_active', 1)
            ->when(!empty($faqCategoryId), fn ($q) => $q->where('faq_category_id', $faqCategoryId))
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('frontend.subsidiary_show', compact(
            'company',
            'companyServices',
            'faqs'
        ));
    }

    public function services()
    {
        [, $page, $page_content] = $this->resolvePageContext('service_listing', 'Services');

        $services = Service::with('service_translations')
            ->where('status', 1)
            ->where('show_in_main_list', 1)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $faqCategoryId = $page_content['faq_category_id'] ?? null;
        $faqs = Faq::with('faq_translations')
            ->where('is_active', 1)
            ->when(!empty($faqCategoryId), fn ($q) => $q->where('faq_category_id', $faqCategoryId))
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $blogs = Blog::with('blog_translations')
            ->where('status', 1)
            ->orderByDesc('blog_date')
            ->orderByDesc('id')
            ->take(4)
            ->get();

        return view('frontend.services', compact(
            'page',
            'page_content',
            'services',
            'faqs',
            'blogs'
        ));
    }

    public function serviceDetail(string $slug)
    {
        $locale = app()->getLocale() ?: (function_exists('getActiveLanguage') ? getActiveLanguage() : 'en');

        $service = Service::with(['service_translations', 'faq_category'])
            ->where('slug', $slug)
            ->where('status', 1)
            ->firstOrFail();

        $serviceName = $service->getTranslation('name', $locale) ?: $service->name;
        $serviceTitle = $service->getTranslation('title', $locale) ?: $serviceName;
        $metaTitle = $service->getTranslation('meta_title', $locale) ?: $serviceTitle;
        $metaDesc = $service->getTranslation('meta_description', $locale)
            ?: ($service->getTranslation('short_description', $locale) ?: '');

        $this->loadSEO([
            'title' => $metaTitle,
            'meta_description' => $metaDesc,
            'keywords' => $service->getTranslation('meta_keywords', $locale) ?: ($service->meta_keywords ?? ''),
            'og_title' => $service->getTranslation('og_title', $locale) ?: $metaTitle,
            'og_description' => $service->getTranslation('og_description', $locale) ?: $metaDesc,
            'twitter_title' => $service->getTranslation('twitter_title', $locale) ?: $metaTitle,
            'twitter_description' => $service->getTranslation('twitter_description', $locale) ?: $metaDesc,
            'meta_image' => $service->banner_image ?: $service->image,
        ]);

        $faqCategoryId = $service->faq_category_id;
        $faqs = Faq::with('faq_translations')
            ->where('is_active', 1)
            ->when(!empty($faqCategoryId), fn ($q) => $q->where('faq_category_id', $faqCategoryId))
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $blogs = Blog::with('blog_translations')
            ->where('status', 1)
            ->orderByDesc('blog_date')
            ->orderByDesc('id')
            ->take(4)
            ->get();

        $listingPage = Page::where('type', 'service_listing')->first();
        $listingContent = $listingPage ? (json_decode($listingPage->data, true) ?: []) : [];

        return view('frontend.service_show', compact(
            'service',
            'faqs',
            'blogs',
            'listingContent'
        ));
    }

    public function blogs()
    {
        [, $page, $page_content] = $this->resolvePageContext('blog_listing', 'News & Events');

        $blogs = Blog::with('blog_translations')
            ->where('status', 1)
            ->orderByDesc('blog_date')
            ->orderByDesc('id')
            ->get();

        return view('frontend.blogs', compact(
            'page',
            'page_content',
            'blogs'
        ));
    }

    public function blogDetail(string $slug)
    {
        $locale = app()->getLocale() ?: (function_exists('getActiveLanguage') ? getActiveLanguage() : 'en');

        $blog = Blog::with('blog_translations')
            ->where('slug', $slug)
            ->where('status', 1)
            ->firstOrFail();

        $blogTitle = $blog->getTranslation('name', $locale) ?: $blog->name;
        $metaTitle = $blog->getTranslation('meta_title', $locale) ?: $blogTitle;
        $metaDesc = $blog->getTranslation('meta_description', $locale)
            ?: \Illuminate\Support\Str::limit(strip_tags((string) ($blog->getTranslation('description', $locale) ?: $blog->description)), 160);

        $this->loadSEO([
            'title' => $metaTitle,
            'meta_description' => $metaDesc,
            'keywords' => $blog->getTranslation('keywords', $locale) ?: ($blog->keywords ?? ''),
            'og_title' => $blog->getTranslation('og_title', $locale) ?: $metaTitle,
            'og_description' => $blog->getTranslation('og_description', $locale) ?: $metaDesc,
            'twitter_title' => $blog->getTranslation('twitter_title', $locale) ?: $metaTitle,
            'twitter_description' => $blog->getTranslation('twitter_description', $locale) ?: $metaDesc,
            'meta_image' => $blog->image,
        ]);

        $recentBlogs = Blog::with('blog_translations')
            ->where('status', 1)
            ->where('id', '!=', $blog->id)
            ->orderByDesc('blog_date')
            ->orderByDesc('id')
            ->take(4)
            ->get();

        $listingPage = Page::where('type', 'blog_listing')->first();
        $listingContent = $listingPage ? (json_decode($listingPage->data, true) ?: []) : [];

        $detailsPage = Page::where('type', 'blog_details')->first();
        $detailsContent = $detailsPage ? (json_decode($detailsPage->data, true) ?: []) : [];

        return view('frontend.blog_show', compact(
            'blog',
            'recentBlogs',
            'listingContent',
            'detailsContent'
        ));
    }

    public function careers()
    {
        [, $page, $page_content] = $this->resolvePageContext('careers', 'Careers');

        $vacancies = JobVacancy::with('job_vacancy_translations')
            ->published()
            ->orderByDesc('is_featured')
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->get();

        return view('frontend.careers', compact(
            'page',
            'page_content',
            'vacancies'
        ));
    }

    public function applyCareer(Request $request)
    {
        $isAr = app()->getLocale() === 'ar';

        $validated = $request->validate([
            'candidate_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'country_code' => ['nullable', 'string', 'max:15'],
            'phone' => ['required', 'string', 'max:40'],
            'job_vacancy_id' => ['required', 'integer', 'exists:job_vacancies,id'],
            'cover_letter' => ['required', 'string', 'max:10000'],
            'cv' => ['required', 'file', 'mimes:pdf,doc,docx', 'max:5120'],
        ]);

        $vacancy = JobVacancy::published()
            ->where('id', $validated['job_vacancy_id'])
            ->firstOrFail();

        $file = $request->file('cv');
        $path = $file->store('job-applications/cvs', 'local');

        $fullPhone = trim((string) ($validated['country_code'] ?? '') . ' ' . $validated['phone']);

        try {
            JobApplication::create([
                'job_vacancy_id' => $vacancy->id,
                'candidate_name' => $validated['candidate_name'],
                'email' => $validated['email'],
                'phone' => $fullPhone,
                'cover_letter' => $validated['cover_letter'],
                'cv_path' => $path,
                'cv_original_name' => $file->getClientOriginalName(),
                'status' => 'submitted',
            ]);
        } catch (\Throwable $exception) {
            Storage::disk('local')->delete($path);
            throw $exception;
        }

        $successMessage = $isAr
            ? 'تم إرسال طلبك بنجاح. شكراً لتقديمك!'
            : 'Your application has been submitted successfully.';

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $successMessage,
            ]);
        }

        return back()->with('success', $successMessage);
    }

    public function terms()
    {
        $page = Page::where('type', 'terms')->first();
        $page_content = $page ? json_decode($page->data, true) : [];

        $seoContents = [
            'title' => $page_content['meta_title'] ?? '',
            'meta_description' => $page_content['meta_description'] ?? '',
            'keywords' => $page_content['keywords'] ?? '',
            'og_title' => $page_content['og_title'] ?? '',
            'og_description' => $page_content['og_description'] ?? '',
            'twitter_title' => $page_content['twitter_title'] ?? '',
            'twitter_description' => $page_content['twitter_description'] ?? '',
        ];

        $this->loadSEO($seoContents);
        return view('frontend.terms', compact('page','page_content'));
    }

    public function privacy()
    {
        $page = Page::where('type', 'privacy_policy')->first();
        $page_content = $page ? json_decode($page->data, true) : [];

        $seoContents = [
            'title' => $page_content['meta_title'] ?? '',
            'meta_description' => $page_content['meta_description'] ?? '',
            'keywords' => $page_content['keywords'] ?? '',
            'og_title' => $page_content['og_title'] ?? '',
            'og_description' => $page_content['og_description'] ?? '',
            'twitter_title' => $page_content['twitter_title'] ?? '',
            'twitter_description' => $page_content['twitter_description'] ?? '',
        ];

        $this->loadSEO($seoContents);
        return view('frontend.privacy', compact('page','page_content'));
    }

    public function returnPolicy()
    {
        $page = Page::where('type', 'return_policy')->first();
        $page_content = $page ? json_decode($page->data, true) : [];

        $seoContents = [
            'title' => $page_content['meta_title'] ?? '',
            'meta_description' => $page_content['meta_description'] ?? '',
            'keywords' => $page_content['keywords'] ?? '',
            'og_title' => $page_content['og_title'] ?? '',
            'og_description' => $page_content['og_description'] ?? '',
            'twitter_title' => $page_content['twitter_title'] ?? '',
            'twitter_description' => $page_content['twitter_description'] ?? '',
        ];

        $this->loadSEO($seoContents);
        return view('frontend.return_policy', compact('page','page_content'));
    }

    public function cookiePolicy()
    {
        $page = Page::where('type', 'cookie_policy')->first();
        $page_content = $page ? json_decode($page->data, true) : [];

        $seoContents = [
            'title' => $page_content['meta_title'] ?? '',
            'meta_description' => $page_content['meta_description'] ?? '',
            'keywords' => $page_content['keywords'] ?? '',
            'og_title' => $page_content['og_title'] ?? '',
            'og_description' => $page_content['og_description'] ?? '',
            'twitter_title' => $page_content['twitter_title'] ?? '',
            'twitter_description' => $page_content['twitter_description'] ?? '',
        ];

        $this->loadSEO($seoContents);
        return view('frontend.policy', compact('page','page_content'));
    }

    public function shippingPolicy()
    {
        $page = Page::where('type', 'shipping_policy')->first();
        $page_content = $page ? json_decode($page->data, true) : [];

        $seoContents = [
            'title' => $page_content['meta_title'] ?? '',
            'meta_description' => $page_content['meta_description'] ?? '',
            'keywords' => $page_content['keywords'] ?? '',
            'og_title' => $page_content['og_title'] ?? '',
            'og_description' => $page_content['og_description'] ?? '',
            'twitter_title' => $page_content['twitter_title'] ?? '',
            'twitter_description' => $page_content['twitter_description'] ?? '',
        ];

        $this->loadSEO($seoContents);
        return view('frontend.policy', compact('page','page_content'));
    }

    public function warrantyPolicy()
    {
        $page = Page::where('type', 'warranty_policy')->first();
        $page_content = $page ? json_decode($page->data, true) : [];

        $seoContents = [
            'title' => $page_content['meta_title'] ?? '',
            'meta_description' => $page_content['meta_description'] ?? '',
            'keywords' => $page_content['keywords'] ?? '',
            'og_title' => $page_content['og_title'] ?? '',
            'og_description' => $page_content['og_description'] ?? '',
            'twitter_title' => $page_content['twitter_title'] ?? '',
            'twitter_description' => $page_content['twitter_description'] ?? '',
        ];

        $this->loadSEO($seoContents);
        return view('frontend.policy', compact('page','page_content'));
    }

    public function contact()
    {
        [, $page, $page_content] = $this->resolvePageContext('contact_us', 'Contact Us');

        return view('frontend.contact', compact('page', 'page_content'));
    }

    public function submitContactForm(Request $request)
    {
        $isAr = app()->getLocale() === 'ar';

        $rules = [
            'name' => 'required|string|min:2|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|min:6|max:40',
            'subject' => 'required|string|min:2|max:255',
            'message' => 'required|string|min:5|max:5000',
        ];

        $recaptchaSecret = env('RECAPTCHA_SECRET_KEY');
        if (!empty($recaptchaSecret) && $request->has('g-recaptcha-response')) {
            $rules['g-recaptcha-response'] = 'required';
        }

        $request->validate($rules, [
            'g-recaptcha-response.required' => 'Please verify you are not a robot.',
        ]);

        if (!empty($recaptchaSecret) && $request->filled('g-recaptcha-response')) {
            $response = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
                'secret' => $recaptchaSecret,
                'response' => $request->input('g-recaptcha-response'),
                'remoteip' => $request->ip(),
            ]);

            $result = $response->json();

            if (!($result['success'] ?? false)) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'g-recaptcha-response' => 'Captcha validation failed.',
                ]);
            }
        }

        $con = new Contacts();
        $con->name = $request->name ?? '';
        $con->email = $request->email ?? '';
        $con->phone = $request->phone ?? '';
        $con->subject = $request->subject ?? '';
        $con->message = $request->message ?? '';
        $con->save();

        $page = Page::where('type', 'contact_us')->first();
        $pageData = $page ? (json_decode($page->data, true) ?: []) : [];
        $recipient = trim((string) ($pageData['enquiry_email'] ?? '')) ?: env('MAIL_ADMIN');
        if (!empty($recipient)) {
            try {
                Mail::to($recipient)->queue(new ContactEnquiry($con));
            } catch (\Throwable $e) {
                // Keep enquiry saved even if mail transport is unconfigured.
            }
        }

        $successMessage = $isAr
            ? 'شكراً لتواصلك معنا! سنرد عليك في أقرب وقت.'
            : 'Thank you for contacting us! We will get back to you soon.';

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $successMessage,
            ]);
        }

        return back()->with('success', $successMessage);
    }
}
