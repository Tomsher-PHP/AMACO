@php
    $enTranslation = isset($blog) && $blog->blog_translations ? $blog->blog_translations->where('lang', 'en')->first() : null;
    $arTranslation = isset($blog) && $blog->blog_translations ? $blog->blog_translations->where('lang', 'ar')->first() : null;
    $hasArabicError = $errors->hasAny([
        'ar_name', 'ar_description',
        'ar_meta_title', 'ar_meta_description', 'ar_meta_keywords',
        'ar_og_title', 'ar_og_description', 'ar_twitter_title', 'ar_twitter_description'
    ]);
    $activeTab = $hasArabicError || request('lang') === 'ar' ? 'ar' : 'en';
@endphp

<style>
    /* Force Arabic tab inputs to Right-to-Left */
    #blog-tab-ar input[type="text"],
    #blog-tab-ar textarea {
        direction: rtl !important;
        text-align: right !important;
    }

    /* Force Arabic Summernote Editor to Right-to-Left */
    #blog-tab-ar .note-editor .note-editing-area .note-editable {
        direction: rtl !important;
        text-align: right !important;
    }

    #blog-tab-ar .note-editor .note-editing-area .note-editable p,
    #blog-tab-ar .note-editor .note-editing-area .note-editable div,
    #blog-tab-ar .note-editor .note-editing-area .note-editable li,
    #blog-tab-ar .note-editor .note-editing-area .note-editable span,
    #blog-tab-ar .note-editor .note-editing-area .note-editable h1,
    #blog-tab-ar .note-editor .note-editing-area .note-editable h2,
    #blog-tab-ar .note-editor .note-editing-area .note-editable h3,
    #blog-tab-ar .note-editor .note-editing-area .note-editable h4,
    #blog-tab-ar .note-editor .note-editing-area .note-editable h5,
    #blog-tab-ar .note-editor .note-editing-area .note-editable h6,
    #blog-tab-ar .note-editor .note-editing-area .note-editable * {
        direction: rtl !important;
        text-align: right !important;
    }

    #blog-tab-ar .note-editor .note-placeholder {
        right: 15px !important;
        left: auto !important;
        text-align: right !important;
        direction: rtl !important;
    }

    /* Active Tab Color matching Theme Primary (#bd9d54) */
    #blogLangTabs .nav-link {
        color: #495057;
        background-color: #ffffff;
        border: 1px solid #dee2e6;
        border-radius: 4px;
        margin: 0 4px;
        font-weight: 600;
        transition: all 0.2s ease-in-out;
    }

    #blogLangTabs .nav-link:hover {
        color: #bd9d54;
        border-color: #bd9d54;
        background-color: #fdfaf2;
    }

    #blogLangTabs .nav-link.active {
        background-color: #bd9d54 !important;
        border-color: #bd9d54 !important;
        color: #ffffff !important;
        box-shadow: 0 2px 5px rgba(189, 157, 84, 0.35);
    }

    #blogLangTabs .nav-link.active:hover {
        background-color: #a38540 !important;
        border-color: #a38540 !important;
        color: #ffffff !important;
    }

    /* Badge inside tab to fit text properly */
    #blogLangTabs .badge {
        width: auto !important;
        height: auto !important;
        padding: 3px 8px !important;
        font-size: 11px !important;
        line-height: 1.2 !important;
        vertical-align: middle !important;
        white-space: nowrap !important;
        display: inline-block !important;
    }
</style>

