@php
    $settings = $settings ?? [];
@endphp

<div class="card mb-4 shadow-sm border">
    <div class="card-header bg-light d-flex justify-content-between align-items-center">
        <div>
            <h5 class="mb-0 h6 font-weight-bold">
                <i class="las la-globe mr-1 text-primary"></i> {{ __('SEO & Social Meta Configuration') }}
            </h5>
            <small class="text-muted">{{ __('Search engine optimization, keywords, Open Graph, and Twitter card details') }}</small>
        </div>
        <span class="badge badge-inline badge-soft-info">{{ __('English & Arabic Dynamic SEO') }}</span>
    </div>

    <div class="card-body">

        {{-- Language Switcher for SEO --}}
        <div class="card mb-3 shadow-none border">
            <div class="card-header p-2 bg-light">
                <ul class="nav nav-pills nav-fill w-100 page-lang-nav" id="pageSeoLangTabs" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" id="seo-tab-en-btn" data-toggle="tab" href="#seo-tab-en" role="tab" aria-controls="seo-tab-en" aria-selected="true">
                            <img src="{{ static_asset('assets/img/flags/en.png') }}" height="12" class="mr-1" alt="EN">
                            <span>{{ __('English SEO Content') }}</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="seo-tab-ar-btn" data-toggle="tab" href="#seo-tab-ar" role="tab" aria-controls="seo-tab-ar" aria-selected="false">
                            <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="12" class="mr-1" alt="AR">
                            <span>{{ __('Arabic SEO Content') }}</span>
                            @if(!empty($settings['ar_meta_title']) || !empty($settings['ar_meta_description']))
                                <span class="badge badge-success ml-1" style="font-size: 10px;">{{ __('Translated') }}</span>
                            @else
                                <span class="badge badge-secondary ml-1" style="font-size: 10px;">{{ __('Optional') }}</span>
                            @endif
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        {{-- Translatable SEO Fields --}}
        <div class="card shadow-none border mb-4">
            <div class="card-body">
                <div class="tab-content" id="pageSeoTabContent">

                    {{-- ENGLISH TAB --}}
                    <div class="tab-pane fade show active" id="seo-tab-en" role="tabpanel" aria-labelledby="seo-tab-en-btn">
                        {{-- Meta Title --}}
                        <div class="form-group row">
                            <label class="col-md-3 col-form-label font-weight-medium">
                                <img src="{{ static_asset('assets/img/flags/en.png') }}" height="11" class="mr-1" alt="EN">
                                {{ __('Meta Title') }}
                            </label>
                            <div class="col-md-9">
                                <input
                                    type="text"
                                    name="meta_title"
                                    value="{{ $settings['meta_title'] ?? '' }}"
                                    class="form-control form-control-sm"
                                    placeholder="{{ __('Enter SEO meta title') }}"
                                >
                            </div>
                        </div>

                        {{-- Meta Description --}}
                        <div class="form-group row">
                            <label class="col-md-3 col-form-label font-weight-medium">
                                <img src="{{ static_asset('assets/img/flags/en.png') }}" height="11" class="mr-1" alt="EN">
                                {{ __('Meta Description') }}
                            </label>
                            <div class="col-md-9">
                                <textarea
                                    name="meta_description"
                                    class="form-control"
                                    rows="4"
                                    placeholder="{{ __('Enter search engine description summary...') }}"
                                >{{ $settings['meta_description'] ?? '' }}</textarea>
                            </div>
                        </div>

                        {{-- Keywords --}}
                        <div class="form-group row">
                            <label class="col-md-3 col-form-label font-weight-medium">
                                <img src="{{ static_asset('assets/img/flags/en.png') }}" height="11" class="mr-1" alt="EN">
                                {{ __('Meta Keywords') }}
                            </label>
                            <div class="col-md-9">
                                <input
                                    type="text"
                                    name="keywords"
                                    value="{{ $settings['keywords'] ?? '' }}"
                                    class="form-control form-control-sm"
                                    placeholder="{{ __('Comma separated keywords, e.g. Amaco, Investment, UAE') }}"
                                >
                            </div>
                        </div>

                        {{-- Open Graph (OG) Title --}}
                        <div class="form-group row">
                            <label class="col-md-3 col-form-label font-weight-medium">
                                <img src="{{ static_asset('assets/img/flags/en.png') }}" height="11" class="mr-1" alt="EN">
                                {{ __('Open Graph Title') }}
                            </label>
                            <div class="col-md-9">
                                <input
                                    type="text"
                                    name="og_title"
                                    value="{{ $settings['og_title'] ?? '' }}"
                                    class="form-control form-control-sm"
                                    placeholder="{{ __('Open Graph title for social sharing') }}"
                                >
                            </div>
                        </div>

                        {{-- Open Graph Description --}}
                        <div class="form-group row">
                            <label class="col-md-3 col-form-label font-weight-medium">
                                <img src="{{ static_asset('assets/img/flags/en.png') }}" height="11" class="mr-1" alt="EN">
                                {{ __('Open Graph Description') }}
                            </label>
                            <div class="col-md-9">
                                <textarea
                                    name="og_description"
                                    class="form-control"
                                    rows="3"
                                    placeholder="{{ __('Social share preview description...') }}"
                                >{{ $settings['og_description'] ?? '' }}</textarea>
                            </div>
                        </div>

                        {{-- Twitter Title --}}
                        <div class="form-group row">
                            <label class="col-md-3 col-form-label font-weight-medium">
                                <img src="{{ static_asset('assets/img/flags/en.png') }}" height="11" class="mr-1" alt="EN">
                                {{ __('Twitter Title') }}
                            </label>
                            <div class="col-md-9">
                                <input
                                    type="text"
                                    name="twitter_title"
                                    value="{{ $settings['twitter_title'] ?? '' }}"
                                    class="form-control form-control-sm"
                                    placeholder="{{ __('Twitter card title') }}"
                                >
                            </div>
                        </div>

                        {{-- Twitter Description --}}
                        <div class="form-group row mb-0">
                            <label class="col-md-3 col-form-label font-weight-medium">
                                <img src="{{ static_asset('assets/img/flags/en.png') }}" height="11" class="mr-1" alt="EN">
                                {{ __('Twitter Description') }}
                            </label>
                            <div class="col-md-9">
                                <textarea
                                    name="twitter_description"
                                    class="form-control"
                                    rows="3"
                                    placeholder="{{ __('Twitter card description...') }}"
                                >{{ $settings['twitter_description'] ?? '' }}</textarea>
                            </div>
                        </div>
                    </div>

                    {{-- ARABIC TAB --}}
                    <div class="tab-pane fade" id="seo-tab-ar" role="tabpanel" aria-labelledby="seo-tab-ar-btn">
                        {{-- Arabic Meta Title --}}
                        <div class="form-group row">
                            <label class="col-md-3 col-form-label font-weight-medium">
                                <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="11" class="mr-1" alt="AR">
                                {{ __('Meta Title (Arabic)') }}
                            </label>
                            <div class="col-md-9">
                                <input
                                    type="text"
                                    name="ar_meta_title"
                                    value="{{ $settings['ar_meta_title'] ?? '' }}"
                                    class="form-control form-control-sm text-right"
                                    dir="rtl"
                                    placeholder="{{ __('Arabic meta title') }}"
                                >
                            </div>
                        </div>

                        {{-- Arabic Meta Description --}}
                        <div class="form-group row">
                            <label class="col-md-3 col-form-label font-weight-medium">
                                <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="11" class="mr-1" alt="AR">
                                {{ __('Meta Description (Arabic)') }}
                            </label>
                            <div class="col-md-9">
                                <textarea
                                    name="ar_meta_description"
                                    class="form-control text-right"
                                    dir="rtl"
                                    rows="4"
                                    placeholder="{{ __('Arabic meta description...') }}"
                                >{{ $settings['ar_meta_description'] ?? '' }}</textarea>
                            </div>
                        </div>

                        {{-- Arabic Keywords --}}
                        <div class="form-group row">
                            <label class="col-md-3 col-form-label font-weight-medium">
                                <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="11" class="mr-1" alt="AR">
                                {{ __('Meta Keywords (Arabic)') }}
                            </label>
                            <div class="col-md-9">
                                <input
                                    type="text"
                                    name="ar_keywords"
                                    value="{{ $settings['ar_keywords'] ?? '' }}"
                                    class="form-control form-control-sm text-right"
                                    dir="rtl"
                                    placeholder="{{ __('Arabic keywords separated by commas') }}"
                                >
                            </div>
                        </div>

                        {{-- Arabic OG Title --}}
                        <div class="form-group row">
                            <label class="col-md-3 col-form-label font-weight-medium">
                                <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="11" class="mr-1" alt="AR">
                                {{ __('Open Graph Title (Arabic)') }}
                            </label>
                            <div class="col-md-9">
                                <input
                                    type="text"
                                    name="ar_og_title"
                                    value="{{ $settings['ar_og_title'] ?? '' }}"
                                    class="form-control form-control-sm text-right"
                                    dir="rtl"
                                    placeholder="{{ __('Arabic Open Graph title') }}"
                                >
                            </div>
                        </div>

                        {{-- Arabic OG Description --}}
                        <div class="form-group row">
                            <label class="col-md-3 col-form-label font-weight-medium">
                                <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="11" class="mr-1" alt="AR">
                                {{ __('Open Graph Description (Arabic)') }}
                            </label>
                            <div class="col-md-9">
                                <textarea
                                    name="ar_og_description"
                                    class="form-control text-right"
                                    dir="rtl"
                                    rows="3"
                                    placeholder="{{ __('Arabic Open Graph description...') }}"
                                >{{ $settings['ar_og_description'] ?? '' }}</textarea>
                            </div>
                        </div>

                        {{-- Arabic Twitter Title --}}
                        <div class="form-group row">
                            <label class="col-md-3 col-form-label font-weight-medium">
                                <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="11" class="mr-1" alt="AR">
                                {{ __('Twitter Title (Arabic)') }}
                            </label>
                            <div class="col-md-9">
                                <input
                                    type="text"
                                    name="ar_twitter_title"
                                    value="{{ $settings['ar_twitter_title'] ?? '' }}"
                                    class="form-control form-control-sm text-right"
                                    dir="rtl"
                                    placeholder="{{ __('Arabic Twitter title') }}"
                                >
                            </div>
                        </div>

                        {{-- Arabic Twitter Description --}}
                        <div class="form-group row mb-0">
                            <label class="col-md-3 col-form-label font-weight-medium">
                                <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="11" class="mr-1" alt="AR">
                                {{ __('Twitter Description (Arabic)') }}
                            </label>
                            <div class="col-md-9">
                                <textarea
                                    name="ar_twitter_description"
                                    class="form-control text-right"
                                    dir="rtl"
                                    rows="3"
                                    placeholder="{{ __('Arabic Twitter description...') }}"
                                >{{ $settings['ar_twitter_description'] ?? '' }}</textarea>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        {{-- Meta Social Share Image --}}
        <div class="card shadow-none border mb-0">
            <div class="card-header bg-light py-2">
                <h6 class="mb-0 font-weight-bold">{{ __('Social Share Image (Open Graph / Twitter Card)') }}</h6>
            </div>
            <div class="card-body">
                <div class="form-group row mb-0">
                    <label class="col-md-3 col-form-label font-weight-medium">
                        <i class="las la-image mr-1 text-primary"></i>
                        {{ __('Social Share Image') }}
                        <small class="d-block text-muted">{{ __('Recommended: 1200x630 px (JPG / PNG)') }}</small>
                    </label>
                    <div class="col-md-9">
                        <div class="input-group" data-toggle="aizuploader" data-type="image">
                            <div class="input-group-prepend">
                                <div class="input-group-text bg-soft-secondary font-weight-medium">{{ __('Browse') }}</div>
                            </div>
                            <div class="form-control form-control-sm file-amount">{{ __('Choose File') }}</div>
                            <input
                                value="{{ $settings['meta_image'] ?? '' }}"
                                type="hidden"
                                name="meta_image"
                                class="selected-files"
                            >
                        </div>
                        <div class="file-preview box sm"></div>
                        <small class="text-muted">{{ __('Image displayed when the page URL is shared on LinkedIn, WhatsApp, Twitter, Facebook, etc.') }}</small>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
