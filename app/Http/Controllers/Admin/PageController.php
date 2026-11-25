<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\Banner;
use App\Models\Blog;
use App\Models\Contacts;
use App\Models\HomeSlider;
use App\Models\Page;
use App\Models\PageTranslation;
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
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
	{
		$pages = \App\Models\Page::where('status',1)->get();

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

            $page->meta_title = $seoData['meta_title'];
            $page->meta_description = $seoData['meta_description'];
            $page->keywords = $request->keywords;
            $page->meta_image = $request->meta_image;

            $page->save();

            $page_translation = PageTranslation::firstOrNew([
                'lang' => env('DEFAULT_LANGUAGE'),
                'page_id' => $page->id
            ]);

            $page_translation->title = $request->title;
            $page_translation->content = $request->content;

            $page_translation->meta_title = $seoData['meta_title'];
            $page_translation->meta_description = $seoData['meta_description'];
            $page_translation->og_title = $seoData['og_title'];
            $page_translation->og_description = $seoData['og_description'];
            $page_translation->twitter_title = $seoData['twitter_title'];
            $page_translation->twitter_description = $seoData['twitter_description'];
            $page_translation->keywords = $request->keywords;

            $page_translation->save();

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



            $sliders = HomeSlider::where('status', 1)
                ->orderBy('sort_order', 'asc')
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
                    'sliders',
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
                compact('page', 'lang', 'page_id', 'subsidiary')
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

            $page_translation = PageTranslation::firstOrNew([
                'lang' => $request->lang,
                'page_id' => $page->id
            ]);

            /*
            * Store old SEO values before updating.
            */
            $oldMetaTitle = $page_translation->meta_title;
            $oldOgTitle = $page_translation->og_title;

            $oldMetaDescription = $page_translation->meta_description;
            $oldOgDescription = $page_translation->og_description;

            $oldTwitterTitle = $page_translation->twitter_title;
            $oldTwitterDescription = $page_translation->twitter_description;

            /*
            * Update normal page translation fields.
            */
            $page_translation->title = $request->title;
            $page_translation->content = $request->has('content')
                ? $request->content
                : NULL;

            $page_translation->sub_title = $request->has('sub_title')
                ? $request->sub_title
                : NULL;

            $page_translation->title1 = $request->has('title1')
                ? $request->title1
                : NULL;

            $page_translation->title2 = $request->has('title2')
                ? $request->title2
                : NULL;

            $page_translation->title3 = $request->has('title3')
                ? $request->title3
                : NULL;

            $page_translation->heading1 = $request->has('heading1')
                ? $request->heading1
                : NULL;

            $page_translation->content1 = $request->has('content1')
                ? $request->content1
                : NULL;

            $page_translation->heading2 = $request->has('heading2')
                ? $request->heading2
                : NULL;

            $page_translation->content2 = $request->has('content2')
                ? $request->content2
                : NULL;

            $page_translation->heading3 = $request->has('heading3')
                ? $request->heading3
                : NULL;

            $page_translation->content3 = $request->has('content3')
                ? $request->content3
                : NULL;

            $page_translation->content4 = $request->has('content4')
                ? $request->content4
                : NULL;

            $page_translation->content5 = $request->has('content5')
                ? $request->content5
                : NULL;

            $page_translation->heading4 = $request->has('heading4')
                ? $request->heading4
                : NULL;

            $page_translation->heading5 = $request->has('heading5')
                ? $request->heading5
                : NULL;

            $page_translation->heading6 = $request->has('heading6')
                ? $request->heading6
                : NULL;

            $page_translation->heading7 = $request->has('heading7')
                ? $request->heading7
                : NULL;

            $page_translation->heading8 = $request->has('heading8')
                ? $request->heading8
                : NULL;

            $page_translation->heading9 = $request->has('heading9')
                ? $request->heading9
                : NULL;

            /*
            * Update Meta SEO fields.
            */
            $page_translation->meta_title = $request->meta_title;
            $page_translation->meta_description = $request->meta_description;
            $page_translation->keywords = $request->keywords;

            /*
            * Prepare OG + Twitter SEO.
            *
            * If OG/Twitter still have their old values,
            * they will follow the new Meta values.
            *
            * If the user manually changed OG/Twitter,
            * the manually entered values will be preserved.
            */
            $seoData = $this->seoService->prepareUpdate(
                $oldMetaTitle,
                $oldOgTitle,
                $page_translation->meta_title,
                $request->og_title,

                $oldMetaDescription,
                $oldOgDescription,
                $page_translation->meta_description,
                $request->og_description,

                $oldTwitterTitle,
                $oldTwitterDescription,
                $request->twitter_title,
                $request->twitter_description
            );

            $page_translation->og_title = $seoData['og_title'];
            $page_translation->og_description = $seoData['og_description'];
            $page_translation->twitter_title = $seoData['twitter_title'];
            $page_translation->twitter_description = $seoData['twitter_description'];

            $page_translation->save();

            flash(
                trans('messages.page') . ' ' . trans('messages.updated_msg')
            )->success();

            return redirect()->route('website.pages');
        }

        flash(trans('messages.not_found'))->warning();

        return back();
    }

    public function enquiries(){
        $query = Contacts::latest();
        $contact = $query->paginate(20);
        return view('backend.contact', compact('contact'));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $page = Page::findOrFail($id);
        foreach ($page->page_translations as $key => $page_translation) {
            $page_translation->delete();
        }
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
