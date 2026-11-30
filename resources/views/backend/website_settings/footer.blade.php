@extends('backend.layouts.app')

@section('content')

<div class="aiz-titlebar text-left mt-2 mb-3">
    <div class="row align-items-center">
        <div class="col">
            <h1 class="h3 font-weight-bold">Website Footer Settings</h1>
            <p class="text-muted mb-0">Manage pre-footer CTA banner, logo, social links, company links, navigation, office & factory contacts, and copyright.</p>
        </div>
        <div class="col-auto">
            <button type="button" onclick="document.getElementById('footer-settings-form').submit();" class="btn btn-sm btn-primary shadow-sm font-weight-bold" style="background-color: #bd9d54; border-color: #bd9d54;">
                <i class="las la-save mr-1"></i> Save Footer Settings
            </button>
        </div>
    </div>
</div>

<form action="{{ route('business_settings.update_settings') }}" method="POST" enctype="multipart/form-data" id="footer-settings-form">
    @csrf

    {{-- ============================================================
        SECTION 1: PRE-FOOTER CALL-TO-ACTION (CTA) BANNER
    ============================================================ --}}
    <div class="card shadow-none bg-light border mb-4">
        <div class="card-header bg-white border-bottom d-flex align-items-center justify-content-between py-3 flex-wrap">
            <div>
                <h6 class="mb-0 font-weight-bold text-dark d-flex align-items-center">
                    <i class="las la-bullhorn mr-2 font-size-18" style="color: #bd9d54;"></i>
                    Pre-Footer Call-To-Action (CTA) Banner
                </h6>
                <small class="text-muted">High-impact banner displayed directly above the footer</small>
            </div>
            <ul class="nav nav-pills page-lang-nav" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active" data-toggle="pill" href="#cta_en" role="tab">
                        <img src="{{ static_asset('assets/img/flags/en.png') }}" height="11" class="mr-1" alt="EN"> English
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-toggle="pill" href="#cta_ar" role="tab">
                        <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="11" class="mr-1" alt="AR"> العربية
                    </a>
                </li>
            </ul>
        </div>
        <div class="card-body bg-white">
            <div class="form-group row">
                <label class="col-md-3 col-form-label font-weight-medium">
                    <i class="las la-image mr-1 text-primary"></i> Background Banner Image
                    <small class="d-block text-muted">Recommended: 1920x450px or gold gradient texture</small>
                </label>
                <div class="col-md-9">
                    <div class="input-group" data-toggle="aizuploader" data-type="image">
                        <div class="input-group-prepend">
                            <div class="input-group-text bg-soft-secondary font-weight-medium">Browse</div>
                        </div>
                        <div class="form-control form-control-sm file-amount">Choose File</div>
                        <input type="hidden" name="types[]" value="footer_cta_bg">
                        <input type="hidden" name="footer_cta_bg" class="selected-files"
                            value="{{ get_setting('footer_cta_bg') }}">
                    </div>
                    <div class="file-preview box sm mt-2"></div>
                </div>
            </div>

            <div class="form-group row">
                <label class="col-md-3 col-form-label font-weight-medium">
                    <i class="las la-link mr-1 text-primary"></i> Button Destination URL
                </label>
                <div class="col-md-9">
                    <input type="hidden" name="types[]" value="footer_cta_btn_url">
                    <input type="text" class="form-control form-control-sm" name="footer_cta_btn_url"
                        value="{{ get_setting('footer_cta_btn_url', '/contact') }}"
                        placeholder="e.g. /contact or https://amaco.ae/contact">
                    <small class="text-muted">Target URL when visitors click the CTA button</small>
                </div>
            </div>

            <div class="tab-content pt-3 border-top">
                {{-- English CTA Tab --}}
                <div class="tab-pane fade show active" id="cta_en" role="tabpanel">
                    <div class="form-group row">
                        <label class="col-md-3 col-form-label font-weight-medium">
                            <img src="{{ static_asset('assets/img/flags/en.png') }}" height="11" class="mr-1" alt="EN"> Title / Heading (EN)
                        </label>
                        <div class="col-md-9">
                            <input type="hidden" name="types[]" value="footer_cta_title">
                            <input type="text" class="form-control form-control-sm" name="footer_cta_title"
                                value="{{ get_setting('footer_cta_title', 'Building Lasting Value Through Sustainable Growth', 'en') }}"
                                placeholder="e.g. Building Lasting Value Through Sustainable Growth">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-3 col-form-label font-weight-medium">
                            <img src="{{ static_asset('assets/img/flags/en.png') }}" height="11" class="mr-1" alt="EN"> Subtext / Description (EN)
                        </label>
                        <div class="col-md-9">
                            <input type="hidden" name="types[]" value="footer_cta_description">
                            <textarea class="form-control" name="footer_cta_description" rows="3"
                                placeholder="Enter CTA description text...">{{ get_setting('footer_cta_description', 'This unique investment model is not based on bank loans or speculative financing. Instead, it relies on a disciplined internal economic cycle that ensures stability and long-term growth.', 'en') }}</textarea>
                        </div>
                    </div>
                    <div class="form-group row mb-0">
                        <label class="col-md-3 col-form-label font-weight-medium">
                            <img src="{{ static_asset('assets/img/flags/en.png') }}" height="11" class="mr-1" alt="EN"> Button Text (EN)
                        </label>
                        <div class="col-md-9">
                            <input type="hidden" name="types[]" value="footer_cta_btn_text">
                            <input type="text" class="form-control form-control-sm" name="footer_cta_btn_text"
                                value="{{ get_setting('footer_cta_btn_text', 'SEND REQUEST', 'en') }}"
                                placeholder="e.g. SEND REQUEST">
                        </div>
                    </div>
                </div>

                {{-- Arabic CTA Tab --}}
                <div class="tab-pane fade" id="cta_ar" role="tabpanel">
                    <div class="form-group row">
                        <label class="col-md-3 col-form-label font-weight-medium">
                            <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="11" class="mr-1" alt="AR"> Title / Heading (AR)
                        </label>
                        <div class="col-md-9">
                            <input type="hidden" name="types[]" value="ar_footer_cta_title">
                            <input type="text" class="form-control form-control-sm text-right" dir="rtl" name="ar_footer_cta_title"
                                value="{{ get_setting('ar_footer_cta_title', 'بناء قيمة دائمة من خلال النمو المستدام', 'ar') }}"
                                placeholder="e.g. بناء قيمة دائمة من خلال النمو المستدام">
                        </div>
                    </div>
                    <div class="form-group row">
                        <label class="col-md-3 col-form-label font-weight-medium">
                            <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="11" class="mr-1" alt="AR"> Subtext / Description (AR)
                        </label>
                        <div class="col-md-9">
                            <input type="hidden" name="types[]" value="ar_footer_cta_description">
                            <textarea class="form-control text-right" dir="rtl" name="ar_footer_cta_description" rows="3"
                                placeholder="أدخل النص الوصفي للبانر...">{{ get_setting('ar_footer_cta_description', 'لا يعتمد هذا النموذج الاستثماري الفريد على القروض المصرفية أو التمويل المضاربي، بل يرتكز على دورة اقتصادية داخلية منضبطة تضمن الاستقرار والنمو طويل الأجل.', 'ar') }}</textarea>
                        </div>
                    </div>
                    <div class="form-group row mb-0">
                        <label class="col-md-3 col-form-label font-weight-medium">
                            <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="11" class="mr-1" alt="AR"> Button Text (AR)
                        </label>
                        <div class="col-md-9">
                            <input type="hidden" name="types[]" value="ar_footer_cta_btn_text">
                            <input type="text" class="form-control form-control-sm text-right" dir="rtl" name="ar_footer_cta_btn_text"
                                value="{{ get_setting('ar_footer_cta_btn_text', 'إرسال الطلب', 'ar') }}"
                                placeholder="e.g. إرسال الطلب">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ============================================================
        SECTION 2: FOOTER LOGO & SOCIAL MEDIA ("CONNECT WITH US")
    ============================================================ --}}
    <div class="card shadow-none bg-light border mb-4">
        <div class="card-header bg-white border-bottom py-3">
            <h6 class="mb-0 font-weight-bold text-dark d-flex align-items-center">
                <i class="las la-share-alt mr-2 font-size-18" style="color: #bd9d54;"></i>
                Column 1: Footer Logo & Social Media ("Connect With Us")
            </h6>
        </div>
        <div class="card-body bg-white">
            <div class="form-group row">
                <label class="col-md-3 col-form-label font-weight-medium">
                    <i class="las la-image mr-1 text-primary"></i> Footer Logo
                    <small class="d-block text-muted">Recommended: Height 50-70px, transparent PNG or SVG</small>
                </label>
                <div class="col-md-9">
                    <div class="input-group" data-toggle="aizuploader" data-type="image">
                        <div class="input-group-prepend">
                            <div class="input-group-text bg-soft-secondary font-weight-medium">Browse</div>
                        </div>
                        <div class="form-control form-control-sm file-amount">Choose File</div>
                        <input type="hidden" name="types[]" value="footer_logo">
                        <input type="hidden" name="footer_logo" class="selected-files"
                            value="{{ get_setting('footer_logo') }}">
                    </div>
                    <div class="file-preview box sm mt-2"></div>
                </div>
            </div>

            <div class="form-group row">
                <label class="col-md-3 col-form-label font-weight-medium">
                    <i class="las la-heading mr-1 text-primary"></i> Social Section Title
                </label>
                <div class="col-md-4 mb-2 mb-md-0">
                    <div class="input-group input-group-sm">
                        <div class="input-group-prepend"><span class="input-group-text bg-light"><img src="{{ static_asset('assets/img/flags/en.png') }}" height="11"></span></div>
                        <input type="hidden" name="types[]" value="footer_social_title">
                        <input type="text" class="form-control" name="footer_social_title"
                            value="{{ get_setting('footer_social_title', 'CONNECT WITH US', 'en') }}"
                            placeholder="CONNECT WITH US">
                    </div>
                </div>
                <div class="col-md-5">
                    <div class="input-group input-group-sm">
                        <div class="input-group-prepend"><span class="input-group-text bg-light"><img src="{{ static_asset('assets/img/flags/ae.png') }}" height="11"></span></div>
                        <input type="hidden" name="types[]" value="ar_footer_social_title">
                        <input type="text" class="form-control text-right" dir="rtl" name="ar_footer_social_title"
                            value="{{ get_setting('ar_footer_social_title', 'تواصل معنا', 'ar') }}"
                            placeholder="تواصل معنا">
                    </div>
                </div>
            </div>

            <div class="border-top pt-3 mt-3">
                <label class="font-weight-bold text-dark mb-3 d-block">
                    <i class="las la-icons mr-1 text-primary"></i> Social Media Channel Links
                </label>
                <div class="row gutters-10">
                    <div class="col-md-6 mb-3">
                        <div class="input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text bg-light"><i class="lab la-instagram text-danger font-size-16 mr-1"></i> Instagram</span>
                            </div>
                            <input type="hidden" name="types[]" value="instagram_link">
                            <input type="text" class="form-control" placeholder="https://instagram.com/..." name="instagram_link"
                                value="{{ get_setting('instagram_link') }}">
                        </div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <div class="input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text bg-light"><i class="lab la-linkedin-in text-primary font-size-16 mr-1"></i> LinkedIn</span>
                            </div>
                            <input type="hidden" name="types[]" value="linkedin_link">
                            <input type="text" class="form-control" placeholder="https://linkedin.com/company/..." name="linkedin_link"
                                value="{{ get_setting('linkedin_link') }}">
                        </div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <div class="input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text bg-light"><i class="lab la-facebook-f text-primary font-size-16 mr-1"></i> Facebook</span>
                            </div>
                            <input type="hidden" name="types[]" value="facebook_link">
                            <input type="text" class="form-control" placeholder="https://facebook.com/..." name="facebook_link"
                                value="{{ get_setting('facebook_link') }}">
                        </div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <div class="input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text bg-light"><i class="lab la-twitter text-dark font-size-16 mr-1"></i> X (Twitter)</span>
                            </div>
                            <input type="hidden" name="types[]" value="twitter_link">
                            <input type="text" class="form-control" placeholder="https://x.com/..." name="twitter_link"
                                value="{{ get_setting('twitter_link') }}">
                        </div>
                    </div>

                    <div class="col-md-6 mb-3 mb-md-0">
                        <div class="input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text bg-light"><i class="lab la-youtube text-danger font-size-16 mr-1"></i> YouTube</span>
                            </div>
                            <input type="hidden" name="types[]" value="youtube_link">
                            <input type="text" class="form-control" placeholder="https://youtube.com/..." name="youtube_link"
                                value="{{ get_setting('youtube_link') }}">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text bg-light"><i class="lab la-whatsapp text-success font-size-16 mr-1"></i> WhatsApp</span>
                            </div>
                            <input type="hidden" name="types[]" value="whatsapp_link">
                            <input type="text" class="form-control" placeholder="https://wa.me/..." name="whatsapp_link"
                                value="{{ get_setting('whatsapp_link') }}">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ============================================================
        SECTION 3: COMPANIES NAVIGATION COLUMN (REPEATER)
    ============================================================ --}}
    <div class="card shadow-none bg-light border mb-4">
        <div class="card-header bg-white border-bottom d-flex align-items-center justify-content-between py-3 flex-wrap">
            <div>
                <h6 class="mb-0 font-weight-bold text-dark d-flex align-items-center">
                    <i class="las la-building mr-2 font-size-18" style="color: #bd9d54;"></i>
                    Column 2: Companies Navigation Links
                </h6>
                <small class="text-muted">Manage the list of subsidiary company links shown in the footer</small>
            </div>
            <button type="button" class="btn btn-sm btn-primary font-weight-bold" onclick="addCompanyRow()" style="background-color: #bd9d54; border-color: #bd9d54;">
                <i class="las la-plus mr-1"></i> Add Company
            </button>
        </div>
        <div class="card-body bg-white">
            <div class="form-group row mb-4">
                <label class="col-md-3 col-form-label font-weight-medium">Column Heading Title</label>
                <div class="col-md-4 mb-2 mb-md-0">
                    <div class="input-group input-group-sm">
                        <div class="input-group-prepend"><span class="input-group-text bg-light"><img src="{{ static_asset('assets/img/flags/en.png') }}" height="11"></span></div>
                        <input type="hidden" name="types[]" value="footer_companies_title">
                        <input type="text" class="form-control" name="footer_companies_title"
                            value="{{ get_setting('footer_companies_title', 'COMPANIES', 'en') }}"
                            placeholder="COMPANIES">
                    </div>
                </div>
                <div class="col-md-5">
                    <div class="input-group input-group-sm">
                        <div class="input-group-prepend"><span class="input-group-text bg-light"><img src="{{ static_asset('assets/img/flags/ae.png') }}" height="11"></span></div>
                        <input type="hidden" name="types[]" value="ar_footer_companies_title">
                        <input type="text" class="form-control text-right" dir="rtl" name="ar_footer_companies_title"
                            value="{{ get_setting('ar_footer_companies_title', 'الشركات', 'ar') }}"
                            placeholder="الشركات">
                    </div>
                </div>
            </div>

            <div class="border-top pt-3">
                <input type="hidden" name="types[]" value="footer_companies_labels">
                <input type="hidden" name="types[]" value="ar_footer_companies_labels">
                <input type="hidden" name="types[]" value="footer_companies_links">

                {{-- Table Headers on Desktop --}}
                <div class="row gutters-10 font-weight-bold text-muted mb-2 d-none d-md-flex" style="font-size: 11px; text-transform: uppercase;">
                    <div class="col-md-4">Company Name (English)</div>
                    <div class="col-md-4">Company Name (Arabic)</div>
                    <div class="col-md-3">Destination Link (URL)</div>
                    <div class="col-md-1 text-center">Action</div>
                </div>

                <div id="companiesContainer">
                    @php
                        $compLabelsEn = json_decode(get_setting('footer_companies_labels', '[]', 'en'), true) ?: ['Amaco Concrete Industries', 'Hubtec Dubai', 'Riyah Baynouna Real Estate', 'ACI Contracting & Transportation'];
                        $compLabelsAr = json_decode(get_setting('ar_footer_companies_labels', '[]', 'ar'), true) ?: ['شركة أماكو للصناعات الخرسانية', 'هابتك دبي', 'رياح بينونة العقارية', 'إيه سي آي للمقاولات والنقل'];
                        $compLinks = json_decode(get_setting('footer_companies_links', '[]'), true) ?: ['/subsidiary/amaco-concrete-industries', '/subsidiary/hubtec-dubai', '/subsidiary/riyah-baynouna', '/subsidiary/aci-contracting-transportation'];
                    @endphp

                    @foreach ($compLabelsEn as $k => $cName)
                        <div class="card shadow-none border bg-light p-2 mb-2 repeater-row">
                            <div class="row gutters-10 align-items-center">
                                <div class="col-md-4 mb-2 mb-md-0">
                                    <div class="input-group input-group-sm">
                                        <div class="input-group-prepend"><span class="input-group-text bg-white"><img src="{{ static_asset('assets/img/flags/en.png') }}" height="11"></span></div>
                                        <input type="text" class="form-control" name="footer_companies_labels[]"
                                            value="{{ $cName }}" placeholder="Company Name (EN)">
                                    </div>
                                </div>
                                <div class="col-md-4 mb-2 mb-md-0">
                                    <div class="input-group input-group-sm">
                                        <div class="input-group-prepend"><span class="input-group-text bg-white"><img src="{{ static_asset('assets/img/flags/ae.png') }}" height="11"></span></div>
                                        <input type="text" class="form-control text-right" dir="rtl" name="ar_footer_companies_labels[]"
                                            value="{{ $compLabelsAr[$k] ?? '' }}" placeholder="اسم الشركة (AR)">
                                    </div>
                                </div>
                                <div class="col-md-3 mb-2 mb-md-0">
                                    <input type="text" class="form-control form-control-sm" name="footer_companies_links[]"
                                        value="{{ $compLinks[$k] ?? '#' }}" placeholder="URL (e.g. /subsidiary/...)">
                                </div>
                                <div class="col-md-1 text-center">
                                    <button type="button" class="btn btn-sm btn-icon btn-circle btn-soft-danger" onclick="$(this).closest('.repeater-row').fadeOut(200, function(){ $(this).remove(); });" title="Remove">
                                        <i class="las la-trash font-size-16"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- ============================================================
        SECTION 4: USEFUL LINKS NAVIGATION COLUMN (REPEATER)
    ============================================================ --}}
    <div class="card shadow-none bg-light border mb-4">
        <div class="card-header bg-white border-bottom d-flex align-items-center justify-content-between py-3 flex-wrap">
            <div>
                <h6 class="mb-0 font-weight-bold text-dark d-flex align-items-center">
                    <i class="las la-link mr-2 font-size-18" style="color: #bd9d54;"></i>
                    Column 3: Useful Links Navigation
                </h6>
                <small class="text-muted">Manage quick links such as Home, About Us, Services, News, Contact</small>
            </div>
            <button type="button" class="btn btn-sm btn-primary font-weight-bold" onclick="addUsefulLinkRow()" style="background-color: #bd9d54; border-color: #bd9d54;">
                <i class="las la-plus mr-1"></i> Add Link
            </button>
        </div>
        <div class="card-body bg-white">
            <div class="form-group row mb-4">
                <label class="col-md-3 col-form-label font-weight-medium">Column Heading Title</label>
                <div class="col-md-4 mb-2 mb-md-0">
                    <div class="input-group input-group-sm">
                        <div class="input-group-prepend"><span class="input-group-text bg-light"><img src="{{ static_asset('assets/img/flags/en.png') }}" height="11"></span></div>
                        <input type="hidden" name="types[]" value="footer_useful_links_title">
                        <input type="text" class="form-control" name="footer_useful_links_title"
                            value="{{ get_setting('footer_useful_links_title', 'USEFUL LINKS', 'en') }}"
                            placeholder="USEFUL LINKS">
                    </div>
                </div>
                <div class="col-md-5">
                    <div class="input-group input-group-sm">
                        <div class="input-group-prepend"><span class="input-group-text bg-light"><img src="{{ static_asset('assets/img/flags/ae.png') }}" height="11"></span></div>
                        <input type="hidden" name="types[]" value="ar_footer_useful_links_title">
                        <input type="text" class="form-control text-right" dir="rtl" name="ar_footer_useful_links_title"
                            value="{{ get_setting('ar_footer_useful_links_title', 'روابط مفيدة', 'ar') }}"
                            placeholder="روابط مفيدة">
                    </div>
                </div>
            </div>

            <div class="border-top pt-3">
                <input type="hidden" name="types[]" value="footer_useful_links_labels">
                <input type="hidden" name="types[]" value="ar_footer_useful_links_labels">
                <input type="hidden" name="types[]" value="footer_useful_links_urls">

                {{-- Table Headers on Desktop --}}
                <div class="row gutters-10 font-weight-bold text-muted mb-2 d-none d-md-flex" style="font-size: 11px; text-transform: uppercase;">
                    <div class="col-md-4">Link Label (English)</div>
                    <div class="col-md-4">Link Label (Arabic)</div>
                    <div class="col-md-3">Destination Link (URL)</div>
                    <div class="col-md-1 text-center">Action</div>
                </div>

                <div id="usefulLinksContainer">
                    @php
                        $usefulLabelsEn = json_decode(get_setting('footer_useful_links_labels', '[]', 'en'), true) ?: ['Home', 'About Us', 'Shares & Investment', 'Services', 'News', 'Contact Us'];
                        $usefulLabelsAr = json_decode(get_setting('ar_footer_useful_links_labels', '[]', 'ar'), true) ?: ['الرئيسية', 'من نحن', 'الأسهم والاستثمار', 'خدماتنا', 'الأخبار', 'اتصل بنا'];
                        $usefulUrls = json_decode(get_setting('footer_useful_links_urls', '[]'), true) ?: ['/', '/about', '/subsidiaries', '/services', '/blogs', '/contact'];
                    @endphp

                    @foreach ($usefulLabelsEn as $k => $uLabel)
                        <div class="card shadow-none border bg-light p-2 mb-2 repeater-row">
                            <div class="row gutters-10 align-items-center">
                                <div class="col-md-4 mb-2 mb-md-0">
                                    <div class="input-group input-group-sm">
                                        <div class="input-group-prepend"><span class="input-group-text bg-white"><img src="{{ static_asset('assets/img/flags/en.png') }}" height="11"></span></div>
                                        <input type="text" class="form-control" name="footer_useful_links_labels[]"
                                            value="{{ $uLabel }}" placeholder="Link Label (EN)">
                                    </div>
                                </div>
                                <div class="col-md-4 mb-2 mb-md-0">
                                    <div class="input-group input-group-sm">
                                        <div class="input-group-prepend"><span class="input-group-text bg-white"><img src="{{ static_asset('assets/img/flags/ae.png') }}" height="11"></span></div>
                                        <input type="text" class="form-control text-right" dir="rtl" name="ar_footer_useful_links_labels[]"
                                            value="{{ $usefulLabelsAr[$k] ?? '' }}" placeholder="عنوان الرابط (AR)">
                                    </div>
                                </div>
                                <div class="col-md-3 mb-2 mb-md-0">
                                    <input type="text" class="form-control form-control-sm" name="footer_useful_links_urls[]"
                                        value="{{ $usefulUrls[$k] ?? '#' }}" placeholder="URL (e.g. /about)">
                                </div>
                                <div class="col-md-1 text-center">
                                    <button type="button" class="btn btn-sm btn-icon btn-circle btn-soft-danger" onclick="$(this).closest('.repeater-row').fadeOut(200, function(){ $(this).remove(); });" title="Remove">
                                        <i class="las la-trash font-size-16"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- ============================================================
        SECTION 5: REACH TO US & FACTORY ADDRESS (SIDE BY SIDE)
    ============================================================ --}}
    <div class="row gutters-15">
        {{-- REACH TO US (OFFICE CONTACT) --}}
        <div class="col-lg-6">
            <div class="card shadow-none bg-light border mb-4">
                <div class="card-header bg-white border-bottom py-3">
                    <h6 class="mb-0 font-weight-bold text-dark d-flex align-items-center">
                        <i class="las la-map-marker-alt mr-2 font-size-18" style="color: #bd9d54;"></i>
                        Column 4: Reach To Us (Office Contact)
                    </h6>
                </div>
                <div class="card-body bg-white">
                    <div class="form-group row">
                        <label class="col-md-3 col-form-label font-weight-medium">Heading Title</label>
                        <div class="col-md-9">
                            <div class="row gutters-5">
                                <div class="col-6">
                                    <div class="input-group input-group-sm">
                                        <div class="input-group-prepend"><span class="input-group-text bg-light"><img src="{{ static_asset('assets/img/flags/en.png') }}" height="11"></span></div>
                                        <input type="hidden" name="types[]" value="footer_reach_title">
                                        <input type="text" class="form-control" name="footer_reach_title"
                                            value="{{ get_setting('footer_reach_title', 'REACH TO US', 'en') }}"
                                            placeholder="REACH TO US">
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="input-group input-group-sm">
                                        <div class="input-group-prepend"><span class="input-group-text bg-light"><img src="{{ static_asset('assets/img/flags/ae.png') }}" height="11"></span></div>
                                        <input type="hidden" name="types[]" value="ar_footer_reach_title">
                                        <input type="text" class="form-control text-right" dir="rtl" name="ar_footer_reach_title"
                                            value="{{ get_setting('ar_footer_reach_title', 'تواصل معنا', 'ar') }}"
                                            placeholder="تواصل معنا">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-md-3 col-form-label font-weight-medium">
                            <img src="{{ static_asset('assets/img/flags/en.png') }}" height="11" class="mr-1"> Office Address (EN)
                        </label>
                        <div class="col-md-9">
                            <input type="hidden" name="types[]" value="footer_office_address">
                            <textarea class="form-control" name="footer_office_address" rows="3"
                                placeholder="Office: The Curve Building, Office M61,62, Sheik Zayed Rd, Dubai, UAE">{{ get_setting('footer_office_address', 'Office: The Curve Building, Office M61,62, Sheik Zayed Rd, Dubai, UAE', 'en') }}</textarea>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-md-3 col-form-label font-weight-medium">
                            <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="11" class="mr-1"> Office Address (AR)
                        </label>
                        <div class="col-md-9">
                            <input type="hidden" name="types[]" value="ar_footer_office_address">
                            <textarea class="form-control text-right" dir="rtl" name="ar_footer_office_address" rows="3"
                                placeholder="المكتب: مبنى ذا كيرف، مكتب M61,62، شارع الشيخ زايد، دبي، الإمارات العربية المتحدة">{{ get_setting('ar_footer_office_address', 'المكتب: مبنى ذا كيرف، مكتب M61,62، شارع الشيخ زايد، دبي، الإمارات العربية المتحدة', 'ar') }}</textarea>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-md-3 col-form-label font-weight-medium">
                            <i class="las la-phone mr-1 text-success"></i> Phone Number
                        </label>
                        <div class="col-md-9">
                            <input type="hidden" name="types[]" value="footer_office_phone">
                            <input type="text" class="form-control form-control-sm" name="footer_office_phone"
                                value="{{ get_setting('footer_office_phone', '+971 4 3884465') }}"
                                placeholder="+971 4 3884465">
                        </div>
                    </div>

                    <div class="form-group row mb-0">
                        <label class="col-md-3 col-form-label font-weight-medium">
                            <i class="las la-envelope mr-1 text-primary"></i> Email Address
                        </label>
                        <div class="col-md-9">
                            <input type="hidden" name="types[]" value="footer_office_email">
                            <input type="email" class="form-control form-control-sm" name="footer_office_email"
                                value="{{ get_setting('footer_office_email', 'info@hubtecdubai.com') }}"
                                placeholder="info@hubtecdubai.com">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- FACTORY ADDRESS --}}
        <div class="col-lg-6">
            <div class="card shadow-none bg-light border mb-4">
                <div class="card-header bg-white border-bottom py-3">
                    <h6 class="mb-0 font-weight-bold text-dark d-flex align-items-center">
                        <i class="las la-industry mr-2 font-size-18" style="color: #bd9d54;"></i>
                        Column 5: Factory Address & Contacts
                    </h6>
                </div>
                <div class="card-body bg-white">
                    <div class="form-group row">
                        <label class="col-md-3 col-form-label font-weight-medium">Heading Title</label>
                        <div class="col-md-9">
                            <div class="row gutters-5">
                                <div class="col-6">
                                    <div class="input-group input-group-sm">
                                        <div class="input-group-prepend"><span class="input-group-text bg-light"><img src="{{ static_asset('assets/img/flags/en.png') }}" height="11"></span></div>
                                        <input type="hidden" name="types[]" value="footer_factory_title">
                                        <input type="text" class="form-control" name="footer_factory_title"
                                            value="{{ get_setting('footer_factory_title', 'FACTORY ADDRESS', 'en') }}"
                                            placeholder="FACTORY ADDRESS">
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="input-group input-group-sm">
                                        <div class="input-group-prepend"><span class="input-group-text bg-light"><img src="{{ static_asset('assets/img/flags/ae.png') }}" height="11"></span></div>
                                        <input type="hidden" name="types[]" value="ar_footer_factory_title">
                                        <input type="text" class="form-control text-right" dir="rtl" name="ar_footer_factory_title"
                                            value="{{ get_setting('ar_footer_factory_title', 'عنوان المصنع', 'ar') }}"
                                            placeholder="عنوان المصنع">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-md-3 col-form-label font-weight-medium">
                            <img src="{{ static_asset('assets/img/flags/en.png') }}" height="11" class="mr-1"> Factory Address (EN)
                        </label>
                        <div class="col-md-9">
                            <input type="hidden" name="types[]" value="footer_factory_address">
                            <textarea class="form-control" name="footer_factory_address" rows="3"
                                placeholder="Kizad Industrial Area, Abu Dhabi UAE">{{ get_setting('footer_factory_address', 'Kizad Industrial Area, Abu Dhabi UAE', 'en') }}</textarea>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-md-3 col-form-label font-weight-medium">
                            <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="11" class="mr-1"> Factory Address (AR)
                        </label>
                        <div class="col-md-9">
                            <input type="hidden" name="types[]" value="ar_footer_factory_address">
                            <textarea class="form-control text-right" dir="rtl" name="ar_footer_factory_address" rows="3"
                                placeholder="منطقة كيزاد الصناعية، أبوظبي، الإمارات العربية المتحدة">{{ get_setting('ar_footer_factory_address', 'منطقة كيزاد الصناعية، أبوظبي، الإمارات العربية المتحدة', 'ar') }}</textarea>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-md-3 col-form-label font-weight-medium">
                            <i class="las la-phone mr-1 text-success"></i> Phone Number
                        </label>
                        <div class="col-md-9">
                            <input type="hidden" name="types[]" value="footer_factory_phone">
                            <input type="text" class="form-control form-control-sm" name="footer_factory_phone"
                                value="{{ get_setting('footer_factory_phone', '+971 12 876 6022') }}"
                                placeholder="+971 12 876 6022">
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-md-3 col-form-label font-weight-medium">
                            <i class="las la-envelope mr-1 text-primary"></i> Primary Email
                        </label>
                        <div class="col-md-9">
                            <input type="hidden" name="types[]" value="footer_factory_email">
                            <input type="email" class="form-control form-control-sm" name="footer_factory_email"
                                value="{{ get_setting('footer_factory_email', 'info@amacodubai.com') }}"
                                placeholder="info@amacodubai.com">
                        </div>
                    </div>

                    <div class="form-group row mb-0">
                        <label class="col-md-3 col-form-label font-weight-medium">
                            <i class="las la-envelope-open mr-1 text-info"></i> Sales Email
                        </label>
                        <div class="col-md-9">
                            <input type="hidden" name="types[]" value="footer_factory_email_secondary">
                            <input type="email" class="form-control form-control-sm" name="footer_factory_email_secondary"
                                value="{{ get_setting('footer_factory_email_secondary', 'sales@amacodubai.com') }}"
                                placeholder="sales@amacodubai.com">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ============================================================
        SECTION 6: FOOTER BOTTOM BAR (COPYRIGHT & CREDITS)
    ============================================================ --}}
    <div class="card shadow-none bg-light border mb-4">
        <div class="card-header bg-white border-bottom py-3">
            <h6 class="mb-0 font-weight-bold text-dark d-flex align-items-center">
                <i class="las la-copyright mr-2 font-size-18" style="color: #bd9d54;"></i>
                Footer Bottom Bar (Copyright & Credits)
            </h6>
        </div>
        <div class="card-body bg-white">
            <div class="form-group row">
                <label class="col-md-3 col-form-label font-weight-medium">
                    <img src="{{ static_asset('assets/img/flags/en.png') }}" height="11" class="mr-1"> Copyright Text (EN)
                </label>
                <div class="col-md-9">
                    <input type="hidden" name="types[]" value="frontend_copyright_text">
                    <input type="text" class="form-control form-control-sm" name="frontend_copyright_text"
                        value="{{ get_setting('frontend_copyright_text', 'Copyright 2026 AMACO INVESTMENT GROUP. All Rights Reserved.', 'en') }}"
                        placeholder="Copyright 2026 AMACO INVESTMENT GROUP. All Rights Reserved.">
                </div>
            </div>

            <div class="form-group row">
                <label class="col-md-3 col-form-label font-weight-medium">
                    <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="11" class="mr-1"> Copyright Text (AR)
                </label>
                <div class="col-md-9">
                    <input type="hidden" name="types[]" value="ar_frontend_copyright_text">
                    <input type="text" class="form-control form-control-sm text-right" dir="rtl" name="ar_frontend_copyright_text"
                        value="{{ get_setting('ar_frontend_copyright_text', 'حقوق النشر 2026 مجموعة أماكو للاستثمار. جميع الحقوق محفوظة.', 'ar') }}"
                        placeholder="حقوق النشر 2026 مجموعة أماكو للاستثمار. جميع الحقوق محفوظة.">
                </div>
            </div>

        </div>
    </div>

    {{-- Bottom Submit Action --}}
    <div class="text-right mb-5">
        <button type="submit" class="btn btn-primary shadow-sm font-weight-bold px-4" style="background-color: #bd9d54; border-color: #bd9d54;">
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

