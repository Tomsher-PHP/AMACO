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

    .mvv-tab-nav .nav-link {
        font-weight: 700;
        font-size: 13px;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        color: #495057;
        background-color: #f1f2f4;
        border: 1px solid #dee2e6;
        border-radius: 4px;
        margin-right: 6px;
        padding: 10px 24px;
        transition: all 0.2s ease-in-out;
    }

    .mvv-tab-nav .nav-link:hover {
        background-color: #e9ecef;
        color: #bd9d54;
    }

    .mvv-tab-nav .nav-link.active {
        background-color: #bd9d54 !important;
        border-color: #bd9d54 !important;
        color: #ffffff !important;
        box-shadow: 0 2px 6px rgba(189, 157, 84, 0.35);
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
                    <div class="card shadow-none border mb-0">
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

                </div>
            </div>

            {{-- ============================================================
                3. MISSION, VISION & DYNAMIC TABS SECTION (WITH ARABIC SUPPORT)
            ============================================================ --}}
            @php
                $rawTabs = $homeSettings['tabs'] ?? [];
                if (empty($rawTabs) || !is_array($rawTabs)) {
                    $rawTabs = [
                        [
                            'tab_title' => $homeSettings['mission_tab_title'] ?? 'MISSION',
                            'ar_tab_title' => $homeSettings['ar_mission_tab_title'] ?? 'الرسالة',
                            'title' => $homeSettings['mission_title'] ?? 'Why We Exist?',
                            'ar_title' => $homeSettings['ar_mission_title'] ?? 'لماذا نحن هنا؟',
                            'description' => $homeSettings['mission_description'] ?? 'Our mission is to help individuals and corporations to determine and achieve their financial and fund raising goals through a comprehensive financial management process. Our role is that of an independent and trusted financial counselor, providing personalized service with uncompromising integrity.',
                            'ar_description' => $homeSettings['ar_mission_description'] ?? 'تتمثل مهمتنا في مساعدة الأفراد والشركات على تحديد وتحقيق أهدافهم المالية وتطلعاتهم في زيادة رأس المال من خلال عملية إدارة مالية شاملة. إن دورنا هو دور المستشار المالي المستقل والموثوق، حيث نقدم خدمات مخصصة بنزاهة لا تهاون فيها.',
                            'icon' => $homeSettings['mission_icon'] ?? null,
                            'image' => $homeSettings['mission_image'] ?? null,
                        ],
                        [
                            'tab_title' => $homeSettings['vision_tab_title'] ?? 'VISION',
                            'ar_tab_title' => $homeSettings['ar_vision_tab_title'] ?? 'الرؤية',
                            'title' => $homeSettings['vision_title'] ?? 'Where We Are Headed',
                            'ar_title' => $homeSettings['ar_vision_title'] ?? 'إلى أين نتجه؟',
                            'description' => $homeSettings['vision_description'] ?? 'To be a pioneering and internationally recognized investment leader, establishing benchmarks for excellence, innovative financial stewardship, and sustainable wealth creation across industries.',
                            'ar_description' => $homeSettings['ar_vision_description'] ?? 'أن نكون رواداً استثماريين معترفاً بنا إقليمياً ودولياً، نضع معايير جديدة للتميز والإشراف المالي المبتكر وخلق ثروات مستدامة عبر مختلف القطاعات الصناعية والتجارية.',
                            'icon' => $homeSettings['vision_icon'] ?? null,
                            'image' => $homeSettings['vision_image'] ?? null,
                        ],
                        [
                            'tab_title' => $homeSettings['values_tab_title'] ?? 'VALUES',
                            'ar_tab_title' => $homeSettings['ar_values_tab_title'] ?? 'القيم',
                            'title' => $homeSettings['values_title'] ?? 'What Guides Us',
                            'ar_title' => $homeSettings['ar_values_title'] ?? 'قيمنا ومبادئنا',
                            'description' => $homeSettings['values_description'] ?? 'Integrity, transparency, continuous innovation, and client-centric commitment form the core pillars that guide our every strategic decision and long-term partnership.',
                            'ar_description' => $homeSettings['ar_values_description'] ?? 'النزاهة والشفافية والابتكار المستمر والالتزام الذي يضع العميل في المقام الأول، تشكل الركائز الأساسية التي توجه كافة قراراتنا الاستراتيجية وشراكاتنا طويلة الأجل.',
                            'icon' => $homeSettings['values_icon'] ?? null,
                            'image' => $homeSettings['values_image'] ?? null,
                        ],
                    ];
                }
            @endphp

            <div class="card mb-4 shadow-sm border">
                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-0 h6 font-weight-bold">
                            <i class="las la-bullseye mr-1 text-primary"></i> {{ __('Mission, Vision & Dynamic Tabs Section') }}
                        </h5>
                        <small class="text-muted">{{ __('Manage Mission, Vision, Values and add unlimited custom tabs with English & Arabic translations') }}</small>
                    </div>
                    <button type="button" class="btn btn-sm btn-primary font-weight-bold" onclick="addNewTabItem()">
                        <i class="las la-plus mr-1"></i> {{ __('Add New Tab') }}
                    </button>
                </div>

                <div class="card-body">

                    <div id="dynamicTabsContainer">
                        @foreach($rawTabs as $index => $tabItem)
                            <div class="card border mb-3 tab-item-card shadow-none" data-tab-index="{{ $index }}">
                                <div class="card-header bg-soft-secondary py-2 px-3 d-flex justify-content-between align-items-center">
                                    <div class="d-flex align-items-center">
                                        <span class="badge badge-primary mr-2 tab-number-badge">#{{ $index + 1 }}</span>
                                        <span class="font-weight-bold text-dark tab-display-title">
                                            {{ !empty($tabItem['tab_title']) ? $tabItem['tab_title'] : __('Tab') . ' #' . ($index + 1) }}
                                        </span>
                                    </div>
                                    <div>
                                        <button type="button" class="btn btn-sm btn-outline-danger btn-icon" onclick="removeTabCard(this)" title="{{ __('Delete Tab') }}">
                                            <i class="las la-trash"></i>
                                        </button>
                                    </div>
                                </div>

                                <div class="card-body">
                                    {{-- Language Switcher for this Tab Item --}}
                                    <div class="card mb-3 shadow-none border">
                                        <div class="card-header p-2 bg-light">
                                            <ul class="nav nav-pills nav-fill w-100 page-lang-nav" role="tablist">
                                                <li class="nav-item">
                                                    <a class="nav-link active" data-toggle="tab" href="#tab-item-en-{{ $index }}" role="tab">
                                                        <img src="{{ static_asset('assets/img/flags/en.png') }}" height="12" class="mr-1" alt="EN">
                                                        <span>{{ __('English Content') }}</span>
                                                    </a>
                                                </li>
                                                <li class="nav-item">
                                                    <a class="nav-link" data-toggle="tab" href="#tab-item-ar-{{ $index }}" role="tab">
                                                        <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="12" class="mr-1" alt="AR">
                                                        <span>{{ __('Arabic Content') }}</span>
                                                        @if(!empty($tabItem['ar_title']) || !empty($tabItem['ar_description']))
                                                            <span class="badge badge-success ml-1" style="font-size: 10px;">{{ __('Translated') }}</span>
                                                        @else
                                                            <span class="badge badge-secondary ml-1" style="font-size: 10px;">{{ __('Optional') }}</span>
                                                        @endif
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>

                                    {{-- Translatable Text Fields --}}
                                    <div class="tab-content mb-4">
                                        {{-- English Tab --}}
                                        <div class="tab-pane fade show active" id="tab-item-en-{{ $index }}" role="tabpanel">
                                            <div class="form-group row">
                                                <label class="col-md-3 col-form-label font-weight-medium">
                                                    {{ __('Tab Label / Navigation Title') }}
                                                    <span class="text-danger">*</span>
                                                </label>
                                                <div class="col-md-9">
                                                    <input
                                                        type="text"
                                                        name="tabs[{{ $index }}][tab_title]"
                                                        value="{{ $tabItem['tab_title'] ?? '' }}"
                                                        class="form-control form-control-sm tab-title-input"
                                                        placeholder="{{ __('e.g. MISSION, VISION, VALUES, GOALS...') }}"
                                                        oninput="updateTabHeaderTitle(this)"
                                                    >
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <label class="col-md-3 col-form-label font-weight-medium">
                                                    {{ __('Heading / Title') }}
                                                    <span class="text-danger">*</span>
                                                </label>
                                                <div class="col-md-9">
                                                    <input
                                                        type="text"
                                                        name="tabs[{{ $index }}][title]"
                                                        value="{{ $tabItem['title'] ?? '' }}"
                                                        class="form-control form-control-sm"
                                                        placeholder="{{ __('e.g. Why We Exist?') }}"
                                                    >
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <label class="col-md-3 col-form-label font-weight-medium">
                                                    {{ __('Description') }}
                                                    <span class="text-danger">*</span>
                                                </label>
                                                <div class="col-md-9">
                                                    <textarea
                                                        name="tabs[{{ $index }}][description]"
                                                        rows="4"
                                                        class="form-control"
                                                        placeholder="{{ __('Enter tab description text...') }}"
                                                    >{{ $tabItem['description'] ?? '' }}</textarea>
                                                </div>
                                            </div>
                                        </div>

                                        {{-- Arabic Tab --}}
                                        <div class="tab-pane fade" id="tab-item-ar-{{ $index }}" role="tabpanel">
                                            <div class="form-group row">
                                                <label class="col-md-3 col-form-label font-weight-medium">
                                                    {{ __('Tab Label / Navigation Title (Arabic)') }}
                                                </label>
                                                <div class="col-md-9">
                                                    <input
                                                        type="text"
                                                        name="tabs[{{ $index }}][ar_tab_title]"
                                                        value="{{ $tabItem['ar_tab_title'] ?? '' }}"
                                                        class="form-control form-control-sm text-right"
                                                        dir="rtl"
                                                        placeholder="{{ __('Optional Arabic tab title (defaults to English if left blank)') }}"
                                                    >
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <label class="col-md-3 col-form-label font-weight-medium">
                                                    {{ __('Heading / Title (Arabic)') }}
                                                </label>
                                                <div class="col-md-9">
                                                    <input
                                                        type="text"
                                                        name="tabs[{{ $index }}][ar_title]"
                                                        value="{{ $tabItem['ar_title'] ?? '' }}"
                                                        class="form-control form-control-sm text-right"
                                                        dir="rtl"
                                                        placeholder="{{ __('Optional Arabic heading (defaults to English if left blank)') }}"
                                                    >
                                                </div>
                                            </div>

                                            <div class="form-group row">
                                                <label class="col-md-3 col-form-label font-weight-medium">
                                                    {{ __('Description (Arabic)') }}
                                                </label>
                                                <div class="col-md-9">
                                                    <textarea
                                                        name="tabs[{{ $index }}][ar_description]"
                                                        rows="4"
                                                        class="form-control text-right"
                                                        dir="rtl"
                                                        placeholder="{{ __('Optional Arabic description text...') }}"
                                                    >{{ $tabItem['ar_description'] ?? '' }}</textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Media Configuration --}}
                                    <div class="card shadow-none border bg-light mb-0">
                                        <div class="card-header bg-white py-2 px-3">
                                            <h6 class="mb-0 font-weight-bold text-muted small text-uppercase">
                                                <i class="las la-photo-video mr-1 text-primary"></i> {{ __('Tab Graphics & Visuals') }}
                                            </h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="form-group row">
                                                <label class="col-md-3 col-form-label font-weight-medium">
                                                    {{ __('Tab Icon (Left Graphic)') }}
                                                    <small class="d-block text-muted">{{ __('Recommended: SVG or PNG, approx 80x80 px') }}</small>
                                                </label>
                                                <div class="col-md-9">
                                                    <div class="input-group" data-toggle="aizuploader" data-type="image">
                                                        <div class="input-group-prepend">
                                                            <div class="input-group-text bg-soft-secondary font-weight-medium">{{ __('Browse') }}</div>
                                                        </div>
                                                        <div class="form-control form-control-sm file-amount">{{ __('Choose File') }}</div>
                                                        <input
                                                            value="{{ $tabItem['icon'] ?? '' }}"
                                                            type="hidden"
                                                            name="tabs[{{ $index }}][icon]"
                                                            class="selected-files"
                                                        >
                                                    </div>
                                                    <div class="file-preview box sm"></div>
                                                </div>
                                            </div>

                                            <div class="form-group row mb-0">
                                                <label class="col-md-3 col-form-label font-weight-medium">
                                                    {{ __('Featured Image (Right Graphic)') }}
                                                    <small class="d-block text-muted">{{ __('Recommended: High quality photo or graphic, approx 800x600 px') }}</small>
                                                </label>
                                                <div class="col-md-9">
                                                    <div class="input-group" data-toggle="aizuploader" data-type="image">
                                                        <div class="input-group-prepend">
                                                            <div class="input-group-text bg-soft-secondary font-weight-medium">{{ __('Browse') }}</div>
                                                        </div>
                                                        <div class="form-control form-control-sm file-amount">{{ __('Choose File') }}</div>
                                                        <input
                                                            value="{{ $tabItem['image'] ?? '' }}"
                                                            type="hidden"
                                                            name="tabs[{{ $index }}][image]"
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
                        @endforeach
                    </div>

                    {{-- Add Another Tab Button --}}
                    <div class="text-center mt-3 pt-3 border-top">
                        <button type="button" class="btn btn-outline-primary px-4 font-weight-bold" onclick="addNewTabItem()">
                            <i class="las la-plus mr-1"></i> {{ __('Add Another Tab') }}
                        </button>
                    </div>

                </div>
            </div>

            {{-- ============================================================
                4. ACHIEVEMENTS & STATISTICS SECTION (ABOVE SUBSIDIARIES)
            ============================================================ --}}
            @php
                $rawCounters = $homeSettings['counters'] ?? [];
                if (empty($rawCounters) || !is_array($rawCounters)) {
                    $rawCounters = [
                        [
                            'count' => '14+',
                            'label' => 'Years Of Experience',
                            'ar_label' => 'سنوات من الخبرة',
                            'icon' => null,
                        ],
                        [
                            'count' => '06+',
                            'label' => 'Business Verticles',
                            'ar_label' => 'قطاعات الأعمال',
                            'icon' => null,
                        ],
                        [
                            'count' => '3,500+',
                            'label' => 'Professional Individuals',
                            'ar_label' => 'محترفون ومتخصصون',
                            'icon' => null,
                        ],
                        [
                            'count' => '1,000+',
                            'label' => 'Completed Projects',
                            'ar_label' => 'مشاريع منجزة',
                            'icon' => null,
                        ],
                    ];
                }
            @endphp

            <div class="card mb-4 shadow-sm border">
                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-0 h6 font-weight-bold">
                            <i class="las la-chart-bar mr-1 text-primary"></i> {{ __('Achievements & Statistics Section') }}
                        </h5>
                        <small class="text-muted">{{ __('Overview heading, subtitle, description, and dynamic counters') }}</small>
                    </div>
                    <span class="badge badge-inline badge-soft-info">{{ __('English & Arabic Dynamic Content') }}</span>
                </div>

                <div class="card-body">

                    {{-- Language Switcher for Header Content --}}
                    <div class="card mb-3 shadow-none border">
                        <div class="card-header p-2 bg-light">
                            <ul class="nav nav-pills nav-fill w-100 page-lang-nav" id="statsLangTabs" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active" id="stats-en-tab" data-toggle="tab" href="#stats-tab-en" role="tab" aria-controls="stats-tab-en" aria-selected="true">
                                        <img src="{{ static_asset('assets/img/flags/en.png') }}" height="12" class="mr-1" alt="EN">
                                        <span>{{ __('English Content') }}</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="stats-ar-tab" data-toggle="tab" href="#stats-tab-ar" role="tab" aria-controls="stats-tab-ar" aria-selected="false">
                                        <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="12" class="mr-1" alt="AR">
                                        <span>{{ __('Arabic Content') }}</span>
                                        @if(!empty($homeSettings['ar_stats_title']) || !empty($homeSettings['ar_stats_subtitle']) || !empty($homeSettings['ar_stats_description']))
                                            <span class="badge badge-success ml-1" style="font-size: 10px;">{{ __('Translated') }}</span>
                                        @else
                                            <span class="badge badge-secondary ml-1" style="font-size: 10px;">{{ __('Optional') }}</span>
                                        @endif
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>

                    {{-- Translatable Header Text Content --}}
                    <div class="card shadow-none border mb-4">
                        <div class="card-body">
                            <div class="tab-content" id="statsLangTabContent">

                                {{-- ENGLISH TAB --}}
                                <div class="tab-pane fade show active" id="stats-tab-en" role="tabpanel" aria-labelledby="stats-en-tab">
                                    <div class="form-group row">
                                        <label class="col-md-3 col-form-label font-weight-medium">
                                            {{ __('Section Title / Big Heading (Left)') }}
                                            <span class="text-danger">*</span>
                                        </label>
                                        <div class="col-md-9">
                                            <input
                                                type="text"
                                                name="stats_title"
                                                value="{{ $homeSettings['stats_title'] ?? 'Between The Point Of Materials & Construction There Is AMACO' }}"
                                                class="form-control form-control-sm"
                                                placeholder="{{ __('e.g. Between The Point Of Materials & Construction There Is AMACO') }}"
                                            >
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-md-3 col-form-label font-weight-medium">
                                            {{ __('Section Subtitle / Tagline (Right Top)') }}
                                            <span class="text-danger">*</span>
                                        </label>
                                        <div class="col-md-9">
                                            <input
                                                type="text"
                                                name="stats_subtitle"
                                                value="{{ $homeSettings['stats_subtitle'] ?? 'Committed to Boosting Business Growth and Diversification Since 2004.' }}"
                                                class="form-control form-control-sm"
                                                placeholder="{{ __('e.g. Committed to Boosting Business Growth and Diversification Since 2004.') }}"
                                            >
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-md-3 col-form-label font-weight-medium">
                                            {{ __('Description (Right Content)') }}
                                            <span class="text-danger">*</span>
                                        </label>
                                        <div class="col-md-9">
                                            <textarea
                                                name="stats_description"
                                                rows="4"
                                                class="form-control"
                                                placeholder="{{ __('Enter overview description text...') }}"
                                            >{{ $homeSettings['stats_description'] ?? 'Its stakes are seen in major business interests, with over 120 enterprises in the Emirates alone. It is globally recognized through its Divisions: Developments, Contracting & Construction, Hotels, Manufacturing.' }}</textarea>
                                        </div>
                                    </div>
                                </div>

                                {{-- ARABIC TAB --}}
                                <div class="tab-pane fade" id="stats-tab-ar" role="tabpanel" aria-labelledby="stats-ar-tab">
                                    <div class="form-group row">
                                        <label class="col-md-3 col-form-label font-weight-medium">
                                            {{ __('Section Title / Big Heading (Arabic)') }}
                                        </label>
                                        <div class="col-md-9">
                                            <input
                                                type="text"
                                                name="ar_stats_title"
                                                value="{{ $homeSettings['ar_stats_title'] ?? '' }}"
                                                class="form-control form-control-sm text-right"
                                                dir="rtl"
                                                placeholder="{{ __('Optional Arabic heading (defaults to English if left blank)') }}"
                                            >
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-md-3 col-form-label font-weight-medium">
                                            {{ __('Section Subtitle / Tagline (Arabic)') }}
                                        </label>
                                        <div class="col-md-9">
                                            <input
                                                type="text"
                                                name="ar_stats_subtitle"
                                                value="{{ $homeSettings['ar_stats_subtitle'] ?? '' }}"
                                                class="form-control form-control-sm text-right"
                                                dir="rtl"
                                                placeholder="{{ __('Optional Arabic subtitle (defaults to English if left blank)') }}"
                                            >
                                        </div>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-md-3 col-form-label font-weight-medium">
                                            {{ __('Description (Arabic)') }}
                                        </label>
                                        <div class="col-md-9">
                                            <textarea
                                                name="ar_stats_description"
                                                rows="4"
                                                class="form-control text-right"
                                                dir="rtl"
                                                placeholder="{{ __('Optional Arabic description text...') }}"
                                            >{{ $homeSettings['ar_stats_description'] ?? '' }}</textarea>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                    {{-- Key Statistics / Counters Repeater --}}
                    <div class="card shadow-none border mb-0">
                        <div class="card-header bg-light d-flex justify-content-between align-items-center py-2 px-3">
                            <h6 class="mb-0 font-weight-bold text-dark">
                                <i class="las la-sort-numeric-up mr-1 text-primary"></i> {{ __('Statistics & Milestones (Counters)') }}
                            </h6>
                            <button type="button" class="btn btn-xs btn-primary font-weight-bold" onclick="addNewCounterItem()">
                                <i class="las la-plus mr-1"></i> {{ __('Add Counter') }}
                            </button>
                        </div>

                        <div class="card-body">
                            <div id="dynamicCountersContainer">
                                @foreach($rawCounters as $cIndex => $counter)
                                    <div class="card border mb-3 counter-item-card shadow-none" data-counter-index="{{ $cIndex }}">
                                        <div class="card-header bg-soft-secondary py-2 px-3 d-flex justify-content-between align-items-center">
                                            <div class="d-flex align-items-center">
                                                <span class="badge badge-primary mr-2 counter-number-badge">#{{ $cIndex + 1 }}</span>
                                                <span class="font-weight-bold text-dark counter-display-title">
                                                    {{ !empty($counter['label']) ? $counter['count'] . ' - ' . $counter['label'] : __('Counter') . ' #' . ($cIndex + 1) }}
                                                </span>
                                            </div>
                                            <div>
                                                <button type="button" class="btn btn-sm btn-outline-danger btn-icon" onclick="removeCounterCard(this)" title="{{ __('Delete Counter') }}">
                                                    <i class="las la-trash"></i>
                                                </button>
                                            </div>
                                        </div>

                                        <div class="card-body">
                                            <div class="row align-items-center">
                                                {{-- Icon --}}
                                                <div class="col-md-3">
                                                    <div class="form-group mb-md-0">
                                                        <label class="form-label font-weight-medium small">
                                                            {{ __('Icon (Graphic)') }}
                                                            <small class="text-muted d-block">{{ __('SVG / PNG (approx 48x48 px)') }}</small>
                                                        </label>
                                                        <div class="input-group" data-toggle="aizuploader" data-type="image">
                                                            <div class="input-group-prepend">
                                                                <div class="input-group-text bg-soft-secondary font-weight-medium">{{ __('Browse') }}</div>
                                                            </div>
                                                            <div class="form-control form-control-sm file-amount">{{ __('Choose File') }}</div>
                                                            <input
                                                                value="{{ $counter['icon'] ?? '' }}"
                                                                type="hidden"
                                                                name="counters[{{ $cIndex }}][icon]"
                                                                class="selected-files"
                                                            >
                                                        </div>
                                                        <div class="file-preview box sm"></div>
                                                    </div>
                                                </div>

                                                {{-- Value / Number --}}
                                                <div class="col-md-2">
                                                    <div class="form-group mb-md-0">
                                                        <label class="form-label font-weight-medium small">
                                                            {{ __('Value / Number') }}
                                                            <span class="text-danger">*</span>
                                                        </label>
                                                        <input
                                                            type="text"
                                                            name="counters[{{ $cIndex }}][count]"
                                                            value="{{ $counter['count'] ?? '' }}"
                                                            class="form-control form-control-sm counter-value-input"
                                                            placeholder="{{ __('e.g. 14+, 3,500+') }}"
                                                            oninput="updateCounterHeaderTitle(this)"
                                                        >
                                                    </div>
                                                </div>

                                                {{-- English Label --}}
                                                <div class="col-md-3">
                                                    <div class="form-group mb-md-0">
                                                        <label class="form-label font-weight-medium small">
                                                            <img src="{{ static_asset('assets/img/flags/en.png') }}" height="10" class="mr-1" alt="EN">
                                                            {{ __('Label (English)') }}
                                                            <span class="text-danger">*</span>
                                                        </label>
                                                        <input
                                                            type="text"
                                                            name="counters[{{ $cIndex }}][label]"
                                                            value="{{ $counter['label'] ?? '' }}"
                                                            class="form-control form-control-sm counter-label-input"
                                                            placeholder="{{ __('e.g. Years Of Experience') }}"
                                                            oninput="updateCounterHeaderTitle(this)"
                                                        >
                                                    </div>
                                                </div>

                                                {{-- Arabic Label --}}
                                                <div class="col-md-4">
                                                    <div class="form-group mb-0">
                                                        <label class="form-label font-weight-medium small">
                                                            <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="10" class="mr-1" alt="AR">
                                                            {{ __('Label (Arabic)') }}
                                                        </label>
                                                        <input
                                                            type="text"
                                                            name="counters[{{ $cIndex }}][ar_label]"
                                                            value="{{ $counter['ar_label'] ?? '' }}"
                                                            class="form-control form-control-sm text-right"
                                                            dir="rtl"
                                                            placeholder="{{ __('Optional Arabic label') }}"
                                                        >
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <div class="text-center mt-3 pt-3 border-top">
                                <button type="button" class="btn btn-outline-primary px-4 font-weight-bold" onclick="addNewCounterItem()">
                                    <i class="las la-plus mr-1"></i> {{ __('Add Another Counter') }}
                                </button>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            {{-- ============================================================
                5. SERVICES DISPLAY SECTION (WITH TITLE & MULTIPLE SELECTION)
            ============================================================ --}}
            @php
                $allServices = $services ?? \App\Models\Service::where('status', 1)->orderBy('name', 'asc')->get();
                $selectedServices = $homeSettings['selected_services'] ?? ($homeSettings['services'] ?? []);
                if (!is_array($selectedServices)) {
                    $selectedServices = [];
                }
            @endphp

            <div class="card mb-4 shadow-sm border">
                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-0 h6 font-weight-bold">
                            <i class="las la-tools mr-1 text-primary"></i> {{ __('Services Display Section') }}
                        </h5>
                        <small class="text-muted">{{ __('Section title (with Arabic translation) and multiple service selection') }}</small>
                    </div>
                    <span class="badge badge-inline badge-soft-info">{{ __('English & Arabic Dynamic Content') }}</span>
                </div>

                <div class="card-body">

                    {{-- Language Switcher for Services Section Title --}}
                    <div class="card mb-3 shadow-none border">
                        <div class="card-header p-2 bg-light">
                            <ul class="nav nav-pills nav-fill w-100 page-lang-nav" id="servicesLangTabs" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active" id="services-en-tab" data-toggle="tab" href="#services-tab-en" role="tab" aria-controls="services-tab-en" aria-selected="true">
                                        <img src="{{ static_asset('assets/img/flags/en.png') }}" height="12" class="mr-1" alt="EN">
                                        <span>{{ __('English Content') }}</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="services-ar-tab" data-toggle="tab" href="#services-tab-ar" role="tab" aria-controls="services-tab-ar" aria-selected="false">
                                        <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="12" class="mr-1" alt="AR">
                                        <span>{{ __('Arabic Content') }}</span>
                                        @if(!empty($homeSettings['ar_services_title']))
                                            <span class="badge badge-success ml-1" style="font-size: 10px;">{{ __('Translated') }}</span>
                                        @else
                                            <span class="badge badge-secondary ml-1" style="font-size: 10px;">{{ __('Optional') }}</span>
                                        @endif
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>

                    {{-- Translatable Section Title --}}
                    <div class="card shadow-none border mb-4">
                        <div class="card-body">
                            <div class="tab-content" id="servicesLangTabContent">

                                {{-- ENGLISH TAB --}}
                                <div class="tab-pane fade show active" id="services-tab-en" role="tabpanel" aria-labelledby="services-en-tab">
                                    <div class="form-group row mb-0">
                                        <label class="col-md-3 col-form-label font-weight-medium">
                                            {{ __('Section Title') }}
                                            <span class="text-danger">*</span>
                                        </label>
                                        <div class="col-md-9">
                                            <input
                                                type="text"
                                                name="services_title"
                                                value="{{ $homeSettings['services_title'] ?? 'You Have A Need, We Have The SOLUTION' }}"
                                                class="form-control form-control-sm"
                                                placeholder="{{ __('e.g. You Have A Need, We Have The SOLUTION') }}"
                                            >
                                        </div>
                                    </div>
                                </div>

                                {{-- ARABIC TAB --}}
                                <div class="tab-pane fade" id="services-tab-ar" role="tabpanel" aria-labelledby="services-ar-tab">
                                    <div class="form-group row mb-0">
                                        <label class="col-md-3 col-form-label font-weight-medium">
                                            {{ __('Section Title (Arabic)') }}
                                        </label>
                                        <div class="col-md-9">
                                            <input
                                                type="text"
                                                name="ar_services_title"
                                                value="{{ $homeSettings['ar_services_title'] ?? '' }}"
                                                class="form-control form-control-sm text-right"
                                                dir="rtl"
                                                placeholder="{{ __('Optional Arabic heading (defaults to English if left blank)') }}"
                                            >
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                    {{-- Multiple Service Selection --}}
                    <div class="card shadow-none border mb-0">
                        <div class="card-header bg-light py-2 px-3">
                            <h6 class="mb-0 font-weight-bold text-dark">
                                <i class="las la-check-square mr-1 text-primary"></i> {{ __('Select Services to Display on Home Page') }}
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="form-group row mb-0">
                                <label class="col-md-3 col-form-label font-weight-medium">
                                    {{ __('Choose Services') }}
                                    <small class="text-muted d-block">{{ __('Select multiple services to showcase') }}</small>
                                </label>
                                <div class="col-md-9">
                                    <select
                                        name="selected_services[]"
                                        class="form-control aiz-selectpicker"
                                        multiple
                                        data-live-search="true"
                                        data-actions-box="true"
                                        data-selected-text-format="count > 3"
                                        title="{{ __('Select Services...') }}"
                                    >
                                        @foreach($allServices as $serviceItem)
                                            <option
                                                value="{{ $serviceItem->id }}"
                                                {{ in_array($serviceItem->id, $selectedServices) ? 'selected' : '' }}
                                            >
                                                {{ $serviceItem->name ?: $serviceItem->title }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <small class="text-muted mt-1 d-block">
                                        <i class="las la-info-circle mr-1"></i> {{ __('Selected services will be displayed as interactive cards on the home page with their featured images and links.') }}
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            {{-- ============================================================
                6. KEY FEATURES & PERFORMANCE SECTION (WITH ARABIC SUPPORT)
            ============================================================ --}}
            @php
                $rawFeatures = $homeSettings['features'] ?? ($homeSettings['strategies'] ?? []);
                if (empty($rawFeatures) || !is_array($rawFeatures)) {
                    $rawFeatures = [
                        [
                            'title' => '100% Durable',
                            'ar_title' => 'متانة 100%',
                            'description' => 'One of the chief characteristics influencing durability of concrete is its permeability to increase of water and other potentially deleterious materials',
                            'ar_description' => 'إحدى الخصائص الرئيسية المؤثرة في متانة الخرسانة هي نفاذيتها لمقاومة تسرب المياه والمواد الضارة الأخرى.',
                            'icon' => null,
                        ],
                        [
                            'title' => 'Grades of Concrete',
                            'ar_title' => 'درجات الخرسانة',
                            'description' => 'Our Concrete is known by its grade which is designated as C20, C40, C60',
                            'ar_description' => 'تتميز خرسانتنا بدرجات جودتها العالية المصنفة كـ C20 وC40 وC60.',
                            'icon' => null,
                        ],
                        [
                            'title' => 'Thermal Conductivity',
                            'ar_title' => 'التوصيل الحراري',
                            'description' => 'Concrete has moderate thermal conductivity, much lower than metals, but significantly higher than other building materials such as wood',
                            'ar_description' => 'تمتلك الخرسانة موصلية حرارية معتدلة، أقل بكثير من المعادن ولكنها أعلى بكثير من مواد البناء الأخرى كالخشب.',
                            'icon' => null,
                        ],
                    ];
                }
            @endphp

            <div class="card mb-4 shadow-sm border">
                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-0 h6 font-weight-bold">
                            <i class="las la-shield-alt mr-1 text-primary"></i> {{ __('Key Features & Performance Section') }}
                        </h5>
                        <small class="text-muted">{{ __('Section title (with Arabic translation) and dynamic feature cards with icons and descriptions') }}</small>
                    </div>
                    <span class="badge badge-inline badge-soft-info">{{ __('English & Arabic Dynamic Content') }}</span>
                </div>

                <div class="card-body">

                    {{-- Language Switcher for Features Section Title --}}
                    <div class="card mb-3 shadow-none border">
                        <div class="card-header p-2 bg-light">
                            <ul class="nav nav-pills nav-fill w-100 page-lang-nav" id="featuresLangTabs" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active" id="features-en-tab" data-toggle="tab" href="#features-tab-en" role="tab" aria-controls="features-tab-en" aria-selected="true">
                                        <img src="{{ static_asset('assets/img/flags/en.png') }}" height="12" class="mr-1" alt="EN">
                                        <span>{{ __('English Content') }}</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="features-ar-tab" data-toggle="tab" href="#features-tab-ar" role="tab" aria-controls="features-tab-ar" aria-selected="false">
                                        <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="12" class="mr-1" alt="AR">
                                        <span>{{ __('Arabic Content') }}</span>
                                        @if(!empty($homeSettings['ar_features_title']))
                                            <span class="badge badge-success ml-1" style="font-size: 10px;">{{ __('Translated') }}</span>
                                        @else
                                            <span class="badge badge-secondary ml-1" style="font-size: 10px;">{{ __('Optional') }}</span>
                                        @endif
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>

                    {{-- Translatable Section Title --}}
                    <div class="card shadow-none border mb-4">
                        <div class="card-body">
                            <div class="tab-content" id="featuresLangTabContent">

                                {{-- ENGLISH TAB --}}
                                <div class="tab-pane fade show active" id="features-tab-en" role="tabpanel" aria-labelledby="features-en-tab">
                                    <div class="form-group row mb-0">
                                        <label class="col-md-3 col-form-label font-weight-medium">
                                            {{ __('Section Title') }}
                                            <span class="text-danger">*</span>
                                        </label>
                                        <div class="col-md-9">
                                            <input
                                                type="text"
                                                name="features_title"
                                                value="{{ $homeSettings['features_title'] ?? 'High-Performance Concrete Engineered For Strength, Durability & Efficiency' }}"
                                                class="form-control form-control-sm"
                                                placeholder="{{ __('e.g. High-Performance Concrete Engineered For Strength, Durability & Efficiency') }}"
                                            >
                                        </div>
                                    </div>
                                </div>

                                {{-- ARABIC TAB --}}
                                <div class="tab-pane fade" id="features-tab-ar" role="tabpanel" aria-labelledby="features-ar-tab">
                                    <div class="form-group row mb-0">
                                        <label class="col-md-3 col-form-label font-weight-medium">
                                            {{ __('Section Title (Arabic)') }}
                                        </label>
                                        <div class="col-md-9">
                                            <input
                                                type="text"
                                                name="ar_features_title"
                                                value="{{ $homeSettings['ar_features_title'] ?? '' }}"
                                                class="form-control form-control-sm text-right"
                                                dir="rtl"
                                                placeholder="{{ __('Optional Arabic heading (defaults to English if left blank)') }}"
                                            >
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                    {{-- Dynamic Feature Cards Repeater --}}
                    <div class="card shadow-none border mb-0">
                        <div class="card-header bg-light d-flex justify-content-between align-items-center py-2 px-3">
                            <h6 class="mb-0 font-weight-bold text-dark">
                                <i class="las la-th-list mr-1 text-primary"></i> {{ __('Feature Cards & Highlights') }}
                            </h6>
                            <button type="button" class="btn btn-xs btn-primary font-weight-bold" onclick="addNewFeatureItem()">
                                <i class="las la-plus mr-1"></i> {{ __('Add Feature') }}
                            </button>
                        </div>

                        <div class="card-body">
                            <div id="dynamicFeaturesContainer">
                                @foreach($rawFeatures as $fIndex => $feature)
                                    <div class="card border mb-3 feature-item-card shadow-none" data-feature-index="{{ $fIndex }}">
                                        <div class="card-header bg-soft-secondary py-2 px-3 d-flex justify-content-between align-items-center">
                                            <div class="d-flex align-items-center">
                                                <span class="badge badge-primary mr-2 feature-number-badge">#{{ $fIndex + 1 }}</span>
                                                <span class="font-weight-bold text-dark feature-display-title">
                                                    {{ !empty($feature['title']) ? $feature['title'] : __('Feature') . ' #' . ($fIndex + 1) }}
                                                </span>
                                            </div>
                                            <div>
                                                <button type="button" class="btn btn-sm btn-outline-danger btn-icon" onclick="removeFeatureCard(this)" title="{{ __('Delete Feature') }}">
                                                    <i class="las la-trash"></i>
                                                </button>
                                            </div>
                                        </div>

                                        <div class="card-body">
                                            {{-- Icon uploader --}}
                                            <div class="form-group row">
                                                <label class="col-md-3 col-form-label font-weight-medium">
                                                    {{ __('Feature Icon') }}
                                                    <small class="text-muted d-block">{{ __('SVG / PNG (approx 64x64 px)') }}</small>
                                                </label>
                                                <div class="col-md-9">
                                                    <div class="input-group" data-toggle="aizuploader" data-type="image">
                                                        <div class="input-group-prepend">
                                                            <div class="input-group-text bg-soft-secondary font-weight-medium">{{ __('Browse') }}</div>
                                                        </div>
                                                        <div class="form-control form-control-sm file-amount">{{ __('Choose File') }}</div>
                                                        <input
                                                            value="{{ $feature['icon'] ?? '' }}"
                                                            type="hidden"
                                                            name="features[{{ $fIndex }}][icon]"
                                                            class="selected-files"
                                                        >
                                                    </div>
                                                    <div class="file-preview box sm"></div>
                                                </div>
                                            </div>

                                            {{-- Language switcher for this feature card --}}
                                            <div class="card mb-3 shadow-none border">
                                                <div class="card-header p-2 bg-light">
                                                    <ul class="nav nav-pills nav-fill w-100 page-lang-nav" role="tablist">
                                                        <li class="nav-item">
                                                            <a class="nav-link active" data-toggle="tab" href="#feature-en-{{ $fIndex }}" role="tab">
                                                                <img src="{{ static_asset('assets/img/flags/en.png') }}" height="12" class="mr-1" alt="EN">
                                                                <span>{{ __('English Content') }}</span>
                                                            </a>
                                                        </li>
                                                        <li class="nav-item">
                                                            <a class="nav-link" data-toggle="tab" href="#feature-ar-{{ $fIndex }}" role="tab">
                                                                <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="12" class="mr-1" alt="AR">
                                                                <span>{{ __('Arabic Content') }}</span>
                                                                @if(!empty($feature['ar_title']) || !empty($feature['ar_description']))
                                                                    <span class="badge badge-success ml-1" style="font-size: 10px;">{{ __('Translated') }}</span>
                                                                @else
                                                                    <span class="badge badge-secondary ml-1" style="font-size: 10px;">{{ __('Optional') }}</span>
                                                                @endif
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>

                                            {{-- Translatable inputs for this feature card --}}
                                            <div class="tab-content">
                                                {{-- ENGLISH --}}
                                                <div class="tab-pane fade show active" id="feature-en-{{ $fIndex }}" role="tabpanel">
                                                    <div class="form-group row">
                                                        <label class="col-md-3 col-form-label font-weight-medium">
                                                            {{ __('Title / Heading') }}
                                                            <span class="text-danger">*</span>
                                                        </label>
                                                        <div class="col-md-9">
                                                            <input
                                                                type="text"
                                                                name="features[{{ $fIndex }}][title]"
                                                                value="{{ $feature['title'] ?? '' }}"
                                                                class="form-control form-control-sm feature-title-input"
                                                                placeholder="{{ __('e.g. 100% Durable, Grades of Concrete...') }}"
                                                                oninput="updateFeatureHeaderTitle(this)"
                                                            >
                                                        </div>
                                                    </div>

                                                    <div class="form-group row mb-0">
                                                        <label class="col-md-3 col-form-label font-weight-medium">
                                                            {{ __('Description') }}
                                                            <span class="text-danger">*</span>
                                                        </label>
                                                        <div class="col-md-9">
                                                            <textarea
                                                                name="features[{{ $fIndex }}][description]"
                                                                rows="3"
                                                                class="form-control"
                                                                placeholder="{{ __('Enter feature description text...') }}"
                                                            >{{ $feature['description'] ?? '' }}</textarea>
                                                        </div>
                                                    </div>
                                                </div>

                                                {{-- ARABIC --}}
                                                <div class="tab-pane fade" id="feature-ar-{{ $fIndex }}" role="tabpanel">
                                                    <div class="form-group row">
                                                        <label class="col-md-3 col-form-label font-weight-medium">
                                                            {{ __('Title / Heading (Arabic)') }}
                                                        </label>
                                                        <div class="col-md-9">
                                                            <input
                                                                type="text"
                                                                name="features[{{ $fIndex }}][ar_title]"
                                                                value="{{ $feature['ar_title'] ?? '' }}"
                                                                class="form-control form-control-sm text-right"
                                                                dir="rtl"
                                                                placeholder="{{ __('Optional Arabic heading') }}"
                                                            >
                                                        </div>
                                                    </div>

                                                    <div class="form-group row mb-0">
                                                        <label class="col-md-3 col-form-label font-weight-medium">
                                                            {{ __('Description (Arabic)') }}
                                                        </label>
                                                        <div class="col-md-9">
                                                            <textarea
                                                                name="features[{{ $fIndex }}][ar_description]"
                                                                rows="3"
                                                                class="form-control text-right"
                                                                dir="rtl"
                                                                placeholder="{{ __('Optional Arabic description text...') }}"
                                                            >{{ $feature['ar_description'] ?? '' }}</textarea>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <div class="text-center mt-3 pt-3 border-top">
                                <button type="button" class="btn btn-outline-primary px-4 font-weight-bold" onclick="addNewFeatureItem()">
                                    <i class="las la-plus mr-1"></i> {{ __('Add Another Feature') }}
                                </button>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            {{-- ============================================================
                7. STRATEGIC VISION & INTEGRATED MODEL SECTION (3 FIXED TABS WITH DYNAMIC BACKGROUNDS)
            ============================================================ --}}
            @php
                $strategicTabs = $homeSettings['strategic_tabs'] ?? [];
                if (empty($strategicTabs) || !is_array($strategicTabs)) {
                    $strategicTabs = [
                        [
                            'key' => 'real_estate',
                            'tab_label' => 'REAL ESTATE',
                            'ar_tab_label' => 'العقارات',
                            'title' => 'Launch of Riyah Bainona Real Estate',
                            'ar_title' => 'إطلاق شركة رياح بينونة العقارية',
                            'description' => 'To accelerate liquidity and support industrial operations, a dedicated real estate entity was founded: Riyah Bainona Real Estate. The company initiated its first project under a joint-investment model, aiming to generate flexible cash flow and recycle profits to reinforce the industrial base.',
                            'ar_description' => 'لتسريع السيولة ودعم العمليات الصناعية، تم تأسيس كيان عقاري متخصص: شركة رياح بينونة العقارية. وقد بدأت الشركة أول مشاريعها بنموذج استثماري مشترك يهدف إلى توليد تدفقات نقدية مرنة وإعادة تدوير الأرباح لتعزيز القاعدة الصناعية.',
                            'icon' => null,
                            'bg_image' => null,
                            'button_text' => 'CONTACT US',
                            'ar_button_text' => 'تواصل معنا',
                            'button_link' => '/contact-us',
                        ],
                        [
                            'key' => 'industrial',
                            'tab_label' => 'INDUSTRIAL',
                            'ar_tab_label' => 'الصناعة',
                            'title' => 'Empowering Industrial Capabilities',
                            'ar_title' => 'تمكين القدرات الصناعية',
                            'description' => 'Developing robust industrial foundations and modern infrastructure to deliver high-quality materials and manufacturing solutions across regional projects.',
                            'ar_description' => 'تطوير أسس صناعية قوية وبنية تحتية حديثة لتقديم مواد عالية الجودة وحلول تصنيع متطورة عبر المشاريع الإقليمية.',
                            'icon' => null,
                            'bg_image' => null,
                            'button_text' => 'CONTACT US',
                            'ar_button_text' => 'تواصل معنا',
                            'button_link' => '/contact-us',
                        ],
                        [
                            'key' => 'investment',
                            'tab_label' => 'INVESTMENT',
                            'ar_tab_label' => 'الاستثمار',
                            'title' => 'Sustainable Value Creation',
                            'ar_title' => 'خلق قيمة مستدامة',
                            'description' => 'Strategic capital allocation and dynamic investment vehicles engineered to maximize long-term returns, financial strength, and market leadership.',
                            'ar_description' => 'تخصيص استراتيجي لرأس المال وأدوات استثمارية ديناميكية مصممة لتعظيم العوائد طويلة الأجل والقوة المالية والريادة السوقية.',
                            'icon' => null,
                            'bg_image' => null,
                            'button_text' => 'CONTACT US',
                            'ar_button_text' => 'تواصل معنا',
                            'button_link' => '/contact-us',
                        ],
                    ];
                }

                $tabColors = [
                    0 => ['header' => 'bg-soft-warning', 'text' => 'text-warning', 'badge' => 'badge-warning', 'icon' => 'la-city'],
                    1 => ['header' => 'bg-soft-primary', 'text' => 'text-primary', 'badge' => 'badge-primary', 'icon' => 'la-industry'],
                    2 => ['header' => 'bg-soft-success', 'text' => 'text-success', 'badge' => 'badge-success', 'icon' => 'la-chart-line'],
                ];
            @endphp

            <div class="card mb-4 shadow-sm border">
                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-0 h6 font-weight-bold">
                            <i class="las la-layer-group mr-1 text-primary"></i> {{ __('Strategic Vision & Integrated Model Section') }}
                        </h5>
                        <small class="text-muted">{{ __('Overview header and 3 fixed tabs with dynamic content and background images') }}</small>
                    </div>
                    <span class="badge badge-inline badge-soft-info">{{ __('English & Arabic Dynamic Content') }}</span>
                </div>

                <div class="card-body">

                    {{-- Top Section Language Switcher --}}
                    <div class="card mb-3 shadow-none border">
                        <div class="card-header p-2 bg-light">
                            <ul class="nav nav-pills nav-fill w-100 page-lang-nav" id="strategicVisionLangTabs" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active" id="strategic-vision-en-tab" data-toggle="tab" href="#strategic-vision-tab-en" role="tab" aria-controls="strategic-vision-tab-en" aria-selected="true">
                                        <img src="{{ static_asset('assets/img/flags/en.png') }}" height="12" class="mr-1" alt="EN">
                                        <span>{{ __('English Content') }}</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="strategic-vision-ar-tab" data-toggle="tab" href="#strategic-vision-tab-ar" role="tab" aria-controls="strategic-vision-tab-ar" aria-selected="false">
                                        <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="12" class="mr-1" alt="AR">
                                        <span>{{ __('Arabic Content') }}</span>
                                        @if(!empty($homeSettings['ar_strategic_vision_title']) || !empty($homeSettings['ar_strategic_vision_description']))
                                            <span class="badge badge-success ml-1" style="font-size: 10px;">{{ __('Translated') }}</span>
                                        @else
                                            <span class="badge badge-secondary ml-1" style="font-size: 10px;">{{ __('Optional') }}</span>
                                        @endif
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>

                    {{-- Top Section Translatable Header Fields --}}
                    <div class="card shadow-none border mb-4">
                        <div class="card-body">
                            <div class="tab-content" id="strategicVisionLangTabContent">

                                {{-- ENGLISH TAB --}}
                                <div class="tab-pane fade show active" id="strategic-vision-tab-en" role="tabpanel" aria-labelledby="strategic-vision-en-tab">
                                    <div class="form-group row">
                                        <label class="col-md-3 col-form-label font-weight-medium">
                                            {{ __('Section Title / Big Heading (Left)') }}
                                            <span class="text-danger">*</span>
                                        </label>
                                        <div class="col-md-9">
                                            <input
                                                type="text"
                                                name="strategic_vision_title"
                                                value="{{ $homeSettings['strategic_vision_title'] ?? 'Our Strategic Vision AMACO Integrated Model' }}"
                                                class="form-control form-control-sm"
                                                placeholder="{{ __('e.g. Our Strategic Vision AMACO Integrated Model') }}"
                                            >
                                        </div>
                                    </div>

                                    <div class="form-group row mb-0">
                                        <label class="col-md-3 col-form-label font-weight-medium">
                                            {{ __('Section Description (Right)') }}
                                            <span class="text-danger">*</span>
                                        </label>
                                        <div class="col-md-9">
                                            <textarea
                                                name="strategic_vision_description"
                                                rows="4"
                                                class="form-control"
                                                placeholder="{{ __('Enter strategic vision overview description...') }}"
                                            >{{ $homeSettings['strategic_vision_description'] ?? 'AMACO Investment Group aims to build a fully integrated economic model based on smart synergy between industry and real estate. This strategic vision begins with industrial infrastructure and evolves into a cohesive and self-sustaining investment entity that balances growth, sustainability, and economic independence.' }}</textarea>
                                        </div>
                                    </div>
                                </div>

                                {{-- ARABIC TAB --}}
                                <div class="tab-pane fade" id="strategic-vision-tab-ar" role="tabpanel" aria-labelledby="strategic-vision-ar-tab">
                                    <div class="form-group row">
                                        <label class="col-md-3 col-form-label font-weight-medium">
                                            {{ __('Section Title (Arabic)') }}
                                        </label>
                                        <div class="col-md-9">
                                            <input
                                                type="text"
                                                name="ar_strategic_vision_title"
                                                value="{{ $homeSettings['ar_strategic_vision_title'] ?? '' }}"
                                                class="form-control form-control-sm text-right"
                                                dir="rtl"
                                                placeholder="{{ __('Optional Arabic heading (defaults to English if left blank)') }}"
                                            >
                                        </div>
                                    </div>

                                    <div class="form-group row mb-0">
                                        <label class="col-md-3 col-form-label font-weight-medium">
                                            {{ __('Section Description (Arabic)') }}
                                        </label>
                                        <div class="col-md-9">
                                            <textarea
                                                name="ar_strategic_vision_description"
                                                rows="4"
                                                class="form-control text-right"
                                                dir="rtl"
                                                placeholder="{{ __('Optional Arabic description text...') }}"
                                            >{{ $homeSettings['ar_strategic_vision_description'] ?? '' }}</textarea>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                    {{-- 3 Fixed Tabs Navigation --}}
                    <div class="card shadow-none border mb-0">
                        <div class="card-header bg-light py-2 px-3">
                            <h6 class="mb-0 font-weight-bold text-dark">
                                <i class="las la-images mr-1 text-primary"></i> {{ __('3 Fixed Strategic Tabs & Dynamic Backgrounds') }}
                            </h6>
                            <small class="text-muted">{{ __('When each tab is clicked on the frontend, its background image and card details change dynamically') }}</small>
                        </div>

                        <div class="card-body">
                            {{-- Tab Pills --}}
                            <ul class="nav nav-pills mvv-tab-nav mb-4" id="strategicTabNav" role="tablist">
                                @foreach($strategicTabs as $stIndex => $stTab)
                                    @php
                                        $tColor = $tabColors[$stIndex] ?? ['icon' => 'la-folder'];
                                    @endphp
                                    <li class="nav-item">
                                        <a
                                            class="nav-link {{ $stIndex === 0 ? 'active' : '' }}"
                                            id="strategic-tab-btn-{{ $stIndex }}"
                                            data-toggle="pill"
                                            href="#strategic-tab-content-{{ $stIndex }}"
                                            role="tab"
                                        >
                                            <i class="las {{ $tColor['icon'] }} mr-1"></i>
                                            <span>{{ !empty($stTab['tab_label']) ? $stTab['tab_label'] : __('Tab') . ' ' . ($stIndex + 1) }}</span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>

                            {{-- Tab Content Panes --}}
                            <div class="tab-content" id="strategicTabContentWrapper">
                                @foreach($strategicTabs as $stIndex => $stTab)
                                    @php
                                        $tColor = $tabColors[$stIndex] ?? ['header' => 'bg-soft-primary', 'text' => 'text-primary'];
                                    @endphp
                                    <div
                                        class="tab-pane fade {{ $stIndex === 0 ? 'show active' : '' }}"
                                        id="strategic-tab-content-{{ $stIndex }}"
                                        role="tabpanel"
                                    >
                                        <input type="hidden" name="strategic_tabs[{{ $stIndex }}][key]" value="{{ $stTab['key'] ?? ('tab_' . $stIndex) }}">

                                        {{-- Dynamic Background Image Configuration --}}
                                        <div class="card border mb-3">
                                            <div class="card-header {{ $tColor['header'] }} py-2 px-3">
                                                <span class="font-weight-bold {{ $tColor['text'] }}">
                                                    <i class="las la-image mr-1"></i>
                                                    {{ __('Tab #') . ($stIndex + 1) }} ({{ $stTab['tab_label'] ?? '' }}): {{ __('Dynamic Background Image') }}
                                                </span>
                                            </div>
                                            <div class="card-body">
                                                <div class="form-group row mb-0">
                                                    <label class="col-md-3 col-form-label font-weight-medium">
                                                        <i class="las la-photo-video mr-1 text-primary"></i>
                                                        {{ __('Background Image') }}
                                                        <small class="d-block text-muted">{{ __('Recommended: High-resolution architectural photography, 1920x1080 px') }}</small>
                                                        <small class="d-block text-info font-weight-bold">{{ __('Changes dynamically when this tab is clicked') }}</small>
                                                    </label>
                                                    <div class="col-md-9">
                                                        <div class="input-group" data-toggle="aizuploader" data-type="image">
                                                            <div class="input-group-prepend">
                                                                <div class="input-group-text bg-soft-secondary font-weight-medium">{{ __('Browse') }}</div>
                                                            </div>
                                                            <div class="form-control form-control-sm file-amount">{{ __('Choose File') }}</div>
                                                            <input
                                                                value="{{ $stTab['bg_image'] ?? '' }}"
                                                                type="hidden"
                                                                name="strategic_tabs[{{ $stIndex }}][bg_image]"
                                                                class="selected-files"
                                                            >
                                                        </div>
                                                        <div class="file-preview box sm"></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        {{-- Card Graphic Icon --}}
                                        <div class="card border mb-3">
                                            <div class="card-header bg-light py-2 px-3">
                                                <span class="font-weight-bold text-dark">
                                                    <i class="las la-icons mr-1 text-primary"></i> {{ __('Card Graphic Icon') }}
                                                </span>
                                            </div>
                                            <div class="card-body">
                                                <div class="form-group row mb-0">
                                                    <label class="col-md-3 col-form-label font-weight-medium">
                                                        {{ __('Graphic Icon') }}
                                                        <small class="d-block text-muted">{{ __('SVG / PNG (approx 64x64 px)') }}</small>
                                                    </label>
                                                    <div class="col-md-9">
                                                        <div class="input-group" data-toggle="aizuploader" data-type="image">
                                                            <div class="input-group-prepend">
                                                                <div class="input-group-text bg-soft-secondary font-weight-medium">{{ __('Browse') }}</div>
                                                            </div>
                                                            <div class="form-control form-control-sm file-amount">{{ __('Choose File') }}</div>
                                                            <input
                                                                value="{{ $stTab['icon'] ?? '' }}"
                                                                type="hidden"
                                                                name="strategic_tabs[{{ $stIndex }}][icon]"
                                                                class="selected-files"
                                                            >
                                                        </div>
                                                        <div class="file-preview box sm"></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        {{-- Card Content (English & Arabic tabs) --}}
                                        <div class="card border mb-0">
                                            <div class="card-header bg-light p-2">
                                                <ul class="nav nav-pills nav-fill w-100 page-lang-nav" role="tablist">
                                                    <li class="nav-item">
                                                        <a class="nav-link active" data-toggle="tab" href="#strategic-card-en-{{ $stIndex }}" role="tab">
                                                            <img src="{{ static_asset('assets/img/flags/en.png') }}" height="12" class="mr-1" alt="EN">
                                                            <span>{{ __('English Content') }}</span>
                                                        </a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link" data-toggle="tab" href="#strategic-card-ar-{{ $stIndex }}" role="tab">
                                                            <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="12" class="mr-1" alt="AR">
                                                            <span>{{ __('Arabic Content') }}</span>
                                                            @if(!empty($stTab['ar_title']) || !empty($stTab['ar_description']))
                                                                <span class="badge badge-success ml-1" style="font-size: 10px;">{{ __('Translated') }}</span>
                                                            @else
                                                                <span class="badge badge-secondary ml-1" style="font-size: 10px;">{{ __('Optional') }}</span>
                                                            @endif
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>

                                            <div class="card-body">
                                                <div class="tab-content">
                                                    {{-- ENGLISH --}}
                                                    <div class="tab-pane fade show active" id="strategic-card-en-{{ $stIndex }}" role="tabpanel">
                                                        <div class="form-group row">
                                                            <label class="col-md-3 col-form-label font-weight-medium">
                                                                {{ __('Tab Label / Button Text') }}
                                                                <span class="text-danger">*</span>
                                                            </label>
                                                            <div class="col-md-9">
                                                                <input
                                                                    type="text"
                                                                    name="strategic_tabs[{{ $stIndex }}][tab_label]"
                                                                    value="{{ $stTab['tab_label'] ?? '' }}"
                                                                    class="form-control form-control-sm font-weight-bold"
                                                                    placeholder="{{ __('e.g. REAL ESTATE, INDUSTRIAL, INVESTMENT') }}"
                                                                >
                                                            </div>
                                                        </div>

                                                        <div class="form-group row">
                                                            <label class="col-md-3 col-form-label font-weight-medium">
                                                                {{ __('Card Heading / Title') }}
                                                                <span class="text-danger">*</span>
                                                            </label>
                                                            <div class="col-md-9">
                                                                <input
                                                                    type="text"
                                                                    name="strategic_tabs[{{ $stIndex }}][title]"
                                                                    value="{{ $stTab['title'] ?? '' }}"
                                                                    class="form-control form-control-sm"
                                                                    placeholder="{{ __('e.g. Launch of Riyah Bainona Real Estate') }}"
                                                                >
                                                            </div>
                                                        </div>

                                                        <div class="form-group row">
                                                            <label class="col-md-3 col-form-label font-weight-medium">
                                                                {{ __('Card Description') }}
                                                                <span class="text-danger">*</span>
                                                            </label>
                                                            <div class="col-md-9">
                                                                <textarea
                                                                    name="strategic_tabs[{{ $stIndex }}][description]"
                                                                    rows="4"
                                                                    class="form-control"
                                                                    placeholder="{{ __('Enter tab card description text...') }}"
                                                                >{{ $stTab['description'] ?? '' }}</textarea>
                                                            </div>
                                                        </div>

                                                        <div class="form-group row mb-0">
                                                            <label class="col-md-3 col-form-label font-weight-medium">
                                                                {{ __('Action Button (Text & Link)') }}
                                                            </label>
                                                            <div class="col-md-4">
                                                                <input
                                                                    type="text"
                                                                    name="strategic_tabs[{{ $stIndex }}][button_text]"
                                                                    value="{{ $stTab['button_text'] ?? 'CONTACT US' }}"
                                                                    class="form-control form-control-sm"
                                                                    placeholder="{{ __('Button text e.g. CONTACT US') }}"
                                                                >
                                                            </div>
                                                            <div class="col-md-5">
                                                                <input
                                                                    type="text"
                                                                    name="strategic_tabs[{{ $stIndex }}][button_link]"
                                                                    value="{{ $stTab['button_link'] ?? '/contact-us' }}"
                                                                    class="form-control form-control-sm"
                                                                    placeholder="{{ __('URL / Link e.g. /contact-us') }}"
                                                                >
                                                            </div>
                                                        </div>
                                                    </div>

                                                    {{-- ARABIC --}}
                                                    <div class="tab-pane fade" id="strategic-card-ar-{{ $stIndex }}" role="tabpanel">
                                                        <div class="form-group row">
                                                            <label class="col-md-3 col-form-label font-weight-medium">
                                                                {{ __('Tab Label (Arabic)') }}
                                                            </label>
                                                            <div class="col-md-9">
                                                                <input
                                                                    type="text"
                                                                    name="strategic_tabs[{{ $stIndex }}][ar_tab_label]"
                                                                    value="{{ $stTab['ar_tab_label'] ?? '' }}"
                                                                    class="form-control form-control-sm text-right"
                                                                    dir="rtl"
                                                                    placeholder="{{ __('Optional Arabic tab label') }}"
                                                                >
                                                            </div>
                                                        </div>

                                                        <div class="form-group row">
                                                            <label class="col-md-3 col-form-label font-weight-medium">
                                                                {{ __('Card Heading / Title (Arabic)') }}
                                                            </label>
                                                            <div class="col-md-9">
                                                                <input
                                                                    type="text"
                                                                    name="strategic_tabs[{{ $stIndex }}][ar_title]"
                                                                    value="{{ $stTab['ar_title'] ?? '' }}"
                                                                    class="form-control form-control-sm text-right"
                                                                    dir="rtl"
                                                                    placeholder="{{ __('Optional Arabic card heading') }}"
                                                                >
                                                            </div>
                                                        </div>

                                                        <div class="form-group row">
                                                            <label class="col-md-3 col-form-label font-weight-medium">
                                                                {{ __('Card Description (Arabic)') }}
                                                            </label>
                                                            <div class="col-md-9">
                                                                <textarea
                                                                    name="strategic_tabs[{{ $stIndex }}][ar_description]"
                                                                    rows="4"
                                                                    class="form-control text-right"
                                                                    dir="rtl"
                                                                    placeholder="{{ __('Optional Arabic card description...') }}"
                                                                >{{ $stTab['ar_description'] ?? '' }}</textarea>
                                                            </div>
                                                        </div>

                                                        <div class="form-group row mb-0">
                                                            <label class="col-md-3 col-form-label font-weight-medium">
                                                                {{ __('Action Button (Arabic Text)') }}
                                                            </label>
                                                            <div class="col-md-9">
                                                                <input
                                                                    type="text"
                                                                    name="strategic_tabs[{{ $stIndex }}][ar_button_text]"
                                                                    value="{{ $stTab['ar_button_text'] ?? '' }}"
                                                                    class="form-control form-control-sm text-right"
                                                                    dir="rtl"
                                                                    placeholder="{{ __('Optional Arabic button text e.g. تواصل معنا') }}"
                                                                >
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            {{-- ============================================================
                8. NEWS & EVENTS SECTION (TITLE ONLY)
            ============================================================ --}}
            <div class="card mb-4 shadow-sm border">
                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-0 h6 font-weight-bold">
                            <i class="las la-newspaper mr-1 text-primary"></i> {{ __('News & Events Section') }}
                        </h5>
                        <small class="text-muted">{{ __('Section title with English & Arabic translations (articles are populated dynamically)') }}</small>
                    </div>
                    <span class="badge badge-inline badge-soft-info">{{ __('English & Arabic Dynamic Content') }}</span>
                </div>

                <div class="card-body">

                    {{-- Language Switcher for News Section Title --}}
                    <div class="card mb-3 shadow-none border">
                        <div class="card-header p-2 bg-light">
                            <ul class="nav nav-pills nav-fill w-100 page-lang-nav" id="newsLangTabs" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active" id="news-en-tab" data-toggle="tab" href="#news-tab-en" role="tab" aria-controls="news-tab-en" aria-selected="true">
                                        <img src="{{ static_asset('assets/img/flags/en.png') }}" height="12" class="mr-1" alt="EN">
                                        <span>{{ __('English Content') }}</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="news-ar-tab" data-toggle="tab" href="#news-tab-ar" role="tab" aria-controls="news-tab-ar" aria-selected="false">
                                        <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="12" class="mr-1" alt="AR">
                                        <span>{{ __('Arabic Content') }}</span>
                                        @if(!empty($homeSettings['ar_news_title']))
                                            <span class="badge badge-success ml-1" style="font-size: 10px;">{{ __('Translated') }}</span>
                                        @else
                                            <span class="badge badge-secondary ml-1" style="font-size: 10px;">{{ __('Optional') }}</span>
                                        @endif
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>

                    {{-- Translatable Section Title --}}
                    <div class="card shadow-none border mb-0">
                        <div class="card-body">
                            <div class="tab-content" id="newsLangTabContent">

                                {{-- ENGLISH TAB --}}
                                <div class="tab-pane fade show active" id="news-tab-en" role="tabpanel" aria-labelledby="news-en-tab">
                                    <div class="form-group row mb-0">
                                        <label class="col-md-3 col-form-label font-weight-medium">
                                            {{ __('Section Title') }}
                                            <span class="text-danger">*</span>
                                        </label>
                                        <div class="col-md-9">
                                            <input
                                                type="text"
                                                name="news_title"
                                                value="{{ $homeSettings['news_title'] ?? 'News & Events' }}"
                                                class="form-control form-control-sm"
                                                placeholder="{{ __('e.g. News & Events') }}"
                                            >
                                            <small class="text-muted mt-1 d-block">
                                                <i class="las la-info-circle mr-1"></i> {{ __('Articles from the Blog/News module will automatically be displayed under this heading on the homepage.') }}
                                            </small>
                                        </div>
                                    </div>
                                </div>

                                {{-- ARABIC TAB --}}
                                <div class="tab-pane fade" id="news-tab-ar" role="tabpanel" aria-labelledby="news-ar-tab">
                                    <div class="form-group row mb-0">
                                        <label class="col-md-3 col-form-label font-weight-medium">
                                            {{ __('Section Title (Arabic)') }}
                                        </label>
                                        <div class="col-md-9">
                                            <input
                                                type="text"
                                                name="ar_news_title"
                                                value="{{ $homeSettings['ar_news_title'] ?? '' }}"
                                                class="form-control form-control-sm text-right"
                                                dir="rtl"
                                                placeholder="{{ __('Optional Arabic heading (defaults to English if left blank)') }}"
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
                9. FAQ SECTION (FREQUENTLY ASKED QUESTIONS)
            ============================================================ --}}
            @php
                $allFaqCategories = $faqCategories ?? \App\Models\FaqCategory::where('is_active', 1)->withCount('faqs')->orderBy('sort_order', 'asc')->get();
                $selectedFaqCatId = $homeSettings['faq_category_id'] ?? '';
            @endphp

            <div class="card mb-4 shadow-sm border">
                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-0 h6 font-weight-bold">
                            <i class="las la-question-circle mr-1 text-primary"></i> {{ __('FAQ Section (Frequently Asked Questions)') }}
                        </h5>
                        <small class="text-muted">{{ __('Section title (with Arabic translation) and category selection to display questions') }}</small>
                    </div>
                    <span class="badge badge-inline badge-soft-info">{{ __('English & Arabic Dynamic Content') }}</span>
                </div>

                <div class="card-body">

                    {{-- Language Switcher for FAQ Section Title --}}
                    <div class="card mb-3 shadow-none border">
                        <div class="card-header p-2 bg-light">
                            <ul class="nav nav-pills nav-fill w-100 page-lang-nav" id="faqLangTabs" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active" id="faq-en-tab" data-toggle="tab" href="#faq-tab-en" role="tab" aria-controls="faq-tab-en" aria-selected="true">
                                        <img src="{{ static_asset('assets/img/flags/en.png') }}" height="12" class="mr-1" alt="EN">
                                        <span>{{ __('English Content') }}</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" id="faq-ar-tab" data-toggle="tab" href="#faq-tab-ar" role="tab" aria-controls="faq-tab-ar" aria-selected="false">
                                        <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="12" class="mr-1" alt="AR">
                                        <span>{{ __('Arabic Content') }}</span>
                                        @if(!empty($homeSettings['ar_faq_title']))
                                            <span class="badge badge-success ml-1" style="font-size: 10px;">{{ __('Translated') }}</span>
                                        @else
                                            <span class="badge badge-secondary ml-1" style="font-size: 10px;">{{ __('Optional') }}</span>
                                        @endif
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>

                    {{-- Translatable Section Title --}}
                    <div class="card shadow-none border mb-4">
                        <div class="card-body">
                            <div class="tab-content" id="faqLangTabContent">

                                {{-- ENGLISH TAB --}}
                                <div class="tab-pane fade show active" id="faq-tab-en" role="tabpanel" aria-labelledby="faq-en-tab">
                                    <div class="form-group row mb-0">
                                        <label class="col-md-3 col-form-label font-weight-medium">
                                            {{ __('Section Title') }}
                                            <span class="text-danger">*</span>
                                        </label>
                                        <div class="col-md-9">
                                            <input
                                                type="text"
                                                name="faq_title"
                                                value="{{ $homeSettings['faq_title'] ?? 'Frequently Asked Questions' }}"
                                                class="form-control form-control-sm"
                                                placeholder="{{ __('e.g. Frequently Asked Questions') }}"
                                            >
                                        </div>
                                    </div>
                                </div>

                                {{-- ARABIC TAB --}}
                                <div class="tab-pane fade" id="faq-tab-ar" role="tabpanel" aria-labelledby="faq-ar-tab">
                                    <div class="form-group row mb-0">
                                        <label class="col-md-3 col-form-label font-weight-medium">
                                            {{ __('Section Title (Arabic)') }}
                                        </label>
                                        <div class="col-md-9">
                                            <input
                                                type="text"
                                                name="ar_faq_title"
                                                value="{{ $homeSettings['ar_faq_title'] ?? '' }}"
                                                class="form-control form-control-sm text-right"
                                                dir="rtl"
                                                placeholder="{{ __('Optional Arabic heading (defaults to English if left blank)') }}"
                                            >
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                    {{-- FAQ Category Selection --}}
                    <div class="card shadow-none border mb-0">
                        <div class="card-header bg-light py-2 px-3">
                            <h6 class="mb-0 font-weight-bold text-dark">
                                <i class="las la-list-ul mr-1 text-primary"></i> {{ __('Select FAQ Category') }}
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="form-group row mb-0">
                                <label class="col-md-3 col-form-label font-weight-medium">
                                    {{ __('Choose FAQ Category') }}
                                    <small class="text-muted d-block">{{ __('Questions from this category will show on the homepage') }}</small>
                                </label>
                                <div class="col-md-9">
                                    <select
                                        name="faq_category_id"
                                        class="form-control aiz-selectpicker"
                                        data-live-search="true"
                                        title="{{ __('Select FAQ Category...') }}"
                                    >
                                        <option value="" {{ empty($selectedFaqCatId) ? 'selected' : '' }}>
                                            {{ __('All Active Questions (No category filter)') }}
                                        </option>
                                        @foreach($allFaqCategories as $category)
                                            <option
                                                value="{{ $category->id }}"
                                                {{ (string)$selectedFaqCatId === (string)$category->id ? 'selected' : '' }}
                                            >
                                                {{ $category->name }} ({{ $category->faqs_count ?? $category->faqs->count() }} {{ __('Questions') }})
                                            </option>
                                        @endforeach
                                    </select>
                                    <small class="text-muted mt-1 d-block">
                                        <i class="las la-info-circle mr-1"></i> {{ __('Questions and answers from the selected category will be rendered in an interactive accordion on the homepage.') }}
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            {{-- ============================================================
                10. SEO DETAILS SECTION (WITH ARABIC SUPPORT)
            ============================================================ --}}
            @include('backend.inc.page_seo', ['settings' => $homeSettings])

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

    let nextTabIndex = {{ count($rawTabs) }};

    function updateTabHeaderTitle(input) {
        var card = $(input).closest('.tab-item-card');
        var val = $(input).val().trim();
        var badge = card.find('.tab-number-badge').text().trim();
        if (val.length > 0) {
            card.find('.tab-display-title').text(val);
        } else {
            card.find('.tab-display-title').text("{{ __('Tab') }} " + badge);
        }
    }

    function removeTabCard(btn) {
        var totalCards = $('#dynamicTabsContainer .tab-item-card').length;
        if (totalCards <= 1) {
            if (typeof AIZ !== 'undefined' && AIZ.plugins && AIZ.plugins.notify) {
                AIZ.plugins.notify('warning', '{{ __("You must keep at least one tab.") }}');
            } else {
                alert('{{ __("You must keep at least one tab.") }}');
            }
            return;
        }

        if (confirm('{{ __("Are you sure you want to remove this tab?") }}')) {
            var card = $(btn).closest('.tab-item-card');
            card.fadeOut(250, function () {
                $(this).remove();
                reindexTabBadges();
            });
        }
    }

    function reindexTabBadges() {
        $('#dynamicTabsContainer .tab-item-card').each(function (index) {
            var num = index + 1;
            $(this).find('.tab-number-badge').text('#' + num);
            var titleInput = $(this).find('.tab-title-input').val().trim();
            if (!titleInput) {
                $(this).find('.tab-display-title').text("{{ __('Tab') }} #" + num);
            }
        });
    }

    function addNewTabItem() {
        var newIndex = nextTabIndex++;
        var count = $('#dynamicTabsContainer .tab-item-card').length + 1;

        var html = `
            <div class="card border mb-3 tab-item-card shadow-none" data-tab-index="${newIndex}" style="display:none;">
                <div class="card-header bg-soft-secondary py-2 px-3 d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center">
                        <span class="badge badge-primary mr-2 tab-number-badge">#${count}</span>
                        <span class="font-weight-bold text-dark tab-display-title">{{ __('New Tab') }} #${count}</span>
                    </div>
                    <div>
                        <button type="button" class="btn btn-sm btn-outline-danger btn-icon" onclick="removeTabCard(this)" title="{{ __('Delete Tab') }}">
                            <i class="las la-trash"></i>
                        </button>
                    </div>
                </div>

                <div class="card-body">
                    <div class="card mb-3 shadow-none border">
                        <div class="card-header p-2 bg-light">
                            <ul class="nav nav-pills nav-fill w-100 page-lang-nav" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active" data-toggle="tab" href="#tab-item-en-${newIndex}" role="tab">
                                        <img src="{{ static_asset('assets/img/flags/en.png') }}" height="12" class="mr-1" alt="EN">
                                        <span>{{ __('English Content') }}</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" data-toggle="tab" href="#tab-item-ar-${newIndex}" role="tab">
                                        <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="12" class="mr-1" alt="AR">
                                        <span>{{ __('Arabic Content') }}</span>
                                        <span class="badge badge-secondary ml-1" style="font-size: 10px;">{{ __('Optional') }}</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div class="tab-content mb-4">
                        <div class="tab-pane fade show active" id="tab-item-en-${newIndex}" role="tabpanel">
                            <div class="form-group row">
                                <label class="col-md-3 col-form-label font-weight-medium">
                                    {{ __('Tab Label / Navigation Title') }}
                                    <span class="text-danger">*</span>
                                </label>
                                <div class="col-md-9">
                                    <input
                                        type="text"
                                        name="tabs[${newIndex}][tab_title]"
                                        value=""
                                        class="form-control form-control-sm tab-title-input"
                                        placeholder="{{ __('e.g. MISSION, VISION, VALUES, GOALS...') }}"
                                        oninput="updateTabHeaderTitle(this)"
                                    >
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-md-3 col-form-label font-weight-medium">
                                    {{ __('Heading / Title') }}
                                    <span class="text-danger">*</span>
                                </label>
                                <div class="col-md-9">
                                    <input
                                        type="text"
                                        name="tabs[${newIndex}][title]"
                                        value=""
                                        class="form-control form-control-sm"
                                        placeholder="{{ __('e.g. Why We Exist?') }}"
                                    >
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-md-3 col-form-label font-weight-medium">
                                    {{ __('Description') }}
                                    <span class="text-danger">*</span>
                                </label>
                                <div class="col-md-9">
                                    <textarea
                                        name="tabs[${newIndex}][description]"
                                        rows="4"
                                        class="form-control"
                                        placeholder="{{ __('Enter tab description text...') }}"
                                    ></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="tab-item-ar-${newIndex}" role="tabpanel">
                            <div class="form-group row">
                                <label class="col-md-3 col-form-label font-weight-medium">
                                    {{ __('Tab Label / Navigation Title (Arabic)') }}
                                </label>
                                <div class="col-md-9">
                                    <input
                                        type="text"
                                        name="tabs[${newIndex}][ar_tab_title]"
                                        value=""
                                        class="form-control form-control-sm text-right"
                                        dir="rtl"
                                        placeholder="{{ __('Optional Arabic tab title (defaults to English if left blank)') }}"
                                    >
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-md-3 col-form-label font-weight-medium">
                                    {{ __('Heading / Title (Arabic)') }}
                                </label>
                                <div class="col-md-9">
                                    <input
                                        type="text"
                                        name="tabs[${newIndex}][ar_title]"
                                        value=""
                                        class="form-control form-control-sm text-right"
                                        dir="rtl"
                                        placeholder="{{ __('Optional Arabic heading (defaults to English if left blank)') }}"
                                    >
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-md-3 col-form-label font-weight-medium">
                                    {{ __('Description (Arabic)') }}
                                </label>
                                <div class="col-md-9">
                                    <textarea
                                        name="tabs[${newIndex}][ar_description]"
                                        rows="4"
                                        class="form-control text-right"
                                        dir="rtl"
                                        placeholder="{{ __('Optional Arabic description text...') }}"
                                    ></textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card shadow-none border bg-light mb-0">
                        <div class="card-header bg-white py-2 px-3">
                            <h6 class="mb-0 font-weight-bold text-muted small text-uppercase">
                                <i class="las la-photo-video mr-1 text-primary"></i> {{ __('Tab Graphics & Visuals') }}
                            </h6>
                        </div>
                        <div class="card-body">
                            <div class="form-group row">
                                <label class="col-md-3 col-form-label font-weight-medium">
                                    {{ __('Tab Icon (Left Graphic)') }}
                                    <small class="d-block text-muted">{{ __('Recommended: SVG or PNG, approx 80x80 px') }}</small>
                                </label>
                                <div class="col-md-9">
                                    <div class="input-group" data-toggle="aizuploader" data-type="image">
                                        <div class="input-group-prepend">
                                            <div class="input-group-text bg-soft-secondary font-weight-medium">{{ __('Browse') }}</div>
                                        </div>
                                        <div class="form-control form-control-sm file-amount">{{ __('Choose File') }}</div>
                                        <input
                                            value=""
                                            type="hidden"
                                            name="tabs[${newIndex}][icon]"
                                            class="selected-files"
                                        >
                                    </div>
                                    <div class="file-preview box sm"></div>
                                </div>
                            </div>

                            <div class="form-group row mb-0">
                                <label class="col-md-3 col-form-label font-weight-medium">
                                    {{ __('Featured Image (Right Graphic)') }}
                                    <small class="d-block text-muted">{{ __('Recommended: High quality photo or graphic, approx 800x600 px') }}</small>
                                </label>
                                <div class="col-md-9">
                                    <div class="input-group" data-toggle="aizuploader" data-type="image">
                                        <div class="input-group-prepend">
                                            <div class="input-group-text bg-soft-secondary font-weight-medium">{{ __('Browse') }}</div>
                                        </div>
                                        <div class="form-control form-control-sm file-amount">{{ __('Choose File') }}</div>
                                        <input
                                            value=""
                                            type="hidden"
                                            name="tabs[${newIndex}][image]"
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
        `;

        var $newElem = $(html);
        $('#dynamicTabsContainer').append($newElem);
        $newElem.fadeIn(300);

        $('html, body').animate({
            scrollTop: $newElem.offset().top - 80
        }, 300);
    }

    let nextCounterIndex = {{ count($rawCounters) }};

    function updateCounterHeaderTitle(input) {
        var card = $(input).closest('.counter-item-card');
        var valInput = card.find('.counter-value-input').val().trim();
        var labelInput = card.find('.counter-label-input').val().trim();
        var badge = card.find('.counter-number-badge').text().trim();

        if (labelInput.length > 0 || valInput.length > 0) {
            var display = (valInput ? valInput + ' - ' : '') + labelInput;
            card.find('.counter-display-title').text(display);
        } else {
            card.find('.counter-display-title').text("{{ __('Counter') }} " + badge);
        }
    }

    function removeCounterCard(btn) {
        var totalCards = $('#dynamicCountersContainer .counter-item-card').length;
        if (totalCards <= 1) {
            if (typeof AIZ !== 'undefined' && AIZ.plugins && AIZ.plugins.notify) {
                AIZ.plugins.notify('warning', '{{ __("You must keep at least one counter.") }}');
            } else {
                alert('{{ __("You must keep at least one counter.") }}');
            }
            return;
        }

        if (confirm('{{ __("Are you sure you want to remove this counter?") }}')) {
            var card = $(btn).closest('.counter-item-card');
            card.fadeOut(250, function () {
                $(this).remove();
                reindexCounterBadges();
            });
        }
    }

    function reindexCounterBadges() {
        $('#dynamicCountersContainer .counter-item-card').each(function (index) {
            var num = index + 1;
            $(this).find('.counter-number-badge').text('#' + num);
            var valInput = $(this).find('.counter-value-input').val().trim();
            var labelInput = $(this).find('.counter-label-input').val().trim();
            if (!valInput && !labelInput) {
                $(this).find('.counter-display-title').text("{{ __('Counter') }} #" + num);
            }
        });
    }

    function addNewCounterItem() {
        var newIndex = nextCounterIndex++;
        var count = $('#dynamicCountersContainer .counter-item-card').length + 1;

        var html = `
            <div class="card border mb-3 counter-item-card shadow-none" data-counter-index="${newIndex}" style="display:none;">
                <div class="card-header bg-soft-secondary py-2 px-3 d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center">
                        <span class="badge badge-primary mr-2 counter-number-badge">#${count}</span>
                        <span class="font-weight-bold text-dark counter-display-title">{{ __('New Counter') }} #${count}</span>
                    </div>
                    <div>
                        <button type="button" class="btn btn-sm btn-outline-danger btn-icon" onclick="removeCounterCard(this)" title="{{ __('Delete Counter') }}">
                            <i class="las la-trash"></i>
                        </button>
                    </div>
                </div>

                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-md-3">
                            <div class="form-group mb-md-0">
                                <label class="form-label font-weight-medium small">
                                    {{ __('Icon (Graphic)') }}
                                    <small class="text-muted d-block">{{ __('SVG / PNG (approx 48x48 px)') }}</small>
                                </label>
                                <div class="input-group" data-toggle="aizuploader" data-type="image">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text bg-soft-secondary font-weight-medium">{{ __('Browse') }}</div>
                                    </div>
                                    <div class="form-control form-control-sm file-amount">{{ __('Choose File') }}</div>
                                    <input
                                        value=""
                                        type="hidden"
                                        name="counters[${newIndex}][icon]"
                                        class="selected-files"
                                    >
                                </div>
                                <div class="file-preview box sm"></div>
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="form-group mb-md-0">
                                <label class="form-label font-weight-medium small">
                                    {{ __('Value / Number') }}
                                    <span class="text-danger">*</span>
                                </label>
                                <input
                                    type="text"
                                    name="counters[${newIndex}][count]"
                                    value=""
                                    class="form-control form-control-sm counter-value-input"
                                    placeholder="{{ __('e.g. 14+, 3,500+') }}"
                                    oninput="updateCounterHeaderTitle(this)"
                                >
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="form-group mb-md-0">
                                <label class="form-label font-weight-medium small">
                                    <img src="{{ static_asset('assets/img/flags/en.png') }}" height="10" class="mr-1" alt="EN">
                                    {{ __('Label (English)') }}
                                    <span class="text-danger">*</span>
                                </label>
                                <input
                                    type="text"
                                    name="counters[${newIndex}][label]"
                                    value=""
                                    class="form-control form-control-sm counter-label-input"
                                    placeholder="{{ __('e.g. Years Of Experience') }}"
                                    oninput="updateCounterHeaderTitle(this)"
                                >
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group mb-0">
                                <label class="form-label font-weight-medium small">
                                    <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="10" class="mr-1" alt="AR">
                                    {{ __('Label (Arabic)') }}
                                </label>
                                <input
                                    type="text"
                                    name="counters[${newIndex}][ar_label]"
                                    value=""
                                    class="form-control form-control-sm text-right"
                                    dir="rtl"
                                    placeholder="{{ __('Optional Arabic label') }}"
                                >
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;

        var $newElem = $(html);
        $('#dynamicCountersContainer').append($newElem);
        $newElem.fadeIn(300);

        $('html, body').animate({
            scrollTop: $newElem.offset().top - 80
        }, 300);
    }

    let nextFeatureIndex = {{ count($rawFeatures) }};

    function updateFeatureHeaderTitle(input) {
        var card = $(input).closest('.feature-item-card');
        var val = $(input).val().trim();
        var badge = card.find('.feature-number-badge').text().trim();
        if (val.length > 0) {
            card.find('.feature-display-title').text(val);
        } else {
            card.find('.feature-display-title').text("{{ __('Feature') }} " + badge);
        }
    }

    function removeFeatureCard(btn) {
        var totalCards = $('#dynamicFeaturesContainer .feature-item-card').length;
        if (totalCards <= 1) {
            if (typeof AIZ !== 'undefined' && AIZ.plugins && AIZ.plugins.notify) {
                AIZ.plugins.notify('warning', '{{ __("You must keep at least one feature card.") }}');
            } else {
                alert('{{ __("You must keep at least one feature card.") }}');
            }
            return;
        }

        if (confirm('{{ __("Are you sure you want to remove this feature?") }}')) {
            var card = $(btn).closest('.feature-item-card');
            card.fadeOut(250, function () {
                $(this).remove();
                reindexFeatureBadges();
            });
        }
    }

    function reindexFeatureBadges() {
        $('#dynamicFeaturesContainer .feature-item-card').each(function (index) {
            var num = index + 1;
            $(this).find('.feature-number-badge').text('#' + num);
            var titleInput = $(this).find('.feature-title-input').val().trim();
            if (!titleInput) {
                $(this).find('.feature-display-title').text("{{ __('Feature') }} #" + num);
            }
        });
    }

    function addNewFeatureItem() {
        var newIndex = nextFeatureIndex++;
        var count = $('#dynamicFeaturesContainer .feature-item-card').length + 1;

        var html = `
            <div class="card border mb-3 feature-item-card shadow-none" data-feature-index="${newIndex}" style="display:none;">
                <div class="card-header bg-soft-secondary py-2 px-3 d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center">
                        <span class="badge badge-primary mr-2 feature-number-badge">#${count}</span>
                        <span class="font-weight-bold text-dark feature-display-title">{{ __('New Feature') }} #${count}</span>
                    </div>
                    <div>
                        <button type="button" class="btn btn-sm btn-outline-danger btn-icon" onclick="removeFeatureCard(this)" title="{{ __('Delete Feature') }}">
                            <i class="las la-trash"></i>
                        </button>
                    </div>
                </div>

                <div class="card-body">
                    <div class="form-group row">
                        <label class="col-md-3 col-form-label font-weight-medium">
                            {{ __('Feature Icon') }}
                            <small class="text-muted d-block">{{ __('SVG / PNG (approx 64x64 px)') }}</small>
                        </label>
                        <div class="col-md-9">
                            <div class="input-group" data-toggle="aizuploader" data-type="image">
                                <div class="input-group-prepend">
                                    <div class="input-group-text bg-soft-secondary font-weight-medium">{{ __('Browse') }}</div>
                                </div>
                                <div class="form-control form-control-sm file-amount">{{ __('Choose File') }}</div>
                                <input
                                    value=""
                                    type="hidden"
                                    name="features[${newIndex}][icon]"
                                    class="selected-files"
                                >
                            </div>
                            <div class="file-preview box sm"></div>
                        </div>
                    </div>

                    <div class="card mb-3 shadow-none border">
                        <div class="card-header p-2 bg-light">
                            <ul class="nav nav-pills nav-fill w-100 page-lang-nav" role="tablist">
                                <li class="nav-item">
                                    <a class="nav-link active" data-toggle="tab" href="#feature-en-${newIndex}" role="tab">
                                        <img src="{{ static_asset('assets/img/flags/en.png') }}" height="12" class="mr-1" alt="EN">
                                        <span>{{ __('English Content') }}</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" data-toggle="tab" href="#feature-ar-${newIndex}" role="tab">
                                        <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="12" class="mr-1" alt="AR">
                                        <span>{{ __('Arabic Content') }}</span>
                                        <span class="badge badge-secondary ml-1" style="font-size: 10px;">{{ __('Optional') }}</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="feature-en-${newIndex}" role="tabpanel">
                            <div class="form-group row">
                                <label class="col-md-3 col-form-label font-weight-medium">
                                    {{ __('Title / Heading') }}
                                    <span class="text-danger">*</span>
                                </label>
                                <div class="col-md-9">
                                    <input
                                        type="text"
                                        name="features[${newIndex}][title]"
                                        value=""
                                        class="form-control form-control-sm feature-title-input"
                                        placeholder="{{ __('e.g. 100% Durable, Grades of Concrete...') }}"
                                        oninput="updateFeatureHeaderTitle(this)"
                                    >
                                </div>
                            </div>

                            <div class="form-group row mb-0">
                                <label class="col-md-3 col-form-label font-weight-medium">
                                    {{ __('Description') }}
                                    <span class="text-danger">*</span>
                                </label>
                                <div class="col-md-9">
                                    <textarea
                                        name="features[${newIndex}][description]"
                                        rows="3"
                                        class="form-control"
                                        placeholder="{{ __('Enter feature description text...') }}"
                                    ></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="feature-ar-${newIndex}" role="tabpanel">
                            <div class="form-group row">
                                <label class="col-md-3 col-form-label font-weight-medium">
                                    {{ __('Title / Heading (Arabic)') }}
                                </label>
                                <div class="col-md-9">
                                    <input
                                        type="text"
                                        name="features[${newIndex}][ar_title]"
                                        value=""
                                        class="form-control form-control-sm text-right"
                                        dir="rtl"
                                        placeholder="{{ __('Optional Arabic heading') }}"
                                    >
                                </div>
                            </div>

                            <div class="form-group row mb-0">
                                <label class="col-md-3 col-form-label font-weight-medium">
                                    {{ __('Description (Arabic)') }}
                                </label>
                                <div class="col-md-9">
                                    <textarea
                                        name="features[${newIndex}][ar_description]"
                                        rows="3"
                                        class="form-control text-right"
                                        dir="rtl"
                                        placeholder="{{ __('Optional Arabic description text...') }}"
                                    ></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;

        var $newElem = $(html);
        $('#dynamicFeaturesContainer').append($newElem);
        $newElem.fadeIn(300);

        $('html, body').animate({
            scrollTop: $newElem.offset().top - 80
        }, 300);
    }

    $(function () {
        toggleHeroBannerType();
    });
</script>
@endsection
