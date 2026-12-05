<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\Banner;
use App\Models\Blog;
use App\Models\Contacts;
use App\Models\Page;
use App\Models\Service;
use App\Models\Subscriber;
use App\Models\SubsidiaryCompany;
use App\Models\FaqCategory;
use File;
use Illuminate\Http\Request;
use Storage;
use App\Services\SeoService;

class PageController extends Controller
{

    protected SeoService $seoService;

    public function __construct(SeoService $seoService)
    {
        $this->seoService = $seoService;
        $this->middleware('auth');
        $this->middleware('permission:manage_contact_enquiries', ['only' => ['enquiries', 'destroyEnquiry']]);
        $this->middleware('permission:newsletter_subscribers', ['only' => ['subscribers', 'subscribersDestroy']]);
        $this->middleware('permission:website_setup', ['except' => ['enquiries', 'destroyEnquiry', 'subscribers', 'subscribersDestroy']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
	{
		$excludedTypes = [
			'service_details',
			'blog_details',
			'subsidiary_single_page',
			'terms',
			'privacy_policy',
		];

		$pages = \App\Models\Page::where('status', 1)
			->whereNotIn('type', $excludedTypes)
			->get();

        return view('backend.website_settings.pages.index', compact('pages'));
	}

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('backend.website_settings.pages.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $page = new Page;
        $page->title = $request->title;

        if (
            Page::where(
                'slug',
                preg_replace('/[^A-Za-z0-9\-]/', '', str_replace(' ', '-', $request->slug))
            )->first() == null
        ) {
            $page->slug = preg_replace(
                '/[^A-Za-z0-9\-]/',
                '',
                str_replace(' ', '-', $request->slug)
            );

            $page->type = "custom_page";
            $page->content = $request->content;

            // Prepare SEO
            $seoData = $this->seoService->prepareCreate([
                'meta_title' => $request->meta_title,
                'meta_description' => $request->meta_description,
                'og_title' => $request->og_title,
                'og_description' => $request->og_description,
                'twitter_title' => $request->twitter_title,
                'twitter_description' => $request->twitter_description,
            ]);

            $pageData = [
                'title' => $request->title,
                'content' => $request->content,
                'meta_title' => $seoData['meta_title'],
                'meta_description' => $seoData['meta_description'],
                'og_title' => $seoData['og_title'],
                'og_description' => $seoData['og_description'],
                'twitter_title' => $seoData['twitter_title'],
                'twitter_description' => $seoData['twitter_description'],
                'keywords' => $request->keywords,
                'meta_image' => $request->meta_image,
            ];

            $page->data = json_encode($pageData);
            $page->save();

            flash('New page has been created successfully')->success();

            return redirect()->route('website.pages');
        }

        flash('Slug has been used already')->warning();

        return back();
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit(Request $request, $id)
    {
        $lang = $request->lang;
        $page_name = $request->page;

        $page = Page::where('type', $id)->first();

        if (!$page) {
            abort(404);
        }

        $page_id = $page->id;
        $faqCategories = FaqCategory::where('is_active', 1)
            ->with(['faq_category_translations', 'faqs.faq_translations'])
            ->orderBy('sort_order', 'asc')
            ->get();

        if ($id === 'home') {



            $services = Service::select('id', 'name')
                ->where('status', 1)
                ->get();



            $banners = Banner::where('status', 1)
                ->orderBy('name', 'asc')
                ->get();

            $subsidiary = SubsidiaryCompany::where('status', 1)
                ->orderBy('name', 'asc')
                ->get();

            return view(
                'backend.website_settings.pages.home_page_edit',
                compact(
                    'page',
                    'services',
                    'lang',
                    'page_id',
                    'banners',
                    'subsidiary',
                    'faqCategories'
                )
            );
        }

        elseif ($id === 'contact_us') {

            return view(
                'backend.website_settings.pages.contact_us',
                compact('page', 'lang', 'page_id', 'faqCategories')
            );
        }

        elseif ($id === 'about_us') {

            return view(
                'backend.website_settings.pages.about_us',
                compact('page', 'lang', 'page_id', 'faqCategories')
            );
        }

        elseif (in_array($id, ['brands_list', 'faq'])) {

            return view(
                'backend.website_settings.pages.plist',
                compact('page', 'lang', 'page_id', 'faqCategories')
            );
        }

        elseif ($id === 'services' || $id === 'service_listing') {

            $services = Service::select('id', 'name')
                ->where('status', 1)
                ->orderBy('name', 'asc')
                ->get();

            $view = view()->exists('backend.website_settings.pages.service_listing')
                ? 'backend.website_settings.pages.service_listing'
                : 'backend.website_settings.pages.services';

            return view(
                $view,
                compact('page', 'lang', 'page_id', 'services', 'faqCategories')
            );
        }

        elseif ($id === 'service_details') {

            return view(
                'backend.website_settings.pages.service_details',
                compact('page', 'lang', 'page_id', 'faqCategories')
            );
        }

        elseif ($id === 'blog_listing') {

            // Load blog records for the News & Updates listing settings.
            $blogs = Blog::orderBy('created_at', 'desc')->get();

            return view(
                'backend.website_settings.pages.blog_listing',
                compact('page', 'lang', 'page_id', 'blogs', 'faqCategories')
            );
        }

        elseif ($id === 'blog_details') {

            return view(
                'backend.website_settings.pages.blog_details',
                compact('page', 'lang', 'page_id', 'faqCategories')
            );
        }

        elseif ($id === 'careers') {
            return view(
                'backend.website_settings.pages.careers',
                compact('page', 'lang', 'page_id')
            );
        }

        elseif ($id === 'subsidiary_listing') {

            $subsidiary = SubsidiaryCompany::where('status', 1)
                ->orderBy('name', 'asc')
                ->get();

            return view(
                'backend.website_settings.pages.subsidiary',
                compact('page', 'lang', 'page_id', 'subsidiary', 'faqCategories')
            );
        }

        elseif ($id === 'subsidiary_single_page') {
            return view(
                'backend.website_settings.pages.subsidiary_single',
                compact('page', 'lang', 'page_id')
            );
        }

        else {

            return view(
                'backend.website_settings.pages.edit',
                compact('page', 'lang', 'page_id')
            );
        }
    }


    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $page = Page::findOrFail($id);

        if ($page) {

            if ($request->hasfile('image')) {
                $photo = uploadImage('page', $request->image, 'image_1');
                $page->image = $photo;
                $page->save();
            }

            $page->image1 = $request->has('image1')
                ? $request->image1
                : NULL;

            $page->image2 = $request->has('image2')
                ? $request->image2
                : NULL;

            $page->image3 = $request->has('image3')
                ? $request->image3
                : NULL;

            $page->save();

            $existingData = json_decode($page->data, true) ?: [];
            $prefix = ($request->lang == 'ar') ? 'ar_' : '';

            $inputData = $request->except(['_token', 'type', 'id', 'lang', 'image', 'image1', 'image2', 'image3']);
            foreach ($inputData as $key => $val) {
                if ($val !== null) {
                    $existingData[$prefix . $key] = $val;
                }
            }

            $page->data = json_encode($existingData);
            $page->save();

            flash(
                trans('messages.page') . ' ' . trans('messages.updated_msg')
            )->success();

            return redirect()->route('website.pages');
        }

        flash(trans('messages.not_found'))->warning();

        return back();
    }

    public function enquiries(Request $request){
        $query = Contacts::latest();

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('subject', 'like', "%{$search}%")
                    ->orWhere('message', 'like', "%{$search}%");
            });
        }

        if ($request->filled('date_from') && $request->filled('date_to')) {
            $query->whereDate('created_at', '>=', $request->date_from)
                  ->whereDate('created_at', '<=', $request->date_to);
        } elseif ($request->filled('date_from')) {
            $query->whereDate('created_at', '=', $request->date_from);
        } elseif ($request->filled('date_to')) {
            $query->whereDate('created_at', '=', $request->date_to);
        }

        $contact = $query->paginate(20)->withQueryString();
        $totalEnquiries = Contacts::count();
        $todayEnquiries = Contacts::whereDate('created_at', today())->count();
        $weekEnquiries = Contacts::where('created_at', '>=', now()->startOfWeek())->count();

        return view('backend.contact', compact(
            'contact',
            'totalEnquiries',
            'todayEnquiries',
            'weekEnquiries'
        ));
    }

