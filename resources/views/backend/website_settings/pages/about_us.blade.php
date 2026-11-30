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
                    COMPANY OVERVIEW
                ============================================================= --}}
                <div class="card">
                    <div class="card-header">
                        <h6 class="mb-0">Company Overview</h6>
                    </div>

                    <div class="card-body">

                        <div class="form-group row">
                            <div class="col-md-12">
                                <label class="col-form-label">Section Title</label>

                                <input
                                    type="text"
                                    name="overview_title"
                                    value="{{ $settings['overview_title'] ?? '' }}"
                                    class="form-control form-control-sm"
                                    placeholder="About Our Company"
                                >
                            </div>
                        </div>

                        <div class="form-group row">
                            <div class="col-md-12">
                                <label class="col-form-label">Overview Heading</label>

                                <input
                                    type="text"
                                    name="overview_heading"
                                    value="{{ $settings['overview_heading'] ?? '' }}"
                                    class="form-control form-control-sm"
                                    placeholder="Who We Are"
                                >
                            </div>
                        </div>

                        <div class="form-group row">
                            <div class="col-md-12">
                                <label class="col-form-label">Overview Description</label>

                                <textarea
                                    name="overview_description"
                                    class="form-control aiz-text-editor"
                                    rows="6"
                                    placeholder="Enter company overview..."
                                >{{ $settings['overview_description'] ?? '' }}</textarea>
                            </div>
                        </div>

                        <div class="form-group row mb-0">
                            <div class="col-md-12">
                                <label class="col-form-label">Overview Image</label>

                                <div class="input-group" data-toggle="aizuploader" data-type="image">

                                    <div class="input-group-prepend">
                                        <div class="input-group-text bg-soft-secondary font-weight-medium">
                                            Browse
                                        </div>
                                    </div>

                                    <div class="form-control file-amount form-control-sm">
                                        Choose File
                                    </div>

                                    <input
                                        value="{{ old('overview_image', $settings['overview_image'] ?? '') }}"
                                        type="hidden"
                                        name="overview_image"
                                        class="selected-files"
                                    >

                                </div>

                                <div class="file-preview box sm"></div>
                            </div>
                        </div>

                    </div>
                </div>


                {{-- ============================================================
                    MISSION & VISION
                ============================================================= --}}
                <div class="card">
                    <div class="card-header">
                        <h6 class="mb-0">Mission & Vision</h6>
                    </div>

                    <div class="card-body">

                        {{-- Mission --}}
                        <div class="border-bottom pb-4 mb-4">

                            <h6 class="mb-3">
                                <u>Mission</u>
                            </h6>

                            <div class="form-group row">
                                <div class="col-md-12">
                                    <label class="col-form-label">Mission Title</label>

                                    <input
                                        type="text"
                                        name="mission_title"
                                        value="{{ $settings['mission_title'] ?? 'Our Mission' }}"
                                        class="form-control form-control-sm"
                                    >
                                </div>
                            </div>

                            <div class="form-group row mb-0">
                                <div class="col-md-12">
                                    <label class="col-form-label">Mission Description</label>

                                    <textarea
                                        name="mission_description"
                                        class="form-control aiz-text-editor"
                                        rows="5"
                                    >{{ $settings['mission_description'] ?? '' }}</textarea>
                                </div>
                            </div>

                        </div>


                        {{-- Vision --}}
                        <div>

                            <h6 class="mb-3">
                                <u>Vision</u>
                            </h6>

                            <div class="form-group row">
                                <div class="col-md-12">
                                    <label class="col-form-label">Vision Title</label>

                                    <input
                                        type="text"
                                        name="vision_title"
                                        value="{{ $settings['vision_title'] ?? 'Our Vision' }}"
                                        class="form-control form-control-sm"
                                    >
                                </div>
                            </div>

                            <div class="form-group row mb-0">
                                <div class="col-md-12">
                                    <label class="col-form-label">Vision Description</label>

                                    <textarea
                                        name="vision_description"
                                        class="form-control aiz-text-editor"
                                        rows="5"
                                    >{{ $settings['vision_description'] ?? '' }}</textarea>
                                </div>
                            </div>

                        </div>

                    </div>
                </div>


                {{-- ============================================================
                    CORE VALUES
                ============================================================= --}}
                <div class="card">
                    <div class="card-header">
                        <h6 class="mb-0">Core Values</h6>
                    </div>

                    <div class="card-body">

                        <div class="form-group row">
                            <div class="col-md-12">
                                <label class="col-form-label">Section Title</label>

                                <input
                                    type="text"
                                    name="core_values_title"
                                    value="{{ $settings['core_values_title'] ?? 'Our Core Values' }}"
                                    class="form-control form-control-sm"
                                >
                            </div>
                        </div>

                        <div class="form-group row">
                            <div class="col-md-12">
                                <label class="col-form-label">Section Description</label>

                                <textarea
                                    name="core_values_description"
                                    class="form-control"
                                    rows="3"
                                >{{ $settings['core_values_description'] ?? '' }}</textarea>
                            </div>
                        </div>

                        <div class="core-values-repeater">

                            <div data-repeater-list="core_values">

                                @forelse($coreValues as $value)

                                    <div data-repeater-item class="border rounded p-3 mb-3">

                                        <div class="row">

                                            <div class="col-md-4">
                                                <label>Value Title</label>

                                                <input
                                                    type="text"
                                                    name="title"
                                                    value="{{ $value['title'] ?? '' }}"
                                                    class="form-control form-control-sm"
                                                    placeholder="Integrity"
                                                >
                                            </div>

                                            <div class="col-md-4">
                                                <label>Icon</label>

                                                <input
                                                    type="text"
                                                    name="icon"
                                                    value="{{ $value['icon'] ?? '' }}"
                                                    class="form-control form-control-sm"
                                                    placeholder="la la-heart"
                                                >
                                            </div>

                                            <div class="col-md-3">
                                                <label>Description</label>

                                                <textarea
                                                    name="description"
                                                    class="form-control form-control-sm"
                                                    rows="2"
                                                >{{ $value['description'] ?? '' }}</textarea>
                                            </div>

                                            <div class="col-md-1 d-flex align-items-center">
                                                <button
                                                    type="button"
                                                    data-repeater-delete
                                                    class="btn btn-danger btn-sm"
                                                >
                                                    ×
                                                </button>
                                            </div>

                                        </div>

                                    </div>

                                @empty

                                    <div data-repeater-item class="border rounded p-3 mb-3">

                                        <div class="row">

                                            <div class="col-md-4">
                                                <label>Value Title</label>
                                                <input
                                                    type="text"
                                                    name="title"
                                                    class="form-control form-control-sm"
                                                    placeholder="Integrity"
                                                >
                                            </div>

                                            <div class="col-md-4">
                                                <label>Icon</label>
                                                <input
                                                    type="text"
                                                    name="icon"
                                                    class="form-control form-control-sm"
                                                    placeholder="la la-heart"
                                                >
                                            </div>

                                            <div class="col-md-3">
                                                <label>Description</label>
                                                <textarea
                                                    name="description"
                                                    class="form-control form-control-sm"
                                                    rows="2"
                                                ></textarea>
                                            </div>

                                            <div class="col-md-1 d-flex align-items-center">
                                                <button
                                                    type="button"
                                                    data-repeater-delete
                                                    class="btn btn-danger btn-sm"
                                                >
                                                    ×
                                                </button>
                                            </div>

                                        </div>

                                    </div>

                                @endforelse

                            </div>

                            <button
                                type="button"
                                data-repeater-create
                                class="btn btn-soft-primary btn-sm"
                            >
                                + Add Core Value
                            </button>

                        </div>

                    </div>
                </div>


                {{-- ============================================================
                    MANAGEMENT & TEAM
                ============================================================= --}}
                <div class="card">
                    <div class="card-header">
                        <h6 class="mb-0">Management & Team</h6>
                    </div>

                    <div class="card-body">

                        <div class="form-group row">
                            <div class="col-md-12">
                                <label class="col-form-label">Section Title</label>

                                <input
                                    type="text"
                                    name="team_title"
                                    value="{{ $settings['team_title'] ?? 'Management & Team' }}"
                                    class="form-control form-control-sm"
                                >
                            </div>
                        </div>

                        <div class="form-group row">
                            <div class="col-md-12">
                                <label class="col-form-label">Section Description</label>

                                <textarea
                                    name="team_description"
                                    class="form-control"
                                    rows="3"
                                >{{ $settings['team_description'] ?? '' }}</textarea>
                            </div>
                        </div>

                        <div class="team-repeater">

                            <div data-repeater-list="team_members">

                                @forelse($teamMembers as $member)

                                    <div data-repeater-item class="border rounded p-3 mb-3">

                                        <div class="row">

                                            <div class="col-md-4">
                                                <label>Name</label>

                                                <input
                                                    type="text"
                                                    name="name"
                                                    value="{{ $member['name'] ?? '' }}"
                                                    class="form-control form-control-sm"
                                                    placeholder="John Smith"
                                                >
                                            </div>

                                            <div class="col-md-4">
                                                <label>Designation</label>

                                                <input
                                                    type="text"
                                                    name="designation"
                                                    value="{{ $member['designation'] ?? '' }}"
                                                    class="form-control form-control-sm"
                                                    placeholder="Chief Executive Officer"
                                                >
                                            </div>

                                            <div class="col-md-3">
                                                <label>Profile Image</label>

                                                <div
                                                    class="input-group"
                                                    data-toggle="aizuploader"
                                                    data-type="image"
                                                >
                                                    <div class="input-group-prepend">
                                                        <div class="input-group-text bg-soft-secondary">
                                                            Browse
                                                        </div>
                                                    </div>

                                                    <div class="form-control file-amount">
                                                        Choose File
                                                    </div>

                                                    <input
                                                        type="hidden"
                                                        name="image"
                                                        value="{{ $member['image'] ?? '' }}"
                                                        class="selected-files"
                                                    >
                                                </div>

                                                <div class="file-preview box sm"></div>
                                            </div>

                                            <div class="col-md-1 d-flex align-items-center">
                                                <button
                                                    type="button"
                                                    data-repeater-delete
                                                    class="btn btn-danger btn-sm"
                                                >
                                                    ×
                                                </button>
                                            </div>

                                        </div>

                                        <div class="row mt-3">

                                            <div class="col-md-6">
                                                <label>Short Description</label>

                                                <textarea
                                                    name="description"
                                                    class="form-control form-control-sm"
                                                    rows="3"
                                                >{{ $member['description'] ?? '' }}</textarea>
                                            </div>

                                            <div class="col-md-6">
                                                <label>Profile / LinkedIn URL</label>

                                                <input
                                                    type="text"
                                                    name="profile_url"
                                                    value="{{ $member['profile_url'] ?? '' }}"
                                                    class="form-control form-control-sm"
                                                    placeholder="https://..."
                                                >
                                            </div>

                                        </div>

                                    </div>

                                @empty

                                    <div data-repeater-item class="border rounded p-3 mb-3">

                                        <div class="row">

                                            <div class="col-md-4">
                                                <label>Name</label>

                                                <input
                                                    type="text"
                                                    name="name"
                                                    class="form-control form-control-sm"
                                                >
                                            </div>

                                            <div class="col-md-4">
                                                <label>Designation</label>

                                                <input
                                                    type="text"
                                                    name="designation"
                                                    class="form-control form-control-sm"
                                                >
                                            </div>

                                            <div class="col-md-3">
                                                <label>Profile Image</label>

                                                <div
                                                    class="input-group"
                                                    data-toggle="aizuploader"
                                                    data-type="image"
                                                >
                                                    <div class="input-group-prepend">
                                                        <div class="input-group-text bg-soft-secondary">
                                                            Browse
                                                        </div>
                                                    </div>

                                                    <div class="form-control file-amount">
                                                        Choose File
                                                    </div>

                                                    <input
                                                        type="hidden"
                                                        name="image"
                                                        value=""
                                                        class="selected-files"
                                                    >
                                                </div>

                                                <div class="file-preview box sm"></div>
                                            </div>

                                            <div class="col-md-1 d-flex align-items-center">
                                                <button
                                                    type="button"
                                                    data-repeater-delete
                                                    class="btn btn-danger btn-sm"
                                                >
                                                    ×
                                                </button>
                                            </div>

                                        </div>

                                        <div class="row mt-3">

                                            <div class="col-md-6">
                                                <label>Short Description</label>

                                                <textarea
                                                    name="description"
                                                    class="form-control form-control-sm"
                                                    rows="3"
                                                ></textarea>
                                            </div>

                                            <div class="col-md-6">
                                                <label>Profile / LinkedIn URL</label>

                                                <input
                                                    type="text"
                                                    name="profile_url"
                                                    class="form-control form-control-sm"
                                                >
                                            </div>

                                        </div>

                                    </div>

                                @endforelse

                            </div>

                            <button
                                type="button"
                                data-repeater-create
                                class="btn btn-soft-primary btn-sm"
                            >
                                + Add Team Member
                            </button>

                        </div>

                    </div>
                </div>


                {{-- ============================================================
                    COMPANY TIMELINE & MILESTONES
                ============================================================= --}}
                <div class="card">
                    <div class="card-header">
                        <h6 class="mb-0">Company Timeline & Milestones</h6>
                    </div>

                    <div class="card-body">

                        <div class="form-group row">
                            <div class="col-md-12">
                                <label class="col-form-label">Section Title</label>

                                <input
                                    type="text"
                                    name="timeline_title"
                                    value="{{ $settings['timeline_title'] ?? 'Our Journey' }}"
                                    class="form-control form-control-sm"
                                >
                            </div>
                        </div>

                        <div class="form-group row">
                            <div class="col-md-12">
                                <label class="col-form-label">Section Description</label>

                                <textarea
                                    name="timeline_description"
                                    class="form-control"
                                    rows="3"
                                >{{ $settings['timeline_description'] ?? '' }}</textarea>
                            </div>
                        </div>

                        <div class="timeline-repeater">

                            <div data-repeater-list="timeline">

                                @forelse($timeline as $item)

                                    <div data-repeater-item class="border rounded p-3 mb-3">

                                        <div class="row">

                                            <div class="col-md-2">
                                                <label>Year / Date</label>

                                                <input
                                                    type="text"
                                                    name="year"
                                                    value="{{ $item['year'] ?? '' }}"
                                                    class="form-control form-control-sm"
                                                    placeholder="2026"
                                                >
                                            </div>

                                            <div class="col-md-3">
                                                <label>Milestone Title</label>

                                                <input
                                                    type="text"
                                                    name="title"
                                                    value="{{ $item['title'] ?? '' }}"
                                                    class="form-control form-control-sm"
                                                >
                                            </div>

                                            <div class="col-md-5">
                                                <label>Description</label>

                                                <textarea
                                                    name="description"
                                                    class="form-control form-control-sm"
                                                    rows="2"
                                                >{{ $item['description'] ?? '' }}</textarea>
                                            </div>

                                            <div class="col-md-1">
                                                <label>Image</label>

                                                <div
                                                    class="input-group"
                                                    data-toggle="aizuploader"
                                                    data-type="image"
                                                >
                                                    <div class="input-group-prepend">
                                                        <div class="input-group-text bg-soft-secondary">
                                                            Browse
                                                        </div>
                                                    </div>

                                                    <div class="form-control file-amount">
                                                        File
                                                    </div>

                                                    <input
                                                        type="hidden"
                                                        name="image"
                                                        value="{{ $item['image'] ?? '' }}"
                                                        class="selected-files"
                                                    >
                                                </div>
                                            </div>

                                            <div class="col-md-1 d-flex align-items-center">
                                                <button
                                                    type="button"
                                                    data-repeater-delete
                                                    class="btn btn-danger btn-sm"
                                                >
                                                    ×
                                                </button>
                                            </div>

                                        </div>

                                    </div>

                                @empty

                                    <div data-repeater-item class="border rounded p-3 mb-3">

                                        <div class="row">

                                            <div class="col-md-2">
                                                <label>Year / Date</label>
                                                <input
                                                    type="text"
                                                    name="year"
                                                    class="form-control form-control-sm"
                                                >
                                            </div>

                                            <div class="col-md-3">
                                                <label>Milestone Title</label>
                                                <input
                                                    type="text"
                                                    name="title"
                                                    class="form-control form-control-sm"
                                                >
                                            </div>

                                            <div class="col-md-5">
                                                <label>Description</label>
                                                <textarea
                                                    name="description"
                                                    class="form-control form-control-sm"
                                                    rows="2"
                                                ></textarea>
                                            </div>

                                            <div class="col-md-1">
                                                <label>Image</label>

                                                <div
                                                    class="input-group"
                                                    data-toggle="aizuploader"
                                                    data-type="image"
                                                >
                                                    <div class="input-group-prepend">
                                                        <div class="input-group-text bg-soft-secondary">
                                                            Browse
                                                        </div>
                                                    </div>

                                                    <div class="form-control file-amount">
                                                        File
                                                    </div>

                                                    <input
                                                        type="hidden"
                                                        name="image"
                                                        value=""
                                                        class="selected-files"
                                                    >
                                                </div>
                                            </div>

                                            <div class="col-md-1 d-flex align-items-center">
                                                <button
                                                    type="button"
                                                    data-repeater-delete
                                                    class="btn btn-danger btn-sm"
                                                >
                                                    ×
                                                </button>
                                            </div>

                                        </div>

                                    </div>

                                @endforelse

                            </div>

                            <button
                                type="button"
                                data-repeater-create
                                class="btn btn-soft-primary btn-sm"
                            >
                                + Add Milestone
                            </button>

                        </div>

                    </div>
                </div>


                {{-- ============================================================
                    IMPORTANT DOCUMENTS
                ============================================================= --}}
                <div class="card">
                    <div class="card-header">
                        <h6 class="mb-0">Important Documents</h6>
                    </div>

                    <div class="card-body">

                        <div class="form-group row">
                            <div class="col-md-12">
                                <label class="col-form-label">Section Title</label>

                                <input
                                    type="text"
                                    name="documents_title"
                                    value="{{ $settings['documents_title'] ?? 'Important Documents' }}"
                                    class="form-control form-control-sm"
                                >
                            </div>
                        </div>

                        <div class="form-group row">
                            <div class="col-md-12">
                                <label class="col-form-label">Section Description</label>

                                <textarea
                                    name="documents_description"
                                    class="form-control"
                                    rows="3"
                                >{{ $settings['documents_description'] ?? '' }}</textarea>
                            </div>
                        </div>

                        <div class="documents-repeater">

                            <div data-repeater-list="documents">

                                @forelse($documents as $document)

                                    <div data-repeater-item class="border rounded p-3 mb-3">

                                        <div class="row">

                                            <div class="col-md-3">
                                                <label>Document Title</label>

                                                <input
                                                    type="text"
                                                    name="title"
                                                    value="{{ $document['title'] ?? '' }}"
                                                    class="form-control form-control-sm"
                                                    placeholder="Company Profile"
                                                >
                                            </div>

                                            <div class="col-md-3">
                                                <label>Document Type</label>

                                                <input
                                                    type="text"
                                                    name="type"
                                                    value="{{ $document['type'] ?? '' }}"
                                                    class="form-control form-control-sm"
                                                    placeholder="PDF"
                                                >
                                            </div>

                                            <div class="col-md-4">
                                                <label>Document File</label>

                                                <div
                                                    class="input-group"
                                                    data-toggle="aizuploader"
                                                    data-type="document"
                                                >

                                                    <div class="input-group-prepend">
                                                        <div class="input-group-text bg-soft-secondary">
                                                            Browse
                                                        </div>
                                                    </div>

                                                    <div class="form-control file-amount">
                                                        Choose File
                                                    </div>

                                                    <input
                                                        type="hidden"
                                                        name="file"
                                                        value="{{ $document['file'] ?? '' }}"
                                                        class="selected-files"
                                                    >

                                                </div>

                                                <div class="file-preview box sm"></div>
                                            </div>

                                            <div class="col-md-1">
                                                <label>Status</label>

                                                <select name="status" class="form-control form-control-sm">
                                                    <option
                                                        value="1"
                                                        {{ ($document['status'] ?? 1) == 1 ? 'selected' : '' }}
                                                    >
                                                        Active
                                                    </option>

                                                    <option
                                                        value="0"
                                                        {{ ($document['status'] ?? 1) == 0 ? 'selected' : '' }}
                                                    >
                                                        Inactive
                                                    </option>
                                                </select>
                                            </div>

                                            <div class="col-md-1 d-flex align-items-center">
                                                <button
                                                    type="button"
                                                    data-repeater-delete
                                                    class="btn btn-danger btn-sm"
                                                >
                                                    ×
                                                </button>
                                            </div>

                                        </div>

                                    </div>

                                @empty

                                    <div data-repeater-item class="border rounded p-3 mb-3">

                                        <div class="row">

                                            <div class="col-md-3">
                                                <label>Document Title</label>

                                                <input
                                                    type="text"
                                                    name="title"
                                                    class="form-control form-control-sm"
                                                    placeholder="Company Profile"
                                                >
                                            </div>

                                            <div class="col-md-3">
                                                <label>Document Type</label>

                                                <input
                                                    type="text"
                                                    name="type"
                                                    class="form-control form-control-sm"
                                                    placeholder="PDF"
                                                >
                                            </div>

                                            <div class="col-md-4">
                                                <label>Document File</label>

                                                <div
                                                    class="input-group"
                                                    data-toggle="aizuploader"
                                                    data-type="document"
                                                >

                                                    <div class="input-group-prepend">
                                                        <div class="input-group-text bg-soft-secondary">
                                                            Browse
                                                        </div>
                                                    </div>

                                                    <div class="form-control file-amount">
                                                        Choose File
                                                    </div>

                                                    <input
                                                        type="hidden"
                                                        name="file"
                                                        value=""
                                                        class="selected-files"
                                                    >

                                                </div>

                                                <div class="file-preview box sm"></div>
                                            </div>

                                            <div class="col-md-1">
                                                <label>Status</label>

                                                <select name="status" class="form-control form-control-sm">
                                                    <option value="1" selected>Active</option>
                                                    <option value="0">Inactive</option>
                                                </select>
                                            </div>

                                            <div class="col-md-1 d-flex align-items-center">
                                                <button
                                                    type="button"
                                                    data-repeater-delete
                                                    class="btn btn-danger btn-sm"
                                                >
                                                    ×
                                                </button>
                                            </div>

                                        </div>

                                    </div>

                                @endforelse

                            </div>

                            <button
                                type="button"
                                data-repeater-create
                                class="btn btn-soft-primary btn-sm"
                            >
                                + Add Document
                            </button>

                        </div>

                    </div>
                </div>


                {{-- ============================================================
                    FAQ SECTION
                ============================================================= --}}
                <div class="card">
                    <div class="card-header">
                        <h6 class="mb-0">FAQ Section</h6>
                    </div>

                    <div class="card-body">

                        <div class="form-group row">
                            <div class="col-md-12">
                                <label class="font-weight-medium">Select FAQ Category (Dynamic Multilingual FAQs)</label>
                                <select name="faq_category_id" class="form-control aiz-selectpicker" data-live-search="true">
                                    <option value="">-- None --</option>
                                    @foreach($faqCategories ?? [] as $category)
                                        @php
                                            $arName = $category->faq_category_translations->where('lang', 'ar')->first()?->name;
                                        @endphp
                                        <option value="{{ $category->id }}" @selected(($settings['faq_category_id'] ?? '') == $category->id)>
                                            {{ $category->name }} @if($arName) | {{ $arName }} @endif ({{ $category->faqs->count() }} FAQs)
                                        </option>
                                    @endforeach
                                </select>
                                <small class="text-muted">If selected, the About Us page dynamically pulls all questions and answers from this category with full English & Arabic translation support.</small>
                            </div>
                        </div>

                        <div class="form-group row">
                            <div class="col-md-6">
                                <label>Section Title</label>
                                <input type="text"
                                       name="faq_title"
                                       value="{{ $settings['faq_title'] ?? '' }}"
                                       class="form-control form-control-sm"
                                       placeholder="Frequently Asked Questions">
                            </div>
                            <div class="col-md-6">
                                <label>Section Description</label>
                                <input type="text"
                                       name="faq_description"
                                       value="{{ $settings['faq_description'] ?? '' }}"
                                       class="form-control form-control-sm"
                                       placeholder="Find answers to common questions about our company">
                            </div>
                        </div>

                    </div>
                </div>

                {{-- ============================================================
                    SEO
                ============================================================= --}}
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


            /*
             * Initialize Repeater
             */
            function initializeRepeater(selector) {

                $(selector).repeater({

                    initEmpty: false,

                    show: function () {
                        $(this).slideDown();

                        /*
                         * Reinitialize AIZ uploader for newly
                         * created repeater items.
                         */
                        if (
                            typeof AIZ !== 'undefined' &&
                            typeof AIZ.uploader === 'function'
                        ) {
                            AIZ.uploader();
                        }
                    },

                    hide: function (deleteElement) {
                        $(this).slideUp(deleteElement);
                    }

                });

            }


            /*
             * Core Values
             */
            initializeRepeater('.core-values-repeater');


            /*
             * Management & Team
             */
            initializeRepeater('.team-repeater');


            /*
             * Company Timeline
             */
            initializeRepeater('.timeline-repeater');


            /*
             * Important Documents
             */
            initializeRepeater('.documents-repeater');

        });
    </script>

@endsection
