@extends('backend.layouts.app')

@section('content')
@php
    $settings = $page
        ? (json_decode($page->data, true) ?? [])
        : [];
@endphp

<div class="aiz-titlebar text-left mt-2 mb-3">
    <div class="row align-items-center">
        <div class="col-md-6">
            <h1 class="h3">
                {{ __('Edit Careers Page Information') }}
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
                    <ul class="nav nav-pills nav-fill w-100 page-lang-nav" id="careersBannerLangTabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="careers-banner-en-tab" data-toggle="tab" href="#careers-banner-tab-en" role="tab" aria-controls="careers-banner-tab-en" aria-selected="true">
                                <img src="{{ static_asset('assets/img/flags/en.png') }}" height="12" class="mr-1" alt="EN">
                                <span>{{ __('English Content') }}</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="careers-banner-ar-tab" data-toggle="tab" href="#careers-banner-tab-ar" role="tab" aria-controls="careers-banner-tab-ar" aria-selected="false">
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
                    <div class="tab-content" id="careersBannerTabContent">

                        {{-- ENGLISH TAB --}}
                        <div class="tab-pane fade show active" id="careers-banner-tab-en" role="tabpanel" aria-labelledby="careers-banner-en-tab">
                            <div class="form-group row mb-0">
                                <label class="col-md-3 col-form-label font-weight-medium">
                                    <img src="{{ static_asset('assets/img/flags/en.png') }}" height="11" class="mr-1" alt="EN">
                                    {{ __('Banner Title') }}
                                </label>
                                <div class="col-md-9">
                                    <input
                                        type="text"
                                        name="banner_title"
                                        value="{{ $settings['banner_title'] ?? ($settings['title'] ?? 'CAREERS') }}"
                                        class="form-control form-control-sm"
                                        placeholder="{{ __('e.g. CAREERS') }}"
                                    >
                                </div>
                            </div>
                        </div>

                        {{-- ARABIC TAB --}}
                        <div class="tab-pane fade" id="careers-banner-tab-ar" role="tabpanel" aria-labelledby="careers-banner-ar-tab">
                            <div class="form-group row mb-0">
                                <label class="col-md-3 col-form-label font-weight-medium">
                                    <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="11" class="mr-1" alt="AR">
                                    {{ __('Banner Title (Arabic)') }}
                                </label>
                                <div class="col-md-9">
                                    <input
                                        type="text"
                                        name="ar_banner_title"
                                        value="{{ $settings['ar_banner_title'] ?? 'الوظائف' }}"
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
        2. OVERVIEW SECTION (JOIN WITH US)
    ============================================================ --}}
    <div class="card mb-4 shadow-sm border">
        <div class="card-header bg-light d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-0 h6 font-weight-bold">
                    <i class="las la-user-tie mr-1 text-primary"></i> {{ __('Overview Section (Join With Us)') }}
                </h5>
                <small class="text-muted">{{ __('Top tagline, main heading, and overview introduction') }}</small>
            </div>
            <span class="badge badge-inline badge-soft-info">{{ __('English & Arabic Dynamic Content') }}</span>
        </div>

        <div class="card-body">

            {{-- Language Switcher Tabs --}}
            <div class="card mb-3 shadow-none border">
                <div class="card-header p-2 bg-light">
                    <ul class="nav nav-pills nav-fill w-100 page-lang-nav" id="careersOverviewLangTabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="careers-overview-en-tab" data-toggle="tab" href="#careers-overview-tab-en" role="tab" aria-controls="careers-overview-tab-en" aria-selected="true">
                                <img src="{{ static_asset('assets/img/flags/en.png') }}" height="12" class="mr-1" alt="EN">
                                <span>{{ __('English Content') }}</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="careers-overview-ar-tab" data-toggle="tab" href="#careers-overview-tab-ar" role="tab" aria-controls="careers-overview-tab-ar" aria-selected="false">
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
                    <div class="tab-content" id="careersOverviewTabContent">

                        {{-- ENGLISH TAB --}}
                        <div class="tab-pane fade show active" id="careers-overview-tab-en" role="tabpanel" aria-labelledby="careers-overview-en-tab">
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
                                        value="{{ $settings['overview_subtitle'] ?? 'JOIN WITH US' }}"
                                        class="form-control form-control-sm"
                                        placeholder="{{ __('e.g. JOIN WITH US') }}"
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
                                        value="{{ $settings['overview_title'] ?? 'Careers At AMACO Concrete Industries' }}"
                                        class="form-control form-control-sm"
                                        placeholder="{{ __('e.g. Careers At AMACO Concrete Industries') }}"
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
                                        placeholder="{{ __('Enter careers overview description...') }}"
                                    >{{ $settings['overview_description'] ?? 'At AMACO Concrete Industries, we believe our people are the foundation of our success. We are committed to creating opportunities for talented professionals who are passionate about innovation, quality, and excellence. Join our growing team and be part of a company shaping the future of the construction industry through reliable concrete solutions.' }}</textarea>
                                </div>
                            </div>
                        </div>

                        {{-- ARABIC TAB --}}
                        <div class="tab-pane fade" id="careers-overview-tab-ar" role="tabpanel" aria-labelledby="careers-overview-ar-tab">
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
                                        value="{{ $settings['ar_overview_subtitle'] ?? 'انضم إلينا' }}"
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
                                        value="{{ $settings['ar_overview_title'] ?? 'الوظائف في أماكو للصناعات الخرسانية' }}"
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
                                    >{{ $settings['ar_overview_description'] ?? 'في شركة أماكو للصناعات الخرسانية، نؤمن بأن كوادرنا البشرية هي ركيزة نجاحنا. نحن ملتزمون بخلق فرص واعدة للمهنيين الموهوبين والشغوفين بالابتكار والجودة والتميز. انضم إلى فريقنا المتنامي وكن جزءاً من مسيرة بناء مستقبل قطاع البناء والتشييد عبر حلول خرسانية موثوقة.' }}</textarea>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </div>

    {{-- ============================================================
        3. APPLICATION & CALL TO ACTION SECTION
    ============================================================ --}}
    <div class="card mb-4 shadow-sm border">
        <div class="card-header bg-light d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-0 h6 font-weight-bold">
                    <i class="las la-briefcase mr-1 text-primary"></i> {{ __('Application & Call To Action Section') }}
                </h5>
                <small class="text-muted">{{ __('Careers mission statement, application form headings, and contact email') }}</small>
            </div>
            <span class="badge badge-inline badge-soft-info">{{ __('English & Arabic Dynamic Content') }}</span>
        </div>

        <div class="card-body">

            {{-- Language Switcher Tabs --}}
            <div class="card mb-3 shadow-none border">
                <div class="card-header p-2 bg-light">
                    <ul class="nav nav-pills nav-fill w-100 page-lang-nav" id="careersCtaLangTabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="careers-cta-en-tab" data-toggle="tab" href="#careers-cta-tab-en" role="tab" aria-controls="careers-cta-tab-en" aria-selected="true">
                                <img src="{{ static_asset('assets/img/flags/en.png') }}" height="12" class="mr-1" alt="EN">
                                <span>{{ __('English Content') }}</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="careers-cta-ar-tab" data-toggle="tab" href="#careers-cta-tab-ar" role="tab" aria-controls="careers-cta-tab-ar" aria-selected="false">
                                <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="12" class="mr-1" alt="AR">
                                <span>{{ __('Arabic Content') }}</span>
                                @if(!empty($settings['ar_cta_title']) || !empty($settings['ar_form_title']))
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
                    <div class="tab-content" id="careersCtaTabContent">

                        {{-- ENGLISH TAB --}}
                        <div class="tab-pane fade show active" id="careers-cta-tab-en" role="tabpanel" aria-labelledby="careers-cta-en-tab">
                            {{-- Left Column Title --}}
                            <div class="form-group row">
                                <label class="col-md-3 col-form-label font-weight-medium">
                                    <img src="{{ static_asset('assets/img/flags/en.png') }}" height="11" class="mr-1" alt="EN">
                                    {{ __('Mission Heading (Left Column)') }}
                                </label>
                                <div class="col-md-9">
                                    <input
                                        type="text"
                                        name="cta_title"
                                        value="{{ $settings['cta_title'] ?? 'Build Your Career. Shape The Future.' }}"
                                        class="form-control form-control-sm"
                                        placeholder="{{ __('e.g. Build Your Career. Shape The Future.') }}"
                                    >
                                </div>
                            </div>

                            {{-- Left Column Description --}}
                            <div class="form-group row">
                                <label class="col-md-3 col-form-label font-weight-medium">
                                    <img src="{{ static_asset('assets/img/flags/en.png') }}" height="11" class="mr-1" alt="EN">
                                    {{ __('Mission Description') }}
                                </label>
                                <div class="col-md-9">
                                    <textarea
                                        name="cta_description"
                                        rows="4"
                                        class="form-control"
                                        placeholder="{{ __('Enter mission description...') }}"
                                    >{{ $settings['cta_description'] ?? 'At AMACO Concrete Industries, we believe our people are the foundation of our success. We are committed to creating opportunities for talented professionals who are passionate about innovation, quality, and excellence. Join our growing team and be part of a company shaping the future of the construction industry through reliable concrete solutions.' }}</textarea>
                                </div>
                            </div>

                            <div class="border-top pt-3 my-3">
                                <h6 class="font-weight-bold text-dark mb-3">{{ __('Application Form Labels') }}</h6>
                            </div>

                            {{-- Right Column Form Title --}}
                            <div class="form-group row">
                                <label class="col-md-3 col-form-label font-weight-medium">
                                    <img src="{{ static_asset('assets/img/flags/en.png') }}" height="11" class="mr-1" alt="EN">
                                    {{ __('Form Title (Right Column)') }}
                                </label>
                                <div class="col-md-9">
                                    <input
                                        type="text"
                                        name="form_title"
                                        value="{{ $settings['form_title'] ?? 'Let\'s Build Something Strong Together' }}"
                                        class="form-control form-control-sm"
                                        placeholder="{{ __('e.g. Let\'s Build Something Strong Together') }}"
                                    >
                                </div>
                            </div>

                            {{-- Submit Button Text --}}
                            <div class="form-group row mb-0">
                                <label class="col-md-3 col-form-label font-weight-medium">
                                    <img src="{{ static_asset('assets/img/flags/en.png') }}" height="11" class="mr-1" alt="EN">
                                    {{ __('Submit Button Text') }}
                                </label>
                                <div class="col-md-9">
                                    <input
                                        type="text"
                                        name="form_button_text"
                                        value="{{ $settings['form_button_text'] ?? 'SUBMIT APPLICATION' }}"
                                        class="form-control form-control-sm"
                                        placeholder="{{ __('e.g. SUBMIT APPLICATION') }}"
                                    >
                                </div>
                            </div>
                        </div>

                        {{-- ARABIC TAB --}}
                        <div class="tab-pane fade" id="careers-cta-tab-ar" role="tabpanel" aria-labelledby="careers-cta-ar-tab">
                            {{-- Arabic Left Column Title --}}
                            <div class="form-group row">
                                <label class="col-md-3 col-form-label font-weight-medium">
                                    <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="11" class="mr-1" alt="AR">
                                    {{ __('Mission Heading (Arabic)') }}
                                </label>
                                <div class="col-md-9">
                                    <input
                                        type="text"
                                        name="ar_cta_title"
                                        value="{{ $settings['ar_cta_title'] ?? 'ابنِ مسيرتك المهنية. شارك في تشكيل المستقبل.' }}"
                                        class="form-control form-control-sm text-right"
                                        dir="rtl"
                                        placeholder="{{ __('Heading in Arabic') }}"
                                    >
                                </div>
                            </div>

                            {{-- Arabic Left Column Description --}}
                            <div class="form-group row">
                                <label class="col-md-3 col-form-label font-weight-medium">
                                    <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="11" class="mr-1" alt="AR">
                                    {{ __('Mission Description (Arabic)') }}
                                </label>
                                <div class="col-md-9">
                                    <textarea
                                        name="ar_cta_description"
                                        rows="4"
                                        class="form-control text-right"
                                        dir="rtl"
                                        placeholder="{{ __('Description in Arabic') }}"
                                    >{{ $settings['ar_cta_description'] ?? 'في شركة أماكو للصناعات الخرسانية، نؤمن بأن كوادرنا البشرية هي ركيزة نجاحنا. نحن ملتزمون بخلق فرص واعدة للمهنيين الموهوبين والشغوفين بالابتكار والجودة والتميز. انضم إلى فريقنا المتنامي وكن جزءاً من مسيرة بناء مستقبل قطاع البناء والتشييد عبر حلول خرسانية موثوقة.' }}</textarea>
                                </div>
                            </div>

                            <div class="border-top pt-3 my-3">
                                <h6 class="font-weight-bold text-dark mb-3">{{ __('Application Form Labels (Arabic)') }}</h6>
                            </div>

                            {{-- Arabic Form Title --}}
                            <div class="form-group row">
                                <label class="col-md-3 col-form-label font-weight-medium">
                                    <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="11" class="mr-1" alt="AR">
                                    {{ __('Form Title (Arabic)') }}
                                </label>
                                <div class="col-md-9">
                                    <input
                                        type="text"
                                        name="ar_form_title"
                                        value="{{ $settings['ar_form_title'] ?? 'معاً نبني مستقبلاً راسخاً' }}"
                                        class="form-control form-control-sm text-right"
                                        dir="rtl"
                                        placeholder="{{ __('Form Title in Arabic') }}"
                                    >
                                </div>
                            </div>

                            {{-- Arabic Submit Button Text --}}
                            <div class="form-group row mb-0">
                                <label class="col-md-3 col-form-label font-weight-medium">
                                    <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="11" class="mr-1" alt="AR">
                                    {{ __('Submit Button Text (Arabic)') }}
                                </label>
                                <div class="col-md-9">
                                    <input
                                        type="text"
                                        name="ar_form_button_text"
                                        value="{{ $settings['ar_form_button_text'] ?? 'إرسال الطلب' }}"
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

            {{-- Contact Email Settings --}}
            <div class="card shadow-none border mb-0">
                <div class="card-header bg-light py-2 px-3">
                    <h6 class="mb-0 font-weight-bold text-dark">
                        <i class="las la-envelope mr-1 text-primary"></i> {{ __('Direct Contact Email') }}
                    </h6>
                </div>
                <div class="card-body">
                    <div class="form-group row mb-0">
                        <label class="col-md-3 col-form-label font-weight-medium">
                            {{ __('Careers Email Address') }}
                            <small class="text-muted d-block">{{ __('Displayed under the mission text for direct email submissions') }}</small>
                        </label>
                        <div class="col-md-9">
                            <input
                                type="email"
                                name="careers_email"
                                value="{{ $settings['careers_email'] ?? 'careers@amacodubai.com' }}"
                                class="form-control form-control-sm"
                                placeholder="{{ __('e.g. careers@amacodubai.com') }}"
                            >
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    {{-- ============================================================
        4. SEO DETAILS SECTION
    ============================================================ --}}
    @include('backend.inc.page_seo', ['settings' => $settings])

    {{-- ============================================================
        SAVE BUTTON
    ============================================================ --}}
    <div class="card">
        <div class="card-body">
            <div class="text-right">
                <button type="submit" class="btn btn-primary">
                    <i class="las la-save mr-1"></i>
                    {{ __('Save Settings') }}
                </button>
            </div>
        </div>
    </div>

</form>
@endsection

@section('script')
<script>
    $(document).ready(function () {
        // Initialize AIZ image uploader
        if (typeof AIZ !== 'undefined' && AIZ.uploader) {
            AIZ.uploader();
        }
    });
</script>
@endsection
