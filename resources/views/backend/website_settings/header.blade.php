@extends('backend.layouts.app')

@section('content')

<div class="aiz-titlebar text-left mt-2 mb-3">
    <div class="row align-items-center">
        <div class="col">
            <h1 class="h3 font-weight-bold">Website Header Settings</h1>
            <p class="text-muted mb-0">Manage header logo and slide-out navigation drawer contents</p>
        </div>
        <div class="col-auto">
            <button type="button" onclick="document.getElementById('header-settings-form').submit();" class="btn btn-sm btn-primary" style="background-color: #bd9d54; border-color: #bd9d54;">
                <i class="las la-save mr-1"></i> Save Settings
            </button>
        </div>
    </div>
</div>

<form action="{{ route('business_settings.update_settings') }}" method="POST" enctype="multipart/form-data" id="header-settings-form">
    @csrf

    <div class="row gutters-15">
        {{-- Section 1: Header Logo --}}
        <div class="col-lg-6">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white border-bottom py-3">
                    <h6 class="mb-0 font-weight-bold text-dark d-flex align-items-center">
                        <i class="las la-image text-primary mr-2 font-size-18" style="color: #bd9d54 !important;"></i>
                        Header Logo Settings
                    </h6>
                </div>
                <div class="card-body">
                    {{-- Primary Header Logo --}}
                    <div class="form-group mb-4">
                        <label class="form-label font-weight-bold text-dark">
                            Primary Header Logo
                            <span class="text-danger">*</span>
                        </label>
                        <div class="input-group" data-toggle="aizuploader" data-type="image">
                            <div class="input-group-prepend">
                                <div class="input-group-text bg-soft-secondary font-weight-medium">Browse</div>
                            </div>
                            <div class="form-control file-amount">Choose File</div>
                            <input type="hidden" name="types[]" value="header_logo">
                            <input type="hidden" name="header_logo" class="selected-files"
                                value="{{ get_setting('header_logo') }}">
                        </div>
                        <div class="file-preview box sm mt-2"></div>
                        <small class="text-muted d-block mt-1">Recommended size: 240x60px, transparent PNG or SVG for clean rendering across all screen sizes.</small>
                    </div>

                    {{-- White / Transparent Header Logo --}}
                    <div class="form-group mb-2">
                        <label class="form-label font-weight-bold text-dark">
                            White / Dark Header Logo (Optional)
                        </label>
                        <div class="input-group" data-toggle="aizuploader" data-type="image">
                            <div class="input-group-prepend">
                                <div class="input-group-text bg-soft-secondary font-weight-medium">Browse</div>
                            </div>
                            <div class="form-control file-amount">Choose File</div>
                            <input type="hidden" name="types[]" value="header_logo_white">
                            <input type="hidden" name="header_logo_white" class="selected-files"
                                value="{{ get_setting('header_logo_white') }}">
                        </div>
                        <div class="file-preview box sm mt-2"></div>
                        <small class="text-muted d-block mt-1">Light/white logo variant used when header has a dark or transparent overlay.</small>
                    </div>
                </div>
            </div>

            {{-- Section 3: Contact & Top Bar Info --}}
            <div class="card shadow-sm border-0 mb-4 d-none">
                <div class="card-header bg-white border-bottom py-3">
                    <h6 class="mb-0 font-weight-bold text-dark d-flex align-items-center">
                        <i class="las la-phone text-primary mr-2 font-size-18" style="color: #bd9d54 !important;"></i>
                        Header Contact & Info (Optional)
                    </h6>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <label class="font-weight-bold text-dark">Contact Email</label>
                        <input type="hidden" name="types[]" value="header_email">
                        <input type="email" class="form-control" placeholder="e.g. info@amaco.ae" name="header_email"
                            value="{{ get_setting('header_email') }}">
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold text-dark">Contact Phone</label>
                        <input type="hidden" name="types[]" value="header_phone">
                        <input type="text" class="form-control" placeholder="e.g. +971 4 388 4465" name="header_phone"
                            value="{{ get_setting('header_phone') }}">
                    </div>

                    <div class="form-group mb-0">
                        <label class="font-weight-bold text-dark">Address / Location</label>
                        <input type="hidden" name="types[]" value="header_address">
                        <input type="text" class="form-control" placeholder="e.g. Dubai, United Arab Emirates" name="header_address"
                            value="{{ get_setting('header_address') }}">
                    </div>
                </div>
            </div>
        </div>

        {{-- Section 2: Side Menu / Off-Canvas Drawer Details --}}
        <div class="col-lg-6">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white border-bottom d-flex align-items-center justify-content-between py-3 flex-wrap">
                    <div>
                        <h6 class="mb-0 font-weight-bold text-dark d-flex align-items-center">
                            <i class="las la-bars text-primary mr-2 font-size-18" style="color: #bd9d54 !important;"></i>
                            Slide-Out Menu / Drawer Content
                        </h6>
                        <small class="text-muted">Content displayed in the right off-canvas menu</small>
                    </div>
                    <ul class="nav nav-pills page-lang-nav" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" data-toggle="pill" href="#drawer_en" role="tab">English</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" data-toggle="pill" href="#drawer_ar" role="tab">Arabic</a>
                        </li>
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content">
                        {{-- English Tab Pane --}}
                        <div class="tab-pane fade show active" id="drawer_en" role="tabpanel">
                            {{-- English Subtitle --}}
                            <div class="form-group">
                                <label class="font-weight-bold text-dark">
                                    Drawer Subtitle / Tagline (English)
                                </label>
                                <input type="hidden" name="types[]" value="header_drawer_subtitle">
                                <input type="text" class="form-control" name="header_drawer_subtitle"
                                    value="{{ get_setting('header_drawer_subtitle', 'AMACO INVESTMENT GROUP', 'en') }}"
                                    placeholder="e.g. AMACO INVESTMENT GROUP">
                                <small class="text-muted">Small tagline displayed at top of drawer menu</small>
                            </div>

                            {{-- English Heading --}}
                            <div class="form-group">
                                <label class="font-weight-bold text-dark">
                                    Drawer Heading / Title (English)
                                </label>
                                <input type="hidden" name="types[]" value="header_drawer_title">
                                <input type="text" class="form-control" name="header_drawer_title"
                                    value="{{ get_setting('header_drawer_title', 'Our Companies - One Group, Multiple Industries', 'en') }}"
                                    placeholder="e.g. Our Companies - One Group, Multiple Industries">
                                <small class="text-muted">Main bold title inside the drawer menu</small>
                            </div>

                            {{-- English Description --}}
                            <div class="form-group mb-0">
                                <label class="font-weight-bold text-dark">
                                    Drawer Description (English)
                                </label>
                                <input type="hidden" name="types[]" value="header_drawer_description">
                                <textarea class="form-control" name="header_drawer_description" rows="5"
                                    placeholder="Enter drawer overview description...">{{ get_setting('header_drawer_description', "AMACO Investment Group brings together businesses operating across complementary industries. Each company contributes its expertise to the Group's wider investment strategy and long-term development.", 'en') }}</textarea>
                                <small class="text-muted">Brief overview paragraph introducing group companies in drawer</small>
                            </div>
                        </div>

                        {{-- Arabic Tab Pane --}}
                        <div class="tab-pane fade" id="drawer_ar" role="tabpanel">
                            {{-- Arabic Subtitle --}}
                            <div class="form-group">
                                <label class="font-weight-bold text-dark">
                                    Drawer Subtitle / Tagline (Arabic)
                                </label>
                                <input type="hidden" name="types[]" value="ar_header_drawer_subtitle">
                                <input type="text" class="form-control text-right" dir="rtl" name="ar_header_drawer_subtitle"
                                    value="{{ get_setting('ar_header_drawer_subtitle', 'مجموعة أماكو للاستثمار', 'ar') }}"
                                    placeholder="e.g. مجموعة أماكو للاستثمار">
                                <small class="text-muted">Small tagline displayed at top of drawer menu</small>
                            </div>

                            {{-- Arabic Heading --}}
                            <div class="form-group">
                                <label class="font-weight-bold text-dark">
                                    Drawer Heading / Title (Arabic)
                                </label>
                                <input type="hidden" name="types[]" value="ar_header_drawer_title">
                                <input type="text" class="form-control text-right" dir="rtl" name="ar_header_drawer_title"
                                    value="{{ get_setting('ar_header_drawer_title', 'شركاتنا - مجموعة واحدة، قطاعات متعددة', 'ar') }}"
                                    placeholder="e.g. شركاتنا - مجموعة واحدة، قطاعات متعددة">
                                <small class="text-muted">Main bold title inside the drawer menu</small>
                            </div>

                            {{-- Arabic Description --}}
                            <div class="form-group mb-0">
                                <label class="font-weight-bold text-dark">
                                    Drawer Description (Arabic)
                                </label>
                                <input type="hidden" name="types[]" value="ar_header_drawer_description">
                                <textarea class="form-control text-right" dir="rtl" name="ar_header_drawer_description" rows="5"
                                    placeholder="أدخل النص التعريفي للقائمة الجانبية...">{{ get_setting('ar_header_drawer_description', 'تضم مجموعة أماكو للاستثمار باقة رائدة من الشركات العاملة في قطاعات حيوية ومتكاملة، تسهم كل منها بخبراتها المتخصصة في تحقيق الرؤية الاستثمارية الشاملة للمجموعة ودعم مسيرة التنمية طويلة الأجل.', 'ar') }}</textarea>
                                <small class="text-muted">Brief overview paragraph introducing group companies in drawer</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Action Button Card --}}
            <div class="text-right mb-4">
                <button type="submit" class="btn btn-sm btn-primary shadow-sm font-weight-bold px-4" style="background-color: #bd9d54; border-color: #bd9d54;">
                    <i class="las la-save mr-1"></i> Save Header Settings
                </button>
            </div>
        </div>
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
