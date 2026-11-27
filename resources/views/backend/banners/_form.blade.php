@php
    $banner = $banner ?? null;
    $enTranslation = $banner && $banner->banner_translations ? $banner->banner_translations->where('lang', 'en')->first() : null;
    $arTranslation = $banner && $banner->banner_translations ? $banner->banner_translations->where('lang', 'ar')->first() : null;

    $hasArabicError = $errors->hasAny(['ar_title', 'ar_sub_title', 'ar_description', 'ar_btn_text', 'ar_banner', 'ar_mobile_banner', 'ar_vimeo_url', 'ar_mobile_vimeo_url']);
    $activeTab = $hasArabicError || (isset($lang) && $lang === 'ar') ? 'ar' : 'en';
    $currentBannerType = old('banner_type', $banner->banner_type ?? 'image');
@endphp

<style>
    #bannerLangTabs .nav-link {
        color: #495057;
        background-color: #ffffff;
        border: 1px solid #dee2e6;
        border-radius: 4px;
        margin: 0 4px;
        font-weight: 600;
        transition: all 0.2s ease-in-out;
    }

    #bannerLangTabs .nav-link:hover {
        color: #bd9d54;
        border-color: #bd9d54;
        background-color: #fdfaf2;
    }

    #bannerLangTabs .nav-link.active {
        background-color: #bd9d54 !important;
        border-color: #bd9d54 !important;
        color: #ffffff !important;
        box-shadow: 0 2px 5px rgba(189, 157, 84, 0.35);
    }

    #banner-tab-ar input[type="text"],
    #banner-tab-ar textarea {
        direction: rtl !important;
        text-align: right !important;
    }
</style>

