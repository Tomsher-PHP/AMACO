@extends('backend.layouts.app')

@php
    $enTranslation = $blog->blog_translations ? $blog->blog_translations->where('lang', 'en')->first() : null;
    $arTranslation = $blog->blog_translations ? $blog->blog_translations->where('lang', 'ar')->first() : null;

    $enName = $enTranslation?->name ?: $blog->name;
    $enDesc = $enTranslation?->description ?: $blog->description;

    $arName = $arTranslation?->name;
    $arDesc = $arTranslation?->description;
@endphp

@section('content')

    {{-- Titlebar --}}
    <div class="aiz-titlebar text-left mt-2 mb-3">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h1 class="h3 mb-0">{{ $enName }}</h1>
                <small class="text-muted">News & Update Details (Backend Preview)</small>
            </div>
            <div class="col-md-6 text-md-right">
                <a href="{{ route('blog.index') }}" class="btn btn-light btn-sm mr-1">
                    <i class="las la-arrow-left mr-1"></i>
                    All News & Updates
                </a>
                <a href="{{ route('blog.edit', $blog->id) }}" class="btn btn-primary btn-sm">
                    <i class="las la-edit mr-1"></i>
                    Edit
                </a>
            </div>
        </div>
    </div>

    <style>
        #blogViewTabs .nav-link {
            color: #495057;
            background-color: #ffffff;
            border: 1px solid #dee2e6;
            border-radius: 4px;
            margin: 0 4px;
            font-weight: 600;
            transition: all 0.2s ease-in-out;
        }
        #blogViewTabs .nav-link:hover {
            color: #bd9d54;
            border-color: #bd9d54;
            background-color: #fdfaf2;
        }
        #blogViewTabs .nav-link.active {
            background-color: #bd9d54 !important;
            border-color: #bd9d54 !important;
            color: #ffffff !important;
            box-shadow: 0 2px 5px rgba(189, 157, 84, 0.35);
        }
        .view-content img {
            max-width: 100%;
            height: auto;
            border-radius: 6px;
        }
    </style>

    <div class="row">

        {{-- LEFT COLUMN: Multi-language Content & SEO --}}
        <div class="col-lg-8">

            {{-- Language Switcher Tabs --}}
            <div class="card mb-3">
                <div class="card-header p-1 bg-light">
                    <ul class="nav nav-pills nav-fill w-100" id="blogViewTabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link font-weight-bold py-2 active"
                               id="view-en-tab"
                               data-toggle="tab"
                               href="#view-tab-en"
                               role="tab"
                               aria-controls="view-tab-en"
                               aria-selected="true">
                                <img src="{{ static_asset('assets/img/flags/en.png') }}" height="14" class="mr-2">
                                English
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link font-weight-bold py-2"
                               id="view-ar-tab"
                               data-toggle="tab"
                               href="#view-tab-ar"
                               role="tab"
                               aria-controls="view-tab-ar"
                               aria-selected="false">
                                <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="14" class="mr-2">
                                Arabic
                                @if($arTranslation && !empty($arTranslation->name))
                                    <span class="badge badge-inline badge-success ml-2 px-2 py-1" style="font-size: 11px;">Translated</span>
                                @else
                                    <span class="badge badge-inline badge-secondary ml-2 px-2 py-1" style="font-size: 11px;">Missing</span>
                                @endif
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="tab-content" id="blogViewTabContent">

                {{-- ================= ENGLISH CONTENT ================= --}}
                <div class="tab-pane fade show active" id="view-tab-en" role="tabpanel" aria-labelledby="view-en-tab">

                    {{-- Main Content Card --}}
                    <div class="card mb-4">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="mb-0 h6">Article Content (English)</h5>
                            <span class="badge badge-inline badge-soft-info">
                                <img src="{{ static_asset('assets/img/flags/en.png') }}" height="10" class="mr-1">EN
                            </span>
                        </div>
                        <div class="card-body">
                            <h5 class="font-weight-bold text-dark mb-3">{{ $enName }}</h5>
                            <hr>
                            <div class="view-content text-dark" style="line-height: 1.8; font-size: 12px;">
                                {!! $enDesc ?: '<p class="text-muted font-italic">No description provided.</p>' !!}
                            </div>
                        </div>
                    </div>

                    {{-- SEO & Social Meta Card --}}
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0 h6">SEO & Social Meta (English)</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered table-sm mb-0">
                                    <tbody>
                                        <tr>
                                            <th style="width: 200px;" class="bg-light">Meta Title</th>
                                            <td>{{ $enTranslation?->meta_title ?: ($blog->meta_title ?: '—') }}</td>
                                        </tr>
                                        <tr>
                                            <th class="bg-light">Meta Description</th>
                                            <td>{{ $enTranslation?->meta_description ?: ($blog->meta_description ?: '—') }}</td>
                                        </tr>
                                        <tr>
                                            <th class="bg-light">Keywords</th>
                                            <td>{{ $enTranslation?->keywords ?: ($blog->keywords ?: '—') }}</td>
                                        </tr>
                                        <tr>
                                            <th class="bg-light">OG Title</th>
                                            <td>{{ $enTranslation?->og_title ?: ($blog->og_title ?: '—') }}</td>
                                        </tr>
                                        <tr>
                                            <th class="bg-light">OG Description</th>
                                            <td>{{ $enTranslation?->og_description ?: ($blog->og_description ?: '—') }}</td>
                                        </tr>
                                        <tr>
                                            <th class="bg-light">Twitter Title</th>
                                            <td>{{ $enTranslation?->twitter_title ?: ($blog->twitter_title ?: '—') }}</td>
                                        </tr>
                                        <tr>
                                            <th class="bg-light">Twitter Description</th>
                                            <td>{{ $enTranslation?->twitter_description ?: ($blog->twitter_description ?: '—') }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                </div>

                {{-- ================= ARABIC CONTENT ================= --}}
                <div class="tab-pane fade" id="view-tab-ar" role="tabpanel" aria-labelledby="view-ar-tab">

                    @if($arTranslation && (!empty($arTranslation->name) || !empty($arTranslation->description)))

                        {{-- Main Content Card (Arabic) --}}
                        <div class="card mb-4" dir="rtl">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h5 class="mb-0 h6">محتوى المقال (Arabic)</h5>
                                <span class="badge badge-inline badge-soft-success">
                                    <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="10" class="mr-1">AR
                                </span>
                            </div>
                            <div class="card-body text-right">
                                <h5 class="font-weight-bold text-dark mb-3">{{ $arName }}</h5>
                                <hr>
                                <div class="view-content text-dark" style="line-height: 1.8; font-size: 12px; direction: rtl; text-align: right;">
                                    {!! $arDesc ?: '<p class="text-muted font-italic">No Arabic description provided.</p>' !!}
                                </div>
                            </div>
                        </div>

                        {{-- SEO & Social Meta Card (Arabic) --}}
                        <div class="card mb-4" dir="rtl">
                            <div class="card-header text-right">
                                <h5 class="mb-0 h6">SEO & Social Meta (Arabic)</h5>
                            </div>
                            <div class="card-body text-right">
                                <div class="table-responsive">
                                    <table class="table table-bordered table-sm mb-0">
                                        <tbody>
                                            <tr>
                                                <th style="width: 200px;" class="bg-light">Meta Title</th>
                                                <td>{{ $arTranslation->meta_title ?: '—' }}</td>
                                            </tr>
                                            <tr>
                                                <th class="bg-light">Meta Description</th>
                                                <td>{{ $arTranslation->meta_description ?: '—' }}</td>
                                            </tr>
                                            <tr>
                                                <th class="bg-light">Keywords</th>
                                                <td>{{ $arTranslation->keywords ?: '—' }}</td>
                                            </tr>
                                            <tr>
                                                <th class="bg-light">OG Title</th>
                                                <td>{{ $arTranslation->og_title ?: '—' }}</td>
                                            </tr>
                                            <tr>
                                                <th class="bg-light">OG Description</th>
                                                <td>{{ $arTranslation->og_description ?: '—' }}</td>
                                            </tr>
                                            <tr>
                                                <th class="bg-light">Twitter Title</th>
                                                <td>{{ $arTranslation->twitter_title ?: '—' }}</td>
                                            </tr>
                                            <tr>
                                                <th class="bg-light">Twitter Description</th>
                                                <td>{{ $arTranslation->twitter_description ?: '—' }}</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                    @else

                        <div class="card mb-4">
                            <div class="card-body text-center py-5">
                                <div class="mb-3">
                                    <i class="las la-language text-muted" style="font-size: 64px;"></i>
                                </div>
                                <h5 class="h6 font-weight-bold">Arabic translation has not been added yet</h5>
                                <p class="text-muted mb-3">You can add the Arabic title, description, and SEO metadata by editing this record.</p>
                                <a href="{{ route('blog.edit', $blog->id) }}?lang=ar" class="btn btn-primary btn-sm">
                                    <i class="las la-plus mr-1"></i>
                                    Add Arabic Translation
                                </a>
                            </div>
                        </div>

                    @endif

                </div>

            </div>

        </div>

        {{-- RIGHT COLUMN: General Info & Actions --}}
        <div class="col-lg-4">

            {{-- Featured Image Card --}}
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0 h6">Featured Image</h5>
                </div>
                <div class="card-body text-center p-3">
                    @if($blog->image)
                        <img
                            src="{{ uploaded_asset($blog->image) }}"
                            class="img-fluid rounded border"
                            style="max-height: 240px; width: 100%; object-fit: cover;"
                            alt="{{ $blog->name }}"
                        >
                    @else
                        <div class="bg-light rounded d-flex align-items-center justify-content-center" style="height: 180px;">
                            <div class="text-muted text-center">
                                <i class="las la-image la-3x d-block"></i>
                                <span>No Image</span>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Publishing Information Card --}}
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0 h6">Publishing Details</h5>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span class="text-muted">Status</span>
                            @if($blog->status)
                                <span class="badge badge-inline badge-success">Active</span>
                            @else
                                <span class="badge badge-inline badge-danger">Inactive</span>
                            @endif
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span class="text-muted">Publication Date</span>
                            <span class="font-weight-medium">
                                {{ $blog->blog_date ? date('d M Y', strtotime($blog->blog_date)) : $blog->created_at?->format('d M Y') }}
                            </span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span class="text-muted">Reading Time</span>
                            <span class="font-weight-medium">
                                <i class="las la-clock text-muted mr-1"></i>{{ $blog->reading_time }}
                            </span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span class="text-muted">Slug</span>
                            <span class="font-weight-medium text-truncate ml-2" style="max-width: 180px;" title="{{ $blog->slug }}">
                                /blogs/{{ $blog->slug }}
                            </span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span class="text-muted">Created</span>
                            <span class="font-weight-medium">{{ $blog->created_at?->format('d M Y, h:i A') }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                            <span class="text-muted">Last Updated</span>
                            <span class="font-weight-medium">{{ $blog->updated_at?->format('d M Y, h:i A') }}</span>
                        </li>
                    </ul>
                </div>
            </div>

            {{-- Actions Card --}}
            <div class="card mb-4">
                <div class="card-body">
                    <a href="{{ route('blog.edit', $blog->id) }}" class="btn btn-primary btn-block btn-sm mb-1">
                        <i class="las la-edit mr-1"></i>
                        Edit News & Update
                    </a>
                    <a href="{{ route('blog.index') }}" class="btn btn-light btn-block btn-sm">
                        <i class="las la-arrow-left mr-1"></i>
                        Back to List
                    </a>
                </div>
            </div>

        </div>

    </div>

@endsection
