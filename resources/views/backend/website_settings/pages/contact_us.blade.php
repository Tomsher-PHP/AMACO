@extends('backend.layouts.app')

@section('content')
@php
    $settings = $page
        ? (json_decode($page->data, true) ?? [])
        : [];

    $locations = $settings['contact_locations'] ?? ($settings['locations'] ?? []);
    if (!is_array($locations) || empty($locations)) {
        $locations = [
            [
                'image' => null,
                'title' => 'Amaco Investment Group Representative Office In Dubai',
                'ar_title' => 'مكتب تمثيل مجموعة أماكو للاستثمار في دبي',
                'email_subtitle' => 'Please mail us at',
                'ar_email_subtitle' => 'راسلنا عبر البريد الإلكتروني',
                'email' => 'info@hubtecdubai.com',
                'phone_subtitle' => 'Call us at',
                'ar_phone_subtitle' => 'اتصل بنا على',
                'phone' => '+97143884465',
                'address_subtitle' => 'Address',
                'ar_address_subtitle' => 'العنوان',
                'address' => 'The Curve Bldg, Office M61,62, Sheikh Zayed Rd, Dubai, UAE',
                'ar_address' => 'مبنى ذا كيرف، مكتب M61,62، شارع الشيخ زايد، دبي، الإمارات العربية المتحدة',
                'map_url' => '',
            ],
            [
                'image' => null,
                'title' => 'Amaco Concrete Industries Factory In Abu Dhabi',
                'ar_title' => 'مصنع أماكو للصناعات الخرسانية في أبوظبي',
                'email_subtitle' => 'Please mail us at',
                'ar_email_subtitle' => 'راسلنا عبر البريد الإلكتروني',
                'email' => 'info@amacodubai.com',
                'phone_subtitle' => 'Call us at',
                'ar_phone_subtitle' => 'اتصل بنا على',
                'phone' => '+97128766022',
                'address_subtitle' => 'Address',
                'ar_address_subtitle' => 'العنوان',
                'address' => 'Kizad Industrial Area, Abu Dhabi UAE',
                'ar_address' => 'منطقة كيزاد الصناعية، أبوظبي، الإمارات العربية المتحدة',
                'map_url' => '',
            ],
        ];
    }
@endphp