<div class="row">

    {{-- LEFT COLUMN: Multi-language Content & SEO --}}
    <div class="col-lg-8">

        {{-- Language Switcher Tabs --}}
        <div class="card mb-3">
            <div class="card-header p-1 bg-light">
                <ul class="nav nav-pills nav-fill w-100" id="blogLangTabs" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link font-weight-bold py-2 @if($activeTab === 'en') active @endif"
                           id="en-tab"
                           data-toggle="tab"
                           href="#blog-tab-en"
                           role="tab"
                           aria-controls="blog-tab-en"
                           aria-selected="{{ $activeTab === 'en' ? 'true' : 'false' }}">
                            <img src="{{ static_asset('assets/img/flags/en.png') }}" height="14" class="mr-2">
                            English
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link font-weight-bold py-2 @if($activeTab === 'ar') active @endif"
                           id="ar-tab"
                           data-toggle="tab"
                           href="#blog-tab-ar"
                           role="tab"
                           aria-controls="blog-tab-ar"
                           aria-selected="{{ $activeTab === 'ar' ? 'true' : 'false' }}">
                            <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="14" class="mr-2">
                            Arabic
                            @if($arTranslation && !empty($arTranslation->name))
                                <span class="badge badge-inline badge-success ml-2 px-2 py-1" style="font-size: 11px; width: auto !important; height: auto !important; line-height: 1.2;">Translated</span>
                            @endif
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <div class="tab-content" id="blogTabContent">

            {{-- ================= ENGLISH TAB ================= --}}
            <div class="tab-pane fade @if($activeTab === 'en') show active @endif"
                 id="blog-tab-en"
                 role="tabpanel"
                 aria-labelledby="en-tab">

                {{-- Basic Information --}}
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 h6">Basic Information</h5>
                        <i class="las la-newspaper text-primary font-20" title="English Content"></i>
                    </div>

                    <div class="card-body">

                        <div class="form-group">
                            <label>Title <span class="text-danger">*</span></label>
                            <input
                                type="text"
                                name="name"
                                id="name"
                                value="{{ old('name', $enTranslation->name ?? $blog->name ?? '') }}"
                                class="form-control"
                                placeholder="News & Update Title"
                                onkeyup="title_update(this)"
                                onchange="title_update(this)"
                                required
                            >
                            @error('name')
                                <small class="text-danger d-block">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Description <span class="text-danger">*</span></label>
                            <textarea
                                name="description"
                                id="description"
                                class="aiz-text-editor form-control"
                                data-min-height="300"
                                placeholder="Detailed news content..."
                            >{{ old('description', $enTranslation->description ?? $blog->description ?? '') }}</textarea>
                            @error('description')
                                <small class="text-danger d-block">{{ $message }}</small>
                            @enderror
                        </div>

                    </div>
                </div>

                {{-- SEO Meta Information --}}
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0 h6">SEO & Social Meta</h5>
                    </div>

                    <div class="card-body">

                        <div class="form-group">
                            <label>Meta Title</label>
                            <input
                                type="text"
                                name="meta_title"
                                value="{{ old('meta_title', $enTranslation->meta_title ?? $blog->meta_title ?? '') }}"
                                class="form-control"
                                placeholder="SEO Title"
                            >
                        </div>

                        <div class="form-group">
                            <label>Meta Description</label>
                            <textarea
                                name="meta_description"
                                rows="3"
                                class="form-control"
                                placeholder="SEO Description"
                            >{{ old('meta_description', $enTranslation->meta_description ?? $blog->meta_description ?? '') }}</textarea>
                        </div>

                        <div class="form-group">
                            <label>Meta Keywords</label>
                            <textarea
                                name="meta_keywords"
                                rows="2"
                                class="form-control"
                                placeholder="Keywords (comma separated)"
                            >{{ old('meta_keywords', $enTranslation->keywords ?? $blog->keywords ?? '') }}</textarea>
                        </div>

                        <hr>
                        <h6 class="mb-3 text-muted">Open Graph (Facebook, LinkedIn)</h6>

                        <div class="form-group">
                            <label>OG Title</label>
                            <input
                                type="text"
                                name="og_title"
                                value="{{ old('og_title', $enTranslation->og_title ?? $blog->og_title ?? '') }}"
                                class="form-control"
                                placeholder="Open Graph Title"
                            >
                        </div>

                        <div class="form-group">
                            <label>OG Description</label>
                            <textarea
                                name="og_description"
                                rows="2"
                                class="form-control"
                                placeholder="Open Graph Description"
                            >{{ old('og_description', $enTranslation->og_description ?? $blog->og_description ?? '') }}</textarea>
                        </div>

                        <hr>
                        <h6 class="mb-3 text-muted">Twitter Card</h6>

                        <div class="form-group">
                            <label>Twitter Title</label>
                            <input
                                type="text"
                                name="twitter_title"
                                value="{{ old('twitter_title', $enTranslation->twitter_title ?? $blog->twitter_title ?? '') }}"
                                class="form-control"
                                placeholder="Twitter Title"
                            >
                        </div>

                        <div class="form-group">
                            <label>Twitter Description</label>
                            <textarea
                                name="twitter_description"
                                rows="2"
                                class="form-control"
                                placeholder="Twitter Description"
                            >{{ old('twitter_description', $enTranslation->twitter_description ?? $blog->twitter_description ?? '') }}</textarea>
                        </div>

                    </div>
                </div>

            </div>


            {{-- ================= ARABIC TAB ================= --}}
            <div class="tab-pane fade @if($activeTab === 'ar') show active @endif"
                 id="blog-tab-ar"
                 role="tabpanel"
                 aria-labelledby="ar-tab">

                {{-- Basic Information (Arabic) --}}
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 h6">Basic Information</h5>
                        <span class="badge badge-inline badge-soft-success">
                            <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="12" class="mr-1"> Arabic Content
                        </span>
                    </div>

                    <div class="card-body">

                        <div class="form-group">
                            <label>Title</label>
                            <input
                                type="text"
                                name="ar_name"
                                dir="rtl"
                                value="{{ old('ar_name', $arTranslation->name ?? '') }}"
                                class="form-control"
                                placeholder="Title"
                            >
                            @error('ar_name')
                                <small class="text-danger d-block">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>Description</label>
                            <textarea
                                name="ar_description"
                                id="ar_description"
                                dir="rtl"
                                class="aiz-text-editor form-control"
                                data-min-height="300"
                                placeholder="Description"
                            >{{ old('ar_description', $arTranslation->description ?? '') }}</textarea>
                            @error('ar_description')
                                <small class="text-danger d-block">{{ $message }}</small>
                            @enderror
                        </div>

                    </div>
                </div>

                {{-- SEO Meta Information (Arabic) --}}
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0 h6">SEO & Social Meta</h5>
                    </div>

                    <div class="card-body">

                        <div class="form-group">
                            <label>Meta Title</label>
                            <input
                                type="text"
                                name="ar_meta_title"
                                dir="rtl"
                                value="{{ old('ar_meta_title', $arTranslation->meta_title ?? '') }}"
                                class="form-control"
                                placeholder="Meta Title"
                            >
                        </div>

                        <div class="form-group">
                            <label>Meta Description</label>
                            <textarea
                                name="ar_meta_description"
                                dir="rtl"
                                rows="3"
                                class="form-control"
                                placeholder="Meta Description"
                            >{{ old('ar_meta_description', $arTranslation->meta_description ?? '') }}</textarea>
                        </div>

                        <div class="form-group">
                            <label>Meta Keywords</label>
                            <textarea
                                name="ar_meta_keywords"
                                dir="rtl"
                                rows="2"
                                class="form-control"
                                placeholder="Meta Keywords"
                            >{{ old('ar_meta_keywords', $arTranslation->keywords ?? '') }}</textarea>
                        </div>

                        <hr>
                        <h6 class="mb-3 text-muted">Open Graph (Facebook, LinkedIn)</h6>

                        <div class="form-group">
                            <label>OG Title</label>
                            <input
                                type="text"
                                name="ar_og_title"
                                dir="rtl"
                                value="{{ old('ar_og_title', $arTranslation->og_title ?? '') }}"
                                class="form-control"
                                placeholder="OG Title"
                            >
                        </div>

                        <div class="form-group">
                            <label>OG Description</label>
                            <textarea
                                name="ar_og_description"
                                dir="rtl"
                                rows="2"
                                class="form-control"
                                placeholder="OG Description"
                            >{{ old('ar_og_description', $arTranslation->og_description ?? '') }}</textarea>
                        </div>

                        <hr>
                        <h6 class="mb-3 text-muted">Twitter Card</h6>

                        <div class="form-group">
                            <label>Twitter Title</label>
                            <input
                                type="text"
                                name="ar_twitter_title"
                                dir="rtl"
                                value="{{ old('ar_twitter_title', $arTranslation->twitter_title ?? '') }}"
                                class="form-control"
                                placeholder="Twitter Title"
                            >
                        </div>

                        <div class="form-group">
                            <label>Twitter Description</label>
                            <textarea
                                name="ar_twitter_description"
                                dir="rtl"
                                rows="2"
                                class="form-control"
                                placeholder="Twitter Description"
                            >{{ old('ar_twitter_description', $arTranslation->twitter_description ?? '') }}</textarea>
                        </div>

                    </div>
                </div>

            </div>

        </div>

    </div>


    {{-- RIGHT COLUMN: Shared Settings & Media --}}
    <div class="col-lg-4">

        {{-- Publishing / Settings Card --}}
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0 h6">General Settings</h5>
            </div>

            <div class="card-body">

                {{-- URL Slug (Shared) --}}
                <div class="form-group">
                    <label>URL Slug <span class="text-muted font-weight-normal">(Shared)</span></label>
                    <input
                        type="text"
                        name="slug"
                        id="slug"
                        value="{{ old('slug', $blog->slug ?? '') }}"
                        class="form-control"
                        placeholder="news-and-update-slug"
                    >
                    <small class="text-muted d-block mt-1">
                        Leave empty to auto-generate from the English title.
                    </small>
                    @error('slug')
                        <small class="text-danger d-block">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Blog Date --}}
                <div class="form-group">
                    <label>Date</label>
                    <input
                        type="text"
                        name="blog_date"
                        id="blog_date"
                        class="form-control aiz-date-picker"
                        value="{{ old('blog_date', isset($blog->blog_date) ? date('Y-m-d', strtotime($blog->blog_date)) : date('Y-m-d')) }}"
                        placeholder="YYYY-MM-DD"
                        autocomplete="off"
                        data-single="true"
                        data-show-dropdown="true"
                    >
                    @error('blog_date')
                        <small class="text-danger d-block">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Reading Time --}}
                <div class="form-group">
                    <label>Reading Time <span class="text-muted font-weight-normal">(Minutes)</span></label>
                    <div class="input-group">
                        <input
                            type="number"
                            name="reading_time"
                            id="reading_time"
                            min="1"
                            class="form-control"
                            value="{{ old('reading_time', $blog->reading_time ?? '') }}"
                            placeholder="e.g. 3"
                        >
                        <div class="input-group-append">
                            <span class="input-group-text">Min Read</span>
                        </div>
                    </div>
                    <small class="text-muted d-block mt-1">
                        Leave empty to calculate automatically based on content length.
                    </small>
                    @error('reading_time')
                        <small class="text-danger d-block">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Active Status --}}
                <div class="form-group mb-0">
                    <div class="d-flex align-items-center">
                        <label class="aiz-switch aiz-switch-success mb-0 mr-2">
                            <input
                                type="checkbox"
                                name="status"
                                value="1"
                                @checked(old('status', $blog->status ?? true))
                            >
                            <span class="slider round"></span>
                        </label>
                        <span class="font-weight-medium">Active Status</span>
                    </div>
                </div>

            </div>
        </div>

        {{-- Featured Image Card --}}
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0 h6">Featured Image <span class="text-danger">*</span></h5>
            </div>

            <div class="card-body">

                <div class="form-group mb-0">
                    <div class="input-group" data-toggle="aizuploader" data-type="image">
                        <div class="input-group-prepend">
                            <div class="input-group-text bg-soft-secondary font-weight-medium">Browse</div>
                        </div>
                        <div class="form-control file-amount">0 Files selected</div>
                        <input
                            type="hidden"
                            name="image"
                            class="selected-files"
                            value="{{ old('image', $blog->image ?? '') }}"
                            required
                        >
                    </div>
                    <div class="file-preview box sm"></div>
                    <small class="text-muted d-block mt-1">Recommended: 1050 × 525 px</small>
                    @error('image')
                        <small class="text-danger d-block">{{ $message }}</small>
                    @enderror
                </div>

            </div>
        </div>

        {{-- Save Button Card --}}
        <div class="card mb-4">
            <div class="card-body">
                <button type="submit" class="btn btn-primary btn-block btn-sm">
                    <i class="las la-save mr-1"></i>
                    {{ isset($blog) ? 'Update News & Update' : 'Save News & Update' }}
                </button>
                <a href="{{ route('blog.index') }}" class="btn btn-light btn-block btn-sm mt-2">
                    Cancel
                </a>
            </div>
        </div>

    </div>

