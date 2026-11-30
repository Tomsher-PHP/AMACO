@extends('backend.layouts.app')

@section('content')

<div class="aiz-titlebar text-left mt-2 mb-3">
    <div class="row align-items-center">
        <div class="col">
            <h1 class="h3 font-weight-bold">Website Footer Settings</h1>
            <p class="text-muted mb-0">Manage pre-footer CTA banner, logo, social links, company links, navigation, office & factory contacts, and copyright.</p>
        </div>
        <div class="col-auto">
            <button type="button" onclick="document.getElementById('footer-settings-form').submit();" class="btn btn-primary" style="background-color: #bd9d54; border-color: #bd9d54;">
                <i class="las la-save mr-1"></i> Save Footer Settings
            </button>
        </div>
    </div>
</div>

<form action="{{ route('business_settings.update_settings') }}" method="POST" enctype="multipart/form-data" id="footer-settings-form">
    @csrf

    {{-- SECTION 1: PRE-FOOTER CTA BANNER --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white border-bottom d-flex align-items-center justify-content-between py-3 flex-wrap">
            <div>
                <h6 class="mb-0 font-weight-bold text-dark d-flex align-items-center">
                    <i class="las la-bullhorn text-primary mr-2 font-size-18" style="color: #bd9d54 !important;"></i>
                    Pre-Footer Call-To-Action (CTA) Banner
                </h6>
                <small class="text-muted">High-impact banner displayed directly above the footer</small>
            </div>
            <ul class="nav nav-pills page-lang-nav" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active" data-toggle="pill" href="#cta_en" role="tab">English</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-toggle="pill" href="#cta_ar" role="tab">العربية</a>
                </li>
            </ul>
        </div>
        <div class="card-body">
            <div class="row gutters-15 mb-3">
                <div class="col-md-6">
                    <div class="form-group mb-0">
                        <label class="form-label font-weight-bold text-dark">CTA Background Banner / Gradient Image</label>
                        <div class="input-group" data-toggle="aizuploader" data-type="image">
                            <div class="input-group-prepend">
                                <div class="input-group-text bg-soft-secondary font-weight-medium">Browse</div>
                            </div>
                            <div class="form-control file-amount">Choose File</div>
                            <input type="hidden" name="types[]" value="footer_cta_bg">
                            <input type="hidden" name="footer_cta_bg" class="selected-files"
                                value="{{ get_setting('footer_cta_bg') }}">
                        </div>
                        <div class="file-preview box sm mt-2"></div>
                        <small class="text-muted d-block mt-1">Recommended size: 1920x450px or subtle golden gradient texture.</small>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group mb-0">
                        <label class="font-weight-bold text-dark">Button Target URL</label>
                        <input type="hidden" name="types[]" value="footer_cta_btn_url">
                        <input type="text" class="form-control" name="footer_cta_btn_url"
                            value="{{ get_setting('footer_cta_btn_url', '/contact') }}"
                            placeholder="e.g. /contact or https://amaco.ae/contact">
                        <small class="text-muted d-block mt-1">Destination URL when user clicks the CTA button.</small>
                    </div>
                </div>
            </div>

            <div class="tab-content pt-2 border-top">
                {{-- English CTA Tab --}}
                <div class="tab-pane fade show active" id="cta_en" role="tabpanel">
                    <div class="form-group">
                        <label class="font-weight-bold text-dark">CTA Title / Heading (English)</label>
                        <input type="hidden" name="types[]" value="footer_cta_title">
                        <input type="text" class="form-control" name="footer_cta_title"
                            value="{{ get_setting('footer_cta_title', 'Building Lasting Value Through Sustainable Growth', 'en') }}"
                            placeholder="e.g. Building Lasting Value Through Sustainable Growth">
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold text-dark">CTA Subtext / Description (English)</label>
                        <input type="hidden" name="types[]" value="footer_cta_description">
                        <textarea class="form-control" name="footer_cta_description" rows="3"
                            placeholder="Enter CTA description text...">{{ get_setting('footer_cta_description', 'This unique investment model is not based on bank loans or speculative financing. Instead, it relies on a disciplined internal economic cycle that ensures stability and long-term growth.', 'en') }}</textarea>
                    </div>
                    <div class="form-group mb-0">
                        <label class="font-weight-bold text-dark">Button Label (English)</label>
                        <input type="hidden" name="types[]" value="footer_cta_btn_text">
                        <input type="text" class="form-control" name="footer_cta_btn_text"
                            value="{{ get_setting('footer_cta_btn_text', 'SEND REQUEST', 'en') }}"
                            placeholder="e.g. SEND REQUEST">
                    </div>
                </div>

                {{-- Arabic CTA Tab --}}
                <div class="tab-pane fade" id="cta_ar" role="tabpanel">
                    <div class="form-group">
                        <label class="font-weight-bold text-dark">CTA Title / Heading (Arabic)</label>
                        <input type="hidden" name="types[]" value="ar_footer_cta_title">
                        <input type="text" class="form-control text-right" dir="rtl" name="ar_footer_cta_title"
                            value="{{ get_setting('ar_footer_cta_title', 'بناء قيمة دائمة من خلال النمو المستدام', 'ar') }}"
                            placeholder="e.g. بناء قيمة دائمة من خلال النمو المستدام">
                    </div>
                    <div class="form-group">
                        <label class="font-weight-bold text-dark">CTA Subtext / Description (Arabic)</label>
                        <input type="hidden" name="types[]" value="ar_footer_cta_description">
                        <textarea class="form-control text-right" dir="rtl" name="ar_footer_cta_description" rows="3"
                            placeholder="أدخل النص الوصفي للبانر...">{{ get_setting('ar_footer_cta_description', 'لا يعتمد هذا النموذج الاستثماري الفريد على القروض المصرفية أو التمويل المضاربي، بل يرتكز على دورة اقتصادية داخلية منضبطة تضمن الاستقرار والنمو طويل الأجل.', 'ar') }}</textarea>
                    </div>
                    <div class="form-group mb-0">
                        <label class="font-weight-bold text-dark">Button Label (Arabic)</label>
                        <input type="hidden" name="types[]" value="ar_footer_cta_btn_text">
                        <input type="text" class="form-control text-right" dir="rtl" name="ar_footer_cta_btn_text"
                            value="{{ get_setting('ar_footer_cta_btn_text', 'إرسال الطلب', 'ar') }}"
                            placeholder="e.g. إرسال الطلب">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row gutters-15">
        {{-- COLUMN 1: FOOTER LOGO & SOCIAL MEDIA --}}
        <div class="col-lg-6">
            <div class="card shadow-sm border-0 mb-4 h-100">
                <div class="card-header bg-white border-bottom py-3">
                    <h6 class="mb-0 font-weight-bold text-dark d-flex align-items-center">
                        <i class="las la-share-alt text-primary mr-2 font-size-18" style="color: #bd9d54 !important;"></i>
                        Column 1: Logo & Social Media ("Connect With Us")
                    </h6>
                </div>
                <div class="card-body">
                    {{-- Footer Logo --}}
                    <div class="form-group mb-4">
                        <label class="form-label font-weight-bold text-dark">Footer Logo</label>
                        <div class="input-group" data-toggle="aizuploader" data-type="image">
                            <div class="input-group-prepend">
                                <div class="input-group-text bg-soft-secondary font-weight-medium">Browse</div>
                            </div>
                            <div class="form-control file-amount">Choose File</div>
                            <input type="hidden" name="types[]" value="footer_logo">
                            <input type="hidden" name="footer_logo" class="selected-files"
                                value="{{ get_setting('footer_logo') }}">
                        </div>
                        <div class="file-preview box sm mt-2"></div>
                        <small class="text-muted d-block mt-1">Recommended height: 50-70px, high resolution PNG or SVG.</small>
                    </div>

                    <div class="row gutters-10">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="font-weight-bold text-dark">Widget Title (English)</label>
                                <input type="hidden" name="types[]" value="footer_social_title">
                                <input type="text" class="form-control" name="footer_social_title"
                                    value="{{ get_setting('footer_social_title', 'CONNECT WITH US', 'en') }}"
                                    placeholder="e.g. CONNECT WITH US">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="font-weight-bold text-dark">Widget Title (Arabic)</label>
                                <input type="hidden" name="types[]" value="ar_footer_social_title">
                                <input type="text" class="form-control text-right" dir="rtl" name="ar_footer_social_title"
                                    value="{{ get_setting('ar_footer_social_title', 'تواصل معنا', 'ar') }}"
                                    placeholder="e.g. تواصل معنا">
                            </div>
                        </div>
                    </div>

                    {{-- Social Links --}}
                    <label class="font-weight-bold text-dark mt-2 mb-2 d-block">Social Media Links</label>

                    <div class="form-group">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text bg-light"><i class="lab la-instagram text-danger font-size-18"></i></span>
                            </div>
                            <input type="hidden" name="types[]" value="instagram_link">
                            <input type="text" class="form-control" placeholder="Instagram URL (https://instagram.com/...)" name="instagram_link"
                                value="{{ get_setting('instagram_link') }}">
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text bg-light"><i class="lab la-linkedin-in text-primary font-size-18"></i></span>
                            </div>
                            <input type="hidden" name="types[]" value="linkedin_link">
                            <input type="text" class="form-control" placeholder="LinkedIn URL (https://linkedin.com/...)" name="linkedin_link"
                                value="{{ get_setting('linkedin_link') }}">
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text bg-light"><i class="lab la-facebook-f text-primary font-size-18"></i></span>
                            </div>
                            <input type="hidden" name="types[]" value="facebook_link">
                            <input type="text" class="form-control" placeholder="Facebook URL (https://facebook.com/...)" name="facebook_link"
                                value="{{ get_setting('facebook_link') }}">
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text bg-light"><i class="lab la-twitter text-dark font-size-18"></i></span>
                            </div>
                            <input type="hidden" name="types[]" value="twitter_link">
                            <input type="text" class="form-control" placeholder="X / Twitter URL (https://x.com/...)" name="twitter_link"
                                value="{{ get_setting('twitter_link') }}">
                        </div>
                    </div>

                    <div class="form-group">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text bg-light"><i class="lab la-youtube text-danger font-size-18"></i></span>
                            </div>
                            <input type="hidden" name="types[]" value="youtube_link">
                            <input type="text" class="form-control" placeholder="YouTube URL (https://youtube.com/...)" name="youtube_link"
                                value="{{ get_setting('youtube_link') }}">
                        </div>
                    </div>

                    <div class="form-group mb-0">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text bg-light"><i class="lab la-whatsapp text-success font-size-18"></i></span>
                            </div>
                            <input type="hidden" name="types[]" value="whatsapp_link">
                            <input type="text" class="form-control" placeholder="WhatsApp URL (https://wa.me/...)" name="whatsapp_link"
                                value="{{ get_setting('whatsapp_link') }}">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- COLUMN 2: COMPANIES WIDGET --}}
        <div class="col-lg-6">
            <div class="card shadow-sm border-0 mb-4 h-100">
                <div class="card-header bg-white border-bottom py-3">
                    <h6 class="mb-0 font-weight-bold text-dark d-flex align-items-center">
                        <i class="las la-building text-primary mr-2 font-size-18" style="color: #bd9d54 !important;"></i>
                        Column 2: Companies Links
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row gutters-10 mb-3">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="font-weight-bold text-dark">Column Title (English)</label>
                                <input type="hidden" name="types[]" value="footer_companies_title">
                                <input type="text" class="form-control" name="footer_companies_title"
                                    value="{{ get_setting('footer_companies_title', 'COMPANIES', 'en') }}"
                                    placeholder="e.g. COMPANIES">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="font-weight-bold text-dark">Column Title (Arabic)</label>
                                <input type="hidden" name="types[]" value="ar_footer_companies_title">
                                <input type="text" class="form-control text-right" dir="rtl" name="ar_footer_companies_title"
                                    value="{{ get_setting('ar_footer_companies_title', 'الشركات', 'ar') }}"
                                    placeholder="e.g. الشركات">
                            </div>
                        </div>
                    </div>

                    <label class="font-weight-bold text-dark mb-2">Company Items</label>
                    <div class="companies-links-target">
                        <input type="hidden" name="types[]" value="footer_companies_labels">
                        <input type="hidden" name="types[]" value="ar_footer_companies_labels">
                        <input type="hidden" name="types[]" value="footer_companies_links">

                        @php
                            $compLabelsEn = json_decode(get_setting('footer_companies_labels', '[]', 'en'), true) ?: ['Amaco Concrete Industries', 'Hubtec Dubai', 'Riyah Baynouna Real Estate', 'ACI Contracting & Transportation'];
                            $compLabelsAr = json_decode(get_setting('ar_footer_companies_labels', '[]', 'ar'), true) ?: ['شركة أماكو للصناعات الخرسانية', 'هابتك دبي', 'رياح بينونة العقارية', 'إيه سي آي للمقاولات والنقل'];
                            $compLinks = json_decode(get_setting('footer_companies_links', '[]'), true) ?: ['/subsidiary/amaco-concrete-industries', '/subsidiary/hubtec-dubai', '/subsidiary/riyah-baynouna', '/subsidiary/aci-contracting-transportation'];
                        @endphp

                        @foreach ($compLabelsEn as $k => $cName)
                            <div class="card shadow-none border bg-light p-2 mb-2 repeater-row">
                                <div class="row gutters-5 align-items-center">
                                    <div class="col-md-4">
                                        <input type="text" class="form-control form-control-sm" name="footer_companies_labels[]"
                                            value="{{ $cName }}" placeholder="Name (EN)">
                                    </div>
                                    <div class="col-md-4">
                                        <input type="text" class="form-control form-control-sm text-right" dir="rtl" name="ar_footer_companies_labels[]"
                                            value="{{ $compLabelsAr[$k] ?? '' }}" placeholder="الاسم (AR)">
                                    </div>
                                    <div class="col-md-3">
                                        <input type="text" class="form-control form-control-sm" name="footer_companies_links[]"
                                            value="{{ $compLinks[$k] ?? '#' }}" placeholder="URL (e.g. /subsidiary/...)">
                                    </div>
                                    <div class="col-md-1 text-center">
                                        <button type="button" class="btn btn-icon btn-circle btn-soft-danger btn-sm"
                                            data-toggle="remove-parent" data-parent=".repeater-row">
                                            <i class="las la-times"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <button type="button" class="btn btn-soft-secondary btn-sm mt-2 font-weight-bold" data-toggle="add-more"
                        data-target=".companies-links-target"
                        data-content='<div class="card shadow-none border bg-light p-2 mb-2 repeater-row">
                            <div class="row gutters-5 align-items-center">
                                <div class="col-md-4">
                                    <input type="text" class="form-control form-control-sm" name="footer_companies_labels[]" placeholder="Name (EN)">
                                </div>
                                <div class="col-md-4">
                                    <input type="text" class="form-control form-control-sm text-right" dir="rtl" name="ar_footer_companies_labels[]" placeholder="الاسم (AR)">
                                </div>
                                <div class="col-md-3">
                                    <input type="text" class="form-control form-control-sm" name="footer_companies_links[]" placeholder="URL (e.g. /subsidiary/...)">
                                </div>
                                <div class="col-md-1 text-center">
                                    <button type="button" class="btn btn-icon btn-circle btn-soft-danger btn-sm" data-toggle="remove-parent" data-parent=".repeater-row">
                                        <i class="las la-times"></i>
                                    </button>
                                </div>
                            </div>
                        </div>'>
                        <i class="las la-plus mr-1"></i> Add Company
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="row gutters-15">
        {{-- COLUMN 3: USEFUL LINKS WIDGET --}}
        <div class="col-lg-4">
            <div class="card shadow-sm border-0 mb-4 h-100">
                <div class="card-header bg-white border-bottom py-3">
                    <h6 class="mb-0 font-weight-bold text-dark d-flex align-items-center">
                        <i class="las la-link text-primary mr-2 font-size-18" style="color: #bd9d54 !important;"></i>
                        Column 3: Useful Links
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row gutters-10 mb-3">
                        <div class="col-6">
                            <div class="form-group mb-0">
                                <label class="font-weight-bold text-dark">Title (EN)</label>
                                <input type="hidden" name="types[]" value="footer_useful_links_title">
                                <input type="text" class="form-control" name="footer_useful_links_title"
                                    value="{{ get_setting('footer_useful_links_title', 'USEFUL LINKS', 'en') }}"
                                    placeholder="e.g. USEFUL LINKS">
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group mb-0">
                                <label class="font-weight-bold text-dark">Title (AR)</label>
                                <input type="hidden" name="types[]" value="ar_footer_useful_links_title">
                                <input type="text" class="form-control text-right" dir="rtl" name="ar_footer_useful_links_title"
                                    value="{{ get_setting('ar_footer_useful_links_title', 'روابط مفيدة', 'ar') }}"
                                    placeholder="e.g. روابط مفيدة">
                            </div>
                        </div>
                    </div>

                    <label class="font-weight-bold text-dark mb-2 mt-2">Navigation Links</label>
                    <div class="useful-links-target">
                        <input type="hidden" name="types[]" value="footer_useful_links_labels">
                        <input type="hidden" name="types[]" value="ar_footer_useful_links_labels">
                        <input type="hidden" name="types[]" value="footer_useful_links_urls">

                        @php
                            $usefulLabelsEn = json_decode(get_setting('footer_useful_links_labels', '[]', 'en'), true) ?: ['Home', 'About Us', 'Shares & Investment', 'Services', 'News', 'Contact Us'];
                            $usefulLabelsAr = json_decode(get_setting('ar_footer_useful_links_labels', '[]', 'ar'), true) ?: ['الرئيسية', 'من نحن', 'الأسهم والاستثمار', 'خدماتنا', 'الأخبار', 'اتصل بنا'];
                            $usefulUrls = json_decode(get_setting('footer_useful_links_urls', '[]'), true) ?: ['/', '/about', '/subsidiaries', '/services', '/blogs', '/contact'];
                        @endphp

                        @foreach ($usefulLabelsEn as $k => $uLabel)
                            <div class="card shadow-none border bg-light p-2 mb-2 repeater-row">
                                <div class="form-row gutters-5 align-items-center mb-1">
                                    <div class="col-6">
                                        <input type="text" class="form-control form-control-sm" name="footer_useful_links_labels[]"
                                            value="{{ $uLabel }}" placeholder="Label (EN)">
                                    </div>
                                    <div class="col-6">
                                        <input type="text" class="form-control form-control-sm text-right" dir="rtl" name="ar_footer_useful_links_labels[]"
                                            value="{{ $usefulLabelsAr[$k] ?? '' }}" placeholder="العنوان (AR)">
                                    </div>
                                </div>
                                <div class="form-row gutters-5 align-items-center">
                                    <div class="col-10">
                                        <input type="text" class="form-control form-control-sm" name="footer_useful_links_urls[]"
                                            value="{{ $usefulUrls[$k] ?? '#' }}" placeholder="URL (e.g. /about)">
                                    </div>
                                    <div class="col-2 text-right">
                                        <button type="button" class="btn btn-icon btn-circle btn-soft-danger btn-sm"
                                            data-toggle="remove-parent" data-parent=".repeater-row">
                                            <i class="las la-times"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <button type="button" class="btn btn-soft-secondary btn-sm mt-2 font-weight-bold" data-toggle="add-more"
                        data-target=".useful-links-target"
                        data-content='<div class="card shadow-none border bg-light p-2 mb-2 repeater-row">
                            <div class="form-row gutters-5 align-items-center mb-1">
                                <div class="col-6">
                                    <input type="text" class="form-control form-control-sm" name="footer_useful_links_labels[]" placeholder="Label (EN)">
                                </div>
                                <div class="col-6">
                                    <input type="text" class="form-control form-control-sm text-right" dir="rtl" name="ar_footer_useful_links_labels[]" placeholder="العنوان (AR)">
                                </div>
                            </div>
                            <div class="form-row gutters-5 align-items-center">
                                <div class="col-10">
                                    <input type="text" class="form-control form-control-sm" name="footer_useful_links_urls[]" placeholder="URL (e.g. /services)">
                                </div>
                                <div class="col-2 text-right">
                                    <button type="button" class="btn btn-icon btn-circle btn-soft-danger btn-sm" data-toggle="remove-parent" data-parent=".repeater-row">
                                        <i class="las la-times"></i>
                                    </button>
                                </div>
                            </div>
                        </div>'>
                        <i class="las la-plus mr-1"></i> Add Link
                    </button>
                </div>
            </div>
        </div>

        {{-- COLUMN 4: REACH TO US (OFFICE CONTACT) --}}
        <div class="col-lg-4">
            <div class="card shadow-sm border-0 mb-4 h-100">
                <div class="card-header bg-white border-bottom py-3">
                    <h6 class="mb-0 font-weight-bold text-dark d-flex align-items-center">
                        <i class="las la-map-marker-alt text-primary mr-2 font-size-18" style="color: #bd9d54 !important;"></i>
                        Column 4: Reach To Us (Office Contact)
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row gutters-10 mb-2">
                        <div class="col-6">
                            <div class="form-group mb-2">
                                <label class="font-weight-bold text-dark">Title (EN)</label>
                                <input type="hidden" name="types[]" value="footer_reach_title">
                                <input type="text" class="form-control" name="footer_reach_title"
                                    value="{{ get_setting('footer_reach_title', 'REACH TO US', 'en') }}"
                                    placeholder="e.g. REACH TO US">
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group mb-2">
                                <label class="font-weight-bold text-dark">Title (AR)</label>
                                <input type="hidden" name="types[]" value="ar_footer_reach_title">
                                <input type="text" class="form-control text-right" dir="rtl" name="ar_footer_reach_title"
                                    value="{{ get_setting('ar_footer_reach_title', 'تواصل معنا', 'ar') }}"
                                    placeholder="e.g. تواصل معنا">
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold text-dark">Office Address (English)</label>
                        <input type="hidden" name="types[]" value="footer_office_address">
                        <textarea class="form-control" name="footer_office_address" rows="3"
                            placeholder="e.g. Office: The Curve Building, Office M61,62, Sheik Zayed Rd, Dubai, UAE">{{ get_setting('footer_office_address', 'Office: The Curve Building, Office M61,62, Sheik Zayed Rd, Dubai, UAE', 'en') }}</textarea>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold text-dark">Office Address (Arabic)</label>
                        <input type="hidden" name="types[]" value="ar_footer_office_address">
                        <textarea class="form-control text-right" dir="rtl" name="ar_footer_office_address" rows="3"
                            placeholder="أدخل عنوان المكتب باللغة العربية...">{{ get_setting('ar_footer_office_address', 'المكتب: مبنى ذا كيرف، مكتب M61,62، شارع الشيخ زايد، دبي، الإمارات العربية المتحدة', 'ar') }}</textarea>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold text-dark">Office Phone</label>
                        <input type="hidden" name="types[]" value="footer_office_phone">
                        <input type="text" class="form-control" name="footer_office_phone"
                            value="{{ get_setting('footer_office_phone', '+971 4 3884465') }}"
                            placeholder="e.g. +971 4 3884465">
                    </div>

                    <div class="form-group mb-0">
                        <label class="font-weight-bold text-dark">Office Email</label>
                        <input type="hidden" name="types[]" value="footer_office_email">
                        <input type="email" class="form-control" name="footer_office_email"
                            value="{{ get_setting('footer_office_email', 'info@hubtecdubai.com') }}"
                            placeholder="e.g. info@hubtecdubai.com">
                    </div>
                </div>
            </div>
        </div>

        {{-- COLUMN 5: FACTORY ADDRESS --}}
        <div class="col-lg-4">
            <div class="card shadow-sm border-0 mb-4 h-100">
                <div class="card-header bg-white border-bottom py-3">
                    <h6 class="mb-0 font-weight-bold text-dark d-flex align-items-center">
                        <i class="las la-industry text-primary mr-2 font-size-18" style="color: #bd9d54 !important;"></i>
                        Column 5: Factory Address
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row gutters-10 mb-2">
                        <div class="col-6">
                            <div class="form-group mb-2">
                                <label class="font-weight-bold text-dark">Title (EN)</label>
                                <input type="hidden" name="types[]" value="footer_factory_title">
                                <input type="text" class="form-control" name="footer_factory_title"
                                    value="{{ get_setting('footer_factory_title', 'FACTORY ADDRESS', 'en') }}"
                                    placeholder="e.g. FACTORY ADDRESS">
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="form-group mb-2">
                                <label class="font-weight-bold text-dark">Title (AR)</label>
                                <input type="hidden" name="types[]" value="ar_footer_factory_title">
                                <input type="text" class="form-control text-right" dir="rtl" name="ar_footer_factory_title"
                                    value="{{ get_setting('ar_footer_factory_title', 'عنوان المصنع', 'ar') }}"
                                    placeholder="e.g. عنوان المصنع">
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold text-dark">Factory Address (English)</label>
                        <input type="hidden" name="types[]" value="footer_factory_address">
                        <textarea class="form-control" name="footer_factory_address" rows="3"
                            placeholder="e.g. Kizad Industrial Area, Abu Dhabi UAE">{{ get_setting('footer_factory_address', 'Kizad Industrial Area, Abu Dhabi UAE', 'en') }}</textarea>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold text-dark">Factory Address (Arabic)</label>
                        <input type="hidden" name="types[]" value="ar_footer_factory_address">
                        <textarea class="form-control text-right" dir="rtl" name="ar_footer_factory_address" rows="3"
                            placeholder="أدخل عنوان المصنع باللغة العربية...">{{ get_setting('ar_footer_factory_address', 'منطقة كيزاد الصناعية، أبوظبي، الإمارات العربية المتحدة', 'ar') }}</textarea>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold text-dark">Factory Phone</label>
                        <input type="hidden" name="types[]" value="footer_factory_phone">
                        <input type="text" class="form-control" name="footer_factory_phone"
                            value="{{ get_setting('footer_factory_phone', '+971 12 876 6022') }}"
                            placeholder="e.g. +971 12 876 6022">
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold text-dark">Primary Email</label>
                        <input type="hidden" name="types[]" value="footer_factory_email">
                        <input type="email" class="form-control" name="footer_factory_email"
                            value="{{ get_setting('footer_factory_email', 'info@amacodubai.com') }}"
                            placeholder="e.g. info@amacodubai.com">
                    </div>

                    <div class="form-group mb-0">
                        <label class="font-weight-bold text-dark">Secondary / Sales Email</label>
                        <input type="hidden" name="types[]" value="footer_factory_email_secondary">
                        <input type="email" class="form-control" name="footer_factory_email_secondary"
                            value="{{ get_setting('footer_factory_email_secondary', 'sales@amacodubai.com') }}"
                            placeholder="e.g. sales@amacodubai.com">
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- SECTION 6: COPYRIGHT & CREDITS BAR --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white border-bottom py-3">
            <h6 class="mb-0 font-weight-bold text-dark d-flex align-items-center">
                <i class="las la-copyright text-primary mr-2 font-size-18" style="color: #bd9d54 !important;"></i>
                Footer Bottom Bar (Copyright & Credits)
            </h6>
        </div>
        <div class="card-body">
            <div class="row gutters-15">
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="font-weight-bold text-dark">Copyright Text (English)</label>
                        <input type="hidden" name="types[]" value="frontend_copyright_text">
                        <input type="text" class="form-control" name="frontend_copyright_text"
                            value="{{ get_setting('frontend_copyright_text', 'Copyright 2026 AMACO INVESTMENT GROUP. All Rights Reserved.', 'en') }}"
                            placeholder="e.g. Copyright 2026 AMACO INVESTMENT GROUP. All Rights Reserved.">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="font-weight-bold text-dark">Copyright Text (Arabic)</label>
                        <input type="hidden" name="types[]" value="ar_frontend_copyright_text">
                        <input type="text" class="form-control text-right" dir="rtl" name="ar_frontend_copyright_text"
                            value="{{ get_setting('ar_frontend_copyright_text', 'حقوق النشر 2026 مجموعة أماكو للاستثمار. جميع الحقوق محفوظة.', 'ar') }}"
                            placeholder="e.g. حقوق النشر 2026 مجموعة أماكو للاستثمار. جميع الحقوق محفوظة.">
                    </div>
                </div>
            </div>

            <div class="row gutters-15">
                <div class="col-md-4">
                    <div class="form-group mb-0">
                        <label class="font-weight-bold text-dark">Credit Text (English)</label>
                        <input type="hidden" name="types[]" value="footer_designed_by_text">
                        <input type="text" class="form-control" name="footer_designed_by_text"
                            value="{{ get_setting('footer_designed_by_text', 'Designed By Tomsher Technologies', 'en') }}"
                            placeholder="e.g. Designed By Tomsher Technologies">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group mb-0">
                        <label class="font-weight-bold text-dark">Credit Text (Arabic)</label>
                        <input type="hidden" name="types[]" value="ar_footer_designed_by_text">
                        <input type="text" class="form-control text-right" dir="rtl" name="ar_footer_designed_by_text"
                            value="{{ get_setting('ar_footer_designed_by_text', 'تصميم بواسطة تومشير تكنولوجيز', 'ar') }}"
                            placeholder="e.g. تصميم بواسطة تومشير تكنولوجيز">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group mb-0">
                        <label class="font-weight-bold text-dark">Credit URL</label>
                        <input type="hidden" name="types[]" value="footer_designed_by_url">
                        <input type="text" class="form-control" name="footer_designed_by_url"
                            value="{{ get_setting('footer_designed_by_url', 'https://www.tomsher.com') }}"
                            placeholder="e.g. https://www.tomsher.com">
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Bottom Submit Action --}}
    <div class="text-right mb-5">
        <button type="submit" class="btn btn-primary btn-lg shadow-sm font-weight-bold px-4" style="background-color: #bd9d54; border-color: #bd9d54;">
            <i class="las la-save mr-1"></i> Save Footer Settings
        </button>
    </div>
</form>

@endsection

@section('header')
<style>
    .page-lang-nav .nav-link {
        color: #495057;
        font-weight: 600;
        border-radius: 4px;
        padding: 6px 16px;
        border: 1px solid #e9ecef;
        background: #f8f9fa;
        margin-left: 6px;
        transition: all 0.2s ease-in-out;
    }
    .page-lang-nav .nav-link.active {
        background-color: #bd9d54 !important;
        border-color: #bd9d54 !important;
        color: #fff !important;
        box-shadow: 0 2px 4px rgba(189, 157, 84, 0.25);
    }
    .file-preview-item .thumb {
        -ms-flex: 0 0 120px;
        flex: 0 0 120px;
        max-width: 120px;
        height: 80px;
        width: 120px;
    }
</style>
@endsection
