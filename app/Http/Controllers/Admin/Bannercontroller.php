<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\BannerTranslation;
use App\Models\Service;
use App\Models\SubsidiaryCompany;
use Cache;
use Illuminate\Http\Request;
use Artisan;
class Bannercontroller extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'permission:website_setup']);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $banners = Banner::with(['mainImage', 'mobileImage', 'mainVideo', 'mobileVideo', 'banner_translations'])->latest()->paginate(15);
        return view('backend.banners.index', compact('banners'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('backend.banners.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $rules = [
            'name' => 'required',
            'banner_type' => 'required|in:image,video',
            'link_type' => 'required',
            'status' => 'required',
            'link' => 'nullable|required_if:link_type,external',
            'link_ref_id' => 'nullable|required_if:link_type,service,subsidiary',
        ];

        if ($request->banner_type === 'image') {
            $rules['banner'] = 'required';
        } else {
            $rules['vimeo_url'] = 'required';
        }

        $request->validate($rules, [
            'banner.required' => "Please upload a desktop banner image",
            'vimeo_url.required' => "Please enter a desktop Vimeo link",
            'link.required_if' => "Please enter a valid link",
            'link_ref_id.required_if' => "Please select an option",
        ]);

        $bannerType = $request->input('banner_type', 'image');
        $videoType  = 'vimeo';

        $image = $bannerType === 'image' ? $request->banner : null;
        $mobileImage = $bannerType === 'image' ? ($request->mobile_banner ?: null) : null;

        $vimeoUrl = $bannerType === 'video' ? $request->vimeo_url : null;
        $mobileVimeoUrl = $bannerType === 'video' ? ($request->mobile_vimeo_url ?: null) : null;

        $banner = Banner::create([
            'name'             => $request->name,
            'banner_type'      => $bannerType,
            'video_type'       => $videoType,
            'link_type'        => $request->link_type,
            'link_ref'         => $request->link_type,
            'link_ref_id'      => $request->link_ref_id,
            'link'             => $request->link,
            'status'           => $request->status,
            'image'            => $image,
            'mobile_image'     => $mobileImage,
            'video'            => null,
            'mobile_video'     => null,
            'vimeo_url'        => $vimeoUrl,
            'mobile_vimeo_url' => $mobileVimeoUrl,
            'title'            => $request->title,
            'sub_title'        => $request->sub_title,
            'description'      => $request->description,
            'btn_text'         => $request->btn_text,
        ]);

        // English translation
        BannerTranslation::updateOrCreate(
            ['banner_id' => $banner->id, 'lang' => 'en'],
            [
                'name'             => $request->name,
                'title'            => $request->title,
                'sub_title'        => $request->sub_title,
                'description'      => $request->description,
                'btn_text'         => $request->btn_text,
                'image'            => $image,
                'mobile_image'     => $mobileImage,
                'video'            => null,
                'mobile_video'     => null,
                'vimeo_url'        => $vimeoUrl,
                'mobile_vimeo_url' => $mobileVimeoUrl,
            ]
        );

        // Arabic translation if provided
        if ($request->filled('ar_title') || $request->filled('ar_sub_title') || $request->filled('ar_description') || $request->filled('ar_btn_text') || $request->filled('ar_name') || $request->filled('ar_banner') || $request->filled('ar_mobile_banner') || $request->filled('ar_vimeo_url') || $request->filled('ar_mobile_vimeo_url')) {
            BannerTranslation::updateOrCreate(
                ['banner_id' => $banner->id, 'lang' => 'ar'],
                [
                    'name'             => $request->ar_name ?: $request->name,
                    'title'            => $request->ar_title,
                    'sub_title'        => $request->ar_sub_title,
                    'description'      => $request->ar_description,
                    'btn_text'         => $request->ar_btn_text,
                    'image'            => $bannerType === 'image' ? ($request->ar_banner ?: null) : null,
                    'mobile_image'     => $bannerType === 'image' ? ($request->ar_mobile_banner ?: null) : null,
                    'video'            => null,
                    'mobile_video'     => null,
                    'vimeo_url'        => $bannerType === 'video' ? ($request->ar_vimeo_url ?: null) : null,
                    'mobile_vimeo_url' => $bannerType === 'video' ? ($request->ar_mobile_vimeo_url ?: null) : null,
                ]
            );
        }

        Artisan::call('cache:clear');
        flash(trans('messages.banner').' '.trans('messages.created_msg'))->success();
        return redirect()->route('banners.index');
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
     * @param  \Illuminate\Http\Request  $request
     * @param  mixed  $banner
     * @return \Illuminate\Http\Response
     */
    public function edit(Request $request, $banner)
    {
        $lang = $request->lang ?: 'en';
        if (!($banner instanceof Banner)) {
            $banner = Banner::findOrFail($banner);
        }
        $banner->loadMissing(['mainImage', 'mobileImage', 'mainVideo', 'mobileVideo', 'banner_translations']);
        return view('backend.banners.edit', compact('banner', 'lang'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  mixed  $banner
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $banner)
    {
        $rules = [
            'name' => 'required',
            'banner_type' => 'required|in:image,video',
            'link_type' => 'required',
            'status' => 'required',
            'link' => 'nullable|required_if:link_type,external',
            'link_ref_id' => 'nullable|required_if:link_type,service,subsidiary',
        ];

        if ($request->banner_type === 'image') {
            $rules['banner'] = 'required';
        } else {
            $rules['vimeo_url'] = 'required';
        }

        $request->validate($rules, [
            'banner.required' => "Please upload a desktop banner image",
            'vimeo_url.required' => "Please enter a desktop Vimeo link",
            'link.required_if' => "Please enter a valid link",
            'link_ref_id.required_if' => "Please select an option",
        ]);

        if (!($banner instanceof Banner)) {
            $banner = Banner::findOrFail($banner);
        }

        $bannerType = $request->input('banner_type', 'image');
        $videoType  = 'vimeo';

        $image = $bannerType === 'image' ? $request->banner : null;
        $mobileImage = $bannerType === 'image' ? ($request->mobile_banner ?: null) : null;

        $vimeoUrl = $bannerType === 'video' ? $request->vimeo_url : null;
        $mobileVimeoUrl = $bannerType === 'video' ? ($request->mobile_vimeo_url ?: null) : null;

        $banner->name             = $request->name;
        $banner->banner_type      = $bannerType;
        $banner->video_type       = $videoType;
        $banner->link_type        = $request->link_type;
        $banner->link_ref         = $request->link_type;
        $banner->link_ref_id      = $request->link_ref_id;
        $banner->link             = $request->link;
        $banner->status           = $request->status;
        $banner->image            = $image;
        $banner->mobile_image     = $mobileImage;
        $banner->video            = null;
        $banner->mobile_video     = null;
        $banner->vimeo_url        = $vimeoUrl;
        $banner->mobile_vimeo_url = $mobileVimeoUrl;
        $banner->title            = $request->title;
        $banner->sub_title        = $request->sub_title;
        $banner->description      = $request->description;
        $banner->btn_text         = $request->btn_text;
        $banner->save();

        // English translation
        BannerTranslation::updateOrCreate(
            ['banner_id' => $banner->id, 'lang' => 'en'],
            [
                'name'             => $request->name,
                'title'            => $request->title,
                'sub_title'        => $request->sub_title,
                'description'      => $request->description,
                'btn_text'         => $request->btn_text,
                'image'            => $image,
                'mobile_image'     => $mobileImage,
                'video'            => null,
                'mobile_video'     => null,
                'vimeo_url'        => $vimeoUrl,
                'mobile_vimeo_url' => $mobileVimeoUrl,
            ]
        );

        // Arabic translation if provided
        if ($request->filled('ar_title') || $request->filled('ar_sub_title') || $request->filled('ar_description') || $request->filled('ar_btn_text') || $request->filled('ar_name') || $request->filled('ar_banner') || $request->filled('ar_mobile_banner') || $request->filled('ar_vimeo_url') || $request->filled('ar_mobile_vimeo_url')) {
            BannerTranslation::updateOrCreate(
                ['banner_id' => $banner->id, 'lang' => 'ar'],
                [
                    'name'             => $request->ar_name ?: $request->name,
                    'title'            => $request->ar_title,
                    'sub_title'        => $request->ar_sub_title,
                    'description'      => $request->ar_description,
                    'btn_text'         => $request->ar_btn_text,
                    'image'            => $bannerType === 'image' ? ($request->ar_banner ?: null) : null,
                    'mobile_image'     => $bannerType === 'image' ? ($request->ar_mobile_banner ?: null) : null,
                    'video'            => null,
                    'mobile_video'     => null,
                    'vimeo_url'        => $bannerType === 'video' ? ($request->ar_vimeo_url ?: null) : null,
                    'mobile_vimeo_url' => $bannerType === 'video' ? ($request->ar_mobile_vimeo_url ?: null) : null,
                ]
            );
        }

        Artisan::call('cache:clear');
        flash(trans('messages.banner').' '.trans('messages.updated_msg'))->success();
        return redirect()->route('banners.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Banner $banner)
    {
        $banner->delete();
        Cache::forget('smallBanners');
        flash(trans('messages.banner').' '.trans('messages.deleted_msg'))->success();
        return redirect()->route('banners.index');
    }

    public function get_form(Request $request)
    {
        $old_data = html_entity_decode($request->old_data ?? '');

        if ($request->link_type == "service") {
            $services = Service::select(['id', 'name'])->where('status', 1)->orderBy('name', 'asc')->get();
            return view('partials.banners.banner_form_service', compact('services', 'old_data'));
        } elseif ($request->link_type == "subsidiary") {
            $subsidiaries = SubsidiaryCompany::select(['id', 'name'])->where(function ($q) {
                $q->where('status', 'published')->orWhere('status', 1);
            })->orderBy('name', 'asc')->get();
            return view('partials.banners.banner_form_subsidiary', compact('subsidiaries', 'old_data'));
        } elseif ($request->link_type == "external") {
            return view('partials.banners.banner_form', compact('old_data'));
        } else {
            return view('partials.banners.banner_form', compact('old_data'));
        }
    }
}