</div>

{{-- RTL Support script for Arabic summernote editor & slug generator --}}
<script>
    function title_update(e) {
        var title = e.value;
        if (!$('#slug').data('user-edited')) {
            var slug = title.toLowerCase()
                .replace(/ /g, '-')
                .replace(/[^\w-]+/g, '');
            $('#slug').val(slug);
        }
    }

    $(document).ready(function () {
        $('#slug').on('input', function() {
            if ($(this).val().length > 0) {
                $(this).data('user-edited', true);
            } else {
                $(this).data('user-edited', false);
            }
        });

        function applyArabicRtl() {
            var $editable = $('#blog-tab-ar').find('.note-editable');
            if ($editable.length) {
                $editable.attr('dir', 'rtl');
                $editable.css({
                    'direction': 'rtl',
                    'text-align': 'right'
                });
                $editable.find('*').css({
                    'direction': 'rtl',
                    'text-align': 'right'
                });
            }
        }

        // Apply when switching to Arabic tab
        $('a[data-toggle="tab"]').on('shown.bs.tab', function (e) {
            if ($(e.target).attr('id') === 'ar-tab' || $(e.target).attr('href') === '#blog-tab-ar') {
                applyArabicRtl();
            }
        });

        // Apply with incremental delays to ensure Summernote is initialized
        setTimeout(applyArabicRtl, 100);
        setTimeout(applyArabicRtl, 400);
        setTimeout(applyArabicRtl, 800);

        // Ensure newly created paragraphs or elements stay RTL on focus and keyup
        $(document).on('focus keyup click', '#blog-tab-ar .note-editable', function () {
            $(this).attr('dir', 'rtl');
        });
    });
</script>
