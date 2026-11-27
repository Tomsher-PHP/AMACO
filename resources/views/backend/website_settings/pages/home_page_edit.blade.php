@extends('backend.layouts.app')

@section('content')

@php
    $homeSettings = $page ? json_decode($page->data, true) : [];
@endphp

<style>
    .page-lang-nav .nav-link {
        color: #495057;
        background-color: #ffffff;
        border: 1px solid #dee2e6;
        border-radius: 4px;
        margin: 0 4px;
        font-weight: 600;
        transition: all 0.2s ease-in-out;
    }

    .page-lang-nav .nav-link:hover {
        color: #bd9d54;
        border-color: #bd9d54;
        background-color: #fdfaf2;
    }

    .page-lang-nav .nav-link.active {
        background-color: #bd9d54 !important;
        border-color: #bd9d54 !important;
        color: #ffffff !important;
        box-shadow: 0 2px 5px rgba(189, 157, 84, 0.35);
    }
</style>

<div class="row">
    <div class="col-xl-12 mx-auto">

        <form action="{{ route('business_settings.update') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <input type="hidden" name="type" value="{{ $page->type ?? 'home' }}">

            {{-- ============================================================
                HOMEPAGE HERO BANNER SECTION (WITH ARABIC TRANSLATION)
            ============================================================ --}}
            <div class="card mb-4 shadow-sm border">
                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 h6 font-weight-bold">
                        <i class="las la-image mr-1 text-primary"></i> {{ __('Banner Section') }}
                    </h5>
                    <span class="badge badge-inline badge-soft-info">{{ __('English & Arabic Dynamic Content') }}</span>
                </div>

                <div class="card-body">

                    {{-- Language Switcher Tabs --}}
                    <div class="card mb-3 shadow-none border">
                        <div class="card-header p-2 bg-light">
                            <ul class="nav nav-pills nav-fill w-100 page-lang-nav" id="homeBannerLangTabs" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active" id="home-banner-en-tab" data-toggle="tab" href="#home-banner-tab-en" role="tab" aria-controls="home-banner-tab-en" aria-selected="true">
                                        <img src="{{ static_asset('assets/img/flags/en.png') }}" height="12" class="mr-1" alt="EN">
                                        <span>{{ __('English Content') }}</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="home-banner-ar-tab" data-toggle="tab" href="#home-banner-tab-ar" role="tab" aria-controls="home-banner-tab-ar" aria-selected="false">
                                        <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="12" class="mr-1" alt="AR">
                                        <span>{{ __('Arabic Content') }}</span>
                                        @if(!empty($homeSettings['ar_banner_title']) || !empty($homeSettings['ar_banner_subtitle']) || !empty($homeSettings['ar_banner_description']))
                                            <span class="badge badge-success ml-1" style="font-size: 10px;">{{ __('Translated') }}</span>
                                        @else
                                            <span class="badge badge-secondary ml-1" style="font-size: 10px;">{{ __('Optional') }}</span>
                                        @endif
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>

                    {{-- Language Tab Content (Translatable Text) --}}
                    <div class="card shadow-none border mb-4">
                        <div class="card-body">
                            <div class="tab-content" id="homeBannerTabContent">

                                {{-- ENGLISH TAB --}}
                                <div class="tab-pane fade show active" id="home-banner-tab-en" role="tabpanel" aria-labelledby="home-banner-en-tab">
                                    <div class="form-group row">
                                        <label class="col-md-3 col-form-label font-weight-medium">
                                            <img src="{{ static_asset('assets/img/flags/en.png') }}" height="11" class="mr-1" alt="EN">
                                            {{ __('Banner Title') }}
                                        </label>
                                        <div class="col-md-9">
                                            <input
                                                type="text"
                                                name="banner_title"
                                                value="{{ $homeSettings['banner_title'] ?? ($homeSettings['hero_title'] ?? '') }}"
                                                class="form-control form-control-sm"
                                                placeholder="{{ __('e.g. Building Tomorrow with Precision & Power') }}"
                                            >
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-md-3 col-form-label font-weight-medium">
                                            <img src="{{ static_asset('assets/img/flags/en.png') }}" height="11" class="mr-1" alt="EN">
                                            {{ __('Banner Subtitle') }}
                                        </label>
                                        <div class="col-md-9">
                                            <input
                                                type="text"
                                                name="banner_subtitle"
                                                value="{{ $homeSettings['banner_subtitle'] ?? ($homeSettings['hero_subtitle'] ?? '') }}"
                                                class="form-control form-control-sm"
                                                placeholder="{{ __('e.g. Leading Heavy Equipment, Construction & Industrial Solutions in the UAE') }}"
                                            >
                                        </div>
                                    </div>

                                    <div class="form-group row mb-0">
                                        <label class="col-md-3 col-form-label font-weight-medium">
                                            <img src="{{ static_asset('assets/img/flags/en.png') }}" height="11" class="mr-1" alt="EN">
                                            {{ __('Banner Description') }}
                                        </label>
                                        <div class="col-md-9">
                                            <textarea
                                                name="banner_description"
                                                rows="4"
                                                class="form-control"
                                                placeholder="{{ __('Enter banner introduction description...') }}"
                                            >{{ $homeSettings['banner_description'] ?? '' }}</textarea>
                                        </div>
                                    </div>
                                </div>

                                {{-- ARABIC TAB --}}
                                <div class="tab-pane fade" id="home-banner-tab-ar" role="tabpanel" aria-labelledby="home-banner-ar-tab">
                                    <div class="alert alert-soft-info py-2 small mb-3">
                                        <i class="las la-info-circle mr-1"></i>
                                        {{ __('Arabic fields automatically display Right-to-Left (RTL). If left empty, English text is used as fallback.') }}
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-md-3 col-form-label font-weight-medium">
                                            <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="11" class="mr-1" alt="AR">
                                            {{ __('Banner Title') }}
                                        </label>
                                        <div class="col-md-9">
                                            <input
                                                type="text"
                                                name="ar_banner_title"
                                                value="{{ $homeSettings['ar_banner_title'] ?? '' }}"
                                                class="form-control form-control-sm text-right"
                                                dir="rtl"
                                            >
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-md-3 col-form-label font-weight-medium">
                                            <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="11" class="mr-1" alt="AR">
                                            {{ __('Banner Subtitle') }}
                                        </label>
                                        <div class="col-md-9">
                                            <input
                                                type="text"
                                                name="ar_banner_subtitle"
                                                value="{{ $homeSettings['ar_banner_subtitle'] ?? '' }}"
                                                class="form-control form-control-sm text-right"
                                                dir="rtl"
                                            >
                                        </div>
                                    </div>

                                    <div class="form-group row mb-0">
                                        <label class="col-md-3 col-form-label font-weight-medium">
                                            <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="11" class="mr-1" alt="AR">
                                            {{ __('Banner Description') }}
                                        </label>
                                        <div class="col-md-9">
                                            <textarea
                                                name="ar_banner_description"
                                                rows="4"
                                                class="form-control text-right"
                                                dir="rtl"
                                            >{{ $homeSettings['ar_banner_description'] ?? '' }}</textarea>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                    {{-- Banner Media Settings --}}
                    <div class="card shadow-none border mb-3">
                        <div class="card-header bg-light py-2">
                            <h6 class="mb-0 font-weight-bold">{{ __('Banner Media Configuration (Image or Vimeo Video)') }}</h6>
                        </div>
                        <div class="card-body">

                            {{-- Media Type Selector --}}
                            @php
                                $currentBannerMediaType = $homeSettings['banner_media_type'] ?? ($homeSettings['hero_media_type'] ?? 'image');
                            @endphp
                            <div class="form-group row">
                                <label class="col-md-3 col-form-label font-weight-medium">
                                    {{ __('Media Type') }}
                                </label>
                                <div class="col-md-9">
                                    <select
                                        name="banner_media_type"
                                        id="banner_media_type"
                                        class="form-control form-control-sm aiz-selectpicker"
                                        onchange="toggleHeroBannerType()"
                                    >
                                        <option value="image" {{ $currentBannerMediaType === 'image' ? 'selected' : '' }}>
                                            {{ __('Image Banner') }}
                                        </option>
                                        <option value="video" {{ $currentBannerMediaType === 'video' ? 'selected' : '' }}>
                                            {{ __('Video Banner (Vimeo)') }}
                                        </option>
                                    </select>
                                </div>
                            </div>

                            {{-- IMAGE MEDIA FIELDS --}}
                            <div id="bannerImageFields" class="{{ $currentBannerMediaType === 'video' ? 'd-none' : '' }}">
                                {{-- Desktop Banner Image --}}
                                <div class="form-group row">
                                    <label class="col-md-3 col-form-label font-weight-medium">
                                        <i class="las la-desktop mr-1 text-primary"></i>
                                        {{ __('Desktop Banner Image') }}
                                        <small class="d-block text-muted">{{ __('Recommended: 1920x650 px') }}</small>
                                    </label>
                                    <div class="col-md-9">
                                        <div class="input-group" data-toggle="aizuploader" data-type="image">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text bg-soft-secondary font-weight-medium">{{ __('Browse') }}</div>
                                            </div>
                                            <div class="form-control form-control-sm file-amount">{{ __('Choose File') }}</div>
                                            <input
                                                value="{{ $homeSettings['banner_image'] ?? ($homeSettings['hero_image'] ?? '') }}"
                                                type="hidden"
                                                name="banner_image"
                                                class="selected-files"
                                            >
                                        </div>
                                        <div class="file-preview box sm"></div>
                                    </div>
                                </div>

                                {{-- Mobile Banner Image --}}
                                <div class="form-group row">
                                    <label class="col-md-3 col-form-label font-weight-medium">
                                        <i class="las la-mobile mr-1 text-success"></i>
                                        {{ __('Mobile Banner Image') }}
                                        <small class="d-block text-muted">{{ __('Recommended: 768x650 px') }}</small>
                                    </label>
                                    <div class="col-md-9">
                                        <div class="input-group" data-toggle="aizuploader" data-type="image">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text bg-soft-secondary font-weight-medium">{{ __('Browse') }}</div>
                                            </div>
                                            <div class="form-control form-control-sm file-amount">{{ __('Choose File') }}</div>
                                            <input
                                                value="{{ $homeSettings['banner_mobile_image'] ?? '' }}"
                                                type="hidden"
                                                name="banner_mobile_image"
                                                class="selected-files"
                                            >
                                        </div>
                                        <div class="file-preview box sm"></div>
                                        <small class="text-muted">{{ __('Optimized graphic for mobile screens. If omitted, desktop image is used.') }}</small>
                                    </div>
                                </div>

                                {{-- Optional Arabic Image Overrides --}}
                                <div class="border-top pt-3 mt-3">
                                    <span class="font-weight-bold text-muted small d-block mb-3">
                                        <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="11" class="mr-1" alt="AR">
                                        {{ __('Arabic Media Overrides (Optional)') }}
                                    </span>

                                    <div class="form-group row">
                                        <label class="col-md-3 col-form-label font-weight-medium">
                                            {{ __('Arabic Desktop Image') }}
                                        </label>
                                        <div class="col-md-9">
                                            <div class="input-group" data-toggle="aizuploader" data-type="image">
                                                <div class="input-group-prepend">
                                                    <div class="input-group-text bg-soft-secondary font-weight-medium">{{ __('Browse') }}</div>
                                                </div>
                                                <div class="form-control form-control-sm file-amount">{{ __('Choose File') }}</div>
                                                <input
                                                    value="{{ $homeSettings['ar_banner_image'] ?? '' }}"
                                                    type="hidden"
                                                    name="ar_banner_image"
                                                    class="selected-files"
                                                >
                                            </div>
                                            <div class="file-preview box sm"></div>
                                        </div>
                                    </div>

                                    <div class="form-group row mb-0">
                                        <label class="col-md-3 col-form-label font-weight-medium">
                                            {{ __('Arabic Mobile Image') }}
                                        </label>
                                        <div class="col-md-9">
                                            <div class="input-group" data-toggle="aizuploader" data-type="image">
                                                <div class="input-group-prepend">
                                                    <div class="input-group-text bg-soft-secondary font-weight-medium">{{ __('Browse') }}</div>
                                                </div>
                                                <div class="form-control form-control-sm file-amount">{{ __('Choose File') }}</div>
                                                <input
                                                    value="{{ $homeSettings['ar_banner_mobile_image'] ?? '' }}"
                                                    type="hidden"
                                                    name="ar_banner_mobile_image"
                                                    class="selected-files"
                                                >
                                            </div>
                                            <div class="file-preview box sm"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- VIDEO MEDIA FIELDS (VIMEO) --}}
                            <div id="bannerVideoFields" class="{{ $currentBannerMediaType === 'video' ? '' : 'd-none' }}">
                                {{-- Desktop Vimeo URL --}}
                                <div class="form-group row">
                                    <label class="col-md-3 col-form-label font-weight-medium">
                                        <i class="lab la-vimeo mr-1 text-info"></i>
                                        {{ __('Desktop Vimeo Video URL') }}
                                    </label>
                                    <div class="col-md-9">
                                        <input
                                            type="text"
                                            name="banner_video_url"
                                            value="{{ $homeSettings['banner_video_url'] ?? ($homeSettings['hero_video_url'] ?? '') }}"
                                            class="form-control form-control-sm"
                                            placeholder="https://vimeo.com/123456789"
                                        >
                                        <small class="text-muted">{{ __('Paste full Vimeo video URL or video ID.') }}</small>
                                    </div>
                                </div>

                                {{-- Mobile Vimeo URL --}}
                                <div class="form-group row">
                                    <label class="col-md-3 col-form-label font-weight-medium">
                                        <i class="lab la-vimeo mr-1 text-info"></i>
                                        {{ __('Mobile Vimeo Video URL') }}
                                    </label>
                                    <div class="col-md-9">
                                        <input
                                            type="text"
                                            name="banner_mobile_video_url"
                                            value="{{ $homeSettings['banner_mobile_video_url'] ?? ($homeSettings['hero_mobile_video_url'] ?? '') }}"
                                            class="form-control form-control-sm"
                                            placeholder="https://vimeo.com/123456789"
                                        >
                                        <small class="text-muted">{{ __('Optional portrait/mobile video clip. If blank, desktop video is used.') }}</small>
                                    </div>
                                </div>

                                {{-- Optional Arabic Video Overrides --}}
                                <div class="border-top pt-3 mt-3">
                                    <span class="font-weight-bold text-muted small d-block mb-3">
                                        <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="11" class="mr-1" alt="AR">
                                        {{ __('Arabic Video Overrides (Optional)') }}
                                    </span>

                                    <div class="form-group row">
                                        <label class="col-md-3 col-form-label font-weight-medium">
                                            {{ __('Arabic Desktop Vimeo URL') }}
                                        </label>
                                        <div class="col-md-9">
                                            <input
                                                type="text"
                                                name="ar_banner_video_url"
                                                value="{{ $homeSettings['ar_banner_video_url'] ?? '' }}"
                                                class="form-control form-control-sm"
                                                placeholder="https://vimeo.com/..."
                                            >
                                        </div>
                                    </div>

                                    <div class="form-group row mb-0">
                                        <label class="col-md-3 col-form-label font-weight-medium">
                                            {{ __('Arabic Mobile Vimeo URL') }}
                                        </label>
                                        <div class="col-md-9">
                                            <input
                                                type="text"
                                                name="ar_banner_mobile_video_url"
                                                value="{{ $homeSettings['ar_banner_mobile_video_url'] ?? '' }}"
                                                class="form-control form-control-sm"
                                                placeholder="https://vimeo.com/..."
                                            >
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>
            </div>

            {{-- ============================================================
                2. ABOUT US SECTION (ABOUT AMACO INVESTMENT)
            ============================================================ --}}
            <div class="card mb-4 shadow-sm border">
                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 h6 font-weight-bold">
                        <i class="las la-building mr-1 text-primary"></i> {{ __('About Us Section (About Amaco Investment)') }}
                    </h5>
                    <span class="badge badge-inline badge-soft-info">{{ __('English & Arabic Dynamic Content') }}</span>
                </div>

                <div class="card-body">

                    {{-- Language Switcher Tabs --}}
                    <div class="card mb-3 shadow-none border">
                        <div class="card-header p-2 bg-light">
                            <ul class="nav nav-pills nav-fill w-100 page-lang-nav" id="homeAboutLangTabs" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active" id="home-about-en-tab" data-toggle="tab" href="#home-about-tab-en" role="tab" aria-controls="home-about-tab-en" aria-selected="true">
                                        <img src="{{ static_asset('assets/img/flags/en.png') }}" height="12" class="mr-1" alt="EN">
                                        <span>{{ __('English Content') }}</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="home-about-ar-tab" data-toggle="tab" href="#home-about-tab-ar" role="tab" aria-controls="home-about-tab-ar" aria-selected="false">
                                        <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="12" class="mr-1" alt="AR">
                                        <span>{{ __('Arabic Content') }}</span>
                                        @if(!empty($homeSettings['ar_about_title']) || !empty($homeSettings['ar_about_subtitle']) || !empty($homeSettings['ar_about_description']) || !empty($homeSettings['ar_about_short_description']))
                                            <span class="badge badge-success ml-1" style="font-size: 10px;">{{ __('Translated') }}</span>
                                        @else
                                            <span class="badge badge-secondary ml-1" style="font-size: 10px;">{{ __('Optional') }}</span>
                                        @endif
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>

                    {{-- Language Tab Content --}}
                    <div class="card shadow-none border mb-4">
                        <div class="card-body">
                            <div class="tab-content" id="homeAboutTabContent">

                                {{-- ENGLISH TAB --}}
                                <div class="tab-pane fade show active" id="home-about-tab-en" role="tabpanel" aria-labelledby="home-about-en-tab">
                                    {{-- Section Subtitle / Top Tagline --}}
                                    <div class="form-group row">
                                        <label class="col-md-3 col-form-label font-weight-medium">
                                            <img src="{{ static_asset('assets/img/flags/en.png') }}" height="11" class="mr-1" alt="EN">
                                            {{ __('Top Subtitle / Tagline') }}
                                        </label>
                                        <div class="col-md-9">
                                            <input
                                                type="text"
                                                name="about_subtitle"
                                                value="{{ $homeSettings['about_subtitle'] ?? ($homeSettings['group_intro_highlight'] ?? '') }}"
                                                class="form-control form-control-sm"
                                                placeholder="{{ __('e.g. ABOUT AMACO INVESTMENT') }}"
                                            >
                                            <small class="text-muted">{{ __('Small uppercase label displayed above the main heading.') }}</small>
                                        </div>
                                    </div>

                                    {{-- Main Title / Heading --}}
                                    <div class="form-group row">
                                        <label class="col-md-3 col-form-label font-weight-medium">
                                            <img src="{{ static_asset('assets/img/flags/en.png') }}" height="11" class="mr-1" alt="EN">
                                            {{ __('Main Heading') }}
                                        </label>
                                        <div class="col-md-9">
                                            <input
                                                type="text"
                                                name="about_title"
                                                value="{{ $homeSettings['about_title'] ?? ($homeSettings['group_intro_title'] ?? '') }}"
                                                class="form-control form-control-sm"
                                                placeholder="{{ __('e.g. A Legacy Of Excellence, Innovation & Growth') }}"
                                            >
                                        </div>
                                    </div>

                                    {{-- Left Column Short Intro --}}
                                    <div class="form-group row">
                                        <label class="col-md-3 col-form-label font-weight-medium">
                                            <img src="{{ static_asset('assets/img/flags/en.png') }}" height="11" class="mr-1" alt="EN">
                                            {{ __('Intro Description (Left Column)') }}
                                        </label>
                                        <div class="col-md-9">
                                            <textarea
                                                name="about_short_description"
                                                rows="3"
                                                class="form-control"
                                                placeholder="{{ __('e.g. Amaco Investment group was founded in 2004. A locally based company headquartered in Dubai office : The Curve Bldg. Office M61 , Shik Zayed Rd , Dubai , UAE .') }}"
                                            >{{ $homeSettings['about_short_description'] ?? '' }}</textarea>
                                        </div>
                                    </div>

                                    {{-- Right Column Detailed Description --}}
                                    <div class="form-group row">
                                        <label class="col-md-3 col-form-label font-weight-medium">
                                            <img src="{{ static_asset('assets/img/flags/en.png') }}" height="11" class="mr-1" alt="EN">
                                            {{ __('Detailed Description (Right Column)') }}
                                        </label>
                                        <div class="col-md-9">
                                            <textarea
                                                name="about_description"
                                                rows="5"
                                                class="form-control"
                                                placeholder="{{ __('e.g. Amaco\'s history has been characterized by far-reaching decisions and progressive thinking...') }}"
                                            >{{ $homeSettings['about_description'] ?? ($homeSettings['group_intro_description'] ?? '') }}</textarea>
                                        </div>
                                    </div>

                                    {{-- Button Text & Link --}}
                                    <div class="form-group row mb-0">
                                        <label class="col-md-3 col-form-label font-weight-medium">
                                            <img src="{{ static_asset('assets/img/flags/en.png') }}" height="11" class="mr-1" alt="EN">
                                            {{ __('Action Button') }}
                                        </label>
                                        <div class="col-md-9">
                                            <div class="row">
                                                <div class="col-md-6 mb-2 mb-md-0">
                                                    <input
                                                        type="text"
                                                        name="about_button_text"
                                                        value="{{ $homeSettings['about_button_text'] ?? ($homeSettings['group_intro_btn_text'] ?? '') }}"
                                                        class="form-control form-control-sm"
                                                        placeholder="{{ __('Button Text (e.g. VIEW MORE ABOUT US)') }}"
                                                    >
                                                </div>
                                                <div class="col-md-6">
                                                    <input
                                                        type="text"
                                                        name="about_button_link"
                                                        value="{{ $homeSettings['about_button_link'] ?? ($homeSettings['group_intro_btn_link'] ?? '') }}"
                                                        class="form-control form-control-sm"
                                                        placeholder="{{ __('Button Link (e.g. /about)') }}"
                                                    >
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                {{-- ARABIC TAB --}}
                                <div class="tab-pane fade" id="home-about-tab-ar" role="tabpanel" aria-labelledby="home-about-ar-tab">
                                    <div class="alert alert-soft-info py-2 small mb-3">
                                        <i class="las la-info-circle mr-1"></i>
                                        {{ __('Arabic fields automatically display Right-to-Left (RTL). If left empty, English text is used as fallback.') }}
                                    </div>

                                    {{-- Arabic Subtitle --}}
                                    <div class="form-group row">
                                        <label class="col-md-3 col-form-label font-weight-medium">
                                            <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="11" class="mr-1" alt="AR">
                                            {{ __('Top Subtitle / Tagline') }}
                                        </label>
                                        <div class="col-md-9">
                                            <input
                                                type="text"
                                                name="ar_about_subtitle"
                                                value="{{ $homeSettings['ar_about_subtitle'] ?? '' }}"
                                                class="form-control form-control-sm text-right"
                                                dir="rtl"
                                            >
                                        </div>
                                    </div>

                                    {{-- Arabic Heading --}}
                                    <div class="form-group row">
                                        <label class="col-md-3 col-form-label font-weight-medium">
                                            <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="11" class="mr-1" alt="AR">
                                            {{ __('Main Heading') }}
                                        </label>
                                        <div class="col-md-9">
                                            <input
                                                type="text"
                                                name="ar_about_title"
                                                value="{{ $homeSettings['ar_about_title'] ?? '' }}"
                                                class="form-control form-control-sm text-right"
                                                dir="rtl"
                                            >
                                        </div>
                                    </div>

                                    {{-- Arabic Left Column Intro --}}
                                    <div class="form-group row">
                                        <label class="col-md-3 col-form-label font-weight-medium">
                                            <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="11" class="mr-1" alt="AR">
                                            {{ __('Intro Description (Left Column)') }}
                                        </label>
                                        <div class="col-md-9">
                                            <textarea
                                                name="ar_about_short_description"
                                                rows="3"
                                                class="form-control text-right"
                                                dir="rtl"
                                            >{{ $homeSettings['ar_about_short_description'] ?? '' }}</textarea>
                                        </div>
                                    </div>

                                    {{-- Arabic Right Column Description --}}
                                    <div class="form-group row">
                                        <label class="col-md-3 col-form-label font-weight-medium">
                                            <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="11" class="mr-1" alt="AR">
                                            {{ __('Detailed Description (Right Column)') }}
                                        </label>
                                        <div class="col-md-9">
                                            <textarea
                                                name="ar_about_description"
                                                rows="5"
                                                class="form-control text-right"
                                                dir="rtl"
                                            >{{ $homeSettings['ar_about_description'] ?? '' }}</textarea>
                                        </div>
                                    </div>

                                    {{-- Arabic Button --}}
                                    <div class="form-group row mb-0">
                                        <label class="col-md-3 col-form-label font-weight-medium">
                                            <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="11" class="mr-1" alt="AR">
                                            {{ __('Action Button') }}
                                        </label>
                                        <div class="col-md-9">
                                            <div class="row">
                                                <div class="col-md-6 mb-2 mb-md-0">
                                                    <input
                                                        type="text"
                                                        name="ar_about_button_text"
                                                        value="{{ $homeSettings['ar_about_button_text'] ?? '' }}"
                                                        class="form-control form-control-sm text-right"
                                                        dir="rtl"
                                                    >
                                                </div>
                                                <div class="col-md-6">
                                                    <input
                                                        type="text"
                                                        name="ar_about_button_link"
                                                        value="{{ $homeSettings['ar_about_button_link'] ?? '' }}"
                                                        class="form-control form-control-sm"
                                                        placeholder="{{ __('Optional Arabic link (or leave blank to use English link)') }}"
                                                    >
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                    {{-- Section Image (Top Right in Layout) --}}
                    <div class="card shadow-none border mb-0">
                        <div class="card-header bg-light py-2">
                            <h6 class="mb-0 font-weight-bold">{{ __('Section Image (Top Right Graphic)') }}</h6>
                        </div>
                        <div class="card-body">
                            <div class="form-group row">
                                <label class="col-md-3 col-form-label font-weight-medium">
                                    {{ __('Section Image') }}
                                    <small class="d-block text-muted">{{ __('Architectural drawing / photo') }}</small>
                                </label>
                                <div class="col-md-9">
                                    <div class="input-group" data-toggle="aizuploader" data-type="image">
                                        <div class="input-group-prepend">
                                            <div class="input-group-text bg-soft-secondary font-weight-medium">{{ __('Browse') }}</div>
                                        </div>
                                        <div class="form-control form-control-sm file-amount">{{ __('Choose File') }}</div>
                                        <input
                                            value="{{ $homeSettings['about_image'] ?? ($homeSettings['group_intro_image'] ?? '') }}"
                                            type="hidden"
                                            name="about_image"
                                            class="selected-files"
                                        >
                                    </div>
                                    <div class="file-preview box sm"></div>
                                </div>
                            </div>

                            <div class="form-group row mb-0 border-top pt-3">
                                <label class="col-md-3 col-form-label font-weight-medium">
                                    <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="11" class="mr-1" alt="AR">
                                    {{ __('Arabic Image Override (Optional)') }}
                                </label>
                                <div class="col-md-9">
                                    <div class="input-group" data-toggle="aizuploader" data-type="image">
                                        <div class="input-group-prepend">
                                            <div class="input-group-text bg-soft-secondary font-weight-medium">{{ __('Browse') }}</div>
                                        </div>
                                        <div class="form-control form-control-sm file-amount">{{ __('Choose File') }}</div>
                                        <input
                                            value="{{ $homeSettings['ar_about_image'] ?? '' }}"
                                            type="hidden"
                                            name="ar_about_image"
                                            class="selected-files"
                                        >
                                    </div>
                                    <div class="file-preview box sm"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            {{-- Update Button --}}
            <div class="text-right mb-4">
                <button type="submit" class="btn btn-primary">
                    <i class="las la-save mr-1"></i> {{ __('Save & Update') }}
                </button>
            </div>

        </form>

    </div>
</div>

@endsection

@section('script')
<script type="text/javascript">
    function toggleHeroBannerType() {
        var type = $('#banner_media_type').val();
        if (type === 'video') {
            $('#bannerVideoFields').removeClass('d-none');
            $('#bannerImageFields').addClass('d-none');
        } else {
            $('#bannerImageFields').removeClass('d-none');
            $('#bannerVideoFields').addClass('d-none');
        }
    }

    $(function () {
        toggleHeroBannerType();
    });
</script>
@endsection
