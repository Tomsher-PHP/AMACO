@extends('backend.layouts.app')

@section('content')
@php
    $settings = $page
        ? (json_decode($page->data, true) ?? [])
        : [];

    $showListingImage = $settings['show_listing_image'] ?? 1;
    $showListingDescription = $settings['show_listing_description'] ?? 1;
    $showViewDetailsButton = $settings['show_view_details_button'] ?? 1;
    $showListingSection = $settings['show_listing_section'] ?? 1;
    $showListingPagination = $settings['show_listing_pagination'] ?? 1;
    $showListingCta = $settings['show_listing_cta'] ?? 0;
@endphp

<div class="aiz-titlebar text-left mt-2 mb-3">
    <div class="row align-items-center">
        <div class="col-md-6">
            <h1 class="h3">
                Edit Subsidiary Listing Page
            </h1>
        </div>
    </div>
</div>

<form
    action="{{ route('business_settings.update') }}"
    method="POST"
    enctype="multipart/form-data"
>
    @csrf

    <input type="hidden" name="type" value="{{ $page->type }}">

    <style>
        .page-lang-nav .nav-link {
            color: #495057;
            background-color: #ffffff;
            border: 1px solid #dee2e6;
            border-radius: 4px;
            margin: 0 4px;
            font-weight: 600;
            font-size: 13px;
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

    {{-- ============================================================
        1. BANNER SECTION (WITH ARABIC TRANSLATION & MOBILE SUPPORT)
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
                    <ul class="nav nav-pills nav-fill w-100 page-lang-nav" id="subsidiaryBannerLangTabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="subsidiary-banner-en-tab" data-toggle="tab" href="#subsidiary-banner-tab-en" role="tab" aria-controls="subsidiary-banner-tab-en" aria-selected="true">
                                <img src="{{ static_asset('assets/img/flags/en.png') }}" height="12" class="mr-1" alt="EN">
                                <span>{{ __('English Content') }}</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="subsidiary-banner-ar-tab" data-toggle="tab" href="#subsidiary-banner-tab-ar" role="tab" aria-controls="subsidiary-banner-tab-ar" aria-selected="false">
                                <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="12" class="mr-1" alt="AR">
                                <span>{{ __('Arabic Content') }}</span>
                                @if(!empty($settings['ar_banner_title']))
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
                    <div class="tab-content" id="subsidiaryBannerTabContent">

                        {{-- ENGLISH TAB --}}
                        <div class="tab-pane fade show active" id="subsidiary-banner-tab-en" role="tabpanel" aria-labelledby="subsidiary-banner-en-tab">
                            <div class="form-group row mb-0">
                                <label class="col-md-3 col-form-label font-weight-medium">
                                    <img src="{{ static_asset('assets/img/flags/en.png') }}" height="11" class="mr-1" alt="EN">
                                    {{ __('Banner Title') }}
                                </label>
                                <div class="col-md-9">
                                    <input
                                        type="text"
                                        name="banner_title"
                                        value="{{ $settings['banner_title'] ?? ($settings['banner_heading'] ?? 'SHARES & INVESTMENT') }}"
                                        class="form-control form-control-sm"
                                        placeholder="{{ __('e.g. SHARES & INVESTMENT') }}"
                                    >
                                </div>
                            </div>
                        </div>

                        {{-- ARABIC TAB --}}
                        <div class="tab-pane fade" id="subsidiary-banner-tab-ar" role="tabpanel" aria-labelledby="subsidiary-banner-ar-tab">
                            <div class="form-group row mb-0">
                                <label class="col-md-3 col-form-label font-weight-medium">
                                    <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="11" class="mr-1" alt="AR">
                                    {{ __('Banner Title (Arabic)') }}
                                </label>
                                <div class="col-md-9">
                                    <input
                                        type="text"
                                        name="ar_banner_title"
                                        value="{{ $settings['ar_banner_title'] ?? 'الأسهم والاستثمار' }}"
                                        class="form-control form-control-sm text-right"
                                        dir="rtl"
                                        placeholder="{{ __('Banner Title in Arabic') }}"
                                    >
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            {{-- Banner Background Image Settings --}}
            <div class="card shadow-none border mb-0">
                <div class="card-header bg-light py-2">
                    <h6 class="mb-0 font-weight-bold">{{ __('Banner Background Images') }}</h6>
                </div>
                <div class="card-body">

                    {{-- Desktop Banner Image --}}
                    <div class="form-group row">
                        <label class="col-md-3 col-form-label font-weight-medium">
                            <i class="las la-desktop mr-1 text-primary"></i>
                            {{ __('Desktop Banner Image') }}
                            <small class="d-block text-muted">{{ __('Recommended: 1920x500 px') }}</small>
                        </label>
                        <div class="col-md-9">
                            <div class="input-group" data-toggle="aizuploader" data-type="image">
                                <div class="input-group-prepend">
                                    <div class="input-group-text bg-soft-secondary font-weight-medium">{{ __('Browse') }}</div>
                                </div>
                                <div class="form-control form-control-sm file-amount">{{ __('Choose File') }}</div>
                                <input
                                    value="{{ $settings['banner_image'] ?? '' }}"
                                    type="hidden"
                                    name="banner_image"
                                    class="selected-files"
                                >
                            </div>
                            <div class="file-preview box sm"></div>
                        </div>
                    </div>

                    {{-- Mobile Banner Image --}}
                    <div class="form-group row mb-0">
                        <label class="col-md-3 col-form-label font-weight-medium">
                            <i class="las la-mobile mr-1 text-success"></i>
                            {{ __('Mobile Banner Image') }}
                            <small class="d-block text-muted">{{ __('Recommended: 768x500 px') }}</small>
                        </label>
                        <div class="col-md-9">
                            <div class="input-group" data-toggle="aizuploader" data-type="image">
                                <div class="input-group-prepend">
                                    <div class="input-group-text bg-soft-secondary font-weight-medium">{{ __('Browse') }}</div>
                                </div>
                                <div class="form-control form-control-sm file-amount">{{ __('Choose File') }}</div>
                                <input
                                    value="{{ $settings['banner_mobile_image'] ?? '' }}"
                                    type="hidden"
                                    name="banner_mobile_image"
                                    class="selected-files"
                                >
                            </div>
                            <div class="file-preview box sm"></div>
                            <small class="text-muted">{{ __('Optimized background graphic for mobile screens. If omitted, desktop image is used.') }}</small>
                        </div>
                    </div>

                    {{-- Optional Arabic Image Overrides --}}
                    <div class="border-top pt-3 mt-3">
                        <span class="font-weight-bold text-muted small d-block mb-3">
                            <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="11" class="mr-1" alt="AR">
                            {{ __('Arabic Media Overrides (Optional)') }}
                        </span>

                        {{-- Arabic Desktop Image --}}
                        <div class="form-group row">
                            <label class="col-md-3 col-form-label font-weight-medium">
                                <i class="las la-desktop mr-1 text-primary"></i>
                                {{ __('Arabic Desktop Image') }}
                                <small class="d-block text-muted">{{ __('Optional graphic with Arabic overlay') }}</small>
                            </label>
                            <div class="col-md-9">
                                <div class="input-group" data-toggle="aizuploader" data-type="image">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text bg-soft-secondary font-weight-medium">{{ __('Browse') }}</div>
                                    </div>
                                    <div class="form-control form-control-sm file-amount">{{ __('Choose File') }}</div>
                                    <input
                                        value="{{ $settings['ar_banner_image'] ?? '' }}"
                                        type="hidden"
                                        name="ar_banner_image"
                                        class="selected-files"
                                    >
                                </div>
                                <div class="file-preview box sm"></div>
                            </div>
                        </div>

                        {{-- Arabic Mobile Image --}}
                        <div class="form-group row mb-0">
                            <label class="col-md-3 col-form-label font-weight-medium">
                                <i class="las la-mobile mr-1 text-success"></i>
                                {{ __('Arabic Mobile Image') }}
                                <small class="d-block text-muted">{{ __('Optional mobile graphic for Arabic') }}</small>
                            </label>
                            <div class="col-md-9">
                                <div class="input-group" data-toggle="aizuploader" data-type="image">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text bg-soft-secondary font-weight-medium">{{ __('Browse') }}</div>
                                    </div>
                                    <div class="form-control form-control-sm file-amount">{{ __('Choose File') }}</div>
                                    <input
                                        value="{{ $settings['ar_banner_mobile_image'] ?? '' }}"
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
            </div>

        </div>
    </div>

    {{-- ============================================================
        2. OVERVIEW SECTION (OUR COMPANIES)
    ============================================================ --}}
    <div class="card mb-4 shadow-sm border">
        <div class="card-header bg-light d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-0 h6 font-weight-bold">
                    <i class="las la-building mr-1 text-primary"></i> {{ __('Overview Section (Our Companies)') }}
                </h5>
                <small class="text-muted">{{ __('Top tagline, main heading, and overview description') }}</small>
            </div>
            <span class="badge badge-inline badge-soft-info">{{ __('English & Arabic Dynamic Content') }}</span>
        </div>

        <div class="card-body">

            {{-- Language Switcher Tabs --}}
            <div class="card mb-3 shadow-none border">
                <div class="card-header p-2 bg-light">
                    <ul class="nav nav-pills nav-fill w-100 page-lang-nav" id="subsidiaryOverviewLangTabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="subsidiary-overview-en-tab" data-toggle="tab" href="#subsidiary-overview-tab-en" role="tab" aria-controls="subsidiary-overview-tab-en" aria-selected="true">
                                <img src="{{ static_asset('assets/img/flags/en.png') }}" height="12" class="mr-1" alt="EN">
                                <span>{{ __('English Content') }}</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="subsidiary-overview-ar-tab" data-toggle="tab" href="#subsidiary-overview-tab-ar" role="tab" aria-controls="subsidiary-overview-tab-ar" aria-selected="false">
                                <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="12" class="mr-1" alt="AR">
                                <span>{{ __('Arabic Content') }}</span>
                                @if(!empty($settings['ar_overview_title']) || !empty($settings['ar_overview_subtitle']) || !empty($settings['ar_overview_description']))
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
                    <div class="tab-content" id="subsidiaryOverviewTabContent">

                        {{-- ENGLISH TAB --}}
                        <div class="tab-pane fade show active" id="subsidiary-overview-tab-en" role="tabpanel" aria-labelledby="subsidiary-overview-en-tab">
                            {{-- Top Subtitle / Tagline --}}
                            <div class="form-group row">
                                <label class="col-md-3 col-form-label font-weight-medium">
                                    <img src="{{ static_asset('assets/img/flags/en.png') }}" height="11" class="mr-1" alt="EN">
                                    {{ __('Top Subtitle / Tagline') }}
                                </label>
                                <div class="col-md-9">
                                    <input
                                        type="text"
                                        name="overview_subtitle"
                                        value="{{ $settings['overview_subtitle'] ?? 'OUR COMPANIES' }}"
                                        class="form-control form-control-sm"
                                        placeholder="{{ __('e.g. OUR COMPANIES') }}"
                                    >
                                    <small class="text-muted">{{ __('Small uppercase badge/label displayed above the heading.') }}</small>
                                </div>
                            </div>

                            {{-- Main Heading --}}
                            <div class="form-group row">
                                <label class="col-md-3 col-form-label font-weight-medium">
                                    <img src="{{ static_asset('assets/img/flags/en.png') }}" height="11" class="mr-1" alt="EN">
                                    {{ __('Main Heading') }}
                                </label>
                                <div class="col-md-9">
                                    <input
                                        type="text"
                                        name="overview_title"
                                        value="{{ $settings['overview_title'] ?? 'Our Companies - One Group, Multiple Industries' }}"
                                        class="form-control form-control-sm"
                                        placeholder="{{ __('e.g. Our Companies - One Group, Multiple Industries') }}"
                                    >
                                </div>
                            </div>

                            {{-- Overview Description --}}
                            <div class="form-group row mb-0">
                                <label class="col-md-3 col-form-label font-weight-medium">
                                    <img src="{{ static_asset('assets/img/flags/en.png') }}" height="11" class="mr-1" alt="EN">
                                    {{ __('Overview Description') }}
                                </label>
                                <div class="col-md-9">
                                    <textarea
                                        name="overview_description"
                                        rows="4"
                                        class="form-control"
                                        placeholder="{{ __('Enter companies overview description...') }}"
                                    >{{ $settings['overview_description'] ?? 'AMACO Investment Group brings together businesses operating across complementary industries. Each company contributes its expertise to the Group\'s wider investment strategy and long-term development.' }}</textarea>
                                </div>
                            </div>
                        </div>

                        {{-- ARABIC TAB --}}
                        <div class="tab-pane fade" id="subsidiary-overview-tab-ar" role="tabpanel" aria-labelledby="subsidiary-overview-ar-tab">
                            {{-- Arabic Subtitle / Tagline --}}
                            <div class="form-group row">
                                <label class="col-md-3 col-form-label font-weight-medium">
                                    <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="11" class="mr-1" alt="AR">
                                    {{ __('Top Subtitle / Tagline (Arabic)') }}
                                </label>
                                <div class="col-md-9">
                                    <input
                                        type="text"
                                        name="ar_overview_subtitle"
                                        value="{{ $settings['ar_overview_subtitle'] ?? 'شركاتنا التابعة' }}"
                                        class="form-control form-control-sm text-right"
                                        dir="rtl"
                                        placeholder="{{ __('Subtitle in Arabic') }}"
                                    >
                                </div>
                            </div>

                            {{-- Arabic Main Heading --}}
                            <div class="form-group row">
                                <label class="col-md-3 col-form-label font-weight-medium">
                                    <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="11" class="mr-1" alt="AR">
                                    {{ __('Main Heading (Arabic)') }}
                                </label>
                                <div class="col-md-9">
                                    <input
                                        type="text"
                                        name="ar_overview_title"
                                        value="{{ $settings['ar_overview_title'] ?? 'شركاتنا - مجموعة واحدة، قطاعات متعددة' }}"
                                        class="form-control form-control-sm text-right"
                                        dir="rtl"
                                        placeholder="{{ __('Heading in Arabic') }}"
                                    >
                                </div>
                            </div>

                            {{-- Arabic Overview Description --}}
                            <div class="form-group row mb-0">
                                <label class="col-md-3 col-form-label font-weight-medium">
                                    <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="11" class="mr-1" alt="AR">
                                    {{ __('Overview Description (Arabic)') }}
                                </label>
                                <div class="col-md-9">
                                    <textarea
                                        name="ar_overview_description"
                                        rows="4"
                                        class="form-control text-right"
                                        dir="rtl"
                                        placeholder="{{ __('Overview description in Arabic') }}"
                                    >{{ $settings['ar_overview_description'] ?? 'تضم مجموعة أماكو للاستثمار باقة رائدة من الشركات العاملة في قطاعات حيوية ومتكاملة، تسهم كل منها بخبراتها المتخصصة في تحقيق الرؤية الاستثمارية الشاملة للمجموعة ودعم مسيرة التنمية طويلة الأجل.' }}</textarea>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </div>

    {{-- ============================================================
        3. FAQ SECTION (FREQUENTLY ASKED QUESTIONS)
    ============================================================ --}}
    @php
        $allFaqCategories = $faqCategories ?? \App\Models\FaqCategory::where('is_active', 1)->withCount('faqs')->orderBy('sort_order', 'asc')->get();
        $selectedFaqCatId = $settings['faq_category_id'] ?? '';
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
                    <ul class="nav nav-pills nav-fill w-100 page-lang-nav" id="subsidiaryFaqLangTabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="subsidiary-faq-en-tab" data-toggle="tab" href="#subsidiary-faq-tab-en" role="tab" aria-controls="subsidiary-faq-tab-en" aria-selected="true">
                                <img src="{{ static_asset('assets/img/flags/en.png') }}" height="12" class="mr-1" alt="EN">
                                <span>{{ __('English Content') }}</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="subsidiary-faq-ar-tab" data-toggle="tab" href="#subsidiary-faq-tab-ar" role="tab" aria-controls="subsidiary-faq-tab-ar" aria-selected="false">
                                <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="12" class="mr-1" alt="AR">
                                <span>{{ __('Arabic Content') }}</span>
                                @if(!empty($settings['ar_faq_title']))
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
                    <div class="tab-content" id="subsidiaryFaqTabContent">

                        {{-- ENGLISH TAB --}}
                        <div class="tab-pane fade show active" id="subsidiary-faq-tab-en" role="tabpanel" aria-labelledby="subsidiary-faq-en-tab">
                            <div class="form-group row mb-0">
                                <label class="col-md-3 col-form-label font-weight-medium">
                                    <img src="{{ static_asset('assets/img/flags/en.png') }}" height="11" class="mr-1" alt="EN">
                                    {{ __('Section Title') }}
                                </label>
                                <div class="col-md-9">
                                    <input
                                        type="text"
                                        name="faq_title"
                                        value="{{ $settings['faq_title'] ?? 'Frequently Asked Questions' }}"
                                        class="form-control form-control-sm"
                                        placeholder="{{ __('e.g. Frequently Asked Questions') }}"
                                    >
                                </div>
                            </div>
                        </div>

                        {{-- ARABIC TAB --}}
                        <div class="tab-pane fade" id="subsidiary-faq-tab-ar" role="tabpanel" aria-labelledby="subsidiary-faq-ar-tab">
                            <div class="form-group row mb-0">
                                <label class="col-md-3 col-form-label font-weight-medium">
                                    <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="11" class="mr-1" alt="AR">
                                    {{ __('Section Title (Arabic)') }}
                                </label>
                                <div class="col-md-9">
                                    <input
                                        type="text"
                                        name="ar_faq_title"
                                        value="{{ $settings['ar_faq_title'] ?? 'الأسئلة الشائعة' }}"
                                        class="form-control form-control-sm text-right"
                                        dir="rtl"
                                        placeholder="{{ __('Section Title in Arabic') }}"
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
                            <small class="text-muted d-block">{{ __('Questions from this category will show on the subsidiary listing page') }}</small>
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
                                <i class="las la-info-circle mr-1"></i> {{ __('You can manage categories and questions from Website Setup > FAQ section.') }}
                            </small>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    {{-- ============================================================
        4. NEWS & EVENTS SECTION
    ============================================================ --}}
    <div class="card mb-4 shadow-sm border">
        <div class="card-header bg-light d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-0 h6 font-weight-bold">
                    <i class="las la-newspaper mr-1 text-primary"></i> {{ __('News & Events Section') }}
                </h5>
                <small class="text-muted">{{ __('Section title (with Arabic translation) for latest news and updates') }}</small>
            </div>
            <span class="badge badge-inline badge-soft-info">{{ __('English & Arabic Dynamic Content') }}</span>
        </div>

        <div class="card-body">

            {{-- Language Switcher for News Section Title --}}
            <div class="card mb-3 shadow-none border">
                <div class="card-header p-2 bg-light">
                    <ul class="nav nav-pills nav-fill w-100 page-lang-nav" id="subsidiaryNewsLangTabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="subsidiary-news-en-tab" data-toggle="tab" href="#subsidiary-news-tab-en" role="tab" aria-controls="subsidiary-news-tab-en" aria-selected="true">
                                <img src="{{ static_asset('assets/img/flags/en.png') }}" height="12" class="mr-1" alt="EN">
                                <span>{{ __('English Content') }}</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="subsidiary-news-ar-tab" data-toggle="tab" href="#subsidiary-news-tab-ar" role="tab" aria-controls="subsidiary-news-tab-ar" aria-selected="false">
                                <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="12" class="mr-1" alt="AR">
                                <span>{{ __('Arabic Content') }}</span>
                                @if(!empty($settings['ar_news_title']))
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
                    <div class="tab-content" id="subsidiaryNewsTabContent">

                        {{-- ENGLISH TAB --}}
                        <div class="tab-pane fade show active" id="subsidiary-news-tab-en" role="tabpanel" aria-labelledby="subsidiary-news-en-tab">
                            <div class="form-group row mb-0">
                                <label class="col-md-3 col-form-label font-weight-medium">
                                    <img src="{{ static_asset('assets/img/flags/en.png') }}" height="11" class="mr-1" alt="EN">
                                    {{ __('Section Title') }}
                                </label>
                                <div class="col-md-9">
                                    <input
                                        type="text"
                                        name="news_title"
                                        value="{{ $settings['news_title'] ?? 'News & Events' }}"
                                        class="form-control form-control-sm"
                                        placeholder="{{ __('e.g. News & Events') }}"
                                    >
                                    <small class="text-muted mt-1 d-block">
                                        <i class="las la-info-circle mr-1"></i> {{ __('Articles from the Blog/News module will automatically be displayed under this heading.') }}
                                    </small>
                                </div>
                            </div>
                        </div>

                        {{-- ARABIC TAB --}}
                        <div class="tab-pane fade" id="subsidiary-news-tab-ar" role="tabpanel" aria-labelledby="subsidiary-news-tab-ar">
                            <div class="form-group row mb-0">
                                <label class="col-md-3 col-form-label font-weight-medium">
                                    <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="11" class="mr-1" alt="AR">
                                    {{ __('Section Title (Arabic)') }}
                                </label>
                                <div class="col-md-9">
                                    <input
                                        type="text"
                                        name="ar_news_title"
                                        value="{{ $settings['ar_news_title'] ?? 'الأخبار والفعاليات' }}"
                                        class="form-control form-control-sm text-right"
                                        dir="rtl"
                                        placeholder="{{ __('Section Title in Arabic') }}"
                                    >
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </div>

    {{-- SEO --}}
    @include('backend.inc.page_seo', ['settings' => $settings])



    {{-- ====================================================== --}}
    {{-- SAVE --}}
    {{-- ====================================================== --}}

    <div class="card">
        <div class="card-body">
            <div class="text-right">
                <button type="submit" class="btn btn-primary">
                    <i class="las la-save"></i>
                    Save Settings
                </button>
            </div>
        </div>
    </div>

</form>
@endsection

@section('script')
<script>
    $(document).ready(function () {
        // Initialize AIZ image uploader.
        if (typeof AIZ !== 'undefined' && AIZ.uploader) {
            AIZ.uploader();
        }

        // Initialize the rich-text editor.
        if ($('.aiz-text-editor').length && $.fn.summernote) {
            $('.aiz-text-editor').each(function () {
                if (!$(this).next().hasClass('note-editor')) {
                    $(this).summernote({
                        height: 180,
                        toolbar: [
                            ['style', ['style']],
                            ['font', ['bold', 'italic', 'underline']],
                            ['para', ['ul', 'ol', 'paragraph']],
                            ['insert', ['link']],
                            ['view', ['fullscreen', 'codeview']]
                        ]
                    });
                }
            });
        }
    });
</script>
@endsection