    public function destroyEnquiry($id)
    {
        $enquiry = Contacts::findOrFail($id);
        $enquiry->delete();

        flash(trans('messages.deleted_msg'))->success();
        return back();
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        if(Page::destroy($id)){
            flash('Page has been deleted successfully')->success();
            return redirect()->back();
        }
        return back();
    }

    public function show_custom_page($slug){
        $page = Page::where('slug', $slug)->first();
        if($page != null){
            return view('frontend.custom_page', compact('page'));
        }
        abort(404);
    }
    public function mobile_custom_page($slug){
        $page = Page::where('slug', $slug)->first();
        if($page != null){
            return view('frontend.m_custom_page', compact('page'));
        }
        abort(404);
    }

    public function delete_image(Request $request)
    {
        $page = Page::where('id', $request->id)->first();
        $fil_url = str_replace('/storage/', '', $request->url);
        $fil_url = $path = Storage::disk('public')->path($fil_url);
        if (File::exists($fil_url)) {
            $info = pathinfo($fil_url);
            $file_name = basename($fil_url, '.' . $info['extension']);
            $ext = $info['extension'];

            unlink($fil_url);

            $page_img = explode(',', $page->image);
            $page_img =  array_diff($page_img, [$request->url]);
            if ($page_img) {
                $page->image = implode(',', $page_img);
            } else {
                $page->image = null;
            }

            $page->save();
            return 1;
        } else {
            return 0;
        }
    }

    public function subscribers()
    {
        $subscribers = Subscriber::orderBy('created_at', 'desc')->paginate(15);
        return view('backend.subscribers', compact('subscribers'));
    }


    public function subscribersDestroy($id)
    {
        Subscriber::destroy($id);
        flash(trans('messages.subscriber').' '.trans('messages.deleted_msg'))->success();
        return redirect()->route('subscribers.index');
    }
}