<div class="aiz-titlebar text-left mt-2 mb-3">
    <div class="row align-items-center">
        <div class="col-md-6">
            <h1 class="h3">
                {{ __('Edit Contact Us Page Information') }}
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
                    <ul class="nav nav-pills nav-fill w-100 page-lang-nav" id="contactBannerLangTabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="contact-banner-en-tab" data-toggle="tab" href="#contact-banner-tab-en" role="tab" aria-controls="contact-banner-tab-en" aria-selected="true">
                                <img src="{{ static_asset('assets/img/flags/en.png') }}" height="12" class="mr-1" alt="EN">
                                <span>{{ __('English Content') }}</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="contact-banner-ar-tab" data-toggle="tab" href="#contact-banner-tab-ar" role="tab" aria-controls="contact-banner-tab-ar" aria-selected="false">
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
                    <div class="tab-content" id="contactBannerTabContent">

                        {{-- ENGLISH TAB --}}
                        <div class="tab-pane fade show active" id="contact-banner-tab-en" role="tabpanel" aria-labelledby="contact-banner-en-tab">
                            <div class="form-group row mb-0">
                                <label class="col-md-3 col-form-label font-weight-medium">
                                    <img src="{{ static_asset('assets/img/flags/en.png') }}" height="11" class="mr-1" alt="EN">
                                    {{ __('Banner Title') }}
                                </label>
                                <div class="col-md-9">
                                    <input
                                        type="text"
                                        name="banner_title"
                                        value="{{ $settings['banner_title'] ?? ($settings['title'] ?? 'CONTACT') }}"
                                        class="form-control form-control-sm"
                                        placeholder="{{ __('e.g. CONTACT') }}"
                                    >
                                </div>
                            </div>
                        </div>

                        {{-- ARABIC TAB --}}
                        <div class="tab-pane fade" id="contact-banner-tab-ar" role="tabpanel" aria-labelledby="contact-banner-ar-tab">
                            <div class="form-group row mb-0">
                                <label class="col-md-3 col-form-label font-weight-medium">
                                    <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="11" class="mr-1" alt="AR">
                                    {{ __('Banner Title (Arabic)') }}
                                </label>
                                <div class="col-md-9">
                                    <input
                                        type="text"
                                        name="ar_banner_title"
                                        value="{{ $settings['ar_banner_title'] ?? 'اتصل بنا' }}"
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
        2. CONTACT FORM & GOOGLE MAP SECTION
    ============================================================ --}}
    <div class="card mb-4 shadow-sm border">
        <div class="card-header bg-light d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-0 h6 font-weight-bold">
                    <i class="las la-envelope-open mr-1 text-primary"></i> {{ __('Contact Form & Google Map Section') }}
                </h5>
                <small class="text-muted">{{ __('Introductory text, form button, and Google Map embed') }}</small>
            </div>
            <span class="badge badge-inline badge-soft-info">{{ __('English & Arabic Dynamic Content') }}</span>
        </div>

        <div class="card-body">

            {{-- Language Switcher Tabs --}}
            <div class="card mb-3 shadow-none border">
                <div class="card-header p-2 bg-light">
                    <ul class="nav nav-pills nav-fill w-100 page-lang-nav" id="contactFormLangTabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="contact-form-en-tab" data-toggle="tab" href="#contact-form-tab-en" role="tab" aria-controls="contact-form-tab-en" aria-selected="true">
                                <img src="{{ static_asset('assets/img/flags/en.png') }}" height="12" class="mr-1" alt="EN">
                                <span>{{ __('English Content') }}</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="contact-form-ar-tab" data-toggle="tab" href="#contact-form-tab-ar" role="tab" aria-controls="contact-form-tab-ar" aria-selected="false">
                                <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="12" class="mr-1" alt="AR">
                                <span>{{ __('Arabic Content') }}</span>
                                @if(!empty($settings['ar_form_title']) || !empty($settings['ar_form_subtitle']))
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
                    <div class="tab-content" id="contactFormTabContent">

                        {{-- ENGLISH TAB --}}
                        <div class="tab-pane fade show active" id="contact-form-tab-en" role="tabpanel" aria-labelledby="contact-form-en-tab">
                            {{-- Top Subtitle / Tagline --}}
                            <div class="form-group row">
                                <label class="col-md-3 col-form-label font-weight-medium">
                                    <img src="{{ static_asset('assets/img/flags/en.png') }}" height="11" class="mr-1" alt="EN">
                                    {{ __('Top Subtitle / Tagline') }}
                                </label>
                                <div class="col-md-9">
                                    <input
                                        type="text"
                                        name="form_subtitle"
                                        value="{{ $settings['form_subtitle'] ?? 'GET IN TOUCH WITH US' }}"
                                        class="form-control form-control-sm"
                                        placeholder="{{ __('e.g. GET IN TOUCH WITH US') }}"
                                    >
                                    <small class="text-muted">{{ __('Small uppercase label above the heading.') }}</small>
                                </div>
                            </div>

                            {{-- Form Heading --}}
                            <div class="form-group row">
                                <label class="col-md-3 col-form-label font-weight-medium">
                                    <img src="{{ static_asset('assets/img/flags/en.png') }}" height="11" class="mr-1" alt="EN">
                                    {{ __('Form Heading') }}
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

                            {{-- Form Description --}}
                            <div class="form-group row">
                                <label class="col-md-3 col-form-label font-weight-medium">
                                    <img src="{{ static_asset('assets/img/flags/en.png') }}" height="11" class="mr-1" alt="EN">
                                    {{ __('Form Description') }}
                                </label>
                                <div class="col-md-9">
                                    <textarea
                                        name="form_description"
                                        rows="4"
                                        class="form-control"
                                        placeholder="{{ __('Enter contact form message...') }}"
                                    >{{ $settings['form_description'] ?? 'Have a project in mind or looking for reliable ready-mix concrete and cement-based plastering solutions? Get in touch with our team. Share your requirements, and we\'ll be happy to assist you with the right solutions for your project.' }}</textarea>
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
                                        value="{{ $settings['form_button_text'] ?? 'SUBMIT FORM' }}"
                                        class="form-control form-control-sm"
                                        placeholder="{{ __('e.g. SUBMIT FORM') }}"
                                    >
                                </div>
                            </div>
                        </div>

                        {{-- ARABIC TAB --}}
                        <div class="tab-pane fade" id="contact-form-tab-ar" role="tabpanel" aria-labelledby="contact-form-ar-tab">
                            {{-- Arabic Subtitle / Tagline --}}
                            <div class="form-group row">
                                <label class="col-md-3 col-form-label font-weight-medium">
                                    <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="11" class="mr-1" alt="AR">
                                    {{ __('Top Subtitle / Tagline (Arabic)') }}
                                </label>
                                <div class="col-md-9">
                                    <input
                                        type="text"
                                        name="ar_form_subtitle"
                                        value="{{ $settings['ar_form_subtitle'] ?? 'تواصل معنا' }}"
                                        class="form-control form-control-sm text-right"
                                        dir="rtl"
                                        placeholder="{{ __('Subtitle in Arabic') }}"
                                    >
                                </div>
                            </div>

                            {{-- Arabic Form Heading --}}
                            <div class="form-group row">
                                <label class="col-md-3 col-form-label font-weight-medium">
                                    <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="11" class="mr-1" alt="AR">
                                    {{ __('Form Heading (Arabic)') }}
                                </label>
                                <div class="col-md-9">
                                    <input
                                        type="text"
                                        name="ar_form_title"
                                        value="{{ $settings['ar_form_title'] ?? 'معاً نبني مستقبلاً راسخاً' }}"
                                        class="form-control form-control-sm text-right"
                                        dir="rtl"
                                        placeholder="{{ __('Heading in Arabic') }}"
                                    >
                                </div>
                            </div>

                            {{-- Arabic Form Description --}}
                            <div class="form-group row">
                                <label class="col-md-3 col-form-label font-weight-medium">
                                    <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="11" class="mr-1" alt="AR">
                                    {{ __('Form Description (Arabic)') }}
                                </label>
                                <div class="col-md-9">
                                    <textarea
                                        name="ar_form_description"
                                        rows="4"
                                        class="form-control text-right"
                                        dir="rtl"
                                        placeholder="{{ __('Description in Arabic') }}"
                                    >{{ $settings['ar_form_description'] ?? 'هل لديك مشروع في ذهنك أو تبحث عن حلول خرسانية جاهزة ومواد تلييس إسمنتية موثوقة؟ تواصل مع فريقنا وشاركنا متطلباتك، وسيسعدنا تقديم الحلول المثلى لمشروعك.' }}</textarea>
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
                                        value="{{ $settings['ar_form_button_text'] ?? 'إرسال النموذج' }}"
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

            {{-- Google Map & Enquiry Recipient --}}
            <div class="card shadow-none border mb-0">
                <div class="card-header bg-light py-2 px-3">
                    <h6 class="mb-0 font-weight-bold text-dark">
                        <i class="las la-map-marked-alt mr-1 text-primary"></i> {{ __('Google Map & Enquiry Settings') }}
                    </h6>
                </div>
                <div class="card-body">
                    {{-- Google Maps Embed Iframe / Code --}}
                    <div class="form-group row">
                        <label class="col-md-3 col-form-label font-weight-medium">
                            {{ __('Google Maps Embed Code / URL') }}
                            <small class="text-muted d-block">{{ __('Paste iframe code or direct embed URL') }}</small>
                        </label>
                        <div class="col-md-9">
                            <textarea
                                name="map_iframe"
                                rows="3"
                                class="form-control"
                                placeholder="{{ __('<iframe src=... width=100% height=450 ...></iframe>') }}"
                            >{{ $settings['map_iframe'] ?? ($settings['google_map_url'] ?? '') }}</textarea>
                            <small class="text-muted">{{ __('Paste the iframe embed code from Google Maps share modal.') }}</small>
                        </div>
                    </div>

                    {{-- Form Submissions Email --}}
                    <div class="form-group row mb-0">
                        <label class="col-md-3 col-form-label font-weight-medium">
                            {{ __('Enquiry Recipient Email') }}
                            <small class="text-muted d-block">{{ __('Where web enquiries will be delivered') }}</small>
                        </label>
                        <div class="col-md-9">
                            <input
                                type="email"
                                name="enquiry_email"
                                value="{{ $settings['enquiry_email'] ?? 'info@amacodubai.com' }}"
                                class="form-control form-control-sm"
                                placeholder="{{ __('e.g. info@amacodubai.com') }}"
                            >
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    {{-- ============================================================
        3. ENQUIRIES OVERVIEW & 3 QUICK CONTACT CARDS
    ============================================================ --}}
    <div class="card mb-4 shadow-sm border">
        <div class="card-header bg-light d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-0 h6 font-weight-bold">
                    <i class="las la-id-card mr-1 text-primary"></i> {{ __('Enquiries Overview & Contact Cards') }}
                </h5>
                <small class="text-muted">{{ __('Section title, description, and 3 quick contact cards (General, Sales, Phone)') }}</small>
            </div>
            <span class="badge badge-inline badge-soft-info">{{ __('English & Arabic Dynamic Content') }}</span>
        </div>

        <div class="card-body">

            {{-- Language Switcher Tabs --}}
            <div class="card mb-3 shadow-none border">
                <div class="card-header p-2 bg-light">
                    <ul class="nav nav-pills nav-fill w-100 page-lang-nav" id="contactCardsLangTabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="contact-cards-en-tab" data-toggle="tab" href="#contact-cards-tab-en" role="tab" aria-controls="contact-cards-tab-en" aria-selected="true">
                                <img src="{{ static_asset('assets/img/flags/en.png') }}" height="12" class="mr-1" alt="EN">
                                <span>{{ __('English Content') }}</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="contact-cards-ar-tab" data-toggle="tab" href="#contact-cards-tab-ar" role="tab" aria-controls="contact-cards-tab-ar" aria-selected="false">
                                <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="12" class="mr-1" alt="AR">
                                <span>{{ __('Arabic Content') }}</span>
                                @if(!empty($settings['ar_info_title']))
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
                    <div class="tab-content" id="contactCardsTabContent">

                        {{-- ENGLISH TAB --}}
                        <div class="tab-pane fade show active" id="contact-cards-tab-en" role="tabpanel" aria-labelledby="contact-cards-en-tab">
                            {{-- Section Heading --}}
                            <div class="form-group row">
                                <label class="col-md-3 col-form-label font-weight-medium">
                                    <img src="{{ static_asset('assets/img/flags/en.png') }}" height="11" class="mr-1" alt="EN">
                                    {{ __('Section Heading') }}
                                </label>
                                <div class="col-md-9">
                                    <input
                                        type="text"
                                        name="info_title"
                                        value="{{ $settings['info_title'] ?? 'Find Us. We\'re Here To Help.' }}"
                                        class="form-control form-control-sm"
                                        placeholder="{{ __('e.g. Find Us. We\'re Here To Help.') }}"
                                    >
                                </div>
                            </div>

                            {{-- Section Description --}}
                            <div class="form-group row">
                                <label class="col-md-3 col-form-label font-weight-medium">
                                    <img src="{{ static_asset('assets/img/flags/en.png') }}" height="11" class="mr-1" alt="EN">
                                    {{ __('Section Description') }}
                                </label>
                                <div class="col-md-9">
                                    <textarea
                                        name="info_description"
                                        rows="3"
                                        class="form-control"
                                        placeholder="{{ __('Enter enquiries overview description...') }}"
                                    >{{ $settings['info_description'] ?? 'Visit AMACO Concrete Industries at our facility in Khalifa Port and Industrial Zone, Abu Dhabi. Find our location on the map below and connect with our team for business enquiries, project discussions, or further assistance.' }}</textarea>
                                </div>
                            </div>

                            <div class="border-top pt-3 my-3">
                                <h6 class="font-weight-bold text-dark mb-3">{{ __('Card Labels') }}</h6>
                            </div>

                            {{-- Card 1: General Enquiries --}}
                            <div class="form-group row">
                                <label class="col-md-3 col-form-label font-weight-medium">
                                    <i class="las la-envelope mr-1 text-primary"></i> {{ __('Card 1 (General Email)') }}
                                </label>
                                <div class="col-md-4">
                                    <input
                                        type="text"
                                        name="general_email_subtitle"
                                        value="{{ $settings['general_email_subtitle'] ?? 'Please mail us at' }}"
                                        class="form-control form-control-sm"
                                        placeholder="{{ __('Subtitle: Please mail us at') }}"
                                    >
                                </div>
                                <div class="col-md-5">
                                    <input
                                        type="text"
                                        name="general_email_title"
                                        value="{{ $settings['general_email_title'] ?? 'For General Enquiries' }}"
                                        class="form-control form-control-sm"
                                        placeholder="{{ __('Title: For General Enquiries') }}"
                                    >
                                </div>
                            </div>

                            {{-- Card 2: Sales Enquiries --}}
                            <div class="form-group row">
                                <label class="col-md-3 col-form-label font-weight-medium">
                                    <i class="las la-envelope mr-1 text-primary"></i> {{ __('Card 2 (Sales Email)') }}
                                </label>
                                <div class="col-md-4">
                                    <input
                                        type="text"
                                        name="sales_email_subtitle"
                                        value="{{ $settings['sales_email_subtitle'] ?? 'Please mail us at' }}"
                                        class="form-control form-control-sm"
                                        placeholder="{{ __('Subtitle: Please mail us at') }}"
                                    >
                                </div>
                                <div class="col-md-5">
                                    <input
                                        type="text"
                                        name="sales_email_title"
                                        value="{{ $settings['sales_email_title'] ?? 'For Sales Enquiries' }}"
                                        class="form-control form-control-sm"
                                        placeholder="{{ __('Title: For Sales Enquiries') }}"
                                    >
                                </div>
                            </div>

                            {{-- Card 3: Phone Support --}}
                            <div class="form-group row mb-0">
                                <label class="col-md-3 col-form-label font-weight-medium">
                                    <i class="las la-phone mr-1 text-success"></i> {{ __('Card 3 (Phone)') }}
                                </label>
                                <div class="col-md-4">
                                    <input
                                        type="text"
                                        name="phone_subtitle"
                                        value="{{ $settings['phone_subtitle'] ?? 'Please Call us at' }}"
                                        class="form-control form-control-sm"
                                        placeholder="{{ __('Subtitle: Please Call us at') }}"
                                    >
                                </div>
                                <div class="col-md-5">
                                    <input
                                        type="text"
                                        name="phone_title"
                                        value="{{ $settings['phone_title'] ?? 'For General Enquiries' }}"
                                        class="form-control form-control-sm"
                                        placeholder="{{ __('Title: For General Enquiries') }}"
                                    >
                                </div>
                            </div>
                        </div>

                        {{-- ARABIC TAB --}}
                        <div class="tab-pane fade" id="contact-cards-tab-ar" role="tabpanel" aria-labelledby="contact-cards-ar-tab">
                            {{-- Arabic Section Heading --}}
                            <div class="form-group row">
                                <label class="col-md-3 col-form-label font-weight-medium">
                                    <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="11" class="mr-1" alt="AR">
                                    {{ __('Section Heading (Arabic)') }}
                                </label>
                                <div class="col-md-9">
                                    <input
                                        type="text"
                                        name="ar_info_title"
                                        value="{{ $settings['ar_info_title'] ?? 'تفضل بزيارتنا. نحن هنا لمساعدتك.' }}"
                                        class="form-control form-control-sm text-right"
                                        dir="rtl"
                                        placeholder="{{ __('Heading in Arabic') }}"
                                    >
                                </div>
                            </div>

                            {{-- Arabic Section Description --}}
                            <div class="form-group row">
                                <label class="col-md-3 col-form-label font-weight-medium">
                                    <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="11" class="mr-1" alt="AR">
                                    {{ __('Section Description (Arabic)') }}
                                </label>
                                <div class="col-md-9">
                                    <textarea
                                        name="ar_info_description"
                                        rows="3"
                                        class="form-control text-right"
                                        dir="rtl"
                                        placeholder="{{ __('Description in Arabic') }}"
                                    >{{ $settings['ar_info_description'] ?? 'تفضل بزيارة شركة أماكو للصناعات الخرسانية في منشأتنا الكائنة بالمنطقة الصناعية بميناء خليفة، أبوظبي. حدد موقعنا على الخريطة وتواصل مع فريقنا للاستفسارات التجارية ومناقشة المشاريع وتقديم الدعم.' }}</textarea>
                                </div>
                            </div>

                            <div class="border-top pt-3 my-3">
                                <h6 class="font-weight-bold text-dark mb-3">{{ __('Card Labels (Arabic)') }}</h6>
                            </div>

                            {{-- Card 1: General Enquiries (Arabic) --}}
                            <div class="form-group row">
                                <label class="col-md-3 col-form-label font-weight-medium">
                                    <i class="las la-envelope mr-1 text-primary"></i> {{ __('Card 1 (General Email)') }}
                                </label>
                                <div class="col-md-4">
                                    <input
                                        type="text"
                                        name="ar_general_email_subtitle"
                                        value="{{ $settings['ar_general_email_subtitle'] ?? 'راسلنا عبر البريد الإلكتروني' }}"
                                        class="form-control form-control-sm text-right"
                                        dir="rtl"
                                        placeholder="{{ __('Subtitle in Arabic') }}"
                                    >
                                </div>
                                <div class="col-md-5">
                                    <input
                                        type="text"
                                        name="ar_general_email_title"
                                        value="{{ $settings['ar_general_email_title'] ?? 'للاستفسارات العامة' }}"
                                        class="form-control form-control-sm text-right"
                                        dir="rtl"
                                        placeholder="{{ __('Title in Arabic') }}"
                                    >
                                </div>
                            </div>

                            {{-- Card 2: Sales Enquiries (Arabic) --}}
                            <div class="form-group row">
                                <label class="col-md-3 col-form-label font-weight-medium">
                                    <i class="las la-envelope mr-1 text-primary"></i> {{ __('Card 2 (Sales Email)') }}
                                </label>
                                <div class="col-md-4">
                                    <input
                                        type="text"
                                        name="ar_sales_email_subtitle"
                                        value="{{ $settings['ar_sales_email_subtitle'] ?? 'راسلنا عبر البريد الإلكتروني' }}"
                                        class="form-control form-control-sm text-right"
                                        dir="rtl"
                                        placeholder="{{ __('Subtitle in Arabic') }}"
                                    >
                                </div>
                                <div class="col-md-5">
                                    <input
                                        type="text"
                                        name="ar_sales_email_title"
                                        value="{{ $settings['ar_sales_email_title'] ?? 'لاستفسارات المبيعات' }}"
                                        class="form-control form-control-sm text-right"
                                        dir="rtl"
                                        placeholder="{{ __('Title in Arabic') }}"
                                    >
                                </div>
                            </div>

                            {{-- Card 3: Phone Support (Arabic) --}}
                            <div class="form-group row mb-0">
                                <label class="col-md-3 col-form-label font-weight-medium">
                                    <i class="las la-phone mr-1 text-success"></i> {{ __('Card 3 (Phone)') }}
                                </label>
                                <div class="col-md-4">
                                    <input
                                        type="text"
                                        name="ar_phone_subtitle"
                                        value="{{ $settings['ar_phone_subtitle'] ?? 'اتصل بنا على' }}"
                                        class="form-control form-control-sm text-right"
                                        dir="rtl"
                                        placeholder="{{ __('Subtitle in Arabic') }}"
                                    >
                                </div>
                                <div class="col-md-5">
                                    <input
                                        type="text"
                                        name="ar_phone_title"
                                        value="{{ $settings['ar_phone_title'] ?? 'للاستفسارات العامة' }}"
                                        class="form-control form-control-sm text-right"
                                        dir="rtl"
                                        placeholder="{{ __('Title in Arabic') }}"
                                    >
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            {{-- Shared Contact Values --}}
            <div class="card shadow-none border mb-0">
                <div class="card-header bg-light py-2 px-3">
                    <h6 class="mb-0 font-weight-bold text-dark">
                        <i class="las la-link mr-1 text-primary"></i> {{ __('Contact Information Details') }}
                    </h6>
                </div>
                <div class="card-body">
                    {{-- General Email --}}
                    <div class="form-group row">
                        <label class="col-md-3 col-form-label font-weight-medium">
                            {{ __('General Email Address') }}
                        </label>
                        <div class="col-md-9">
                            <input
                                type="email"
                                name="general_email"
                                value="{{ $settings['general_email'] ?? 'info@amacodubai.com' }}"
                                class="form-control form-control-sm"
                                placeholder="{{ __('e.g. info@amacodubai.com') }}"
                            >
                        </div>
                    </div>

                    {{-- Sales Email --}}
                    <div class="form-group row">
                        <label class="col-md-3 col-form-label font-weight-medium">
                            {{ __('Sales Email Address') }}
                        </label>
                        <div class="col-md-9">
                            <input
                                type="email"
                                name="sales_email"
                                value="{{ $settings['sales_email'] ?? 'sales@amacodubai.com' }}"
                                class="form-control form-control-sm"
                                placeholder="{{ __('e.g. sales@amacodubai.com') }}"
                            >
                        </div>
                    </div>

                    {{-- Phone Number --}}
                    <div class="form-group row mb-0">
                        <label class="col-md-3 col-form-label font-weight-medium">
                            {{ __('Phone Number') }}
                        </label>
                        <div class="col-md-9">
                            <input
                                type="text"
                                name="phone_number"
                                value="{{ $settings['phone_number'] ?? '+971 43 884 465' }}"
                                class="form-control form-control-sm"
                                placeholder="{{ __('e.g. +971 43 884 465') }}"
                            >
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    {{-- ============================================================
        4. MULTIPLE LOCATIONS DETAILS (DYNAMIC REPEATER)
    ============================================================ --}}
    <div class="card mb-4 shadow-sm border">
        <div class="card-header bg-light d-flex justify-content-between align-items-center flex-wrap">
            <div>
                <h5 class="mb-0 h6 font-weight-bold">
                    <i class="las la-city mr-1 text-primary"></i> {{ __('Multiple Locations Details (Offices & Factories)') }}
                </h5>
                <small class="text-muted">{{ __('Add and manage multiple locations with photo, bilingual title, address, phone and email') }}</small>
            </div>
            <button type="button" class="btn btn-sm btn-primary font-weight-bold" onclick="addNewLocationItem()">
                <i class="las la-plus mr-1"></i> {{ __('Add Location') }}
            </button>
        </div>

        <div class="card-body">

            <div id="dynamicLocationsContainer">
                @foreach ($locations as $index => $loc)
                    <div class="card location-item border mb-3 shadow-none" id="location-item-{{ $index }}">
                        <div class="card-header bg-soft-secondary py-2 d-flex justify-content-between align-items-center">
                            <span class="font-weight-bold text-dark location-number-title">
                                <i class="las la-map-marker-alt mr-1 text-danger"></i> {{ __('Location') }} #{{ $loop->iteration }}: {{ $loc['title'] ?? 'Branch / Office' }}
                            </span>
                            <button type="button" class="btn btn-sm btn-circle btn-soft-danger" onclick="removeLocationItem({{ $index }})" title="{{ __('Remove Location') }}">
                                <i class="las la-trash"></i>
                            </button>
                        </div>

                        <div class="card-body">
                            {{-- Location Photo --}}
                            <div class="form-group row">
                                <label class="col-md-3 col-form-label font-weight-medium">
                                    <i class="las la-image mr-1 text-primary"></i> {{ __('Location Image') }}
                                    <small class="d-block text-muted">{{ __('Photo of office/factory building') }}</small>
                                </label>
                                <div class="col-md-9">
                                    <div class="input-group" data-toggle="aizuploader" data-type="image">
                                        <div class="input-group-prepend">
                                            <div class="input-group-text bg-soft-secondary font-weight-medium">{{ __('Browse') }}</div>
                                        </div>
                                        <div class="form-control form-control-sm file-amount">{{ __('Choose File') }}</div>
                                        <input
                                            value="{{ $loc['image'] ?? '' }}"
                                            type="hidden"
                                            name="contact_locations[{{ $index }}][image]"
                                            class="selected-files"
                                        >
                                    </div>
                                    <div class="file-preview box sm"></div>
                                </div>
                            </div>

                            {{-- Language Switcher for this Location --}}
                            <div class="card mb-3 shadow-none border">
                                <div class="card-header p-2 bg-light">
                                    <ul class="nav nav-pills nav-fill w-100 page-lang-nav" role="tablist">
                                        <li class="nav-item">
                                            <a class="nav-link active" data-toggle="tab" href="#location-tab-en-{{ $index }}" role="tab">
                                                <img src="{{ static_asset('assets/img/flags/en.png') }}" height="12" class="mr-1" alt="EN">
                                                <span>{{ __('English Details') }}</span>
                                            </a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link" data-toggle="tab" href="#location-tab-ar-{{ $index }}" role="tab">
                                                <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="12" class="mr-1" alt="AR">
                                                <span>{{ __('Arabic Details') }}</span>
                                                @if(!empty($loc['ar_title']) || !empty($loc['ar_address']))
                                                    <span class="badge badge-success ml-1" style="font-size: 10px;">{{ __('Translated') }}</span>
                                                @endif
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>

                            {{-- Tab Contents for Location --}}
                            <div class="card shadow-none border mb-3">
                                <div class="card-body">
                                    <div class="tab-content">
                                        {{-- ENGLISH TAB --}}
                                        <div class="tab-pane fade show active" id="location-tab-en-{{ $index }}" role="tabpanel">
                                            {{-- English Title --}}
                                            <div class="form-group row">
                                                <label class="col-md-3 col-form-label font-weight-medium">
                                                    <img src="{{ static_asset('assets/img/flags/en.png') }}" height="11" class="mr-1" alt="EN">
                                                    {{ __('Location Name / Title') }}
                                                </label>
                                                <div class="col-md-9">
                                                    <input
                                                        type="text"
                                                        name="contact_locations[{{ $index }}][title]"
                                                        value="{{ $loc['title'] ?? '' }}"
                                                        class="form-control form-control-sm"
                                                        placeholder="{{ __('e.g. Amaco Investment Group Representative Office In Dubai') }}"
                                                    >
                                                </div>
                                            </div>

                                            {{-- English Address --}}
                                            <div class="form-group row mb-0">
                                                <label class="col-md-3 col-form-label font-weight-medium">
                                                    <img src="{{ static_asset('assets/img/flags/en.png') }}" height="11" class="mr-1" alt="EN">
                                                    {{ __('Full Address') }}
                                                </label>
                                                <div class="col-md-9">
                                                    <textarea
                                                        name="contact_locations[{{ $index }}][address]"
                                                        rows="2"
                                                        class="form-control"
                                                        placeholder="{{ __('Enter street, building, city...') }}"
                                                    >{{ $loc['address'] ?? '' }}</textarea>
                                                </div>
                                            </div>
                                        </div>

                                        {{-- ARABIC TAB --}}
                                        <div class="tab-pane fade" id="location-tab-ar-{{ $index }}" role="tabpanel">
                                            {{-- Arabic Title --}}
                                            <div class="form-group row">
                                                <label class="col-md-3 col-form-label font-weight-medium">
                                                    <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="11" class="mr-1" alt="AR">
                                                    {{ __('Location Name / Title (Arabic)') }}
                                                </label>
                                                <div class="col-md-9">
                                                    <input
                                                        type="text"
                                                        name="contact_locations[{{ $index }}][ar_title]"
                                                        value="{{ $loc['ar_title'] ?? '' }}"
                                                        class="form-control form-control-sm text-right"
                                                        dir="rtl"
                                                        placeholder="{{ __('Location title in Arabic') }}"
                                                    >
                                                </div>
                                            </div>

                                            {{-- Arabic Address --}}
                                            <div class="form-group row mb-0">
                                                <label class="col-md-3 col-form-label font-weight-medium">
                                                    <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="11" class="mr-1" alt="AR">
                                                    {{ __('Full Address (Arabic)') }}
                                                </label>
                                                <div class="col-md-9">
                                                    <textarea
                                                        name="contact_locations[{{ $index }}][ar_address]"
                                                        rows="2"
                                                        class="form-control text-right"
                                                        dir="rtl"
                                                        placeholder="{{ __('Address in Arabic') }}"
                                                    >{{ $loc['ar_address'] ?? '' }}</textarea>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Communication Details --}}
                            <div class="card shadow-none border mb-0">
                                <div class="card-body">
                                    <div class="form-row">
                                        {{-- Email --}}
                                        <div class="form-group col-md-6">
                                            <label class="font-weight-medium small">
                                                <i class="las la-envelope mr-1 text-primary"></i> {{ __('Email Address') }}
                                            </label>
                                            <input
                                                type="email"
                                                name="contact_locations[{{ $index }}][email]"
                                                value="{{ $loc['email'] ?? '' }}"
                                                class="form-control form-control-sm"
                                                placeholder="{{ __('e.g. info@hubtecdubai.com') }}"
                                            >
                                        </div>

                                        {{-- Phone --}}
                                        <div class="form-group col-md-6">
                                            <label class="font-weight-medium small">
                                                <i class="las la-phone mr-1 text-success"></i> {{ __('Phone Number') }}
                                            </label>
                                            <input
                                                type="text"
                                                name="contact_locations[{{ $index }}][phone]"
                                                value="{{ $loc['phone'] ?? '' }}"
                                                class="form-control form-control-sm"
                                                placeholder="{{ __('e.g. +97143884465') }}"
                                            >
                                        </div>
                                    </div>

                                    {{-- Google Map Share Link --}}
                                    <div class="form-group mb-0">
                                        <label class="font-weight-medium small">
                                            <i class="las la-map mr-1 text-info"></i> {{ __('Google Maps Link (Optional)') }}
                                        </label>
                                        <input
                                            type="url"
                                            name="contact_locations[{{ $index }}][map_url]"
                                            value="{{ $loc['map_url'] ?? '' }}"
                                            class="form-control form-control-sm"
                                            placeholder="https://maps.google.com/..."
                                        >
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                @endforeach
            </div>

            <div class="text-center mt-3">
                <button type="button" class="btn btn-soft-primary btn-sm" onclick="addNewLocationItem()">
                    <i class="las la-plus mr-1"></i> {{ __('Add Another Location') }}
                </button>
            </div>

        </div>
    </div>

    {{-- ============================================================
        5. SEO DETAILS SECTION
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
    var locationIndex = {{ count($locations) }};

    function updateLocationTitles() {
        $('#dynamicLocationsContainer .location-item').each(function(idx) {
            var num = idx + 1;
            $(this).find('.location-number-title').html(
                '<i class="las la-map-marker-alt mr-1 text-danger"></i> {{ __('Location') }} #' + num
            );
        });
    }

    function removeLocationItem(idx) {
        if ($('#dynamicLocationsContainer .location-item').length <= 1) {
            AIZ.plugins.notify('warning', '{{ __('At least one location is recommended.') }}');
            return;
        }
        $('#location-item-' + idx).fadeOut(250, function() {
            $(this).remove();
            updateLocationTitles();
        });
    }

    function addNewLocationItem() {
        var newIdx = locationIndex++;
        var count = $('#dynamicLocationsContainer .location-item').length + 1;

        var html = `
            <div class="card location-item border mb-3 shadow-none" id="location-item-${newIdx}" style="display:none;">
                <div class="card-header bg-soft-secondary py-2 d-flex justify-content-between align-items-center">
                    <span class="font-weight-bold text-dark location-number-title">
                        <i class="las la-map-marker-alt mr-1 text-danger"></i> {{ __('Location') }} #${count}
                    </span>
                    <button type="button" class="btn btn-sm btn-circle btn-soft-danger" onclick="removeLocationItem(${newIdx})" title="{{ __('Remove Location') }}">
                        <i class="las la-trash"></i>
                    </button>
                </div>

                <div class="card-body">
                    <div class="form-group row">
                        <label class="col-md-3 col-form-label font-weight-medium">
                            <i class="las la-image mr-1 text-primary"></i> {{ __('Location Image') }}
                            <small class="d-block text-muted">{{ __('Photo of office/factory building') }}</small>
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
                                    name="contact_locations[${newIdx}][image]"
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
                                    <a class="nav-link active" data-toggle="tab" href="#location-tab-en-${newIdx}" role="tab">
                                        <img src="{{ static_asset('assets/img/flags/en.png') }}" height="12" class="mr-1" alt="EN">
                                        <span>{{ __('English Details') }}</span>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a class="nav-link" data-toggle="tab" href="#location-tab-ar-${newIdx}" role="tab">
                                        <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="12" class="mr-1" alt="AR">
                                        <span>{{ __('Arabic Details') }}</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div class="card shadow-none border mb-3">
                        <div class="card-body">
                            <div class="tab-content">
                                <div class="tab-pane fade show active" id="location-tab-en-${newIdx}" role="tabpanel">
                                    <div class="form-group row">
                                        <label class="col-md-3 col-form-label font-weight-medium">
                                            <img src="{{ static_asset('assets/img/flags/en.png') }}" height="11" class="mr-1" alt="EN">
                                            {{ __('Location Name / Title') }}
                                        </label>
                                        <div class="col-md-9">
                                            <input
                                                type="text"
                                                name="contact_locations[${newIdx}][title]"
                                                value=""
                                                class="form-control form-control-sm"
                                                placeholder="{{ __('e.g. Amaco Office...') }}"
                                            >
                                        </div>
                                    </div>
                                    <div class="form-group row mb-0">
                                        <label class="col-md-3 col-form-label font-weight-medium">
                                            <img src="{{ static_asset('assets/img/flags/en.png') }}" height="11" class="mr-1" alt="EN">
                                            {{ __('Full Address') }}
                                        </label>
                                        <div class="col-md-9">
                                            <textarea
                                                name="contact_locations[${newIdx}][address]"
                                                rows="2"
                                                class="form-control"
                                                placeholder="{{ __('Enter street, building, city...') }}"
                                            ></textarea>
                                        </div>
                                    </div>
                                </div>

                                <div class="tab-pane fade" id="location-tab-ar-${newIdx}" role="tabpanel">
                                    <div class="form-group row">
                                        <label class="col-md-3 col-form-label font-weight-medium">
                                            <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="11" class="mr-1" alt="AR">
                                            {{ __('Location Name / Title (Arabic)') }}
                                        </label>
                                        <div class="col-md-9">
                                            <input
                                                type="text"
                                                name="contact_locations[${newIdx}][ar_title]"
                                                value=""
                                                class="form-control form-control-sm text-right"
                                                dir="rtl"
                                                placeholder="{{ __('Location title in Arabic') }}"
                                            >
                                        </div>
                                    </div>
                                    <div class="form-group row mb-0">
                                        <label class="col-md-3 col-form-label font-weight-medium">
                                            <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="11" class="mr-1" alt="AR">
                                            {{ __('Full Address (Arabic)') }}
                                        </label>
                                        <div class="col-md-9">
                                            <textarea
                                                name="contact_locations[${newIdx}][ar_address]"
                                                rows="2"
                                                class="form-control text-right"
                                                dir="rtl"
                                                placeholder="{{ __('Address in Arabic') }}"
                                            ></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card shadow-none border mb-0">
                        <div class="card-body">
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label class="font-weight-medium small">
                                        <i class="las la-envelope mr-1 text-primary"></i> {{ __('Email Address') }}
                                    </label>
                                    <input
                                        type="email"
                                        name="contact_locations[${newIdx}][email]"
                                        value=""
                                        class="form-control form-control-sm"
                                        placeholder="{{ __('e.g. info@domain.com') }}"
                                    >
                                </div>
                                <div class="form-group col-md-6">
                                    <label class="font-weight-medium small">
                                        <i class="las la-phone mr-1 text-success"></i> {{ __('Phone Number') }}
                                    </label>
                                    <input
                                        type="text"
                                        name="contact_locations[${newIdx}][phone]"
                                        value=""
                                        class="form-control form-control-sm"
                                        placeholder="{{ __('e.g. +971...') }}"
                                    >
                                </div>
                            </div>
                            <div class="form-group mb-0">
                                <label class="font-weight-medium small">
                                    <i class="las la-map mr-1 text-info"></i> {{ __('Google Maps Link (Optional)') }}
                                </label>
                                <input
                                    type="url"
                                    name="contact_locations[${newIdx}][map_url]"
                                    value=""
                                    class="form-control form-control-sm"
                                    placeholder="https://maps.google.com/..."
                                >
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        `;

        var $newElem = $(html);
        $('#dynamicLocationsContainer').append($newElem);
        $newElem.fadeIn(250);

        if (typeof AIZ !== 'undefined' && AIZ.uploader) {
            AIZ.uploader.initFor($newElem);
        }
        updateLocationTitles();
    }

    $(document).ready(function () {
        if (typeof AIZ !== 'undefined' && AIZ.uploader) {
            AIZ.uploader();
        }
    });
</script>
@endsection