@section('script')
<script>
    function addCompanyRow() {
        var html = `
            <div class="card shadow-none border bg-light p-2 mb-2 repeater-row">
                <div class="row gutters-10 align-items-center">
                    <div class="col-md-4 mb-2 mb-md-0">
                        <div class="input-group input-group-sm">
                            <div class="input-group-prepend"><span class="input-group-text bg-white"><img src="{{ static_asset('assets/img/flags/en.png') }}" height="11"></span></div>
                            <input type="text" class="form-control" name="footer_companies_labels[]" placeholder="Company Name (EN)">
                        </div>
                    </div>
                    <div class="col-md-4 mb-2 mb-md-0">
                        <div class="input-group input-group-sm">
                            <div class="input-group-prepend"><span class="input-group-text bg-white"><img src="{{ static_asset('assets/img/flags/ae.png') }}" height="11"></span></div>
                            <input type="text" class="form-control text-right" dir="rtl" name="ar_footer_companies_labels[]" placeholder="اسم الشركة (AR)">
                        </div>
                    </div>
                    <div class="col-md-3 mb-2 mb-md-0">
                        <input type="text" class="form-control form-control-sm" name="footer_companies_links[]" placeholder="URL (e.g. /subsidiary/...)">
                    </div>
                    <div class="col-md-1 text-center">
                        <button type="button" class="btn btn-sm btn-icon btn-circle btn-soft-danger" onclick="$(this).closest('.repeater-row').fadeOut(200, function(){ $(this).remove(); });" title="Remove">
                            <i class="las la-trash font-size-16"></i>
                        </button>
                    </div>
                </div>
            </div>
        `;
        $('#companiesContainer').append(html);
    }

    function addUsefulLinkRow() {
        var html = `
            <div class="card shadow-none border bg-light p-2 mb-2 repeater-row">
                <div class="row gutters-10 align-items-center">
                    <div class="col-md-4 mb-2 mb-md-0">
                        <div class="input-group input-group-sm">
                            <div class="input-group-prepend"><span class="input-group-text bg-white"><img src="{{ static_asset('assets/img/flags/en.png') }}" height="11"></span></div>
                            <input type="text" class="form-control" name="footer_useful_links_labels[]" placeholder="Link Label (EN)">
                        </div>
                    </div>
                    <div class="col-md-4 mb-2 mb-md-0">
                        <div class="input-group input-group-sm">
                            <div class="input-group-prepend"><span class="input-group-text bg-white"><img src="{{ static_asset('assets/img/flags/ae.png') }}" height="11"></span></div>
                            <input type="text" class="form-control text-right" dir="rtl" name="ar_footer_useful_links_labels[]" placeholder="عنوان الرابط (AR)">
                        </div>
                    </div>
                    <div class="col-md-3 mb-2 mb-md-0">
                        <input type="text" class="form-control form-control-sm" name="footer_useful_links_urls[]" placeholder="URL (e.g. /services)">
                    </div>
                    <div class="col-md-1 text-center">
                        <button type="button" class="btn btn-sm btn-icon btn-circle btn-soft-danger" onclick="$(this).closest('.repeater-row').fadeOut(200, function(){ $(this).remove(); });" title="Remove">
                            <i class="las la-trash font-size-16"></i>
                        </button>
                    </div>
                </div>
            </div>
        `;
        $('#usefulLinksContainer').append(html);
    }
</script>
@endsection
