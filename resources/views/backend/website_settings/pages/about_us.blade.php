@extends('backend.layouts.app')

@section('content')

    <div class="aiz-titlebar text-left mt-2 mb-3">
        <div class="row align-items-center">
            <div class="col">
                <h1 class="h3">Edit {{ $page->slug }} Page Information</h1>
            </div>
        </div>
    </div>

    @php
        $settings = $page ? json_decode($page->data, true) : [];

        $coreValues = $settings['core_values'] ?? [];
        $teamMembers = $settings['team_members'] ?? [];
        $timeline = $settings['timeline'] ?? [];
        $documents = $settings['documents'] ?? [];
    @endphp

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

    <div class="row">
        <div class="col-xl-12 mx-auto">

            <form action="{{ route('business_settings.update') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <input type="hidden" name="type" value="{{ $page->type }}">

                {{-- ============================================================
                    BANNER SECTION (WITH ARABIC TRANSLATION & MOBILE SUPPORT)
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
                                <ul class="nav nav-pills nav-fill w-100 page-lang-nav" id="aboutBannerLangTabs" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link active" id="about-banner-en-tab" data-toggle="tab" href="#about-banner-tab-en" role="tab" aria-controls="about-banner-tab-en" aria-selected="true">
                                            <img src="{{ static_asset('assets/img/flags/en.png') }}" height="12" class="mr-1" alt="EN">
                                            <span>{{ __('English Content') }}</span>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="about-banner-ar-tab" data-toggle="tab" href="#about-banner-tab-ar" role="tab" aria-controls="about-banner-tab-ar" aria-selected="false">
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
                                <div class="tab-content" id="aboutBannerTabContent">

                                    {{-- ENGLISH TAB --}}
                                    <div class="tab-pane fade show active" id="about-banner-tab-en" role="tabpanel" aria-labelledby="about-banner-en-tab">
                                        <div class="form-group row mb-0">
                                            <label class="col-md-3 col-form-label font-weight-medium">
                                                <img src="{{ static_asset('assets/img/flags/en.png') }}" height="11" class="mr-1" alt="EN">
                                                {{ __('Banner Title') }}
                                            </label>
                                            <div class="col-md-9">
                                                <input
                                                    type="text"
                                                    name="banner_title"
                                                    value="{{ $settings['banner_title'] ?? 'ABOUT AMACO' }}"
                                                    class="form-control form-control-sm"
                                                    placeholder="{{ __('e.g. ABOUT AMACO') }}"
                                                >
                                            </div>
                                        </div>
                                    </div>

                                    {{-- ARABIC TAB --}}
                                    <div class="tab-pane fade" id="about-banner-tab-ar" role="tabpanel" aria-labelledby="about-banner-ar-tab">
                                        <div class="form-group row mb-0">
                                            <label class="col-md-3 col-form-label font-weight-medium">
                                                <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="11" class="mr-1" alt="AR">
                                                {{ __('Banner Title (Arabic)') }}
                                            </label>
                                            <div class="col-md-9">
                                                <input
                                                    type="text"
                                                    name="ar_banner_title"
                                                    value="{{ $settings['ar_banner_title'] ?? 'عن أماكو' }}"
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
                    2. ABOUT COMPANY & ACHIEVEMENTS SECTION (WITH COUNTERS)
                ============================================================ --}}
                <div class="card mb-4 shadow-sm border">
                    <div class="card-header bg-light d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="mb-0 h6 font-weight-bold">
                                <i class="las la-building mr-1 text-primary"></i> {{ __('About Company & Statistics Section') }}
                            </h5>
                            <small class="text-muted">{{ __('Company intro, detailed overview, action button, and key counters') }}</small>
                        </div>
                        <span class="badge badge-inline badge-soft-info">{{ __('English & Arabic Dynamic Content') }}</span>
                    </div>

                    <div class="card-body">

                        {{-- Language Switcher Tabs --}}
                        <div class="card mb-3 shadow-none border">
                            <div class="card-header p-2 bg-light">
                                <ul class="nav nav-pills nav-fill w-100 page-lang-nav" id="aboutIntroLangTabs" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link active" id="about-intro-en-tab" data-toggle="tab" href="#about-intro-tab-en" role="tab" aria-controls="about-intro-tab-en" aria-selected="true">
                                            <img src="{{ static_asset('assets/img/flags/en.png') }}" height="12" class="mr-1" alt="EN">
                                            <span>{{ __('English Content') }}</span>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="about-intro-ar-tab" data-toggle="tab" href="#about-intro-tab-ar" role="tab" aria-controls="about-intro-tab-ar" aria-selected="false">
                                            <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="12" class="mr-1" alt="AR">
                                            <span>{{ __('Arabic Content') }}</span>
                                            @if(!empty($settings['ar_about_title']) || !empty($settings['ar_about_subtitle']) || !empty($settings['ar_about_description']) || !empty($settings['ar_about_short_description']))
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
                                <div class="tab-content" id="aboutIntroTabContent">

                                    {{-- ENGLISH TAB --}}
                                    <div class="tab-pane fade show active" id="about-intro-tab-en" role="tabpanel" aria-labelledby="about-intro-en-tab">
                                        {{-- Subtitle / Tagline --}}
                                        <div class="form-group row">
                                            <label class="col-md-3 col-form-label font-weight-medium">
                                                <img src="{{ static_asset('assets/img/flags/en.png') }}" height="11" class="mr-1" alt="EN">
                                                {{ __('Top Subtitle / Tagline') }}
                                            </label>
                                            <div class="col-md-9">
                                                <input
                                                    type="text"
                                                    name="about_subtitle"
                                                    value="{{ $settings['about_subtitle'] ?? 'ABOUT AMACO INVESTMENT GROUP LLC' }}"
                                                    class="form-control form-control-sm"
                                                    placeholder="{{ __('e.g. ABOUT AMACO INVESTMENT GROUP LLC') }}"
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
                                                    name="about_title"
                                                    value="{{ $settings['about_title'] ?? 'A Legacy Of Excellence, Innovation & Growth' }}"
                                                    class="form-control form-control-sm"
                                                    placeholder="{{ __('e.g. A Legacy Of Excellence, Innovation & Growth') }}"
                                                >
                                            </div>
                                        </div>

                                        {{-- Left Column Short Intro --}}
                                        <div class="form-group row">
                                            <label class="col-md-3 col-form-label font-weight-medium">
                                                <img src="{{ static_asset('assets/img/flags/en.png') }}" height="11" class="mr-1" alt="EN">
                                                {{ __('Short Intro (Left Column)') }}
                                            </label>
                                            <div class="col-md-9">
                                                <textarea
                                                    name="about_short_description"
                                                    rows="3"
                                                    class="form-control"
                                                    placeholder="{{ __('Enter short introduction...') }}"
                                                >{{ $settings['about_short_description'] ?? 'Amaco Investment group was founded in 2004. A locally based company headquartered in Dubai office : The Curve Bldg. Office M61 , Shik Zayed Rd , Dubai , UAE .' }}</textarea>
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
                                                    placeholder="{{ __('Enter detailed company description...') }}"
                                                >{{ $settings['about_description'] ?? "Amaco's history has been characterized by far-reaching decisions and progressive thinking. It is a story of a dynamic, internationally oriented company with an unwavering appreciation of customer needs.\n\nAmaco targets both new and established sectors with a strong commitment to boost business growth and diversification across the U.A.E and regional markets." }}</textarea>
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
                                                            value="{{ $settings['about_button_text'] ?? 'VIEW MORE ABOUT US' }}"
                                                            class="form-control form-control-sm"
                                                            placeholder="{{ __('Button Text, e.g. VIEW MORE ABOUT US') }}"
                                                        >
                                                    </div>
                                                    <div class="col-md-6">
                                                        <input
                                                            type="text"
                                                            name="about_button_link"
                                                            value="{{ $settings['about_button_link'] ?? '/about' }}"
                                                            class="form-control form-control-sm"
                                                            placeholder="{{ __('Button Link, e.g. /about') }}"
                                                        >
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- ARABIC TAB --}}
                                    <div class="tab-pane fade" id="about-intro-tab-ar" role="tabpanel" aria-labelledby="about-intro-ar-tab">
                                        {{-- Arabic Subtitle / Tagline --}}
                                        <div class="form-group row">
                                            <label class="col-md-3 col-form-label font-weight-medium">
                                                <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="11" class="mr-1" alt="AR">
                                                {{ __('Top Subtitle / Tagline (Arabic)') }}
                                            </label>
                                            <div class="col-md-9">
                                                <input
                                                    type="text"
                                                    name="ar_about_subtitle"
                                                    value="{{ $settings['ar_about_subtitle'] ?? 'عن مجموعة أماكو للاستثمار ش.ذ.م.م' }}"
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
                                                    name="ar_about_title"
                                                    value="{{ $settings['ar_about_title'] ?? 'إرث عريق من التميز والابتكار والنمو' }}"
                                                    class="form-control form-control-sm text-right"
                                                    dir="rtl"
                                                    placeholder="{{ __('Heading in Arabic') }}"
                                                >
                                            </div>
                                        </div>

                                        {{-- Arabic Left Column Short Intro --}}
                                        <div class="form-group row">
                                            <label class="col-md-3 col-form-label font-weight-medium">
                                                <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="11" class="mr-1" alt="AR">
                                                {{ __('Short Intro (Left Column - Arabic)') }}
                                            </label>
                                            <div class="col-md-9">
                                                <textarea
                                                    name="ar_about_short_description"
                                                    rows="3"
                                                    class="form-control text-right"
                                                    dir="rtl"
                                                    placeholder="{{ __('Short intro in Arabic') }}"
                                                >{{ $settings['ar_about_short_description'] ?? 'تأسست مجموعة أماكو للاستثمار في عام 2004، وهي شركة وطنية يقع مقرها الرئيسي في دبي: مبنى ذا كيرف، مكتب M61، شارع الشيخ زايد، دبي، الإمارات العربية المتحدة.' }}</textarea>
                                            </div>
                                        </div>

                                        {{-- Arabic Right Column Detailed Description --}}
                                        <div class="form-group row">
                                            <label class="col-md-3 col-form-label font-weight-medium">
                                                <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="11" class="mr-1" alt="AR">
                                                {{ __('Detailed Description (Right Column - Arabic)') }}
                                            </label>
                                            <div class="col-md-9">
                                                <textarea
                                                    name="ar_about_description"
                                                    rows="5"
                                                    class="form-control text-right"
                                                    dir="rtl"
                                                    placeholder="{{ __('Detailed description in Arabic') }}"
                                                >{{ $settings['ar_about_description'] ?? "تميز مسار أماكو بقرارات استراتيجية بعيدة المدى وتفكير متطور، يجسد مسيرة شركة ديناميكية ذات رؤية دولية وتقدير راسخ لتطلعات عملائها.\n\nتستهدف أماكو القطاعات الحيوية والناشئة مع التزام وثيق بدفع عجلة نمو الأعمال وتوسيع آفاق التنويع الاستثماري في أسواق دولة الإمارات والمنطقة." }}</textarea>
                                            </div>
                                        </div>

                                        {{-- Arabic Button Text --}}
                                        <div class="form-group row mb-0">
                                            <label class="col-md-3 col-form-label font-weight-medium">
                                                <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="11" class="mr-1" alt="AR">
                                                {{ __('Action Button Text (Arabic)') }}
                                            </label>
                                            <div class="col-md-9">
                                                <input
                                                    type="text"
                                                    name="ar_about_button_text"
                                                    value="{{ $settings['ar_about_button_text'] ?? 'تعرف على المزيد عنا' }}"
                                                    class="form-control form-control-sm text-right"
                                                    dir="rtl"
                                                    placeholder="{{ __('Button text in Arabic') }}"
                                                >
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>

                        {{-- ============================================================
                            COUNTERS / STATISTICS REPEATER
                        ============================================================ --}}
                        @php
                            $rawCounters = $settings['counters'] ?? [];
                            if (empty($rawCounters) || !is_array($rawCounters)) {
                                $rawCounters = [
                                    [
                                        'count' => '14+',
                                        'label' => 'Years Of Experience',
                                        'ar_label' => 'سنوات من الخبرة والريادة',
                                        'icon' => null,
                                    ],
                                    [
                                        'count' => '06+',
                                        'label' => 'Business Verticles',
                                        'ar_label' => 'قطاعات أعمال رئيسية',
                                        'icon' => null,
                                    ],
                                    [
                                        'count' => '3,500+',
                                        'label' => 'Professional Individuals',
                                        'ar_label' => 'كفاءات ومتخصصون',
                                        'icon' => null,
                                    ],
                                    [
                                        'count' => '1,000+',
                                        'label' => 'Completed Projects',
                                        'ar_label' => 'مشاريع منجزة بنجاح',
                                        'icon' => null,
                                    ],
                                ];
                            }
                        @endphp

                        <div class="card shadow-none border mb-0">
                            <div class="card-header bg-light d-flex justify-content-between align-items-center py-2 px-3">
                                <h6 class="mb-0 font-weight-bold text-dark">
                                    <i class="las la-sort-numeric-up mr-1 text-primary"></i> {{ __('Statistics & Milestones (Counters)') }}
                                </h6>
                                <button type="button" class="btn btn-xs btn-primary font-weight-bold" onclick="addNewCounterItem()">
                                    <i class="las la-plus mr-1"></i> {{ __('Add Counter') }}
                                </button>
                            </div>

                            <div class="card-body p-3">
                                <div id="dynamicCountersContainer">
                                    @foreach($rawCounters as $cIndex => $counter)
                                        <div class="card border mb-3 counter-item-card shadow-none" data-counter-index="{{ $cIndex }}">
                                            <div class="card-header bg-soft-secondary py-2 px-3 d-flex justify-content-between align-items-center">
                                                <div class="d-flex align-items-center">
                                                    <span class="badge badge-primary mr-2 counter-number-badge">#{{ $cIndex + 1 }}</span>
                                                    <span class="font-weight-bold text-dark counter-display-title">
                                                        {{ !empty($counter['label']) ? $counter['label'] : __('Counter Item') }}
                                                        @if(!empty($counter['count']))
                                                            <span class="badge badge-secondary ml-1 counter-display-count">{{ $counter['count'] }}</span>
                                                        @endif
                                                    </span>
                                                </div>
                                                <button type="button" class="btn btn-xs btn-outline-danger" onclick="removeCounterItem(this)" title="{{ __('Remove Counter') }}">
                                                    <i class="las la-trash"></i> {{ __('Remove') }}
                                                </button>
                                            </div>

                                            <div class="card-body p-3">
                                                <div class="row align-items-center">
                                                    {{-- Counter Icon --}}
                                                    <div class="col-lg-3 col-md-12 mb-3 mb-lg-0">
                                                        <label class="form-label font-weight-medium small mb-1">
                                                            <i class="las la-icons mr-1 text-primary"></i> {{ __('Counter Graphic / Icon') }}
                                                        </label>
                                                        <div class="input-group" data-toggle="aizuploader" data-type="image">
                                                            <div class="input-group-prepend">
                                                                <div class="input-group-text bg-soft-secondary font-weight-medium">{{ __('Browse') }}</div>
                                                            </div>
                                                            <div class="form-control form-control-sm file-amount">{{ __('Choose File') }}</div>
                                                            <input
                                                                type="hidden"
                                                                name="counters[{{ $cIndex }}][icon]"
                                                                value="{{ $counter['icon'] ?? '' }}"
                                                                class="selected-files"
                                                            >
                                                        </div>
                                                        <div class="file-preview box sm"></div>
                                                    </div>

                                                    {{-- Metric / Number Value --}}
                                                    <div class="col-lg-3 col-md-4 mb-2 mb-lg-0">
                                                        <label class="form-label font-weight-medium small mb-1">
                                                            {{ __('Number / Metric') }} <span class="text-danger">*</span>
                                                        </label>
                                                        <input
                                                            type="text"
                                                            name="counters[{{ $cIndex }}][count]"
                                                            value="{{ $counter['count'] ?? '' }}"
                                                            class="form-control form-control-sm counter-value-input"
                                                            placeholder="{{ __('e.g. 14+, 3,500+') }}"
                                                            oninput="updateCounterHeaderTitle(this)"
                                                        >
                                                        <small class="text-muted">{{ __('Include suffix like + or %') }}</small>
                                                    </div>

                                                    {{-- English Label --}}
                                                    <div class="col-lg-3 col-md-4 mb-2 mb-lg-0">
                                                        <label class="form-label font-weight-medium small mb-1">
                                                            <img src="{{ static_asset('assets/img/flags/en.png') }}" height="10" class="mr-1" alt="EN">
                                                            {{ __('Label (English)') }} <span class="text-danger">*</span>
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

                                                    {{-- Arabic Label --}}
                                                    <div class="col-lg-3 col-md-4 mb-2 mb-lg-0">
                                                        <label class="form-label font-weight-medium small mb-1">
                                                            <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="10" class="mr-1" alt="AR">
                                                            {{ __('Label (Arabic)') }}
                                                        </label>
                                                        <input
                                                            type="text"
                                                            name="counters[{{ $cIndex }}][ar_label]"
                                                            value="{{ $counter['ar_label'] ?? '' }}"
                                                            class="form-control form-control-sm text-right"
                                                            dir="rtl"
                                                            placeholder="{{ __('Arabic label') }}"
                                                        >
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
                    3. PRESIDENT / CHAIRMAN MESSAGE SECTION
                ============================================================ --}}
                <div class="card mb-4 shadow-sm border">
                    <div class="card-header bg-light d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="mb-0 h6 font-weight-bold">
                                <i class="las la-quote-left mr-1 text-primary"></i> {{ __('President Message Section') }}
                            </h5>
                            <small class="text-muted">{{ __('Executive leader photo, quote/message text, author credentials, and direct contact buttons') }}</small>
                        </div>
                        <span class="badge badge-inline badge-soft-info">{{ __('English & Arabic Dynamic Content') }}</span>
                    </div>

                    <div class="card-body">

                        {{-- Language Switcher Tabs --}}
                        <div class="card mb-3 shadow-none border">
                            <div class="card-header p-2 bg-light">
                                <ul class="nav nav-pills nav-fill w-100 page-lang-nav" id="aboutPresidentLangTabs" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link active" id="about-president-en-tab" data-toggle="tab" href="#about-president-tab-en" role="tab" aria-controls="about-president-tab-en" aria-selected="true">
                                            <img src="{{ static_asset('assets/img/flags/en.png') }}" height="12" class="mr-1" alt="EN">
                                            <span>{{ __('English Content') }}</span>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="about-president-ar-tab" data-toggle="tab" href="#about-president-tab-ar" role="tab" aria-controls="about-president-tab-ar" aria-selected="false">
                                            <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="12" class="mr-1" alt="AR">
                                            <span>{{ __('Arabic Content') }}</span>
                                            @if(!empty($settings['ar_president_title']) || !empty($settings['ar_president_message']) || !empty($settings['ar_president_name']))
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
                                <div class="tab-content" id="aboutPresidentTabContent">

                                    {{-- ENGLISH TAB --}}
                                    <div class="tab-pane fade show active" id="about-president-tab-en" role="tabpanel" aria-labelledby="about-president-en-tab">
                                        {{-- Message Heading --}}
                                        <div class="form-group row">
                                            <label class="col-md-3 col-form-label font-weight-medium">
                                                <img src="{{ static_asset('assets/img/flags/en.png') }}" height="11" class="mr-1" alt="EN">
                                                {{ __('Section Heading') }}
                                            </label>
                                            <div class="col-md-9">
                                                <input
                                                    type="text"
                                                    name="president_title"
                                                    value="{{ $settings['president_title'] ?? 'AMACO Investment President Message' }}"
                                                    class="form-control form-control-sm"
                                                    placeholder="{{ __('e.g. AMACO Investment President Message') }}"
                                                >
                                            </div>
                                        </div>

                                        {{-- Message Body / Content --}}
                                        <div class="form-group row">
                                            <label class="col-md-3 col-form-label font-weight-medium">
                                                <img src="{{ static_asset('assets/img/flags/en.png') }}" height="11" class="mr-1" alt="EN">
                                                {{ __('Message Content') }}
                                            </label>
                                            <div class="col-md-9">
                                                <textarea
                                                    name="president_message"
                                                    rows="8"
                                                    class="form-control"
                                                    placeholder="{{ __('Enter president / chairman message...') }}"
                                                >{{ $settings['president_message'] ?? "At AMACO Investment Group, we believe that real growth is built on vision, operational excellence, and long-term value creation.\n\nFrom our industrial foundations in construction materials and concrete industries to our expansion into sustainable development and strategic investment, our goal has always been to build businesses that contribute meaningfully to the future of the United Arab Emirates.\n\nOver the years, AMACO has continued to strengthen its position through quality-driven operations, infrastructure development, and a commitment to internationally aligned standards in governance, sustainability, and operational efficiency. We see ESG not as a trend, but as a responsibility that shapes the way modern companies should operate and grow." }}</textarea>
                                            </div>
                                        </div>

                                        {{-- Leader Name --}}
                                        <div class="form-group row">
                                            <label class="col-md-3 col-form-label font-weight-medium">
                                                <img src="{{ static_asset('assets/img/flags/en.png') }}" height="11" class="mr-1" alt="EN">
                                                {{ __('Leader Name') }}
                                            </label>
                                            <div class="col-md-9">
                                                <input
                                                    type="text"
                                                    name="president_name"
                                                    value="{{ $settings['president_name'] ?? 'Ahmad Al Ahmadi' }}"
                                                    class="form-control form-control-sm"
                                                    placeholder="{{ __('e.g. Ahmad Al Ahmadi') }}"
                                                >
                                            </div>
                                        </div>

                                        {{-- Leader Designation / Title --}}
                                        <div class="form-group row mb-0">
                                            <label class="col-md-3 col-form-label font-weight-medium">
                                                <img src="{{ static_asset('assets/img/flags/en.png') }}" height="11" class="mr-1" alt="EN">
                                                {{ __('Designation / Role') }}
                                            </label>
                                            <div class="col-md-9">
                                                <input
                                                    type="text"
                                                    name="president_designation"
                                                    value="{{ $settings['president_designation'] ?? 'Chairman & CEO, AMACO Investment Group LLC' }}"
                                                    class="form-control form-control-sm"
                                                    placeholder="{{ __('e.g. Chairman & CEO, AMACO Investment Group LLC') }}"
                                                >
                                            </div>
                                        </div>
                                    </div>

                                    {{-- ARABIC TAB --}}
                                    <div class="tab-pane fade" id="about-president-tab-ar" role="tabpanel" aria-labelledby="about-president-ar-tab">
                                        {{-- Arabic Message Heading --}}
                                        <div class="form-group row">
                                            <label class="col-md-3 col-form-label font-weight-medium">
                                                <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="11" class="mr-1" alt="AR">
                                                {{ __('Section Heading (Arabic)') }}
                                            </label>
                                            <div class="col-md-9">
                                                <input
                                                    type="text"
                                                    name="ar_president_title"
                                                    value="{{ $settings['ar_president_title'] ?? 'رسالة رئيس مجلس إدارة مجموعة أماكو للاستثمار' }}"
                                                    class="form-control form-control-sm text-right"
                                                    dir="rtl"
                                                    placeholder="{{ __('Section Heading in Arabic') }}"
                                                >
                                            </div>
                                        </div>

                                        {{-- Arabic Message Content --}}
                                        <div class="form-group row">
                                            <label class="col-md-3 col-form-label font-weight-medium">
                                                <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="11" class="mr-1" alt="AR">
                                                {{ __('Message Content (Arabic)') }}
                                            </label>
                                            <div class="col-md-9">
                                                <textarea
                                                    name="ar_president_message"
                                                    rows="8"
                                                    class="form-control text-right"
                                                    dir="rtl"
                                                    placeholder="{{ __('Message content in Arabic') }}"
                                                >{{ $settings['ar_president_message'] ?? "نؤمن في مجموعة أماكو للاستثمار بأن النمو الحقيقي والراسخ يرتكز على الرؤية الثاقبة، والتميز التشغيلي، وخلق قيمة مستدامة طويلة الأجل.\n\nانطلاقاً من جذورنا الصناعية الراسخة في قطاع مواد البناء والصناعات الخرسانية، وصولاً إلى توسعنا الاستراتيجي في مجالات التطوير المستدام والاستثمار المتنوع، كان هدفنا الدائم بناء منظومة اقتصادية متكاملة تسهم بفاعلية في مسيرة الازدهار والتنمية الشاملة لدولة الإمارات العربية المتحدة.\n\nوعلى مدار السنوات، واصلت أماكو ترسيخ مكانتها الريادية عبر عمليات تشغيلية تعتمد أعلى معايير الجودة، وتطوير بنية تحتية متقدمة، والالتزام بأرقى المعايير الدولية في الحوكمة والاستدامة والكفاءة التشغيلية؛ إذ نرى في ممارسات الاستدامة البيئية والاجتماعية والحوكمة (ESG) التزاماً ومسؤولية جوهرية تصوغ منهجية عمل الشركات المعاصرة ونموها المستدام." }}</textarea>
                                            </div>
                                        </div>

                                        {{-- Arabic Leader Name --}}
                                        <div class="form-group row">
                                            <label class="col-md-3 col-form-label font-weight-medium">
                                                <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="11" class="mr-1" alt="AR">
                                                {{ __('Leader Name (Arabic)') }}
                                            </label>
                                            <div class="col-md-9">
                                                <input
                                                    type="text"
                                                    name="ar_president_name"
                                                    value="{{ $settings['ar_president_name'] ?? 'أحمد الأحمدي' }}"
                                                    class="form-control form-control-sm text-right"
                                                    dir="rtl"
                                                    placeholder="{{ __('Leader name in Arabic') }}"
                                                >
                                            </div>
                                        </div>

                                        {{-- Arabic Designation --}}
                                        <div class="form-group row mb-0">
                                            <label class="col-md-3 col-form-label font-weight-medium">
                                                <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="11" class="mr-1" alt="AR">
                                                {{ __('Designation / Role (Arabic)') }}
                                            </label>
                                            <div class="col-md-9">
                                                <input
                                                    type="text"
                                                    name="ar_president_designation"
                                                    value="{{ $settings['ar_president_designation'] ?? 'رئيس مجلس الإدارة والرئيس التنفيذي، مجموعة أماكو للاستثمار ش.ذ.م.م' }}"
                                                    class="form-control form-control-sm text-right"
                                                    dir="rtl"
                                                    placeholder="{{ __('Designation in Arabic') }}"
                                                >
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>

                        {{-- Photo & Contact Configuration --}}
                        <div class="card shadow-none border mb-0">
                            <div class="card-header bg-light py-2">
                                <h6 class="mb-0 font-weight-bold">{{ __('Leader Portrait Photo & Direct Contact Buttons') }}</h6>
                            </div>
                            <div class="card-body">

                                {{-- Portrait Photo --}}
                                <div class="form-group row">
                                    <label class="col-md-3 col-form-label font-weight-medium">
                                        <i class="las la-user-circle mr-1 text-primary"></i>
                                        {{ __('Leader Portrait Photo') }}
                                        <small class="d-block text-muted">{{ __('Recommended: 600x750 px (Portrait)') }}</small>
                                    </label>
                                    <div class="col-md-9">
                                        <div class="input-group" data-toggle="aizuploader" data-type="image">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text bg-soft-secondary font-weight-medium">{{ __('Browse') }}</div>
                                            </div>
                                            <div class="form-control form-control-sm file-amount">{{ __('Choose File') }}</div>
                                            <input
                                                value="{{ $settings['president_photo'] ?? '' }}"
                                                type="hidden"
                                                name="president_photo"
                                                class="selected-files"
                                            >
                                        </div>
                                        <div class="file-preview box sm"></div>
                                    </div>
                                </div>

                                {{-- Contact Phone Button --}}
                                <div class="form-group row">
                                    <label class="col-md-3 col-form-label font-weight-medium">
                                        <i class="las la-phone mr-1 text-success"></i>
                                        {{ __('Direct Phone Button') }}
                                        <small class="d-block text-muted">{{ __('Phone icon button link or number') }}</small>
                                    </label>
                                    <div class="col-md-9">
                                        <input
                                            type="text"
                                            name="president_phone"
                                            value="{{ $settings['president_phone'] ?? '' }}"
                                            class="form-control form-control-sm"
                                            placeholder="{{ __('e.g. +971 4 000 0000 or tel:+97140000000') }}"
                                        >
                                    </div>
                                </div>

                                {{-- Contact Email Button --}}
                                <div class="form-group row mb-0">
                                    <label class="col-md-3 col-form-label font-weight-medium">
                                        <i class="las la-envelope mr-1 text-warning"></i>
                                        {{ __('Direct Email Button') }}
                                        <small class="d-block text-muted">{{ __('Mail icon button address or link') }}</small>
                                    </label>
                                    <div class="col-md-9">
                                        <input
                                            type="text"
                                            name="president_email"
                                            value="{{ $settings['president_email'] ?? '' }}"
                                            class="form-control form-control-sm"
                                            placeholder="{{ __('e.g. ceo@amaco.ae or mailto:ceo@amaco.ae') }}"
                                        >
                                    </div>
                                </div>

                            </div>
                        </div>

                    </div>
                </div>

                {{-- ============================================================
                    4. MISSION, VISION, VALUES & CONCRETE SOLUTIONS SECTION
                ============================================================ --}}
                @php
                    $rawTabs = $settings['tabs'] ?? [];
                    if (empty($rawTabs) || !is_array($rawTabs)) {
                        $rawTabs = [
                            [
                                'tab_title' => $settings['mission_tab_title'] ?? 'MISSION',
                                'ar_tab_title' => $settings['ar_mission_tab_title'] ?? 'الرسالة',
                                'title' => $settings['mission_title'] ?? 'Why We Exist?',
                                'ar_title' => $settings['ar_mission_title'] ?? 'لماذا نحن هنا؟',
                                'description' => $settings['mission_description'] ?? 'Our mission is to help individuals and corporations to determine and achieve their financial and fund raising goals through a comprehensive financial management process. Our role is that of an independent and trusted financial counselor, providing personalized service with uncompromising integrity.',
                                'ar_description' => $settings['ar_mission_description'] ?? 'تتمثل مهمتنا في مساعدة الأفراد والشركات على تحديد وتحقيق أهدافهم المالية وتطلعاتهم في زيادة رأس المال من خلال عملية إدارة مالية شاملة. إن دورنا هو دور المستشار المالي المستقل والموثوق، حيث نقدم خدمات مخصصة بنزاهة لا تهاون فيها.',
                                'icon' => $settings['mission_icon'] ?? null,
                                'image' => $settings['mission_image'] ?? null,
                            ],
                            [
                                'tab_title' => $settings['vision_tab_title'] ?? 'VISION',
                                'ar_tab_title' => $settings['ar_vision_tab_title'] ?? 'الرؤية',
                                'title' => $settings['vision_title'] ?? 'Where We Are Headed',
                                'ar_title' => $settings['ar_vision_title'] ?? 'إلى أين نتجه؟',
                                'description' => $settings['vision_description'] ?? 'To be a pioneering and internationally recognized investment leader, establishing benchmarks for excellence, innovative financial stewardship, and sustainable wealth creation across industries.',
                                'ar_description' => $settings['ar_vision_description'] ?? 'أن نكون رواداً استثماريين معترفاً بنا إقليمياً ودولياً، نضع معايير جديدة للتميز والإشراف المالي المبتكر وخلق ثروات مستدامة عبر مختلف القطاعات الصناعية والتجارية.',
                                'icon' => $settings['vision_icon'] ?? null,
                                'image' => $settings['vision_image'] ?? null,
                            ],
                            [
                                'tab_title' => $settings['values_tab_title'] ?? 'VALUES',
                                'ar_tab_title' => $settings['ar_values_tab_title'] ?? 'القيم',
                                'title' => $settings['values_title'] ?? 'What Guides Us',
                                'ar_title' => $settings['ar_values_title'] ?? 'قيمنا ومبادئنا',
                                'description' => $settings['values_description'] ?? 'Integrity, transparency, continuous innovation, and client-centric commitment form the core pillars that guide our every strategic decision and long-term partnership.',
                                'ar_description' => $settings['ar_values_description'] ?? 'النزاهة والشفافية والابتكار المستمر والالتزام الذي يضع العميل في المقام الأول، تشكل الركائز الأساسية التي توجه كافة قراراتنا الاستراتيجية وشراكاتنا طويلة الأجل.',
                                'icon' => $settings['values_icon'] ?? null,
                                'image' => $settings['values_image'] ?? null,
                            ],
                        ];
                    }
                @endphp

                <div class="card mb-4 shadow-sm border">
                    <div class="card-header bg-light d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="mb-0 h6 font-weight-bold">
                                <i class="las la-bullseye mr-1 text-primary"></i> {{ __('Mission, Vision, Values & Solutions Section') }}
                            </h5>
                            <small class="text-muted">{{ __('Section title, concrete solutions overview, and dynamic Mission/Vision/Values tabs') }}</small>
                        </div>
                        <button type="button" class="btn btn-sm btn-primary font-weight-bold" onclick="addNewTabItem()">
                            <i class="las la-plus mr-1"></i> {{ __('Add New Tab') }}
                        </button>
                    </div>

                    <div class="card-body">

                        {{-- Section Top Heading & Solutions Intro (with Language Switcher) --}}
                        <div class="card mb-4 shadow-none border">
                            <div class="card-header bg-soft-secondary py-2 px-3">
                                <h6 class="mb-0 font-weight-bold text-dark small text-uppercase">
                                    <i class="las la-heading mr-1 text-primary"></i> {{ __('Section Top Header & Solutions Description') }}
                                </h6>
                            </div>
                            <div class="card-body">
                                {{-- Language Switcher for Header --}}
                                <div class="card mb-3 shadow-none border">
                                    <div class="card-header p-2 bg-light">
                                        <ul class="nav nav-pills nav-fill w-100 page-lang-nav" id="aboutMvvHeaderLangTabs" role="tablist">
                                            <li class="nav-item">
                                                <a class="nav-link active" id="about-mvv-header-en-tab" data-toggle="tab" href="#about-mvv-header-tab-en" role="tab" aria-controls="about-mvv-header-tab-en" aria-selected="true">
                                                    <img src="{{ static_asset('assets/img/flags/en.png') }}" height="12" class="mr-1" alt="EN">
                                                    <span>{{ __('English Content') }}</span>
                                                </a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link" id="about-mvv-header-ar-tab" data-toggle="tab" href="#about-mvv-header-tab-ar" role="tab" aria-controls="about-mvv-header-tab-ar" aria-selected="false">
                                                    <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="12" class="mr-1" alt="AR">
                                                    <span>{{ __('Arabic Content') }}</span>
                                                    @if(!empty($settings['ar_mvv_section_title']) || !empty($settings['ar_mvv_section_description']))
                                                        <span class="badge badge-success ml-1" style="font-size: 10px;">{{ __('Translated') }}</span>
                                                    @else
                                                        <span class="badge badge-secondary ml-1" style="font-size: 10px;">{{ __('Optional') }}</span>
                                                    @endif
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>

                                <div class="tab-content">
                                    {{-- ENGLISH TAB --}}
                                    <div class="tab-pane fade show active" id="about-mvv-header-tab-en" role="tabpanel">
                                        <div class="form-group row">
                                            <label class="col-md-3 col-form-label font-weight-medium">
                                                <img src="{{ static_asset('assets/img/flags/en.png') }}" height="11" class="mr-1" alt="EN">
                                                {{ __('Section Title') }}
                                            </label>
                                            <div class="col-md-9">
                                                <input
                                                    type="text"
                                                    name="mvv_section_title"
                                                    value="{{ $settings['mvv_section_title'] ?? 'Building Strong Foundations with Quality Concrete Solutions' }}"
                                                    class="form-control form-control-sm"
                                                    placeholder="{{ __('e.g. Building Strong Foundations with Quality Concrete Solutions') }}"
                                                >
                                            </div>
                                        </div>

                                        <div class="form-group row mb-0">
                                            <label class="col-md-3 col-form-label font-weight-medium">
                                                <img src="{{ static_asset('assets/img/flags/en.png') }}" height="11" class="mr-1" alt="EN">
                                                {{ __('Intro Description') }}
                                            </label>
                                            <div class="col-md-9">
                                                <textarea
                                                    name="mvv_section_description"
                                                    rows="6"
                                                    class="form-control"
                                                    placeholder="{{ __('Enter overview of concrete solutions and infrastructure...') }}"
                                                >{{ $settings['mvv_section_description'] ?? "Amaco Concrete Industries LLC was established in 2021 , our factory located in Khia5-14 A-8 Khalifa Port and Industrial zone , ABU Dhabi .\n\nOur vision to be a leading supplier of all types of Ready-mix concrete and cement based plastering materials. We use the latest Technology and equipment ,and our experienced personnel have expertise in all concrete-related services, from production to final product placing.\n\nAmaco Concrete Industries has consolidated its position in the demanding construction market through a strong and integrated supply chain.\n\nAmaco Concrete Industries is certified in accordance with ISO 9001:2015, ISO 14001:2015 & OHSAS 45001:2018 later on with other affiliations in the process of distinguishing our establishment throughout its middle east planned operations." }}</textarea>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- ARABIC TAB --}}
                                    <div class="tab-pane fade" id="about-mvv-header-tab-ar" role="tabpanel">
                                        <div class="form-group row">
                                            <label class="col-md-3 col-form-label font-weight-medium">
                                                <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="11" class="mr-1" alt="AR">
                                                {{ __('Section Title (Arabic)') }}
                                            </label>
                                            <div class="col-md-9">
                                                <input
                                                    type="text"
                                                    name="ar_mvv_section_title"
                                                    value="{{ $settings['ar_mvv_section_title'] ?? 'بناء أسس متينة بحلول خرسانية فائقة الجودة' }}"
                                                    class="form-control form-control-sm text-right"
                                                    dir="rtl"
                                                    placeholder="{{ __('Section Title in Arabic') }}"
                                                >
                                            </div>
                                        </div>

                                        <div class="form-group row mb-0">
                                            <label class="col-md-3 col-form-label font-weight-medium">
                                                <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="11" class="mr-1" alt="AR">
                                                {{ __('Intro Description (Arabic)') }}
                                            </label>
                                            <div class="col-md-9">
                                                <textarea
                                                    name="ar_mvv_section_description"
                                                    rows="6"
                                                    class="form-control text-right"
                                                    dir="rtl"
                                                    placeholder="{{ __('Intro description in Arabic') }}"
                                                >{{ $settings['ar_mvv_section_description'] ?? "تأسست شركة أماكو للصناعات الخرسانية ذ.م.م في عام 2021، ويقع مصنعنا في منطقة ميناء خليفة والمنطقة الصناعية (كيزاد) في أبوظبي.\n\nتتمثل رؤيتنا في أن نكون المورد الرائد لكافة أنواع الخرسانة الجاهزة ومواد اللياسة والتشطيبات الإسمنتية. نعتمد أحدث التقنيات والمعدات المتطورة، ويمتلك كادرنا المتخصص خبرات واسعة في كافة الخدمات المتعلقة بالخرسانة، بدءاً من مراحل الإنتاج وحتى الصب النهائي في مواقع المشاريع.\n\nرسخت أماكو للصناعات الخرسانية مكانتها القوية في سوق الإنشاءات المتنامي بفضل سلسلة إمداد متكاملة وعالية الكفاءة.\n\nالشركة حاصلة على شهادات الآيزو ISO 9001:2015 وISO 14001:2015 وOHSAS 45001:2018، إلى جانب اعتمادات مهنية متميزة تؤكد ريادتنا في جميع عملياتنا التشغيلية والتوسعية في منطقة الشرق الأوسط." }}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Dynamic Tabs Container --}}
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
                                                            placeholder="{{ __('Optional Arabic tab title') }}"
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
                                                            placeholder="{{ __('Optional Arabic heading') }}"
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

                    </div>
                </div>

                {{-- ============================================================
                    5. COMPANY HISTORY & TIMELINE SECTION
                ============================================================ --}}
                @php
                    $rawTimeline = $settings['timeline'] ?? [];
                    if (empty($rawTimeline) || !is_array($rawTimeline)) {
                        $rawTimeline = [
                            [
                                'year' => '2004',
                                'title' => 'Foundation',
                                'ar_title' => 'التأسيس والانطلاقة',
                                'description' => 'Establishment and initial business activities in building materials trading and distribution.',
                                'ar_description' => 'تأسيس الشركة وانطلاق أولى العمليات التشغيلية في قطاع تجارة وتوزيع مواد البناء.',
                                'image' => null,
                            ],
                            [
                                'year' => '2021',
                                'title' => 'Amaco Concrete Industries',
                                'ar_title' => 'أماكو للصناعات الخرسانية',
                                'description' => 'Expansion into advanced concrete manufacturing and industrial production facilities.',
                                'ar_description' => 'التوسع نحو التصنيع الخرساني المتقدم وتدشين المصانع والمنشآت الإنتاجية الحديثة.',
                                'image' => null,
                            ],
                        ];
                    }
                @endphp

                <div class="card mb-4 shadow-sm border">
                    <div class="card-header bg-light d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="mb-0 h6 font-weight-bold">
                                <i class="las la-history mr-1 text-primary"></i> {{ __('History & Timeline Section') }}
                            </h5>
                            <small class="text-muted">{{ __('Section title, intro text, and dynamic milestones with year, title, description, and image') }}</small>
                        </div>
                        <button type="button" class="btn btn-sm btn-primary font-weight-bold" onclick="addNewTimelineItem()">
                            <i class="las la-plus mr-1"></i> {{ __('Add Timeline Milestone') }}
                        </button>
                    </div>

                    <div class="card-body">

                        {{-- Section Header Texts --}}
                        <div class="card mb-4 shadow-none border">
                            <div class="card-header bg-soft-secondary py-2 px-3">
                                <h6 class="mb-0 font-weight-bold text-dark small text-uppercase">
                                    <i class="las la-heading mr-1 text-primary"></i> {{ __('History Section Header') }}
                                </h6>
                            </div>
                            <div class="card-body">
                                <div class="card mb-3 shadow-none border">
                                    <div class="card-header p-2 bg-light">
                                        <ul class="nav nav-pills nav-fill w-100 page-lang-nav" id="aboutHistoryLangTabs" role="tablist">
                                            <li class="nav-item">
                                                <a class="nav-link active" id="about-history-en-tab" data-toggle="tab" href="#about-history-tab-en" role="tab">
                                                    <img src="{{ static_asset('assets/img/flags/en.png') }}" height="12" class="mr-1" alt="EN">
                                                    <span>{{ __('English Content') }}</span>
                                                </a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link" id="about-history-ar-tab" data-toggle="tab" href="#about-history-tab-ar" role="tab">
                                                    <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="12" class="mr-1" alt="AR">
                                                    <span>{{ __('Arabic Content') }}</span>
                                                    @if(!empty($settings['ar_history_title']) || !empty($settings['ar_history_description']))
                                                        <span class="badge badge-success ml-1" style="font-size: 10px;">{{ __('Translated') }}</span>
                                                    @else
                                                        <span class="badge badge-secondary ml-1" style="font-size: 10px;">{{ __('Optional') }}</span>
                                                    @endif
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>

                                <div class="tab-content">
                                    {{-- ENGLISH TAB --}}
                                    <div class="tab-pane fade show active" id="about-history-tab-en" role="tabpanel">
                                        <div class="form-group row">
                                            <label class="col-md-3 col-form-label font-weight-medium">
                                                <img src="{{ static_asset('assets/img/flags/en.png') }}" height="11" class="mr-1" alt="EN">
                                                {{ __('Section Title') }}
                                            </label>
                                            <div class="col-md-9">
                                                <input
                                                    type="text"
                                                    name="history_title"
                                                    value="{{ $settings['history_title'] ?? 'The History Of Dynamic And Progressive Thinking' }}"
                                                    class="form-control form-control-sm"
                                                    placeholder="{{ __('e.g. The History Of Dynamic And Progressive Thinking') }}"
                                                >
                                            </div>
                                        </div>

                                        <div class="form-group row mb-0">
                                            <label class="col-md-3 col-form-label font-weight-medium">
                                                <img src="{{ static_asset('assets/img/flags/en.png') }}" height="11" class="mr-1" alt="EN">
                                                {{ __('Section Description') }}
                                            </label>
                                            <div class="col-md-9">
                                                <textarea
                                                    name="history_description"
                                                    rows="4"
                                                    class="form-control"
                                                    placeholder="{{ __('Enter history section description...') }}"
                                                >{{ $settings['history_description'] ?? 'AMACO\'s history has been characterized by far-reaching decisions and progressive thinking. It is a story of a dynamic, internationally oriented company with an unwavering appreciation of customer needs.' }}</textarea>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- ARABIC TAB --}}
                                    <div class="tab-pane fade" id="about-history-tab-ar" role="tabpanel">
                                        <div class="form-group row">
                                            <label class="col-md-3 col-form-label font-weight-medium">
                                                <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="11" class="mr-1" alt="AR">
                                                {{ __('Section Title (Arabic)') }}
                                            </label>
                                            <div class="col-md-9">
                                                <input
                                                    type="text"
                                                    name="ar_history_title"
                                                    value="{{ $settings['ar_history_title'] ?? 'تاريخ حافل بالفكر المتطور والقرارات الاستراتيجية' }}"
                                                    class="form-control form-control-sm text-right"
                                                    dir="rtl"
                                                    placeholder="{{ __('Section Title in Arabic') }}"
                                                >
                                            </div>
                                        </div>

                                        <div class="form-group row mb-0">
                                            <label class="col-md-3 col-form-label font-weight-medium">
                                                <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="11" class="mr-1" alt="AR">
                                                {{ __('Section Description (Arabic)') }}
                                            </label>
                                            <div class="col-md-9">
                                                <textarea
                                                    name="ar_history_description"
                                                    rows="4"
                                                    class="form-control text-right"
                                                    dir="rtl"
                                                    placeholder="{{ __('Section description in Arabic') }}"
                                                >{{ $settings['ar_history_description'] ?? 'تميز مسار أماكو بقرارات بعيدة المدى وفكر تقدمي متطور، يجسد قصة نجاح شركة ديناميكية ذات رؤية دولية ترتكز على تلبية تطلعات واحتياجات عملائها بأعلى معايير التميز.' }}</textarea>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Dynamic Timeline Milestones Container --}}
                        <div id="dynamicTimelineContainer">
                            @foreach($rawTimeline as $tIndex => $timelineItem)
                                <div class="card border mb-3 timeline-item-card shadow-none" data-timeline-index="{{ $tIndex }}">
                                    <div class="card-header bg-soft-secondary py-2 px-3 d-flex justify-content-between align-items-center">
                                        <div class="d-flex align-items-center">
                                            <span class="badge badge-primary mr-2 timeline-number-badge">#{{ $tIndex + 1 }}</span>
                                            <span class="font-weight-bold text-dark timeline-display-title">
                                                {{ !empty($timelineItem['year']) ? $timelineItem['year'] . ' - ' : '' }}
                                                {{ !empty($timelineItem['title']) ? $timelineItem['title'] : __('Milestone') }}
                                            </span>
                                        </div>
                                        <button type="button" class="btn btn-sm btn-outline-danger btn-icon" onclick="removeTimelineItem(this)" title="{{ __('Remove Milestone') }}">
                                            <i class="las la-trash"></i>
                                        </button>
                                    </div>

                                    <div class="card-body">
                                        <div class="row">
                                            {{-- Milestone Year & Image --}}
                                            <div class="col-lg-4 col-md-12 mb-3 mb-lg-0 border-right">
                                                <div class="form-group">
                                                    <label class="form-label font-weight-medium small">
                                                        <i class="las la-calendar mr-1 text-primary"></i> {{ __('Year') }} <span class="text-danger">*</span>
                                                    </label>
                                                    <input
                                                        type="text"
                                                        name="timeline[{{ $tIndex }}][year]"
                                                        value="{{ $timelineItem['year'] ?? '' }}"
                                                        class="form-control form-control-sm timeline-year-input"
                                                        placeholder="{{ __('e.g. 2004, 2021') }}"
                                                        oninput="updateTimelineHeader(this)"
                                                    >
                                                </div>

                                                <div class="form-group mb-0">
                                                    <label class="form-label font-weight-medium small">
                                                        <i class="las la-image mr-1 text-primary"></i> {{ __('Milestone Image') }}
                                                    </label>
                                                    <div class="input-group" data-toggle="aizuploader" data-type="image">
                                                        <div class="input-group-prepend">
                                                            <div class="input-group-text bg-soft-secondary font-weight-medium">{{ __('Browse') }}</div>
                                                        </div>
                                                        <div class="form-control form-control-sm file-amount">{{ __('Choose File') }}</div>
                                                        <input
                                                            value="{{ $timelineItem['image'] ?? '' }}"
                                                            type="hidden"
                                                            name="timeline[{{ $tIndex }}][image]"
                                                            class="selected-files"
                                                        >
                                                    </div>
                                                    <div class="file-preview box sm"></div>
                                                </div>
                                            </div>

                                            {{-- Bilingual Milestone Title & Description --}}
                                            <div class="col-lg-8 col-md-12">
                                                <div class="card mb-3 shadow-none border">
                                                    <div class="card-header p-2 bg-light">
                                                        <ul class="nav nav-pills nav-fill w-100 page-lang-nav" role="tablist">
                                                            <li class="nav-item">
                                                                <a class="nav-link active" data-toggle="tab" href="#timeline-item-en-{{ $tIndex }}" role="tab">
                                                                    <img src="{{ static_asset('assets/img/flags/en.png') }}" height="12" class="mr-1" alt="EN">
                                                                    <span>{{ __('English Content') }}</span>
                                                                </a>
                                                            </li>
                                                            <li class="nav-item">
                                                                <a class="nav-link" data-toggle="tab" href="#timeline-item-ar-{{ $tIndex }}" role="tab">
                                                                    <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="12" class="mr-1" alt="AR">
                                                                    <span>{{ __('Arabic Content') }}</span>
                                                                </a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                </div>

                                                <div class="tab-content">
                                                    {{-- English Tab --}}
                                                    <div class="tab-pane fade show active" id="timeline-item-en-{{ $tIndex }}" role="tabpanel">
                                                        <div class="form-group">
                                                            <label class="form-label font-weight-medium small">
                                                                {{ __('Title') }} <span class="text-danger">*</span>
                                                            </label>
                                                            <input
                                                                type="text"
                                                                name="timeline[{{ $tIndex }}][title]"
                                                                value="{{ $timelineItem['title'] ?? '' }}"
                                                                class="form-control form-control-sm timeline-title-input"
                                                                placeholder="{{ __('e.g. Foundation, Expansion') }}"
                                                                oninput="updateTimelineHeader(this)"
                                                            >
                                                        </div>
                                                        <div class="form-group mb-0">
                                                            <label class="form-label font-weight-medium small">
                                                                {{ __('Description') }}
                                                            </label>
                                                            <textarea
                                                                name="timeline[{{ $tIndex }}][description]"
                                                                rows="3"
                                                                class="form-control"
                                                                placeholder="{{ __('Enter milestone description...') }}"
                                                            >{{ $timelineItem['description'] ?? '' }}</textarea>
                                                        </div>
                                                    </div>

                                                    {{-- Arabic Tab --}}
                                                    <div class="tab-pane fade" id="timeline-item-ar-{{ $tIndex }}" role="tabpanel">
                                                        <div class="form-group">
                                                            <label class="form-label font-weight-medium small">
                                                                {{ __('Title (Arabic)') }}
                                                            </label>
                                                            <input
                                                                type="text"
                                                                name="timeline[{{ $tIndex }}][ar_title]"
                                                                value="{{ $timelineItem['ar_title'] ?? '' }}"
                                                                class="form-control form-control-sm text-right"
                                                                dir="rtl"
                                                                placeholder="{{ __('Milestone title in Arabic') }}"
                                                            >
                                                        </div>
                                                        <div class="form-group mb-0">
                                                            <label class="form-label font-weight-medium small">
                                                                {{ __('Description (Arabic)') }}
                                                            </label>
                                                            <textarea
                                                                name="timeline[{{ $tIndex }}][ar_description]"
                                                                rows="3"
                                                                class="form-control text-right"
                                                                dir="rtl"
                                                                placeholder="{{ __('Milestone description in Arabic') }}"
                                                            >{{ $timelineItem['ar_description'] ?? '' }}</textarea>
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

                {{-- ============================================================
                    6. NEWS & EVENTS SECTION (TITLE ONLY)
                ============================================================ --}}
                <div class="card mb-4 shadow-sm border">
                    <div class="card-header bg-light d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="mb-0 h6 font-weight-bold">
                                <i class="las la-newspaper mr-1 text-primary"></i> {{ __('News & Events Section') }}
                            </h5>
                            <small class="text-muted">{{ __('Section title with English & Arabic translations (articles are populated dynamically from the News module)') }}</small>
                        </div>
                        <span class="badge badge-inline badge-soft-info">{{ __('English & Arabic Dynamic Content') }}</span>
                    </div>

                    <div class="card-body">

                        {{-- Language Switcher for News Section Title --}}
                        <div class="card mb-3 shadow-none border">
                            <div class="card-header p-2 bg-light">
                                <ul class="nav nav-pills nav-fill w-100 page-lang-nav" id="aboutNewsLangTabs" role="tablist">
                                    <li class="nav-item">
                                        <a class="nav-link active" id="about-news-en-tab" data-toggle="tab" href="#about-news-tab-en" role="tab" aria-controls="about-news-tab-en" aria-selected="true">
                                            <img src="{{ static_asset('assets/img/flags/en.png') }}" height="12" class="mr-1" alt="EN">
                                            <span>{{ __('English Content') }}</span>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link" id="about-news-ar-tab" data-toggle="tab" href="#about-news-tab-ar" role="tab" aria-controls="about-news-tab-ar" aria-selected="false">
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
                                <div class="tab-content" id="aboutNewsTabContent">

                                    {{-- ENGLISH TAB --}}
                                    <div class="tab-pane fade show active" id="about-news-tab-en" role="tabpanel" aria-labelledby="about-news-en-tab">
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
                                    <div class="tab-pane fade" id="about-news-tab-ar" role="tabpanel" aria-labelledby="about-news-ar-tab">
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

                @include('backend.inc.page_seo', ['settings' => $settings])


                {{-- ============================================================
                    UPDATE
                ============================================================= --}}
                <div class="text-right mb-4">
                    <button type="submit" class="btn btn-info btn-sm">
                        Update
                    </button>
                </div>

            </form>

        </div>
    </div>

