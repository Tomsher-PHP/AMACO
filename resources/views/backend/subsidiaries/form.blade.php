@php
    $data = $company->data ?? [];
    if (!is_array($data)) {
        $data = [];
    }

    $val = function (string $key, $default = null) use ($data, $company) {
        $oldVal = old($key);
        if (!is_null($oldVal)) {
            return $oldVal;
        }
        if (array_key_exists($key, $data)) {
            return $data[$key];
        }
        if (isset($company->$key) && !is_array($company->$key)) {
            return $company->$key;
        }
        return $default;
    };

    $bannerImageValue = old('banner_image', $data['banner_image'] ?? (is_numeric($company->banner_image) ? $company->banner_image : ''));
    $legacyBannerPath = (!is_numeric($company->banner_image) && !empty($company->banner_image)) ? $company->banner_image : null;

    // 2. Dynamic Points (Established, Location, Category, Concrete, Visit Website...)
    $points = old('points', $data['points'] ?? []);
    if (!is_array($points) || empty($points)) {
        $points = [
            ['label' => '', 'value' => '', 'ar_label' => '', 'ar_value' => '', 'url' => ''],
        ];
    }

    // 3. Dynamic Counters (10+ Completed Projects, 50M Million Block...)
    $counters = old('counters', $data['counters'] ?? ($company->highlights ?? []));
    if (!is_array($counters) || empty($counters)) {
        $counters = [
            ['icon' => '', 'count' => '', 'label' => '', 'ar_label' => ''],
        ];
    }

    // 6. Dynamic Goals Slider Cards (each with icon, title EN/AR, and multiple bullet items EN/AR)
    $goals = old('goals', $data['goals'] ?? []);
    if (!is_array($goals) || empty($goals)) {
        $goals = [
            [
                'icon' => '',
                'title' => '',
                'ar_title' => '',
                'items' => [
                    ['text' => '', 'ar_text' => ''],
                ],
            ],
        ];
    } else {
        $goals = collect($goals)->map(function ($goal) {
            if (empty($goal['items']) || !is_array($goal['items'])) {
                $goal['items'] = [['text' => '', 'ar_text' => '']];
            }
            return $goal;
        })->values()->all();
    }

    $selectedFaqCatId = old('faq_category_id', $data['faq_category_id'] ?? ($company->faq_category_id ?? ''));

    // 9. SEO Settings hydrated from old() -> $data['seo'] -> model columns
    $rawSeo = $data['seo'] ?? [];
    $seoKeys = [
        'meta_title', 'ar_meta_title',
        'meta_description', 'ar_meta_description',
        'keywords', 'ar_keywords',
        'og_title', 'ar_og_title',
        'og_description', 'ar_og_description',
        'twitter_title', 'ar_twitter_title',
        'twitter_description', 'ar_twitter_description',
        'meta_image',
    ];
    $seoSettings = [];
    foreach ($seoKeys as $seoKey) {
        $seoSettings[$seoKey] = old($seoKey, $rawSeo[$seoKey] ?? ($company->$seoKey ?? ''));
    }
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
    .sub-section-badge {
        background-color: #fdfaf2;
        color: #9e7f37;
        border: 1px solid rgba(189, 157, 84, 0.35);
        font-weight: 600;
        font-size: 11px;
        padding: 4px 10px;
        border-radius: 20px;
    }
