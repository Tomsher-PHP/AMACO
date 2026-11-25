@php
    $enTranslation = isset($service) && $service->service_translations ? $service->service_translations->where('lang', 'en')->first() : null;
    $arTranslation = isset($service) && $service->service_translations ? $service->service_translations->where('lang', 'ar')->first() : null;
    $hasArabicError = $errors->hasAny([
        'ar_name', 'ar_title', 'ar_short_description', 'ar_description',
        'ar_meta_title', 'ar_meta_description', 'ar_meta_keywords',
        'ar_og_title', 'ar_og_description', 'ar_twitter_title', 'ar_twitter_description'
    ]);
    $activeTab = $hasArabicError || request('lang') === 'ar' ? 'ar' : 'en';
@endphp

<style>
    /* Force Arabic tab inputs to Right-to-Left */
    #service-tab-ar input[type="text"],
    #service-tab-ar textarea {
        direction: rtl !important;
        text-align: right !important;
    }

    /* Force Arabic Summernote Editor to Right-to-Left */
    #service-tab-ar .note-editor .note-editing-area .note-editable {
        direction: rtl !important;
        text-align: right !important;
    }

    #service-tab-ar .note-editor .note-editing-area .note-editable p,
    #service-tab-ar .note-editor .note-editing-area .note-editable div,
    #service-tab-ar .note-editor .note-editing-area .note-editable li,
    #service-tab-ar .note-editor .note-editing-area .note-editable span,
    #service-tab-ar .note-editor .note-editing-area .note-editable h1,
    #service-tab-ar .note-editor .note-editing-area .note-editable h2,
    #service-tab-ar .note-editor .note-editing-area .note-editable h3,
    #service-tab-ar .note-editor .note-editing-area .note-editable h4,
    #service-tab-ar .note-editor .note-editing-area .note-editable h5,
    #service-tab-ar .note-editor .note-editing-area .note-editable h6,
    #service-tab-ar .note-editor .note-editing-area .note-editable * {
        direction: rtl !important;
        text-align: right !important;
    }

    #service-tab-ar .note-editor .note-placeholder {
        right: 15px !important;
        left: auto !important;
        text-align: right !important;
        direction: rtl !important;
    }

    /* Active Tab Color matching Theme Primary (#bd9d54) */
    #serviceLangTabs .nav-link {
        color: #495057;
        background-color: #ffffff;
        border: 1px solid #dee2e6;
        border-radius: 4px;
        margin: 0 4px;
        font-weight: 600;
        transition: all 0.2s ease-in-out;
    }

    #serviceLangTabs .nav-link:hover {
        color: #bd9d54;
        border-color: #bd9d54;
        background-color: #fdfaf2;
    }

    #serviceLangTabs .nav-link.active {
        background-color: #bd9d54 !important;
        border-color: #bd9d54 !important;
        color: #ffffff !important;
        box-shadow: 0 2px 5px rgba(189, 157, 84, 0.35);
    }

    #serviceLangTabs .nav-link.active:hover {
        background-color: #a38540 !important;
        border-color: #a38540 !important;
        color: #ffffff !important;
    }

    /* Fix badge inside tab to fit text properly */
    #serviceLangTabs .badge {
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
                <ul class="nav nav-pills nav-fill w-100" id="serviceLangTabs" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link font-weight-bold py-2 @if($activeTab === 'en') active @endif"
                           id="en-tab"
                           data-toggle="tab"
                           href="#service-tab-en"
                           role="tab"
                           aria-controls="service-tab-en"
                           aria-selected="{{ $activeTab === 'en' ? 'true' : 'false' }}">
                            <img src="{{ static_asset('assets/img/flags/en.png') }}" height="14" class="mr-2">
                            English
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link font-weight-bold py-2 @if($activeTab === 'ar') active @endif"
                           id="ar-tab"
                           data-toggle="tab"
                           href="#service-tab-ar"
                           role="tab"
                           aria-controls="service-tab-ar"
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

        <div class="tab-content" id="serviceTabContent">

            {{-- ================= ENGLISH TAB ================= --}}
            <div class="tab-pane fade @if($activeTab === 'en') show active @endif"
                 id="service-tab-en"
                 role="tabpanel"
                 aria-labelledby="en-tab">

                {{-- English Basic Information --}}
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 h6">
                            Basic Information
                        </h5>
                        <i class="las la-language text-primary font-20" title="English Content"></i>
                    </div>

                    <div class="card-body">

                        <div class="form-group">
                            <label>
                                Service Name <span class="text-danger">*</span>
                            </label>
                            <input
                                type="text"
                                name="name"
                                value="{{ old('name', $enTranslation->name ?? $service->name ?? '') }}"
                                class="form-control"
                                placeholder="Enter service name"
                                required
                            >
                            @error('name')
                                <small class="text-danger d-block">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>
                                Title
                            </label>
                            <input
                                type="text"
                                name="title"
                                value="{{ old('title', $enTranslation->title ?? $service->title ?? '') }}"
                                class="form-control"
                                placeholder="Enter title"
                            >
                            @error('title')
                                <small class="text-danger d-block">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>
                                Short Description
                            </label>
                            <textarea
                                name="short_description"
                                rows="3"
                                class="form-control"
                                placeholder="Enter short description"
                            >{{ old('short_description', $enTranslation->short_description ?? $service->short_description ?? '') }}</textarea>
                            @error('short_description')
                                <small class="text-danger d-block">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>
                                Full Description
                            </label>
                            <textarea
                                name="description"
                                id="description"
                                class="aiz-text-editor form-control"
                                data-min-height="300"
                            >{{ old('description', $enTranslation->description ?? $service->description ?? '') }}</textarea>
                            @error('description')
                                <small class="text-danger d-block">{{ $message }}</small>
                            @enderror
                        </div>

                    </div>
                </div>

                {{-- English SEO Settings --}}
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 h6">
                            SEO Settings
                        </h5>
                    </div>

                    <div class="card-body">

                        <div class="form-group">
                            <label>Meta Title</label>
                            <input
                                type="text"
                                name="meta_title"
                                value="{{ old('meta_title', $enTranslation->meta_title ?? $service->meta_title ?? '') }}"
                                class="form-control"
                                placeholder="Meta Title"
                            >
                        </div>

                        <div class="form-group">
                            <label>Meta Description</label>
                            <textarea
                                name="meta_description"
                                rows="3"
                                class="form-control"
                                placeholder="Meta Description"
                            >{{ old('meta_description', $enTranslation->meta_description ?? $service->meta_description ?? '') }}</textarea>
                        </div>

                        <div class="form-group">
                            <label>Meta Keywords</label>
                            <textarea
                                name="meta_keywords"
                                rows="2"
                                class="form-control"
                                placeholder="Keywords separated by commas"
                            >{{ old('meta_keywords', $enTranslation->meta_keywords ?? $service->meta_keywords ?? '') }}</textarea>
                        </div>

                        <hr>
                        <h6 class="mb-3 text-muted">Open Graph</h6>

                        <div class="form-group">
                            <label>OG Title</label>
                            <input
                                type="text"
                                name="og_title"
                                value="{{ old('og_title', $enTranslation->og_title ?? $service->og_title ?? '') }}"
                                class="form-control"
                                placeholder="OG Title"
                            >
                        </div>

                        <div class="form-group">
                            <label>OG Description</label>
                            <textarea
                                name="og_description"
                                rows="2"
                                class="form-control"
                                placeholder="OG Description"
                            >{{ old('og_description', $enTranslation->og_description ?? $service->og_description ?? '') }}</textarea>
                        </div>

                        <hr>
                        <h6 class="mb-3 text-muted">Twitter Card</h6>

                        <div class="form-group">
                            <label>Twitter Title</label>
                            <input
                                type="text"
                                name="twitter_title"
                                value="{{ old('twitter_title', $enTranslation->twitter_title ?? $service->twitter_title ?? '') }}"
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
                            >{{ old('twitter_description', $enTranslation->twitter_description ?? $service->twitter_description ?? '') }}</textarea>
                        </div>

                    </div>
                </div>

            </div>

            {{-- ================= ARABIC TAB ================= --}}
            <div class="tab-pane fade @if($activeTab === 'ar') show active @endif"
                 id="service-tab-ar"
                 role="tabpanel"
                 aria-labelledby="ar-tab">

                {{-- Arabic Basic Information --}}
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 h6">
                            Basic Information
                        </h5>
                        <i class="las la-language text-warning font-20" title="Arabic Content"></i>
                    </div>

                    <div class="card-body">

                        <div class="form-group">
                            <label>
                                Service Name
                            </label>
                            <input
                                type="text"
                                name="ar_name"
                                dir="rtl"
                                value="{{ old('ar_name', $arTranslation->name ?? '') }}"
                                class="form-control"
                                placeholder="Enter service name"
                            >
                            @error('ar_name')
                                <small class="text-danger d-block">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>
                                Title
                            </label>
                            <input
                                type="text"
                                name="ar_title"
                                dir="rtl"
                                value="{{ old('ar_title', $arTranslation->title ?? '') }}"
                                class="form-control"
                                placeholder="Enter title"
                            >
                            @error('ar_title')
                                <small class="text-danger d-block">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>
                                Short Description
                            </label>
                            <textarea
                                name="ar_short_description"
                                dir="rtl"
                                rows="3"
                                class="form-control"
                                placeholder="Enter short description"
                            >{{ old('ar_short_description', $arTranslation->short_description ?? '') }}</textarea>
                            @error('ar_short_description')
                                <small class="text-danger d-block">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label>
                                Full Description
                            </label>
                            <textarea
                                name="ar_description"
                                id="ar_description"
                                dir="rtl"
                                class="aiz-text-editor form-control"
                                data-min-height="300"
                            >{{ old('ar_description', $arTranslation->description ?? '') }}</textarea>
                            @error('ar_description')
                                <small class="text-danger d-block">{{ $message }}</small>
                            @enderror
                        </div>

                    </div>
                </div>

                {{-- Arabic SEO Settings --}}
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 h6">
                            SEO Settings
                        </h5>
                    </div>

                    <div class="card-body">

                        <div class="form-group">
                            <label>
                                Meta Title
                            </label>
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
                            <label>
                                Meta Description
                            </label>
                            <textarea
                                name="ar_meta_description"
                                dir="rtl"
                                rows="3"
                                class="form-control"
                                placeholder="Meta Description"
                            >{{ old('ar_meta_description', $arTranslation->meta_description ?? '') }}</textarea>
                        </div>

                        <div class="form-group">
                            <label>
                                Meta Keywords
                            </label>
                            <textarea
                                name="ar_meta_keywords"
                                dir="rtl"
                                rows="2"
                                class="form-control"
                                placeholder="Keywords separated by commas"
                            >{{ old('ar_meta_keywords', $arTranslation->meta_keywords ?? '') }}</textarea>
                        </div>

                        <hr>
                        <h6 class="mb-3 text-muted">Open Graph</h6>

                        <div class="form-group">
                            <label>
                                OG Title
                            </label>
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
                            <label>
                                OG Description
                            </label>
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
                            <label>
                                Twitter Title
                            </label>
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
                            <label>
                                Twitter Description
                            </label>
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


    {{-- RIGHT COLUMN: Shared Settings & Actions --}}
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
                        value="{{ old('slug', $service->slug ?? '') }}"
                        class="form-control"
                        placeholder="service-slug"
                    >
                    <small class="text-muted d-block mt-1">
                        Leave empty to auto-generate from the English service name.
                    </small>
                    @error('slug')
                        <small class="text-danger d-block">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Subsidiary Companies --}}
                <div class="form-group">
                    <label>Subsidiary Companies</label>
                    @php
                        $selectedSubsidiaries = old(
                            'subsidiary_ids',
                            isset($service)
                                ? ($service->subsidiaries->isNotEmpty()
                                    ? $service->subsidiaries->pluck('id')->toArray()
                                    : ($service->subsidiary_id ? [$service->subsidiary_id] : []))
                                : []
                        );
                    @endphp
                    <select
                        name="subsidiary_ids[]"
                        class="form-control aiz-selectpicker"
                        data-live-search="true"
                        multiple
                        data-actions-box="true"
                        data-selected-text-format="count > 2"
                        title="Select Subsidiary Companies"
                    >
                        @foreach($subsidiaries as $subsidiary)
                            <option
                                value="{{ $subsidiary->id }}"
                                @selected(in_array($subsidiary->id, $selectedSubsidiaries))
                            >
                                {{ $subsidiary->name }}
                            </option>
                        @endforeach
                    </select>
                    <small class="text-muted d-block mt-1">You can select one or more subsidiary companies.</small>
                    @error('subsidiary_ids')
                        <small class="text-danger d-block">{{ $message }}</small>
                    @enderror
                </div>

                {{-- FAQ Category --}}
                <div class="form-group">
                    <label>FAQ Category</label>
                    <select
                        name="faq_category_id"
                        class="form-control aiz-selectpicker"
                        data-live-search="true"
                        title="Select FAQ Category"
                    >
                        <option value="">No FAQ Category</option>
                        @isset($faqCategories)
                            @foreach($faqCategories as $category)
                                <option
                                    value="{{ $category->id }}"
                                    @selected(old('faq_category_id', $service->faq_category_id ?? null) == $category->id)
                                >
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        @endisset
                    </select>
                    <small class="text-muted d-block mt-1">Select the FAQ category tailored for this service.</small>
                    @error('faq_category_id')
                        <small class="text-danger d-block">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Sort Order --}}
                <div class="form-group">
                    <label>Sort Order</label>
                    <input
                        type="number"
                        name="sort_order"
                        min="0"
                        value="{{ old('sort_order', $service->sort_order ?? 0) }}"
                        class="form-control"
                    >
                    <small class="text-muted">Lower numbers appear first.</small>
                </div>

                {{-- Active Status --}}
                <div class="form-group mb-0">
                    <div class="d-flex align-items-center">
                        <label class="aiz-switch aiz-switch-success mb-0 mr-2">
                            <input
                                type="checkbox"
                                name="status"
                                value="1"
                                @checked(old('status', $service->status ?? true))
                            >
                            <span class="slider round"></span>
                        </label>
                        <span class="font-weight-medium">Active Status</span>
                    </div>
                </div>

            </div>
        </div>

        {{-- Service Media Card --}}
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0 h6">Service Media</h5>
            </div>

            <div class="card-body">

                {{-- Main Image --}}
                <div class="form-group">
                    <label>Main Image</label>
                    <div class="input-group" data-toggle="aizuploader" data-type="image">
                        <div class="input-group-prepend">
                            <div class="input-group-text bg-soft-secondary font-weight-medium">Browse</div>
                        </div>
                        <div class="form-control file-amount">0 Files selected</div>
                        <input
                            type="hidden"
                            name="image"
                            class="selected-files"
                            value="{{ old('image', $service->image ?? '') }}"
                        >
                    </div>
                    <div class="file-preview box sm"></div>
                </div>

                {{-- Banner Image --}}
                <div class="form-group">
                    <label>Banner Image</label>
                    <div class="input-group" data-toggle="aizuploader" data-type="image">
                        <div class="input-group-prepend">
                            <div class="input-group-text bg-soft-secondary font-weight-medium">Browse</div>
                        </div>
                        <div class="form-control file-amount">0 Files selected</div>
                        <input
                            type="hidden"
                            name="banner_image"
                            class="selected-files"
                            value="{{ old('banner_image', $service->banner_image ?? '') }}"
                        >
                    </div>
                    <div class="file-preview box sm"></div>
                </div>

                {{-- Gallery Images --}}
                <div class="form-group mb-0">
                    <label>Gallery Images</label>
                    <div class="input-group" data-toggle="aizuploader" data-type="image" data-multiple="true">
                        <div class="input-group-prepend">
                            <div class="input-group-text bg-soft-secondary font-weight-medium">Browse</div>
                        </div>
                        <div class="form-control file-amount">0 Files selected</div>
                        <input
                            type="hidden"
                            name="gallery_images"
                            class="selected-files"
                            value="{{ old('gallery_images', $service->gallery_images ?? '') }}"
                        >
                    </div>
                    <div class="file-preview box sm"></div>
                    <small class="text-muted d-block mt-1">Select multiple images for the service gallery.</small>
                </div>

            </div>
        </div>

        {{-- Save Button Card --}}
        <div class="card mb-4">
            <div class="card-body">
                <button type="submit" class="btn btn-primary btn-block btn-sm">
                    <i class="las la-save mr-1"></i>
                    {{ isset($service) ? 'Update Service' : 'Save Service' }}
                </button>
            </div>
        </div>

    </div>

</div>

{{-- RTL Support script for Arabic summernote editor --}}
<script>
    $(document).ready(function () {
        function applyArabicRtl() {
            var $editable = $('#service-tab-ar').find('.note-editable');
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
            if ($(e.target).attr('id') === 'ar-tab' || $(e.target).attr('href') === '#service-tab-ar') {
                applyArabicRtl();
            }
        });

        // Apply with incremental delays to ensure Summernote is initialized
        setTimeout(applyArabicRtl, 100);
        setTimeout(applyArabicRtl, 400);
        setTimeout(applyArabicRtl, 800);

        // Ensure newly created paragraphs or elements stay RTL on focus and keyup
        $(document).on('focus keyup click', '#service-tab-ar .note-editable', function () {
            $(this).attr('dir', 'rtl');
        });
    });
</script>