<div class="row">
    <div class="col-lg-10 mx-auto">

        {{-- Language Switcher Tabs --}}
        <div class="card mb-3 shadow-none border">
            <div class="card-header p-2 bg-light">
                <ul class="nav nav-pills nav-fill w-100" id="bannerLangTabs" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link {{ $activeTab === 'en' ? 'active' : '' }}" id="en-tab" data-toggle="tab" href="#banner-tab-en" role="tab" aria-controls="banner-tab-en" aria-selected="{{ $activeTab === 'en' ? 'true' : 'false' }}">
                            <img src="{{ static_asset('assets/img/flags/en.png') }}" height="12" class="mr-1" alt="EN">
                            <span>{{ __('English Content') }}</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ $activeTab === 'ar' ? 'active' : '' }}" id="ar-tab" data-toggle="tab" href="#banner-tab-ar" role="tab" aria-controls="banner-tab-ar" aria-selected="{{ $activeTab === 'ar' ? 'true' : 'false' }}">
                            <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="12" class="mr-1" alt="AR">
                            <span>{{ __('Arabic Content') }}</span>
                            
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        {{-- Language Tab Content (Translatable Text) --}}
        <div class="card shadow-none border mb-3">
            <div class="card-body">
                <div class="tab-content" id="bannerTabContent">

                    {{-- ENGLISH TAB --}}
                    <div class="tab-pane fade {{ $activeTab === 'en' ? 'show active' : '' }}" id="banner-tab-en" role="tabpanel" aria-labelledby="en-tab">
                        <div class="form-group row">
                            <label class="col-md-3 col-form-label font-weight-medium">
                                <img src="{{ static_asset('assets/img/flags/en.png') }}" height="11" class="mr-1" alt="EN">
                                {{ __('Title') }}
                            </label>
                            <div class="col-md-9">
                                <input
                                    type="text"
                                    placeholder="{{ __('Enter banner title') }}"
                                    value="{{ old('title', $enTranslation ? $enTranslation->title : ($banner->title ?? '')) }}"
                                    id="title"
                                    name="title"
                                    class="form-control form-control-sm"
                                >
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-md-3 col-form-label font-weight-medium">
                                <img src="{{ static_asset('assets/img/flags/en.png') }}" height="11" class="mr-1" alt="EN">
                                {{ __('Subtitle') }}
                            </label>
                            <div class="col-md-9">
                                <input
                                    type="text"
                                    placeholder="{{ __('Enter banner subtitle') }}"
                                    value="{{ old('sub_title', $enTranslation ? $enTranslation->sub_title : ($banner->sub_title ?? '')) }}"
                                    id="sub_title"
                                    name="sub_title"
                                    class="form-control form-control-sm"
                                >
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-md-3 col-form-label font-weight-medium">
                                <img src="{{ static_asset('assets/img/flags/en.png') }}" height="11" class="mr-1" alt="EN">
                                {{ __('Description') }}
                            </label>
                            <div class="col-md-9">
                                <textarea
                                    placeholder="{{ __('Enter banner description') }}"
                                    rows="3"
                                    id="description"
                                    name="description"
                                    class="form-control"
                                >{{ old('description', $enTranslation ? $enTranslation->description : ($banner->description ?? '')) }}</textarea>
                                @error('description')
                                    <small class="text-danger d-block">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-md-3 col-form-label font-weight-medium">
                                <img src="{{ static_asset('assets/img/flags/en.png') }}" height="11" class="mr-1" alt="EN">
                                {{ __('Button Text') }}
                            </label>
                            <div class="col-md-9">
                                <input
                                    type="text"
                                    placeholder="{{ __('e.g. Learn More, Explore Services') }}"
                                    value="{{ old('btn_text', $enTranslation ? $enTranslation->btn_text : ($banner->btn_text ?? '')) }}"
                                    id="btn_text"
                                    name="btn_text"
                                    class="form-control form-control-sm"
                                >
                            </div>
                        </div>
                    </div>

                    {{-- ARABIC TAB --}}
                    <div class="tab-pane fade {{ $activeTab === 'ar' ? 'show active' : '' }}" id="banner-tab-ar" role="tabpanel" aria-labelledby="ar-tab">
                        <div class="alert alert-soft-info py-2 small mb-3">
                            <i class="las la-info-circle mr-1"></i>
                            {{ __('Arabic fields automatically display Right-to-Left (RTL). If left empty, English text is used as fallback.') }}
                        </div>

                        <div class="form-group row">
                            <label class="col-md-3 col-form-label font-weight-medium">
                                <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="11" class="mr-1" alt="AR">
                                {{ __('Title') }}
                            </label>
                            <div class="col-md-9">
                                <input
                                    type="text"
                                    value="{{ old('ar_title', $arTranslation ? $arTranslation->title : '') }}"
                                    id="ar_title"
                                    name="ar_title"
                                    class="form-control form-control-sm text-right"
                                    dir="rtl"
                                >
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-md-3 col-form-label font-weight-medium">
                                <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="11" class="mr-1" alt="AR">
                                {{ __('Subtitle') }}
                            </label>
                            <div class="col-md-9">
                                <input
                                    type="text"
                                    value="{{ old('ar_sub_title', $arTranslation ? $arTranslation->sub_title : '') }}"
                                    id="ar_sub_title"
                                    name="ar_sub_title"
                                    class="form-control form-control-sm text-right"
                                    dir="rtl"
                                >
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-md-3 col-form-label font-weight-medium">
                                <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="11" class="mr-1" alt="AR">
                                {{ __('Description') }}
                            </label>
                            <div class="col-md-9">
                                <textarea
                                    rows="3"
                                    id="ar_description"
                                    name="ar_description"
                                    class="form-control text-right"
                                    dir="rtl"
                                >{{ old('ar_description', $arTranslation ? $arTranslation->description : '') }}</textarea>
                                @error('ar_description')
                                    <small class="text-danger d-block">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group row">
                            <label class="col-md-3 col-form-label font-weight-medium">
                                <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="11" class="mr-1" alt="AR">
                                {{ __('Button Text') }}
                            </label>
                            <div class="col-md-9">
                                <input
                                    type="text"
                                    value="{{ old('ar_btn_text', $arTranslation ? $arTranslation->btn_text : '') }}"
                                    id="ar_btn_text"
                                    name="ar_btn_text"
                                    class="form-control form-control-sm text-right"
                                    dir="rtl"
                                >
                            </div>
                        </div>

                        {{-- Optional Arabic Graphic / Video Overrides --}}
                        <div class="border-top pt-3 mt-3">
                            <span class="font-weight-bold text-muted small d-block mb-3">
                                <i class="las la-photo-video mr-1"></i> {{ __('Arabic Media Overrides (Optional)') }}
                            </span>

                            {{-- Arabic Image Overrides --}}
                            <div id="arImageField" class="{{ $currentBannerType === 'video' ? 'd-none' : '' }}">
                                {{-- Arabic Desktop Image --}}
                                <div class="form-group row">
                                    <label class="col-md-3 col-form-label font-weight-medium">
                                        <i class="las la-desktop mr-1 text-primary"></i>
                                        {{ __('Arabic Desktop Image') }}
                                    </label>
                                    <div class="col-md-9">
                                        <div class="input-group" data-toggle="aizuploader" data-type="image">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text bg-soft-secondary font-weight-medium">{{ __('Browse') }}</div>
                                            </div>
                                            <div class="form-control form-control-sm file-amount">{{ __('Choose File') }}</div>
                                            <input
                                                value="{{ old('ar_banner', $arTranslation ? $arTranslation->image : '') }}"
                                                type="hidden"
                                                name="ar_banner"
                                                class="selected-files"
                                            >
                                        </div>
                                        <div class="file-preview box sm"></div>
                                        <small class="text-muted">{{ __('If Arabic version requires a different desktop banner graphic. Leave empty to use main desktop image.') }}</small>
                                    </div>
                                </div>

                                {{-- Arabic Mobile Image --}}
                                <div class="form-group row">
                                    <label class="col-md-3 col-form-label font-weight-medium">
                                        <i class="las la-mobile mr-1 text-success"></i>
                                        {{ __('Arabic Mobile Image') }}
                                    </label>
                                    <div class="col-md-9">
                                        <div class="input-group" data-toggle="aizuploader" data-type="image">
                                            <div class="input-group-prepend">
                                                <div class="input-group-text bg-soft-secondary font-weight-medium">{{ __('Browse') }}</div>
                                            </div>
                                            <div class="form-control form-control-sm file-amount">{{ __('Choose File') }}</div>
                                            <input
                                                value="{{ old('ar_mobile_banner', $arTranslation ? $arTranslation->mobile_image : '') }}"
                                                type="hidden"
                                                name="ar_mobile_banner"
                                                class="selected-files"
                                            >
                                        </div>
                                        <div class="file-preview box sm"></div>
                                        <small class="text-muted">{{ __('If Arabic version requires a different mobile banner graphic. Leave empty to use main mobile image.') }}</small>
                                    </div>
                                </div>
                            </div>

                            {{-- Arabic Vimeo Link Overrides --}}
                            <div id="arVideoField" class="{{ $currentBannerType === 'video' ? '' : 'd-none' }}">
                                {{-- Arabic Desktop Vimeo Link --}}
                                <div class="form-group row">
                                    <label class="col-md-3 col-form-label font-weight-medium">
                                        <i class="lab la-vimeo text-info mr-1"></i>
                                        {{ __('Arabic Desktop Vimeo Link') }}
                                    </label>
                                    <div class="col-md-9">
                                        <input
                                            type="url"
                                            name="ar_vimeo_url"
                                            class="form-control form-control-sm"
                                            placeholder="https://vimeo.com/123456789"
                                            value="{{ old('ar_vimeo_url', $arTranslation ? $arTranslation->vimeo_url : '') }}"
                                        >
                                        <small class="text-muted">{{ __('If Arabic version uses a different desktop Vimeo video. Leave empty to use main desktop Vimeo video.') }}</small>
                                    </div>
                                </div>

                                {{-- Arabic Mobile Vimeo Link --}}
                                <div class="form-group row">
                                    <label class="col-md-3 col-form-label font-weight-medium">
                                        <i class="lab la-vimeo text-info mr-1"></i>
                                        {{ __('Arabic Mobile Vimeo Link') }}
                                    </label>
                                    <div class="col-md-9">
                                        <input
                                            type="url"
                                            name="ar_mobile_vimeo_url"
                                            class="form-control form-control-sm"
                                            placeholder="https://vimeo.com/123456789 (optional)"
                                            value="{{ old('ar_mobile_vimeo_url', $arTranslation ? $arTranslation->mobile_vimeo_url : '') }}"
                                        >
                                        <small class="text-muted">{{ __('Optional vertical/mobile cut for Arabic version. If omitted, Arabic desktop video (or main mobile video) is used.') }}</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        {{-- General Settings & Media --}}
        <div class="card shadow-none border">
            <div class="card-header bg-light py-2">
                <h6 class="mb-0 font-weight-bold">{{ __('Banner Media & Configuration') }}</h6>
            </div>
            <div class="card-body">

                {{-- Banner Name --}}
                <div class="form-group row">
                    <label class="col-md-3 col-form-label font-weight-medium">
                        {{ __('Banner Name') }} <span class="text-danger">*</span>
                    </label>
                    <div class="col-md-9">
                        <input
                            type="text"
                            placeholder="{{ __('Internal name for identification (e.g. Homepage Main Promo)') }}"
                            value="{{ old('name', $banner->name ?? '') }}"
                            id="name"
                            name="name"
                            class="form-control form-control-sm"
                            required
                        >
                        @error('name')
                            <small class="text-danger d-block">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                {{-- Media Type (Image or Video) --}}
                <div class="form-group row">
                    <label class="col-md-3 col-form-label font-weight-medium">
                        {{ __('Media Type') }} <span class="text-danger">*</span>
                    </label>
                    <div class="col-md-9">
                        <select
                            name="banner_type"
                            id="banner_type"
                            class="form-control form-control-sm aiz-selectpicker"
                            onchange="toggleBannerType()"
                            required
                        >
                            <option value="image" {{ $currentBannerType === 'image' ? 'selected' : '' }}>
                                {{ __('Image Banner') }}
                            </option>
                            <option value="video" {{ $currentBannerType === 'video' ? 'selected' : '' }}>
                                {{ __('Video Banner (Vimeo)') }}
                            </option>
                        </select>
                        @error('banner_type')
                            <small class="text-danger d-block">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                {{-- IMAGE FIELDS --}}
                <div id="imageFields" class="{{ $currentBannerType === 'video' ? 'd-none' : '' }}">
                    {{-- Desktop Banner Image --}}
                    <div class="form-group row">
                        <label class="col-md-3 col-form-label font-weight-medium">
                            <i class="las la-desktop mr-1 text-primary"></i>
                            {{ __('Desktop Banner') }} <span class="text-danger">*</span>
                            <small class="d-block text-muted">{{ __('Recommended: 1920x650 px') }}</small>
                        </label>
                        <div class="col-md-9">
                            <div class="input-group" data-toggle="aizuploader" data-type="image">
                                <div class="input-group-prepend">
                                    <div class="input-group-text bg-soft-secondary font-weight-medium">{{ __('Browse') }}</div>
                                </div>
                                <div class="form-control form-control-sm file-amount">{{ __('Choose File') }}</div>
                                <input
                                    value="{{ old('banner', $banner->image ?? '') }}"
                                    type="hidden"
                                    name="banner"
                                    id="banner_image_input"
                                    class="selected-files"
                                >
                            </div>
                            <div class="file-preview box sm"></div>
                            @error('banner')
                                <small class="text-danger d-block">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>

                    {{-- Mobile Banner Image --}}
                    <div class="form-group row">
                        <label class="col-md-3 col-form-label font-weight-medium">
                            <i class="las la-mobile mr-1 text-success"></i>
                            {{ __('Mobile Banner') }}
                            <small class="d-block text-muted">{{ __('Recommended: 768x650 px') }}</small>
                        </label>
                        <div class="col-md-9">
                            <div class="input-group" data-toggle="aizuploader" data-type="image">
                                <div class="input-group-prepend">
                                    <div class="input-group-text bg-soft-secondary font-weight-medium">{{ __('Browse') }}</div>
                                </div>
                                <div class="form-control form-control-sm file-amount">{{ __('Choose File') }}</div>
                                <input
                                    value="{{ old('mobile_banner', $banner->mobile_image ?? '') }}"
                                    type="hidden"
                                    name="mobile_banner"
                                    class="selected-files"
                                >
                            </div>
                            <div class="file-preview box sm"></div>
                            <small class="text-muted">{{ __('Optimized graphic for mobile screens. If omitted, desktop banner is used.') }}</small>
                            @error('mobile_banner')
                                <small class="text-danger d-block">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- VIDEO / VIMEO FIELDS --}}
                <div id="videoFields" class="{{ $currentBannerType === 'video' ? '' : 'd-none' }}">
                    {{-- Desktop Vimeo URL --}}
                    <div class="form-group row">
                        <label class="col-md-3 col-form-label font-weight-medium">
                            <i class="lab la-vimeo text-info mr-1"></i>
                            {{ __('Desktop Vimeo URL') }} <span class="text-danger">*</span>
                            <small class="d-block text-muted">{{ __('e.g. https://vimeo.com/123456789') }}</small>
                        </label>
                        <div class="col-md-9">
                            <input
                                type="url"
                                name="vimeo_url"
                                id="vimeo_url"
                                class="form-control form-control-sm"
                                placeholder="https://vimeo.com/123456789"
                                value="{{ old('vimeo_url', $banner->vimeo_url ?? '') }}"
                            >
                            <small class="text-muted">{{ __('Direct Vimeo URL or Video ID. Autoplays seamlessly in the background on the frontend.') }}</small>
                            @error('vimeo_url')
                                <small class="text-danger d-block">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>

                    {{-- Mobile Vimeo URL --}}
                    <div class="form-group row">
                        <label class="col-md-3 col-form-label font-weight-medium">
                            <i class="lab la-vimeo text-info mr-1"></i>
                            {{ __('Mobile Vimeo URL') }}
                            <small class="d-block text-muted">{{ __('Vertical or mobile video cut') }}</small>
                        </label>
                        <div class="col-md-9">
                            <input
                                type="url"
                                name="mobile_vimeo_url"
                                id="mobile_vimeo_url"
                                class="form-control form-control-sm"
                                placeholder="https://vimeo.com/123456789 (optional)"
                                value="{{ old('mobile_vimeo_url', $banner->mobile_vimeo_url ?? '') }}"
                            >
                            <small class="text-muted">{{ __('Optional separate Vimeo video for mobile devices. If omitted, desktop Vimeo video is used.') }}</small>
                            @error('mobile_vimeo_url')
                                <small class="text-danger d-block">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- Link Type --}}
                <div class="form-group row">
                    <label class="col-md-3 col-form-label font-weight-medium">{{ __('Link Type') }} <span class="text-danger">*</span></label>
                    <div class="col-md-9">
                        <select onchange="banner_form()" class="form-control form-control-sm aiz-selectpicker" name="link_type" id="link_type" data-live-search="true" required>
                            <option {{ old('link_type', $banner->link_type ?? 'service') == 'service' ? 'selected' : '' }} value="service">{{ __('Service') }}</option>
                            <option {{ old('link_type', $banner->link_type ?? '') == 'subsidiary' ? 'selected' : '' }} value="subsidiary">{{ __('Subsidiary Company') }}</option>
                            <option {{ old('link_type', $banner->link_type ?? '') == 'external' ? 'selected' : '' }} value="external">{{ __('External Link') }}</option>
                        </select>
                        @error('link_type')
                            <small class="text-danger d-block">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                {{-- Dynamic Link Target Form --}}
                <div id="banner_form"></div>
                @error('link')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
                @error('link_ref_id')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror

                {{-- Status --}}
                <div class="form-group row">
                    <label class="col-md-3 col-form-label font-weight-medium">{{ __('Status') }} <span class="text-danger">*</span></label>
                    <div class="col-md-9">
                        <select class="form-control form-control-sm aiz-selectpicker" name="status" id="status" required>
                            <option {{ old('status', (string) ($banner->status ?? '1')) === '1' ? 'selected' : '' }} value="1">{{ __('Enabled') }}</option>
                            <option {{ old('status', (string) ($banner->status ?? '1')) === '0' ? 'selected' : '' }} value="0">{{ __('Disabled') }}</option>
                        </select>
                        @error('status')
                            <small class="text-danger d-block">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                <div class="form-group mb-0 text-right mt-4 pt-3 border-top">
                    <a href="{{ route('banners.index') }}" class="btn btn-light btn-sm mr-2">{{ __('Cancel') }}</a>
                    <button type="submit" class="btn btn-primary btn-sm px-4">
                        <i class="las la-save mr-1"></i> {{ __('Save Banner') }}
                    </button>
                </div>

            </div>
        </div>

    </div>
</div>