</style>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger">
        <strong>{{ __('Please correct the following errors:') }}</strong>
        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ $action }}" method="POST" enctype="multipart/form-data">
    @csrf
    @if($httpMethod !== 'POST')
        @method($httpMethod)
    @endif

    {{-- ============================================================
        0. COMPANY IDENTITY & PUBLISHING SETTINGS
    ============================================================ --}}
    <div class="card mb-4 shadow-sm border">
        <div class="card-header bg-light d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-0 h6 font-weight-bold">
                    <i class="las la-building mr-1 text-primary"></i> {{ __('Company Identity & Publishing') }}
                </h5>
                <small class="text-muted">{{ __('Basic subsidiary identifier, URL slug, sort order and publish status') }}</small>
            </div>
            <span class="sub-section-badge">{{ __('Core Settings') }}</span>
        </div>

        <div class="card-body">
            {{-- Bilingual Company Name Tabs --}}
            <div class="card mb-3 shadow-none border">
                <div class="card-header p-2 bg-light">
                    <ul class="nav nav-pills nav-fill w-100 page-lang-nav" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" data-toggle="tab" href="#sub-identity-en" role="tab">
                                <img src="{{ static_asset('assets/img/flags/en.png') }}" height="12" class="mr-1" alt="EN">
                                <span>{{ __('English Content') }}</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#sub-identity-ar" role="tab">
                                <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="12" class="mr-1" alt="AR">
                                <span>{{ __('Arabic Content') }}</span>
                                @if(!empty($data['ar_name']))
                                    <span class="badge badge-success ml-1" style="font-size: 10px;">{{ __('Translated') }}</span>
                                @else
                                    <span class="badge badge-secondary ml-1" style="font-size: 10px;">{{ __('Optional') }}</span>
                                @endif
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="card shadow-none border mb-4">
                <div class="card-body">
                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="sub-identity-en" role="tabpanel">
                            <div class="form-group row mb-0">
                                <label class="col-md-3 col-form-label font-weight-medium">
                                    <img src="{{ static_asset('assets/img/flags/en.png') }}" height="11" class="mr-1" alt="EN">
                                    {{ __('Subsidiary Company Name') }} <span class="text-danger">*</span>
                                </label>
                                <div class="col-md-9">
                                    <input
                                        type="text"
                                        name="name"
                                        value="{{ old('name', $company->name) }}"
                                        class="form-control form-control-sm"
                                        required
                                        placeholder="{{ __('e.g. AMACO Concrete Industries LLC') }}"
                                    >
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="sub-identity-ar" role="tabpanel">
                            <div class="form-group row mb-0">
                                <label class="col-md-3 col-form-label font-weight-medium">
                                    <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="11" class="mr-1" alt="AR">
                                    {{ __('Subsidiary Company Name (Arabic)') }}
                                </label>
                                <div class="col-md-9">
                                    <input
                                        type="text"
                                        name="ar_name"
                                        value="{{ $val('ar_name') }}"
                                        class="form-control form-control-sm text-right"
                                        dir="rtl"
                                        placeholder="{{ __('Company name in Arabic') }}"
                                    >
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Shared Slug, Website, Status & Order --}}
            <div class="form-row">
                <div class="form-group col-md-6">
                    <label class="font-weight-medium small">{{ __('URL Slug') }}</label>
                    <input
                        type="text"
                        name="slug"
                        value="{{ old('slug', $company->slug) }}"
                        class="form-control form-control-sm"
                        placeholder="{{ __('Auto-generated from company name if empty') }}"
                    >
                    @if($company->exists)
                        <label class="mt-2 small text-muted mb-0 d-flex align-items-center">
                            <input type="checkbox" name="regenerate_slug" value="1" class="mr-1">
                            {{ __('Regenerate slug from updated company name') }}
                        </label>
                    @endif
                </div>

                <div class="form-group col-md-6">
                    <label class="font-weight-medium small">{{ __('External Website URL (Optional)') }}</label>
                    <input
                        type="url"
                        name="website_url"
                        value="{{ old('website_url', $company->website_url) }}"
                        class="form-control form-control-sm"
                        placeholder="https://www.example.com"
                    >
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-md-6">
                    <label class="font-weight-medium small">{{ __('Publish Status') }} <span class="text-danger">*</span></label>
                    <select name="status" class="form-control form-control-sm" required>
                        <option value="published" @selected(old('status', $company->status ?: 'published') === 'published')>{{ __('Published') }}</option>
                        <option value="draft" @selected(old('status', $company->status) === 'draft')>{{ __('Draft') }}</option>
                    </select>
                </div>

                <div class="form-group col-md-6">
                    <label class="font-weight-medium small">{{ __('Sort Order') }}</label>
                    <input
                        type="number"
                        name="sort_order"
                        min="0"
                        value="{{ old('sort_order', $company->sort_order ?? 0) }}"
                        class="form-control form-control-sm"
                    >
                    <small class="text-muted">{{ __('Lower numbers appear first.') }}</small>
                </div>
            </div>

            <div class="form-group row mb-0">
                <label class="col-md-3 col-form-label font-weight-medium">
                    {{ __('Company Image') }}
                    <small class="d-block text-muted">{{ __('Used for cards & listings (e.g. Home, Header Drawer, Shares & Investment)') }}</small>
                </label>
                <div class="col-md-9">
                    <div class="input-group" data-toggle="aizuploader" data-type="image">
                        <div class="input-group-prepend">
                            <div class="input-group-text bg-soft-secondary font-weight-medium">{{ __('Browse') }}</div>
                        </div>
                        <div class="form-control form-control-sm file-amount">{{ __('Choose File') }}</div>
                        <input type="hidden" name="image" value="{{ $val('image') }}" class="selected-files">
                    </div>
                    <div class="file-preview box sm"></div>
                </div>
            </div>
        </div>
    </div>

    {{-- ============================================================
        1. BANNER & COMPANY PROFILE SECTION (IMAGE 1)
    ============================================================ --}}
    <div class="card mb-4 shadow-sm border">
        <div class="card-header bg-light d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-0 h6 font-weight-bold">
                    <i class="las la-image mr-1 text-primary"></i> {{ __('1. Banner, Logo & Company Profile') }}
                </h5>
                <small class="text-muted">{{ __('Hero heading, background banner image, company logo and downloadable company profile PDF') }}</small>
            </div>
            <span class="sub-section-badge">{{ __('Section 1') }}</span>
        </div>

        <div class="card-body">
            <div class="card mb-3 shadow-none border">
                <div class="card-header p-2 bg-light">
                    <ul class="nav nav-pills nav-fill w-100 page-lang-nav" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" data-toggle="tab" href="#sub-banner-en" role="tab">
                                <img src="{{ static_asset('assets/img/flags/en.png') }}" height="12" class="mr-1" alt="EN">
                                <span>{{ __('English Content') }}</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#sub-banner-ar" role="tab">
                                <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="12" class="mr-1" alt="AR">
                                <span>{{ __('Arabic Content') }}</span>
                                @if(!empty($data['ar_banner_heading']))
                                    <span class="badge badge-success ml-1" style="font-size: 10px;">{{ __('Translated') }}</span>
                                @else
                                    <span class="badge badge-secondary ml-1" style="font-size: 10px;">{{ __('Optional') }}</span>
                                @endif
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="card shadow-none border mb-4">
                <div class="card-body">
                    <div class="tab-content">
                        {{-- ENGLISH --}}
                        <div class="tab-pane fade show active" id="sub-banner-en" role="tabpanel">
                            <div class="form-group row">
                                <label class="col-md-3 col-form-label font-weight-medium">
                                    <img src="{{ static_asset('assets/img/flags/en.png') }}" height="11" class="mr-1" alt="EN">
                                    {{ __('Banner Heading') }}
                                </label>
                                <div class="col-md-9">
                                    <input
                                        type="text"
                                        name="banner_heading"
                                        value="{{ $val('banner_heading') }}"
                                        class="form-control form-control-sm"
                                        placeholder="{{ __('e.g. AMACO CONCRETE INDUSTRIES') }}"
                                    >
                                </div>
                            </div>

                            <div class="form-group row mb-0">
                                <label class="col-md-3 col-form-label font-weight-medium">
                                    <img src="{{ static_asset('assets/img/flags/en.png') }}" height="11" class="mr-1" alt="EN">
                                    {{ __('Profile Button Label') }}
                                </label>
                                <div class="col-md-9">
                                    <input
                                        type="text"
                                        name="profile_button_text"
                                        value="{{ $val('profile_button_text', 'DOWNLOAD COMPANY PROFILE') }}"
                                        class="form-control form-control-sm"
                                        placeholder="{{ __('e.g. DOWNLOAD COMPANY PROFILE') }}"
                                    >
                                </div>
                            </div>
                        </div>

                        {{-- ARABIC --}}
                        <div class="tab-pane fade" id="sub-banner-ar" role="tabpanel">
                            <div class="form-group row">
                                <label class="col-md-3 col-form-label font-weight-medium">
                                    <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="11" class="mr-1" alt="AR">
                                    {{ __('Banner Heading (Arabic)') }}
                                </label>
                                <div class="col-md-9">
                                    <input
                                        type="text"
                                        name="ar_banner_heading"
                                        value="{{ $val('ar_banner_heading') }}"
                                        class="form-control form-control-sm text-right"
                                        dir="rtl"
                                        placeholder="{{ __('Banner heading in Arabic') }}"
                                    >
                                </div>
                            </div>

                            <div class="form-group row mb-0">
                                <label class="col-md-3 col-form-label font-weight-medium">
                                    <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="11" class="mr-1" alt="AR">
                                    {{ __('Profile Button Label (Arabic)') }}
                                </label>
                                <div class="col-md-9">
                                    <input
                                        type="text"
                                        name="ar_profile_button_text"
                                        value="{{ $val('ar_profile_button_text', 'تحميل ملف الشركة') }}"
                                        class="form-control form-control-sm text-right"
                                        dir="rtl"
                                        placeholder="{{ __('Profile button label in Arabic') }}"
                                    >
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Banner Media, Company Logo & Profile File --}}
            <div class="card shadow-none border mb-0">
                <div class="card-header bg-light py-2">
                    <h6 class="mb-0 font-weight-bold">{{ __('Banner Media, Logo & Profile Document') }}</h6>
                </div>
                <div class="card-body">
                    {{-- Desktop Banner Image --}}
                    <div class="form-group row">
                        <label class="col-md-3 col-form-label font-weight-medium">
                            <i class="las la-desktop mr-1 text-primary"></i> {{ __('Desktop Banner Image') }}
                            <small class="d-block text-muted">{{ __('Recommended: 1920x600 px') }}</small>
                        </label>
                        <div class="col-md-9">
                            <div class="input-group" data-toggle="aizuploader" data-type="image">
                                <div class="input-group-prepend">
                                    <div class="input-group-text bg-soft-secondary font-weight-medium">{{ __('Browse') }}</div>
                                </div>
                                <div class="form-control form-control-sm file-amount">{{ __('Choose File') }}</div>
                                <input type="hidden" name="banner_image" class="selected-files" value="{{ $bannerImageValue }}">
                            </div>
                            <div class="file-preview box sm"></div>
                            @if($legacyBannerPath)
                                <div class="mt-2">
                                    <img src="{{ asset('storage/' . $legacyBannerPath) }}" alt="Legacy banner" style="max-height: 70px;" class="rounded border">
                                    <small class="text-muted d-block">{{ __('Legacy banner image shown above; select via Browse to replace.') }}</small>
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- Mobile Banner Image --}}
                    <div class="form-group row">
                        <label class="col-md-3 col-form-label font-weight-medium">
                            <i class="las la-mobile mr-1 text-success"></i> {{ __('Mobile Banner Image') }}
                            <small class="d-block text-muted">{{ __('Recommended: 768x500 px') }}</small>
                        </label>
                        <div class="col-md-9">
                            <div class="input-group" data-toggle="aizuploader" data-type="image">
                                <div class="input-group-prepend">
                                    <div class="input-group-text bg-soft-secondary font-weight-medium">{{ __('Browse') }}</div>
                                </div>
                                <div class="form-control form-control-sm file-amount">{{ __('Choose File') }}</div>
                                <input type="hidden" name="banner_mobile_image" class="selected-files" value="{{ $val('banner_mobile_image', '') }}">
                            </div>
                            <div class="file-preview box sm"></div>
                        </div>
                    </div>

                    {{-- Company Logo --}}
                    <div class="form-group row">
                        <label class="col-md-3 col-form-label font-weight-medium">
                            <i class="las la-copyright mr-1 text-warning"></i> {{ __('Company Logo') }}
                            <small class="d-block text-muted">{{ __('White/light logo shown on banner') }}</small>
                        </label>
                        <div class="col-md-9">
                            <div class="input-group" data-toggle="aizuploader" data-type="image">
                                <div class="input-group-prepend">
                                    <div class="input-group-text bg-soft-secondary font-weight-medium">{{ __('Browse') }}</div>
                                </div>
                                <div class="form-control form-control-sm file-amount">{{ __('Choose File') }}</div>
                                <input type="hidden" name="company_logo" class="selected-files" value="{{ $val('company_logo', '') }}">
                            </div>
                            <div class="file-preview box sm"></div>
                        </div>
                    </div>

                    {{-- Download Company Profile (PDF / Document) --}}
                    <div class="form-group row mb-0">
                        <label class="col-md-3 col-form-label font-weight-medium">
                            <i class="las la-file-pdf mr-1 text-danger"></i> {{ __('Company Profile Document') }}
                            <small class="d-block text-muted">{{ __('PDF, DOC or DOCX file for Download Company Profile') }}</small>
                        </label>
                        <div class="col-md-9">
                            <div class="input-group" data-toggle="aizuploader" data-type="document">
                                <div class="input-group-prepend">
                                    <div class="input-group-text bg-soft-secondary font-weight-medium">{{ __('Browse') }}</div>
                                </div>
                                <div class="form-control form-control-sm file-amount">{{ __('Choose File') }}</div>
                                <input type="hidden" name="profile_document" class="selected-files" value="{{ $val('profile_document', '') }}">
                            </div>
                            <div class="file-preview box sm"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ============================================================
        2. OVERVIEW, ISO BADGES & DYNAMIC POINTS (IMAGE 2)
    ============================================================ --}}
    <div class="card mb-4 shadow-sm border">
        <div class="card-header bg-light d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-0 h6 font-weight-bold">
                    <i class="las la-align-left mr-1 text-primary"></i> {{ __('2. Overview, Certifications & Specification Points') }}
                </h5>
                <small class="text-muted">{{ __('Tagline, heading, ISO certification logos, overview text and dynamic key-value points') }}</small>
            </div>
            <span class="sub-section-badge">{{ __('Section 2') }}</span>
        </div>

        <div class="card-body">
            <div class="card mb-3 shadow-none border">
                <div class="card-header p-2 bg-light">
                    <ul class="nav nav-pills nav-fill w-100 page-lang-nav" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" data-toggle="tab" href="#sub-overview-en" role="tab">
                                <img src="{{ static_asset('assets/img/flags/en.png') }}" height="12" class="mr-1" alt="EN">
                                <span>{{ __('English Content') }}</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#sub-overview-ar" role="tab">
                                <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="12" class="mr-1" alt="AR">
                                <span>{{ __('Arabic Content') }}</span>
                                @if(!empty($data['ar_overview_heading']) || !empty($data['ar_overview']))
                                    <span class="badge badge-success ml-1" style="font-size: 10px;">{{ __('Translated') }}</span>
                                @else
                                    <span class="badge badge-secondary ml-1" style="font-size: 10px;">{{ __('Optional') }}</span>
                                @endif
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="card shadow-none border mb-4">
                <div class="card-body">
                    <div class="tab-content">
                        {{-- ENGLISH --}}
                        <div class="tab-pane fade show active" id="sub-overview-en" role="tabpanel">
                            <div class="form-group row">
                                <label class="col-md-3 col-form-label font-weight-medium">
                                    <img src="{{ static_asset('assets/img/flags/en.png') }}" height="11" class="mr-1" alt="EN">
                                    {{ __('Section Tagline / Eyebrow') }}
                                </label>
                                <div class="col-md-9">
                                    <input
                                        type="text"
                                        name="tagline"
                                        value="{{ $val('tagline', 'OUR COMPANIES') }}"
                                        class="form-control form-control-sm"
                                        placeholder="{{ __('e.g. OUR COMPANIES') }}"
                                    >
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-md-3 col-form-label font-weight-medium">
                                    <img src="{{ static_asset('assets/img/flags/en.png') }}" height="11" class="mr-1" alt="EN">
                                    {{ __('Overview Heading') }}
                                </label>
                                <div class="col-md-9">
                                    <input
                                        type="text"
                                        name="overview_heading"
                                        value="{{ $val('overview_heading') }}"
                                        class="form-control form-control-sm"
                                        placeholder="{{ __('e.g. Strength In Every Pour, Excellence In Every Build.') }}"
                                    >
                                </div>
                            </div>

                            <div class="form-group row mb-0">
                                <label class="col-md-3 col-form-label font-weight-medium">
                                    <img src="{{ static_asset('assets/img/flags/en.png') }}" height="11" class="mr-1" alt="EN">
                                    {{ __('Overview Description') }}
                                </label>
                                <div class="col-md-9">
                                    <textarea
                                        name="overview"
                                        rows="4"
                                        class="form-control"
                                        placeholder="{{ __('Write company overview paragraphs...') }}"
                                    >{{ $val('overview') }}</textarea>
                                </div>
                            </div>
                        </div>

                        {{-- ARABIC --}}
                        <div class="tab-pane fade" id="sub-overview-ar" role="tabpanel">
                            <div class="form-group row">
                                <label class="col-md-3 col-form-label font-weight-medium">
                                    <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="11" class="mr-1" alt="AR">
                                    {{ __('Section Tagline (Arabic)') }}
                                </label>
                                <div class="col-md-9">
                                    <input
                                        type="text"
                                        name="ar_tagline"
                                        value="{{ $val('ar_tagline', 'شركاتنا') }}"
                                        class="form-control form-control-sm text-right"
                                        dir="rtl"
                                        placeholder="{{ __('Tagline in Arabic') }}"
                                    >
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-md-3 col-form-label font-weight-medium">
                                    <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="11" class="mr-1" alt="AR">
                                    {{ __('Overview Heading (Arabic)') }}
                                </label>
                                <div class="col-md-9">
                                    <input
                                        type="text"
                                        name="ar_overview_heading"
                                        value="{{ $val('ar_overview_heading') }}"
                                        class="form-control form-control-sm text-right"
                                        dir="rtl"
                                        placeholder="{{ __('Overview heading in Arabic') }}"
                                    >
                                </div>
                            </div>

                            <div class="form-group row mb-0">
                                <label class="col-md-3 col-form-label font-weight-medium">
                                    <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="11" class="mr-1" alt="AR">
                                    {{ __('Overview Description (Arabic)') }}
                                </label>
                                <div class="col-md-9">
                                    <textarea
                                        name="ar_overview"
                                        rows="4"
                                        class="form-control text-right"
                                        dir="rtl"
                                        placeholder="{{ __('Overview description in Arabic...') }}"
                                    >{{ $val('ar_overview') }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ISO / Certification Badges --}}
            <div class="card shadow-none border mb-4">
                <div class="card-body">
                    <div class="form-group row mb-0">
                        <label class="col-md-3 col-form-label font-weight-medium">
                            <i class="las la-certificate mr-1 text-primary"></i> {{ __('ISO / Certification Logos') }}
                            <small class="d-block text-muted">{{ __('Select one or multiple ISO/quality badge images') }}</small>
                        </label>
                        <div class="col-md-9">
                            <div class="input-group" data-toggle="aizuploader" data-type="image" data-multiple="true">
                                <div class="input-group-prepend">
                                    <div class="input-group-text bg-soft-secondary font-weight-medium">{{ __('Browse') }}</div>
                                </div>
                                <div class="form-control form-control-sm file-amount">{{ __('Choose Files') }}</div>
                                <input type="hidden" name="iso_images" class="selected-files" value="{{ $val('iso_images', '') }}">
                            </div>
                            <div class="file-preview box sm"></div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Dynamic Points Repeater (ESTABLISHED, LOCATION, CATEGORY, CONCRETE, VISIT WEBSITE) --}}
            <div class="card shadow-none border mb-0">
                <div class="card-header bg-light d-flex justify-content-between align-items-center py-2 px-3">
                    <div>
                        <h6 class="mb-0 font-weight-bold text-dark">
                            <i class="las la-list-ul mr-1 text-primary"></i> {{ __('Company Key Points / Specifications') }}
                        </h6>
                        <small class="text-muted">{{ __('Dynamic rows such as Established, Location, Category, Concrete, Visit Website, etc.') }}</small>
                    </div>
                    <button type="button" class="btn btn-xs btn-primary font-weight-bold" onclick="addNewPointItem()">
                        <i class="las la-plus mr-1"></i> {{ __('Add Point') }}
                    </button>
                </div>

                <div class="card-body p-3">
                    <div id="dynamicPointsContainer">
                        @foreach($points as $pIndex => $point)
                            <div class="card border mb-3 point-item-card shadow-none" data-point-index="{{ $pIndex }}">
                                <div class="card-header bg-soft-secondary py-2 px-3 d-flex justify-content-between align-items-center">
                                    <div class="d-flex align-items-center">
                                        <span class="badge badge-primary mr-2 point-number-badge">#{{ $loop->iteration }}</span>
                                        <span class="font-weight-bold text-dark point-display-title">
                                            {{ !empty($point['label']) ? $point['label'] : __('Specification Point') }}
                                            @if(!empty($point['value']))
                                                <span class="text-muted font-weight-normal ml-1">— {{ $point['value'] }}</span>
                                            @endif
                                        </span>
                                    </div>
                                    <button type="button" class="btn btn-xs btn-outline-danger" onclick="removePointItem(this)" title="{{ __('Remove Point') }}">
                                        <i class="las la-trash"></i> {{ __('Remove') }}
                                    </button>
                                </div>

                                <div class="card-body p-3">
                                    <div class="form-row">
                                        <div class="form-group col-md-3">
                                            <label class="small font-weight-medium mb-1">
                                                <img src="{{ static_asset('assets/img/flags/en.png') }}" height="10" class="mr-1" alt="EN">
                                                {{ __('Label (EN)') }}
                                            </label>
                                            <input
                                                type="text"
                                                name="points[{{ $pIndex }}][label]"
                                                value="{{ $point['label'] ?? '' }}"
                                                class="form-control form-control-sm point-label-input"
                                                placeholder="{{ __('e.g. ESTABLISHED') }}"
                                                oninput="updatePointHeaderTitle(this)"
                                            >
                                        </div>
                                        <div class="form-group col-md-3">
                                            <label class="small font-weight-medium mb-1">
                                                <img src="{{ static_asset('assets/img/flags/en.png') }}" height="10" class="mr-1" alt="EN">
                                                {{ __('Value (EN)') }}
                                            </label>
                                            <input
                                                type="text"
                                                name="points[{{ $pIndex }}][value]"
                                                value="{{ $point['value'] ?? '' }}"
                                                class="form-control form-control-sm point-value-input"
                                                placeholder="{{ __('e.g. 2021 / Abu Dhabi, UAE') }}"
                                                oninput="updatePointHeaderTitle(this)"
                                            >
                                        </div>
                                        <div class="form-group col-md-3">
                                            <label class="small font-weight-medium mb-1">
                                                <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="10" class="mr-1" alt="AR">
                                                {{ __('Label (AR)') }}
                                            </label>
                                            <input
                                                type="text"
                                                name="points[{{ $pIndex }}][ar_label]"
                                                value="{{ $point['ar_label'] ?? '' }}"
                                                class="form-control form-control-sm text-right"
                                                dir="rtl"
                                                placeholder="{{ __('Arabic label') }}"
                                            >
                                        </div>
                                        <div class="form-group col-md-3">
                                            <label class="small font-weight-medium mb-1">
                                                <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="10" class="mr-1" alt="AR">
                                                {{ __('Value (AR)') }}
                                            </label>
                                            <input
                                                type="text"
                                                name="points[{{ $pIndex }}][ar_value]"
                                                value="{{ $point['ar_value'] ?? '' }}"
                                                class="form-control form-control-sm text-right"
                                                dir="rtl"
                                                placeholder="{{ __('Arabic value') }}"
                                            >
                                        </div>
                                    </div>
                                    <div class="form-group mb-0">
                                        <label class="small font-weight-medium mb-1">
                                            <i class="las la-link mr-1 text-info"></i> {{ __('Optional Link URL (For Visit Website row)') }}
                                        </label>
                                        <input
                                            type="text"
                                            name="points[{{ $pIndex }}][url]"
                                            value="{{ $point['url'] ?? '' }}"
                                            class="form-control form-control-sm"
                                            placeholder="{{ __('e.g. https://www.example.com') }}"
                                        >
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
        3. COUNTERS / STATISTICS SECTION (IMAGE 3)
    ============================================================ --}}
    <div class="card mb-4 shadow-sm border">
        <div class="card-header bg-light d-flex justify-content-between align-items-center flex-wrap">
            <div>
                <h5 class="mb-0 h6 font-weight-bold">
                    <i class="las la-sort-numeric-up mr-1 text-primary"></i> {{ __('3. Statistics & Key Counters Section') }}
                </h5>
                <small class="text-muted">{{ __('Add multiple statistics cards with icon, metric value (e.g. 10+, 50M) and bilingual label') }}</small>
            </div>
            <div class="d-flex align-items-center">
                <span class="sub-section-badge mr-2">{{ __('Section 3') }}</span>
                <button type="button" class="btn btn-sm btn-primary font-weight-bold" onclick="addNewCounterItem()">
                    <i class="las la-plus mr-1"></i> {{ __('Add Counter') }}
                </button>
            </div>
        </div>

        <div class="card-body">
            <div id="dynamicCountersContainer">
                @foreach($counters as $cIndex => $counter)
                    <div class="card border mb-3 counter-item-card shadow-none" data-counter-index="{{ $cIndex }}">
                        <div class="card-header bg-soft-secondary py-2 px-3 d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center">
                                <span class="badge badge-primary mr-2 counter-number-badge">#{{ $loop->iteration }}</span>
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
                            <div class="row align-items-start">
                                {{-- Counter Icon --}}
                                <div class="col-lg-3 col-md-12 mb-3 mb-lg-0">
                                    <label class="form-label font-weight-medium small mb-1">
                                        <i class="las la-icons mr-1 text-primary"></i> {{ __('Counter Icon') }}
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

                                {{-- Count Value --}}
                                <div class="col-lg-3 col-md-4 mb-2 mb-lg-0">
                                    <label class="form-label font-weight-medium small mb-1">
                                        {{ __('Count / Metric Value') }}
                                    </label>
                                    <input
                                        type="text"
                                        name="counters[{{ $cIndex }}][count]"
                                        value="{{ $counter['count'] ?? '' }}"
                                        class="form-control form-control-sm counter-value-input"
                                        placeholder="{{ __('e.g. 10+, 50M') }}"
                                        oninput="updateCounterHeaderTitle(this)"
                                    >
                                    <small class="text-muted">{{ __('Include suffix like + or M') }}</small>
                                </div>

                                {{-- English Label --}}
                                <div class="col-lg-3 col-md-4 mb-2 mb-lg-0">
                                    <label class="form-label font-weight-medium small mb-1">
                                        <img src="{{ static_asset('assets/img/flags/en.png') }}" height="10" class="mr-1" alt="EN">
                                        {{ __('Label (English)') }}
                                    </label>
                                    <input
                                        type="text"
                                        name="counters[{{ $cIndex }}][label]"
                                        value="{{ $counter['label'] ?? '' }}"
                                        class="form-control form-control-sm counter-label-input"
                                        placeholder="{{ __('e.g. Completed Projects') }}"
                                        oninput="updateCounterHeaderTitle(this)"
                                    >
                                </div>

                                {{-- Arabic Label --}}
                                <div class="col-lg-3 col-md-4 mb-0">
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

    {{-- ============================================================
        4. GALLERY IMAGES SECTION (IMAGE 4)
    ============================================================ --}}
    <div class="card mb-4 shadow-sm border">
        <div class="card-header bg-light d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-0 h6 font-weight-bold">
                    <i class="las la-images mr-1 text-primary"></i> {{ __('4. Gallery Images Section') }}
                </h5>
                <small class="text-muted">{{ __('Multiple facility, operations and project showcase images') }}</small>
            </div>
            <span class="sub-section-badge">{{ __('Section 4') }}</span>
        </div>

        <div class="card-body">
            <div class="form-group row mb-0">
                <label class="col-md-3 col-form-label font-weight-medium">
                    <i class="las la-photo-video mr-1 text-primary"></i> {{ __('Gallery Photos') }}
                    <small class="d-block text-muted">{{ __('Select multiple images for the horizontal showcase') }}</small>
                </label>
                <div class="col-md-9">
                    <div class="input-group" data-toggle="aizuploader" data-type="image" data-multiple="true">
                        <div class="input-group-prepend">
                            <div class="input-group-text bg-soft-secondary font-weight-medium">{{ __('Browse') }}</div>
                        </div>
                        <div class="form-control form-control-sm file-amount">{{ __('Choose Files') }}</div>
                        <input
                            type="hidden"
                            name="gallery_images"
                            class="selected-files"
                            value="{{ $val('gallery_images', '') }}"
                        >
                    </div>
                    <div class="file-preview box sm"></div>
                </div>
            </div>
        </div>
    </div>

    {{-- ============================================================
        5. SERVICES / PRODUCT OFFERINGS SECTION TITLE & DESCRIPTION (IMAGE 5)
    ============================================================ --}}
    <div class="card mb-4 shadow-sm border">
        <div class="card-header bg-light d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-0 h6 font-weight-bold">
                    <i class="las la-concierge-bell mr-1 text-primary"></i> {{ __('5. Scope of Services & Product Offerings') }}
                </h5>
                <small class="text-muted">{{ __('Section heading and introductory description displayed above services/offerings') }}</small>
            </div>
            <span class="sub-section-badge">{{ __('Section 5') }}</span>
        </div>

        <div class="card-body">
            <div class="card mb-3 shadow-none border">
                <div class="card-header p-2 bg-light">
                    <ul class="nav nav-pills nav-fill w-100 page-lang-nav" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" data-toggle="tab" href="#sub-services-en" role="tab">
                                <img src="{{ static_asset('assets/img/flags/en.png') }}" height="12" class="mr-1" alt="EN">
                                <span>{{ __('English Content') }}</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#sub-services-ar" role="tab">
                                <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="12" class="mr-1" alt="AR">
                                <span>{{ __('Arabic Content') }}</span>
                                @if(!empty($data['ar_services_title']) || !empty($data['ar_services_description']))
                                    <span class="badge badge-success ml-1" style="font-size: 10px;">{{ __('Translated') }}</span>
                                @else
                                    <span class="badge badge-secondary ml-1" style="font-size: 10px;">{{ __('Optional') }}</span>
                                @endif
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="card shadow-none border mb-0">
                <div class="card-body">
                    <div class="tab-content">
                        {{-- ENGLISH --}}
                        <div class="tab-pane fade show active" id="sub-services-en" role="tabpanel">
                            <div class="form-group row">
                                <label class="col-md-3 col-form-label font-weight-medium">
                                    <img src="{{ static_asset('assets/img/flags/en.png') }}" height="11" class="mr-1" alt="EN">
                                    {{ __('Section Title') }}
                                </label>
                                <div class="col-md-9">
                                    <input
                                        type="text"
                                        name="services_title"
                                        value="{{ $val('services_title') }}"
                                        class="form-control form-control-sm"
                                        placeholder="{{ __('e.g. AMACO Concrete Industries LLC: Scope of Services and Product Offerings') }}"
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
                                        name="services_description"
                                        rows="4"
                                        class="form-control"
                                        placeholder="{{ __('Describe the company scope of services and product offerings...') }}"
                                    >{{ $val('services_description') }}</textarea>
                                </div>
                            </div>
                        </div>

                        {{-- ARABIC --}}
                        <div class="tab-pane fade" id="sub-services-ar" role="tabpanel">
                            <div class="form-group row">
                                <label class="col-md-3 col-form-label font-weight-medium">
                                    <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="11" class="mr-1" alt="AR">
                                    {{ __('Section Title (Arabic)') }}
                                </label>
                                <div class="col-md-9">
                                    <input
                                        type="text"
                                        name="ar_services_title"
                                        value="{{ $val('ar_services_title') }}"
                                        class="form-control form-control-sm text-right"
                                        dir="rtl"
                                        placeholder="{{ __('Services section title in Arabic') }}"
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
                                        name="ar_services_description"
                                        rows="4"
                                        class="form-control text-right"
                                        dir="rtl"
                                        placeholder="{{ __('Services section description in Arabic...') }}"
                                    >{{ $val('ar_services_description') }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ============================================================
        6. GOALS / PILLARS SLIDER SECTION (IMAGE 6)
    ============================================================ --}}
    <div class="card mb-4 shadow-sm border">
        <div class="card-header bg-light d-flex justify-content-between align-items-center flex-wrap">
            <div>
                <h5 class="mb-0 h6 font-weight-bold">
                    <i class="las la-bullseye mr-1 text-primary"></i> {{ __('6. Goals / Slider Content Cards Section') }}
                </h5>
                <small class="text-muted">{{ __('Section heading and multiple slider cards, each with icon, title and dynamic bullet points') }}</small>
            </div>
            <div class="d-flex align-items-center">
                <span class="sub-section-badge mr-2">{{ __('Section 6') }}</span>
                <button type="button" class="btn btn-sm btn-primary font-weight-bold" onclick="addNewGoalCard()">
                    <i class="las la-plus mr-1"></i> {{ __('Add Slider Card') }}
                </button>
            </div>
        </div>

        <div class="card-body">
            {{-- Section Heading EN / AR --}}
            <div class="card mb-3 shadow-none border">
                <div class="card-header p-2 bg-light">
                    <ul class="nav nav-pills nav-fill w-100 page-lang-nav" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" data-toggle="tab" href="#sub-goals-heading-en" role="tab">
                                <img src="{{ static_asset('assets/img/flags/en.png') }}" height="12" class="mr-1" alt="EN">
                                <span>{{ __('English Section Heading') }}</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#sub-goals-heading-ar" role="tab">
                                <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="12" class="mr-1" alt="AR">
                                <span>{{ __('Arabic Section Heading') }}</span>
                                @if(!empty($data['ar_goals_title']))
                                    <span class="badge badge-success ml-1" style="font-size: 10px;">{{ __('Translated') }}</span>
                                @else
                                    <span class="badge badge-secondary ml-1" style="font-size: 10px;">{{ __('Optional') }}</span>
                                @endif
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="card shadow-none border mb-4">
                <div class="card-body">
                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="sub-goals-heading-en" role="tabpanel">
                            <div class="form-group row mb-0">
                                <label class="col-md-3 col-form-label font-weight-medium">
                                    <img src="{{ static_asset('assets/img/flags/en.png') }}" height="11" class="mr-1" alt="EN">
                                    {{ __('Section Title') }}
                                </label>
                                <div class="col-md-9">
                                    <input
                                        type="text"
                                        name="goals_title"
                                        value="{{ $val('goals_title', 'Our Goals: Driving Innovation, Quality & Sustainable Growth') }}"
                                        class="form-control form-control-sm"
                                        placeholder="{{ __('e.g. Our Goals: Driving Innovation, Quality & Sustainable Growth') }}"
                                    >
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="sub-goals-heading-ar" role="tabpanel">
                            <div class="form-group row mb-0">
                                <label class="col-md-3 col-form-label font-weight-medium">
                                    <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="11" class="mr-1" alt="AR">
                                    {{ __('Section Title (Arabic)') }}
                                </label>
                                <div class="col-md-9">
                                    <input
                                        type="text"
                                        name="ar_goals_title"
                                        value="{{ $val('ar_goals_title') }}"
                                        class="form-control form-control-sm text-right"
                                        dir="rtl"
                                        placeholder="{{ __('Goals section title in Arabic') }}"
                                    >
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Dynamic Slider Cards Repeater --}}
            <div id="dynamicGoalsContainer">
                @foreach($goals as $gIndex => $goal)
                    <div class="card border mb-3 goal-item-card shadow-none" data-goal-index="{{ $gIndex }}">
                        <div class="card-header bg-soft-secondary py-2 px-3 d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center">
                                <span class="badge badge-primary mr-2 goal-number-badge">#{{ $loop->iteration }}</span>
                                <span class="font-weight-bold text-dark goal-display-title">
                                    {{ !empty($goal['title']) ? $goal['title'] : __('Slider Card') }}
                                </span>
                            </div>
                            <button type="button" class="btn btn-xs btn-outline-danger" onclick="removeGoalCard(this)" title="{{ __('Remove Slider Card') }}">
                                <i class="las la-trash"></i> {{ __('Remove Card') }}
                            </button>
                        </div>

                        <div class="card-body p-3">
                            <div class="row mb-3">
                                {{-- Card Icon --}}
                                <div class="col-lg-4 mb-3 mb-lg-0">
                                    <label class="form-label font-weight-medium small mb-1">
                                        <i class="las la-icons mr-1 text-primary"></i> {{ __('Card Icon / Image') }}
                                    </label>
                                    <div class="input-group" data-toggle="aizuploader" data-type="image">
                                        <div class="input-group-prepend">
                                            <div class="input-group-text bg-soft-secondary font-weight-medium">{{ __('Browse') }}</div>
                                        </div>
                                        <div class="form-control form-control-sm file-amount">{{ __('Choose File') }}</div>
                                        <input
                                            type="hidden"
                                            name="goals[{{ $gIndex }}][icon]"
                                            value="{{ $goal['icon'] ?? '' }}"
                                            class="selected-files"
                                        >
                                    </div>
                                    <div class="file-preview box sm"></div>
                                </div>

                                {{-- Card Title EN --}}
                                <div class="col-lg-4 mb-3 mb-lg-0">
                                    <label class="form-label font-weight-medium small mb-1">
                                        <img src="{{ static_asset('assets/img/flags/en.png') }}" height="10" class="mr-1" alt="EN">
                                        {{ __('Card Title (English)') }}
                                    </label>
                                    <input
                                        type="text"
                                        name="goals[{{ $gIndex }}][title]"
                                        value="{{ $goal['title'] ?? '' }}"
                                        class="form-control form-control-sm goal-title-input"
                                        placeholder="{{ __('e.g. Excellence in product quality') }}"
                                        oninput="updateGoalHeaderTitle(this)"
                                    >
                                </div>

                                {{-- Card Title AR --}}
                                <div class="col-lg-4">
                                    <label class="form-label font-weight-medium small mb-1">
                                        <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="10" class="mr-1" alt="AR">
                                        {{ __('Card Title (Arabic)') }}
                                    </label>
                                    <input
                                        type="text"
                                        name="goals[{{ $gIndex }}][ar_title]"
                                        value="{{ $goal['ar_title'] ?? '' }}"
                                        class="form-control form-control-sm text-right"
                                        dir="rtl"
                                        placeholder="{{ __('Card title in Arabic') }}"
                                    >
                                </div>
                            </div>

                            {{-- Bullet Points Sub-Repeater inside Goal Card --}}
                            <div class="border-top pt-3">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="font-weight-bold small text-dark">
                                        <i class="las la-check-circle mr-1 text-primary"></i> {{ __('Bullet Points / Description Lines') }}
                                    </span>
                                    <button type="button" class="btn btn-xs btn-soft-primary font-weight-bold" onclick="addGoalBulletPoint(this)">
                                        <i class="las la-plus mr-1"></i> {{ __('Add Bullet Point') }}
                                    </button>
                                </div>

                                <div class="goal-points-container">
                                    @foreach($goal['items'] as $bIndex => $bPoint)
                                        <div class="form-row align-items-start mb-2 goal-bullet-row">
                                            <div class="col-md-5 mb-1 mb-md-0">
                                                <textarea
                                                    name="goals[{{ $gIndex }}][items][{{ $bIndex }}][text]"
                                                    rows="2"
                                                    class="form-control"
                                                    placeholder="{{ __('Bullet point text (English)...') }}"
                                                >{{ $bPoint['text'] ?? '' }}</textarea>
                                            </div>
                                            <div class="col-md-6 mb-1 mb-md-0">
                                                <textarea
                                                    name="goals[{{ $gIndex }}][items][{{ $bIndex }}][ar_text]"
                                                    rows="2"
                                                    class="form-control text-right"
                                                    dir="rtl"
                                                    placeholder="{{ __('Bullet point text (Arabic)...') }}"
                                                >{{ $bPoint['ar_text'] ?? '' }}</textarea>
                                            </div>
                                            <div class="col-md-1 text-right">
                                                <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeGoalBulletPoint(this)" title="{{ __('Remove Bullet Point') }}">
                                                    <i class="las la-times"></i>
                                                </button>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- ============================================================
        7. CONTACT & ENQUIRY FORM SECTION (IMAGE 7)
    ============================================================ --}}
    <div class="card mb-4 shadow-sm border">
        <div class="card-header bg-light d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-0 h6 font-weight-bold">
                    <i class="las la-envelope-open-text mr-1 text-primary"></i> {{ __('7. Contact Details, Map & Enquiry Form Section') }}
                </h5>
                <small class="text-muted">{{ __('Floating address/contact card, background map link, gold form heading/CTA, and social channels') }}</small>
            </div>
            <span class="sub-section-badge">{{ __('Section 7') }}</span>
        </div>

        <div class="card-body">
            {{-- Language Switcher Tabs for Contact & Form Labels --}}
            <div class="card mb-3 shadow-none border">
                <div class="card-header p-2 bg-light">
                    <ul class="nav nav-pills nav-fill w-100 page-lang-nav" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" data-toggle="tab" href="#sub-contact-en" role="tab">
                                <img src="{{ static_asset('assets/img/flags/en.png') }}" height="12" class="mr-1" alt="EN">
                                <span>{{ __('English Labels & Headings') }}</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#sub-contact-ar" role="tab">
                                <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="12" class="mr-1" alt="AR">
                                <span>{{ __('Arabic Labels & Headings') }}</span>
                                @if(!empty($data['ar_form_heading']) || !empty($data['ar_contact_address']))
                                    <span class="badge badge-success ml-1" style="font-size: 10px;">{{ __('Translated') }}</span>
                                @else
                                    <span class="badge badge-secondary ml-1" style="font-size: 10px;">{{ __('Optional') }}</span>
                                @endif
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="card shadow-none border mb-4">
                <div class="card-body">
                    <div class="tab-content">
                        {{-- ENGLISH --}}
                        <div class="tab-pane fade show active" id="sub-contact-en" role="tabpanel">
                            <div class="form-group row">
                                <label class="col-md-3 col-form-label font-weight-medium">
                                    <img src="{{ static_asset('assets/img/flags/en.png') }}" height="11" class="mr-1" alt="EN">
                                    {{ __('Form Heading') }}
                                </label>
                                <div class="col-md-9">
                                    <input
                                        type="text"
                                        name="form_heading"
                                        value="{{ $val('form_heading', 'To Get In Touch With Us Please Call Or Email Us') }}"
                                        class="form-control form-control-sm"
                                        placeholder="{{ __('e.g. To Get In Touch With Us Please Call Or Email Us') }}"
                                    >
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-md-3 col-form-label font-weight-medium">
                                    <img src="{{ static_asset('assets/img/flags/en.png') }}" height="11" class="mr-1" alt="EN">
                                    {{ __('Submit Button Text') }}
                                </label>
                                <div class="col-md-9">
                                    <input
                                        type="text"
                                        name="form_button_text"
                                        value="{{ $val('form_button_text', 'START A CONVERSATION') }}"
                                        class="form-control form-control-sm"
                                        placeholder="{{ __('e.g. START A CONVERSATION') }}"
                                    >
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-md-3 col-form-label font-weight-medium">
                                    <img src="{{ static_asset('assets/img/flags/en.png') }}" height="11" class="mr-1" alt="EN">
                                    {{ __('Contact Card Subtitles') }}
                                </label>
                                <div class="col-md-3 mb-2 mb-md-0">
                                    <input
                                        type="text"
                                        name="contact_email_subtitle"
                                        value="{{ $val('contact_email_subtitle', 'Please mail us at') }}"
                                        class="form-control form-control-sm"
                                        placeholder="{{ __('Please mail us at') }}"
                                    >
                                </div>
                                <div class="col-md-3 mb-2 mb-md-0">
                                    <input
                                        type="text"
                                        name="contact_phone_subtitle"
                                        value="{{ $val('contact_phone_subtitle', 'Call us at') }}"
                                        class="form-control form-control-sm"
                                        placeholder="{{ __('Call us at') }}"
                                    >
                                </div>
                                <div class="col-md-3">
                                    <input
                                        type="text"
                                        name="contact_address_subtitle"
                                        value="{{ $val('contact_address_subtitle', 'Address') }}"
                                        class="form-control form-control-sm"
                                        placeholder="{{ __('Address') }}"
                                    >
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-md-3 col-form-label font-weight-medium">
                                    <img src="{{ static_asset('assets/img/flags/en.png') }}" height="11" class="mr-1" alt="EN">
                                    {{ __('Address Text') }}
                                </label>
                                <div class="col-md-9">
                                    <textarea
                                        name="contact_address"
                                        rows="2"
                                        class="form-control"
                                        placeholder="{{ __('e.g. abu dhabi - kizad industrial zone') }}"
                                    >{{ $val('contact_address') }}</textarea>
                                </div>
                            </div>

                            <div class="form-group row mb-0">
                                <label class="col-md-3 col-form-label font-weight-medium">
                                    <img src="{{ static_asset('assets/img/flags/en.png') }}" height="11" class="mr-1" alt="EN">
                                    {{ __('Social Section Heading') }}
                                </label>
                                <div class="col-md-9">
                                    <input
                                        type="text"
                                        name="social_heading"
                                        value="{{ $val('social_heading', 'CONNECT WITH US') }}"
                                        class="form-control form-control-sm"
                                        placeholder="{{ __('e.g. CONNECT WITH US') }}"
                                    >
                                </div>
                            </div>
                        </div>

                        {{-- ARABIC --}}
                        <div class="tab-pane fade" id="sub-contact-ar" role="tabpanel">
                            <div class="form-group row">
                                <label class="col-md-3 col-form-label font-weight-medium">
                                    <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="11" class="mr-1" alt="AR">
                                    {{ __('Form Heading (Arabic)') }}
                                </label>
                                <div class="col-md-9">
                                    <input
                                        type="text"
                                        name="ar_form_heading"
                                        value="{{ $val('ar_form_heading') }}"
                                        class="form-control form-control-sm text-right"
                                        dir="rtl"
                                        placeholder="{{ __('Form heading in Arabic') }}"
                                    >
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-md-3 col-form-label font-weight-medium">
                                    <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="11" class="mr-1" alt="AR">
                                    {{ __('Submit Button Text (Arabic)') }}
                                </label>
                                <div class="col-md-9">
                                    <input
                                        type="text"
                                        name="ar_form_button_text"
                                        value="{{ $val('ar_form_button_text', 'ابدأ المحادثة') }}"
                                        class="form-control form-control-sm text-right"
                                        dir="rtl"
                                        placeholder="{{ __('Submit button text in Arabic') }}"
                                    >
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-md-3 col-form-label font-weight-medium">
                                    <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="11" class="mr-1" alt="AR">
                                    {{ __('Contact Card Subtitles (Arabic)') }}
                                </label>
                                <div class="col-md-3 mb-2 mb-md-0">
                                    <input
                                        type="text"
                                        name="ar_contact_email_subtitle"
                                        value="{{ $val('ar_contact_email_subtitle', 'راسلنا عبر البريد الإلكتروني') }}"
                                        class="form-control form-control-sm text-right"
                                        dir="rtl"
                                        placeholder="{{ __('Email subtitle in Arabic') }}"
                                    >
                                </div>
                                <div class="col-md-3 mb-2 mb-md-0">
                                    <input
                                        type="text"
                                        name="ar_contact_phone_subtitle"
                                        value="{{ $val('ar_contact_phone_subtitle', 'اتصل بنا على') }}"
                                        class="form-control form-control-sm text-right"
                                        dir="rtl"
                                        placeholder="{{ __('Phone subtitle in Arabic') }}"
                                    >
                                </div>
                                <div class="col-md-3">
                                    <input
                                        type="text"
                                        name="ar_contact_address_subtitle"
                                        value="{{ $val('ar_contact_address_subtitle', 'العنوان') }}"
                                        class="form-control form-control-sm text-right"
                                        dir="rtl"
                                        placeholder="{{ __('Address subtitle in Arabic') }}"
                                    >
                                </div>
                            </div>

                            <div class="form-group row">
                                <label class="col-md-3 col-form-label font-weight-medium">
                                    <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="11" class="mr-1" alt="AR">
                                    {{ __('Address Text (Arabic)') }}
                                </label>
                                <div class="col-md-9">
                                    <textarea
                                        name="ar_contact_address"
                                        rows="2"
                                        class="form-control text-right"
                                        dir="rtl"
                                        placeholder="{{ __('Address in Arabic...') }}"
                                    >{{ $val('ar_contact_address') }}</textarea>
                                </div>
                            </div>

                            <div class="form-group row mb-0">
                                <label class="col-md-3 col-form-label font-weight-medium">
                                    <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="11" class="mr-1" alt="AR">
                                    {{ __('Social Section Heading (Arabic)') }}
                                </label>
                                <div class="col-md-9">
                                    <input
                                        type="text"
                                        name="ar_social_heading"
                                        value="{{ $val('ar_social_heading', 'تواصل معنا') }}"
                                        class="form-control form-control-sm text-right"
                                        dir="rtl"
                                        placeholder="{{ __('Social heading in Arabic') }}"
                                    >
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Contact Values, Map URL, Enquiry Settings & Social URLs --}}
            <div class="card shadow-none border mb-0">
                <div class="card-header bg-light py-2 px-3">
                    <h6 class="mb-0 font-weight-bold text-dark">
                        <i class="las la-map-marked-alt mr-1 text-primary"></i> {{ __('Shared Contact Details, Map & Social Links') }}
                    </h6>
                </div>
                <div class="card-body">
                    <div class="form-row">
                        <div class="form-group col-md-4">
                            <label class="small font-weight-medium"><i class="las la-envelope mr-1 text-primary"></i> {{ __('Display Email Address') }}</label>
                            <input
                                type="text"
                                name="contact_email"
                                value="{{ $val('contact_email') }}"
                                class="form-control form-control-sm"
                                placeholder="{{ __('e.g. info@amacodubai.com') }}"
                            >
                        </div>

                        <div class="form-group col-md-4">
                            <label class="small font-weight-medium"><i class="las la-phone mr-1 text-success"></i> {{ __('Display Phone Number') }}</label>
                            <input
                                type="text"
                                name="contact_phone"
                                value="{{ $val('contact_phone') }}"
                                class="form-control form-control-sm"
                                placeholder="{{ __('e.g. +971 02 246 7356') }}"
                            >
                        </div>

                        <div class="form-group col-md-4">
                            <label class="small font-weight-medium"><i class="las la-inbox mr-1 text-info"></i> {{ __('Enquiry Notification Email') }}</label>
                            <input
                                type="email"
                                name="enquiry_email"
                                value="{{ old('enquiry_email', $company->enquiry_email) }}"
                                class="form-control form-control-sm"
                                placeholder="{{ __('Defaults to Display Email if empty') }}"
                            >
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="small font-weight-medium"><i class="las la-map mr-1 text-danger"></i> {{ __('Google Map Embed URL / Location Link') }}</label>
                        <input
                            type="text"
                            name="map_url"
                            value="{{ $val('map_url') }}"
                            class="form-control form-control-sm"
                            placeholder="{{ __('https://www.google.com/maps/embed?pb=... or https://maps.google.com/...') }}"
                        >
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-3">
                            <label class="small font-weight-medium"><i class="lab la-instagram mr-1 text-danger"></i> {{ __('Instagram URL') }}</label>
                            <input type="text" name="instagram_url" value="{{ $val('instagram_url') }}" class="form-control form-control-sm" placeholder="https://instagram.com/...">
                        </div>
                        <div class="form-group col-md-3">
                            <label class="small font-weight-medium"><i class="lab la-linkedin-in mr-1 text-primary"></i> {{ __('LinkedIn URL') }}</label>
                            <input type="text" name="linkedin_url" value="{{ $val('linkedin_url') }}" class="form-control form-control-sm" placeholder="https://linkedin.com/...">
                        </div>
                        <div class="form-group col-md-3">
                            <label class="small font-weight-medium"><i class="lab la-facebook-f mr-1 text-primary"></i> {{ __('Facebook URL') }}</label>
                            <input type="text" name="facebook_url" value="{{ $val('facebook_url') }}" class="form-control form-control-sm" placeholder="https://facebook.com/...">
                        </div>
                        <div class="form-group col-md-3">
                            <label class="small font-weight-medium"><i class="lab la-twitter mr-1 text-info"></i> {{ __('X / Twitter URL') }}</label>
                            <input type="text" name="twitter_url" value="{{ $val('twitter_url') }}" class="form-control form-control-sm" placeholder="https://x.com/...">
                        </div>
                    </div>

                    <div class="border-top pt-3 mt-1">
                        <label class="mb-0 d-inline-flex align-items-center cursor-pointer">
                            <input type="hidden" name="enquiry_enabled" value="0">
                            <input
                                type="checkbox"
                                name="enquiry_enabled"
                                value="1"
                                class="mr-2"
                                @checked(old('enquiry_enabled', $company->exists ? $company->enquiry_enabled : true))
                            >
                            <span class="font-weight-medium">{{ __('Enable Contact / Enquiry Form on Subsidiary Page') }}</span>
                        </label>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ============================================================
        8. FAQ SECTION WITH CATEGORY SELECTION (IMAGE 8)
    ============================================================ --}}
    <div class="card mb-4 shadow-sm border">
        <div class="card-header bg-light d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-0 h6 font-weight-bold">
                    <i class="las la-question-circle mr-1 text-primary"></i> {{ __('8. FAQ Section') }}
                </h5>
                <small class="text-muted">{{ __('Frequently Asked Questions title and linked FAQ category selection') }}</small>
            </div>
            <span class="sub-section-badge">{{ __('Section 8') }}</span>
        </div>

        <div class="card-body">
            <div class="card mb-3 shadow-none border">
                <div class="card-header p-2 bg-light">
                    <ul class="nav nav-pills nav-fill w-100 page-lang-nav" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" data-toggle="tab" href="#sub-faq-en" role="tab">
                                <img src="{{ static_asset('assets/img/flags/en.png') }}" height="12" class="mr-1" alt="EN">
                                <span>{{ __('English Content') }}</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="tab" href="#sub-faq-ar" role="tab">
                                <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="12" class="mr-1" alt="AR">
                                <span>{{ __('Arabic Content') }}</span>
                                @if(!empty($data['ar_faq_title']))
                                    <span class="badge badge-success ml-1" style="font-size: 10px;">{{ __('Translated') }}</span>
                                @else
                                    <span class="badge badge-secondary ml-1" style="font-size: 10px;">{{ __('Optional') }}</span>
                                @endif
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="card shadow-none border mb-4">
                <div class="card-body">
                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="sub-faq-en" role="tabpanel">
                            <div class="form-group row mb-0">
                                <label class="col-md-3 col-form-label font-weight-medium">
                                    <img src="{{ static_asset('assets/img/flags/en.png') }}" height="11" class="mr-1" alt="EN">
                                    {{ __('FAQ Section Heading') }}
                                </label>
                                <div class="col-md-9">
                                    <input
                                        type="text"
                                        name="faq_title"
                                        value="{{ $val('faq_title', 'Frequently Asked Questions') }}"
                                        class="form-control form-control-sm"
                                        placeholder="{{ __('e.g. Frequently Asked Questions') }}"
                                    >
                                </div>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="sub-faq-ar" role="tabpanel">
                            <div class="form-group row mb-0">
                                <label class="col-md-3 col-form-label font-weight-medium">
                                    <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="11" class="mr-1" alt="AR">
                                    {{ __('FAQ Section Heading (Arabic)') }}
                                </label>
                                <div class="col-md-9">
                                    <input
                                        type="text"
                                        name="ar_faq_title"
                                        value="{{ $val('ar_faq_title', 'الأسئلة الشائعة') }}"
                                        class="form-control form-control-sm text-right"
                                        dir="rtl"
                                        placeholder="{{ __('FAQ heading in Arabic') }}"
                                    >
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card shadow-none border mb-0">
                <div class="card-body">
                    <div class="form-group row mb-0">
                        <label class="col-md-3 col-form-label font-weight-medium">
                            <i class="las la-folder-open mr-1 text-primary"></i> {{ __('FAQ Category') }}
                            <small class="d-block text-muted">{{ __('Questions from the selected category will appear on this subsidiary page') }}</small>
                        </label>
                        <div class="col-md-9">
                            <select
                                name="faq_category_id"
                                class="form-control aiz-selectpicker"
                                data-live-search="true"
                                title="{{ __('Select FAQ Category...') }}"
                            >
                                <option value="" @selected(empty($selectedFaqCatId))>{{ __('No FAQ Category Selected') }}</option>
                                @foreach($faqCategories ?? [] as $category)
                                    <option
                                        value="{{ $category->id }}"
                                        @selected((string) $selectedFaqCatId === (string) $category->id)
                                    >
                                        {{ $category->name }} ({{ $category->faqs_count ?? $category->faqs->count() }} {{ __('Questions') }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ============================================================
        9. SEO & SOCIAL META CONFIGURATION
    ============================================================ --}}
    @include('backend.inc.page_seo', ['settings' => $seoSettings])

    {{-- ============================================================
        SAVE BAR
    ============================================================ --}}
    <div class="card shadow-sm border">
        <div class="card-body d-flex justify-content-between align-items-center">
            <a href="{{ route('subsidiaries.index') }}" class="btn btn-light">
                <i class="las la-arrow-left mr-1"></i> {{ __('Back to List') }}
            </a>
            <button type="submit" class="btn btn-primary px-4">
                <i class="las la-save mr-1"></i> {{ $company->exists ? __('Update Subsidiary Company') : __('Create Subsidiary Company') }}
            </button>
        </div>
    </div>
</form>