@endsection


@section('script')

    {{-- jQuery Repeater --}}
    <script
        src="https://cdnjs.cloudflare.com/ajax/libs/jquery.repeater/1.2.1/jquery.repeater.min.js"
        integrity="sha512-..."
        crossorigin="anonymous"
        referrerpolicy="no-referrer">
    </script>

    <script>
        $(document).ready(function () {

            var lang = '{{ $lang }}';

            if (lang == 'ae') {
                setEditorDirection(true);
            } else {
                setEditorDirection(false);
            }

            function setEditorDirection(isRtl) {
                const editor = $('.aiz-text-editor')
                    .next('.note-editor')
                    .find('.note-editable');

                editor.attr('dir', isRtl ? 'rtl' : 'ltr');
                editor.css(
                    'text-align',
                    isRtl ? 'right' : 'left'
                );
            }


        });

        /*
         * Counter Helper Functions
         */
        function updateCounterHeaderTitle(input) {
            var $card = $(input).closest('.counter-item-card');
            var label = $card.find('.counter-label-input').val().trim();
            var count = $card.find('.counter-value-input').val().trim();
            var titleText = label ? label : '{{ __("Counter Item") }}';
            var countBadge = count ? ' <span class="badge badge-secondary ml-1 counter-display-count">' + $('<div>').text(count).html() + '</span>' : '';
            $card.find('.counter-display-title').html($('<div>').text(titleText).html() + countBadge);
        }

        function removeCounterItem(btn) {
            var $cards = $('#dynamicCountersContainer .counter-item-card');
            if ($cards.length <= 1) {
                AIZ.plugins.notify('warning', '{{ __("At least one counter item is required.") }}');
                return;
            }
            $(btn).closest('.counter-item-card').slideUp(200, function() {
                $(this).remove();
                renumberCounters();
            });
        }

        function renumberCounters() {
            $('#dynamicCountersContainer .counter-item-card').each(function(idx) {
                $(this).attr('data-counter-index', idx);
                $(this).find('.counter-number-badge').text('#' + (idx + 1));
                $(this).find('input[name*="[icon]"]').attr('name', 'counters[' + idx + '][icon]');
                $(this).find('input[name*="[count]"]').attr('name', 'counters[' + idx + '][count]');
                $(this).find('input[name*="[label]"]').attr('name', 'counters[' + idx + '][label]');
                $(this).find('input[name*="[ar_label]"]').attr('name', 'counters[' + idx + '][ar_label]');
            });
        }

        function addNewCounterItem() {
            var newIndex = $('#dynamicCountersContainer .counter-item-card').length;
            var count = newIndex + 1;
            var html = `
                <div class="card border mb-3 counter-item-card shadow-none" data-counter-index="${newIndex}" style="display:none;">
                    <div class="card-header bg-soft-secondary py-2 px-3 d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center">
                            <span class="badge badge-primary mr-2 counter-number-badge">#${count}</span>
                            <span class="font-weight-bold text-dark counter-display-title">{{ __('New Counter Item') }}</span>
                        </div>
                        <button type="button" class="btn btn-xs btn-outline-danger" onclick="removeCounterItem(this)" title="{{ __('Remove Counter') }}">
                            <i class="las la-trash"></i> {{ __('Remove') }}
                        </button>
                    </div>
                    <div class="card-body p-3">
                        <div class="row align-items-center">
                            <div class="col-lg-3 col-md-12 mb-3 mb-lg-0">
                                <label class="form-label font-weight-medium small mb-1">
                                    <i class="las la-icons mr-1 text-primary"></i> {{ __('Counter Graphic / Icon') }}
                                </label>
                                <div class="input-group" data-toggle="aizuploader" data-type="image">
                                    <div class="input-group-prepend">
                                        <div class="input-group-text bg-soft-secondary font-weight-medium">{{ __('Browse') }}</div>
                                    </div>
                                    <div class="form-control form-control-sm file-amount">{{ __('Choose File') }}</div>
                                    <input type="hidden" name="counters[${newIndex}][icon]" class="selected-files">
                                </div>
                                <div class="file-preview box sm"></div>
                            </div>
                            <div class="col-lg-3 col-md-4 mb-2 mb-lg-0">
                                <label class="form-label font-weight-medium small mb-1">
                                    {{ __('Number / Metric') }} <span class="text-danger">*</span>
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
                            <div class="col-lg-3 col-md-4 mb-2 mb-lg-0">
                                <label class="form-label font-weight-medium small mb-1">
                                    <img src="{{ static_asset('assets/img/flags/en.png') }}" height="10" class="mr-1" alt="EN">
                                    {{ __('Label (English)') }} <span class="text-danger">*</span>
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
                            <div class="col-lg-3 col-md-4 mb-2 mb-lg-0">
                                <label class="form-label font-weight-medium small mb-1">
                                    <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="10" class="mr-1" alt="AR">
                                    {{ __('Label (Arabic)') }}
                                </label>
                                <input
                                    type="text"
                                    name="counters[${newIndex}][ar_label]"
                                    value=""
                                    class="form-control form-control-sm text-right"
                                    dir="rtl"
                                    placeholder="{{ __('Arabic label') }}"
                                >
                            </div>
                        </div>
                    </div>
                </div>`;
            var $newElem = $(html);
            $('#dynamicCountersContainer').append($newElem);
            $newElem.fadeIn(300);
            if (typeof AIZ !== 'undefined' && AIZ.uploader) {
                AIZ.uploader.initFor($newElem);
            }
        }

        /*
         * Dynamic Tabs Helper Functions
         */
        var nextTabIndex = {{ count($rawTabs) }};

        function updateTabHeaderTitle(input) {
            var $card = $(input).closest('.tab-item-card');
            var val = $(input).val().trim();
            var titleText = val ? val : '{{ __("Tab") }} #' + ($card.index() + 1);
            $card.find('.tab-display-title').text(titleText);
        }

        function removeTabCard(btn) {
            var $cards = $('#dynamicTabsContainer .tab-item-card');
            if ($cards.length <= 1) {
                AIZ.plugins.notify('warning', '{{ __("At least one tab item is required.") }}');
                return;
            }
            $(btn).closest('.tab-item-card').slideUp(200, function() {
                $(this).remove();
                renumberTabs();
            });
        }

        function renumberTabs() {
            $('#dynamicTabsContainer .tab-item-card').each(function(idx) {
                $(this).attr('data-tab-index', idx);
                $(this).find('.tab-number-badge').text('#' + (idx + 1));
                $(this).find('input[name*="[tab_title]"]').attr('name', 'tabs[' + idx + '][tab_title]');
                $(this).find('input[name*="[ar_tab_title]"]').attr('name', 'tabs[' + idx + '][ar_tab_title]');
                $(this).find('input[name*="[title]"]').attr('name', 'tabs[' + idx + '][title]');
                $(this).find('input[name*="[ar_title]"]').attr('name', 'tabs[' + idx + '][ar_title]');
                $(this).find('textarea[name*="[description]"]').attr('name', 'tabs[' + idx + '][description]');
                $(this).find('textarea[name*="[ar_description]"]').attr('name', 'tabs[' + idx + '][ar_description]');
                $(this).find('input[name*="[icon]"]').attr('name', 'tabs[' + idx + '][icon]');
                $(this).find('input[name*="[image]"]').attr('name', 'tabs[' + idx + '][image]');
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
                                        {{ __('Tab Label / Navigation Title') }} <span class="text-danger">*</span>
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
                                        {{ __('Heading / Title') }} <span class="text-danger">*</span>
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
                                        {{ __('Description') }} <span class="text-danger">*</span>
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
                                            placeholder="{{ __('Optional Arabic tab title') }}"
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
                                            placeholder="{{ __('Optional Arabic heading') }}"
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
                                            <input type="hidden" name="tabs[${newIndex}][icon]" class="selected-files">
                                        </div>
                                        <div class="file-preview box sm"></div>
                                    </div>
                                </div>

                                <div class="form-group row mb-0">
                                    <label class="col-md-3 col-form-label font-weight-medium">
                                        {{ __('Featured Image (Right Graphic)') }}
                                        <small class="d-block text-muted">{{ __('Recommended: approx 800x600 px') }}</small>
                                    </label>
                                    <div class="col-md-9">
                                        <div class="input-group" data-toggle="aizuploader" data-type="image">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text bg-soft-secondary font-weight-medium">{{ __('Browse') }}</div>
                                            </div>
                                            <div class="form-control form-control-sm file-amount">{{ __('Choose File') }}</div>
                                            <input type="hidden" name="tabs[${newIndex}][image]" class="selected-files">
                                        </div>
                                        <div class="file-preview box sm"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>`;

            var $newElem = $(html);
            $('#dynamicTabsContainer').append($newElem);
            $newElem.fadeIn(300);
            if (typeof AIZ !== 'undefined' && AIZ.uploader) {
                AIZ.uploader.initFor($newElem);
            }
        }

        /*
         * Dynamic Timeline Helper Functions
         */
        var nextTimelineIndex = {{ count($rawTimeline) }};

        function updateTimelineHeader(input) {
            var $card = $(input).closest('.timeline-item-card');
            var year = $card.find('.timeline-year-input').val().trim();
            var title = $card.find('.timeline-title-input').val().trim();
            var text = (year ? year + ' - ' : '') + (title ? title : '{{ __("Milestone") }}');
            $card.find('.timeline-display-title').text(text);
        }

        function removeTimelineItem(btn) {
            var $cards = $('#dynamicTimelineContainer .timeline-item-card');
            if ($cards.length <= 1) {
                AIZ.plugins.notify('warning', '{{ __("At least one timeline milestone is required.") }}');
                return;
            }
            $(btn).closest('.timeline-item-card').slideUp(200, function() {
                $(this).remove();
                renumberTimeline();
            });
        }

        function renumberTimeline() {
            $('#dynamicTimelineContainer .timeline-item-card').each(function(idx) {
                $(this).attr('data-timeline-index', idx);
                $(this).find('.timeline-number-badge').text('#' + (idx + 1));
                $(this).find('input[name*="[year]"]').attr('name', 'timeline[' + idx + '][year]');
                $(this).find('input[name*="[image]"]').attr('name', 'timeline[' + idx + '][image]');
                $(this).find('input[name*="[title]"]').attr('name', 'timeline[' + idx + '][title]');
                $(this).find('input[name*="[ar_title]"]').attr('name', 'timeline[' + idx + '][ar_title]');
                $(this).find('textarea[name*="[description]"]').attr('name', 'timeline[' + idx + '][description]');
                $(this).find('textarea[name*="[ar_description]"]').attr('name', 'timeline[' + idx + '][ar_description]');
            });
        }

        function addNewTimelineItem() {
            var newIndex = nextTimelineIndex++;
            var count = $('#dynamicTimelineContainer .timeline-item-card').length + 1;

            var html = `
                <div class="card border mb-3 timeline-item-card shadow-none" data-timeline-index="${newIndex}" style="display:none;">
                    <div class="card-header bg-soft-secondary py-2 px-3 d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center">
                            <span class="badge badge-primary mr-2 timeline-number-badge">#${count}</span>
                            <span class="font-weight-bold text-dark timeline-display-title">{{ __('New Milestone') }} #${count}</span>
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-danger btn-icon" onclick="removeTimelineItem(this)" title="{{ __('Remove Milestone') }}">
                            <i class="las la-trash"></i>
                        </button>
                    </div>

                    <div class="card-body">
                        <div class="row">
                            <div class="col-lg-4 col-md-12 mb-3 mb-lg-0 border-right">
                                <div class="form-group">
                                    <label class="form-label font-weight-medium small">
                                        <i class="las la-calendar mr-1 text-primary"></i> {{ __('Year') }} <span class="text-danger">*</span>
                                    </label>
                                    <input
                                        type="text"
                                        name="timeline[${newIndex}][year]"
                                        value=""
                                        class="form-control form-control-sm timeline-year-input"
                                        placeholder="{{ __('e.g. 2004, 2021') }}"
                                        oninput="updateTimelineHeader(this)"
                                    >
                                </div>

                                <div class="form-group mb-0">
                                    <label class="form-label font-weight-medium small">
                                        <i class="las la-image mr-1 text-primary"></i> {{ __('Milestone Image') }}
                                    </label>
                                    <div class="input-group" data-toggle="aizuploader" data-type="image">
                                        <div class="input-group-prepend">
                                            <div class="input-group-text bg-soft-secondary font-weight-medium">{{ __('Browse') }}</div>
                                        </div>
                                        <div class="form-control form-control-sm file-amount">{{ __('Choose File') }}</div>
                                        <input type="hidden" name="timeline[${newIndex}][image]" class="selected-files">
                                    </div>
                                    <div class="file-preview box sm"></div>
                                </div>
                            </div>

                            <div class="col-lg-8 col-md-12">
                                <div class="card mb-3 shadow-none border">
                                    <div class="card-header p-2 bg-light">
                                        <ul class="nav nav-pills nav-fill w-100 page-lang-nav" role="tablist">
                                            <li class="nav-item">
                                                <a class="nav-link active" data-toggle="tab" href="#timeline-item-en-${newIndex}" role="tab">
                                                    <img src="{{ static_asset('assets/img/flags/en.png') }}" height="12" class="mr-1" alt="EN">
                                                    <span>{{ __('English Content') }}</span>
                                                </a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link" data-toggle="tab" href="#timeline-item-ar-${newIndex}" role="tab">
                                                    <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="12" class="mr-1" alt="AR">
                                                    <span>{{ __('Arabic Content') }}</span>
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>

                                <div class="tab-content">
                                    <div class="tab-pane fade show active" id="timeline-item-en-${newIndex}" role="tabpanel">
                                        <div class="form-group">
                                            <label class="form-label font-weight-medium small">
                                                {{ __('Title') }} <span class="text-danger">*</span>
                                            </label>
                                            <input
                                                type="text"
                                                name="timeline[${newIndex}][title]"
                                                value=""
                                                class="form-control form-control-sm timeline-title-input"
                                                placeholder="{{ __('e.g. Foundation, Expansion') }}"
                                                oninput="updateTimelineHeader(this)"
                                            >
                                        </div>
                                        <div class="form-group mb-0">
                                            <label class="form-label font-weight-medium small">
                                                {{ __('Description') }}
                                            </label>
                                            <textarea
                                                name="timeline[${newIndex}][description]"
                                                rows="3"
                                                class="form-control"
                                                placeholder="{{ __('Enter milestone description...') }}"
                                            ></textarea>
                                        </div>
                                    </div>

                                    <div class="tab-pane fade" id="timeline-item-ar-${newIndex}" role="tabpanel">
                                        <div class="form-group">
                                            <label class="form-label font-weight-medium small">
                                                {{ __('Title (Arabic)') }}
                                            </label>
                                            <input
                                                type="text"
                                                name="timeline[${newIndex}][ar_title]"
                                                value=""
                                                class="form-control form-control-sm text-right"
                                                dir="rtl"
                                                placeholder="{{ __('Milestone title in Arabic') }}"
                                            >
                                        </div>
                                        <div class="form-group mb-0">
                                            <label class="form-label font-weight-medium small">
                                                {{ __('Description (Arabic)') }}
                                            </label>
                                            <textarea
                                                name="timeline[${newIndex}][ar_description]"
                                                rows="3"
                                                class="form-control text-right"
                                                dir="rtl"
                                                placeholder="{{ __('Milestone description in Arabic') }}"
                                            ></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>`;

            var $newElem = $(html);
            $('#dynamicTimelineContainer').append($newElem);
            $newElem.fadeIn(300);
            if (typeof AIZ !== 'undefined' && AIZ.uploader) {
                AIZ.uploader.initFor($newElem);
            }
        }
    </script>

@endsection
