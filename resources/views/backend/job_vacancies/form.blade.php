@php
    $enTranslation = isset($vacancy) && $vacancy->job_vacancy_translations ? $vacancy->job_vacancy_translations->where('lang', 'en')->first() : null;
    $arTranslation = isset($vacancy) && $vacancy->job_vacancy_translations ? $vacancy->job_vacancy_translations->where('lang', 'ar')->first() : null;

    $hasArabicError = $errors->hasAny([
        'ar_title', 'ar_company_name', 'ar_location',
        'ar_description', 'ar_responsibilities', 'ar_requirements', 'ar_salary_range'
    ]);
    $activeTab = $hasArabicError || request('lang') === 'ar' ? 'ar' : 'en';
@endphp

<style>
    /* Force Arabic tab inputs to Right-to-Left */
    #job-tab-ar input[type="text"],
    #job-tab-ar textarea {
        direction: rtl !important;
        text-align: right !important;
    }

    /* Force Arabic Summernote Editor to Right-to-Left */
    #job-tab-ar .note-editor .note-editing-area .note-editable {
        direction: rtl !important;
        text-align: right !important;
    }

    #job-tab-ar .note-editor .note-editing-area .note-editable p,
    #job-tab-ar .note-editor .note-editing-area .note-editable div,
    #job-tab-ar .note-editor .note-editing-area .note-editable li,
    #job-tab-ar .note-editor .note-editing-area .note-editable span,
    #job-tab-ar .note-editor .note-editing-area .note-editable h1,
    #job-tab-ar .note-editor .note-editing-area .note-editable h2,
    #job-tab-ar .note-editor .note-editing-area .note-editable h3,
    #job-tab-ar .note-editor .note-editing-area .note-editable h4,
    #job-tab-ar .note-editor .note-editing-area .note-editable h5,
    #job-tab-ar .note-editor .note-editing-area .note-editable h6,
    #job-tab-ar .note-editor .note-editing-area .note-editable * {
        direction: rtl !important;
        text-align: right !important;
    }

    #job-tab-ar .note-editor .note-placeholder {
        right: 15px !important;
        left: auto !important;
        text-align: right !important;
        direction: rtl !important;
    }

    /* Active Tab Color matching Theme Primary (#bd9d54) */
    #jobVacancyLangTabs .nav-link {
        color: #495057;
        background-color: #ffffff;
        border: 1px solid #dee2e6;
        border-radius: 4px;
        margin: 0 4px;
        font-weight: 600;
        transition: all 0.2s ease-in-out;
    }

    #jobVacancyLangTabs .nav-link:hover {
        color: #bd9d54;
        border-color: #bd9d54;
        background-color: #fdfaf2;
    }

    #jobVacancyLangTabs .nav-link.active {
        background-color: #bd9d54 !important;
        border-color: #bd9d54 !important;
        color: #ffffff !important;
        box-shadow: 0 2px 5px rgba(189, 157, 84, 0.35);
    }

    #jobVacancyLangTabs .nav-link.active:hover {
        background-color: #a38540 !important;
        border-color: #a38540 !important;
        color: #ffffff !important;
    }

    /* Badge inside tab to fit text properly */
    #jobVacancyLangTabs .badge {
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
    {{-- LEFT COLUMN: Multi-language Content --}}
    <div class="col-lg-8">

        {{-- Language Switcher Tabs --}}
        <div class="card mb-3">
            <div class="card-header p-1 bg-light">
                <ul class="nav nav-pills nav-fill w-100" id="jobVacancyLangTabs" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link {{ $activeTab === 'en' ? 'active' : '' }}" id="en-tab" data-toggle="tab" href="#job-tab-en" role="tab" aria-controls="job-tab-en" aria-selected="{{ $activeTab === 'en' ? 'true' : 'false' }}">
                            <img src="{{ static_asset('assets/img/flags/en.png') }}" height="12" class="mr-1">
                            <span>English Content</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ $activeTab === 'ar' ? 'active' : '' }}" id="ar-tab" data-toggle="tab" href="#job-tab-ar" role="tab" aria-controls="job-tab-ar" aria-selected="{{ $activeTab === 'ar' ? 'true' : 'false' }}">
                            <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="12" class="mr-1">
                            <span>Arabic Content</span>
                            @if($arTranslation && (!empty($arTranslation->title) || !empty($arTranslation->description)))
                                <span class="badge badge-success ml-1" style="font-size: 10px;">Translated</span>
                            @else
                                <span class="badge badge-secondary ml-1" style="font-size: 10px;">Optional</span>
                            @endif
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        {{-- Tab Content --}}
        <div class="tab-content" id="jobVacancyTabContent">

            {{-- ================= ENGLISH TAB ================= --}}
            <div class="tab-pane fade {{ $activeTab === 'en' ? 'show active' : '' }}" id="job-tab-en" role="tabpanel" aria-labelledby="en-tab">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0 h6">
                            <img src="{{ static_asset('assets/img/flags/en.png') }}" height="12" class="mr-1">
                            English Vacancy Information
                        </h5>
                    </div>

                    <div class="card-body">
                        <div class="form-group">
                            <label class="form-label font-weight-medium">
                                Job Title <span class="text-danger">*</span>
                            </label>
                            <input
                                type="text"
                                name="title"
                                class="form-control"
                                value="{{ old('title', $enTranslation ? $enTranslation->title : $vacancy->title) }}"
                                placeholder="e.g. Senior Civil Engineer"
                                required
                            >
                            @error('title')
                                <small class="text-danger d-block">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label class="form-label font-weight-medium">
                                    Company / Subsidiary
                                </label>
                                <input
                                    type="text"
                                    name="company_name"
                                    class="form-control"
                                    value="{{ old('company_name', $enTranslation ? $enTranslation->company_name : $vacancy->company_name) }}"
                                    placeholder="e.g. AMACO Contracting"
                                >
                                @error('company_name')
                                    <small class="text-danger d-block">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="form-group col-md-6">
                                <label class="form-label font-weight-medium">
                                    Location
                                </label>
                                <input
                                    type="text"
                                    name="location"
                                    class="form-control"
                                    value="{{ old('location', $enTranslation ? $enTranslation->location : $vacancy->location) }}"
                                    placeholder="e.g. Abu Dhabi, UAE"
                                >
                                @error('location')
                                    <small class="text-danger d-block">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label font-weight-medium">
                                Job Description <span class="text-danger">*</span>
                            </label>
                            <textarea
                                name="description"
                                class="aiz-text-editor"
                                rows="6"
                                placeholder="Detailed description of the role..."
                                required
                            >{{ old('description', $enTranslation ? $enTranslation->description : $vacancy->description) }}</textarea>
                            @error('description')
                                <small class="text-danger d-block">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label font-weight-medium">
                                Responsibilities
                            </label>
                            <textarea
                                name="responsibilities"
                                class="aiz-text-editor"
                                rows="5"
                                placeholder="Key duties and day-to-day responsibilities..."
                            >{{ old('responsibilities', $enTranslation ? $enTranslation->responsibilities : $vacancy->responsibilities) }}</textarea>
                            @error('responsibilities')
                                <small class="text-danger d-block">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label font-weight-medium">
                                Requirements & Qualifications
                            </label>
                            <textarea
                                name="requirements"
                                class="aiz-text-editor"
                                rows="5"
                                placeholder="Required skills, education, experience..."
                            >{{ old('requirements', $enTranslation ? $enTranslation->requirements : $vacancy->requirements) }}</textarea>
                            @error('requirements')
                                <small class="text-danger d-block">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label font-weight-medium">
                                Salary Range
                            </label>
                            <input
                                type="text"
                                name="salary_range"
                                class="form-control"
                                value="{{ old('salary_range', $enTranslation ? $enTranslation->salary_range : $vacancy->salary_range) }}"
                                placeholder="e.g. AED 12,000 - 15,000 / month (or Competitive)"
                            >
                            @error('salary_range')
                                <small class="text-danger d-block">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

            {{-- ================= ARABIC TAB ================= --}}
            <div class="tab-pane fade {{ $activeTab === 'ar' ? 'show active' : '' }}" id="job-tab-ar" role="tabpanel" aria-labelledby="ar-tab">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0 h6">
                            <img src="{{ static_asset('assets/img/flags/ae.png') }}" height="12" class="mr-1">
                            Arabic Vacancy Information
                        </h5>
                    </div>

                    <div class="card-body">
                        <div class="form-group">
                            <label class="form-label font-weight-medium">
                                Job Title (Arabic)
                            </label>
                            <input
                                type="text"
                                name="ar_title"
                                dir="rtl"
                                class="form-control"
                                value="{{ old('ar_title', $arTranslation?->title) }}"
                                placeholder="Job Title in Arabic"
                            >
                            @error('ar_title')
                                <small class="text-danger d-block">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label class="form-label font-weight-medium">
                                    Company / Subsidiary (Arabic)
                                </label>
                                <input
                                    type="text"
                                    name="ar_company_name"
                                    dir="rtl"
                                    class="form-control"
                                    value="{{ old('ar_company_name', $arTranslation?->company_name) }}"
                                    placeholder="Company name in Arabic"
                                >
                                @error('ar_company_name')
                                    <small class="text-danger d-block">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="form-group col-md-6">
                                <label class="form-label font-weight-medium">
                                    Location (Arabic)
                                </label>
                                <input
                                    type="text"
                                    name="ar_location"
                                    dir="rtl"
                                    class="form-control"
                                    value="{{ old('ar_location', $arTranslation?->location) }}"
                                    placeholder="Location in Arabic (e.g. أبوظبي، الإمارات)"
                                >
                                @error('ar_location')
                                    <small class="text-danger d-block">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label font-weight-medium">
                                Job Description (Arabic)
                            </label>
                            <textarea
                                name="ar_description"
                                class="aiz-text-editor"
                                rows="6"
                                placeholder="Job description in Arabic..."
                            >{{ old('ar_description', $arTranslation?->description) }}</textarea>
                            @error('ar_description')
                                <small class="text-danger d-block">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label font-weight-medium">
                                Responsibilities (Arabic)
                            </label>
                            <textarea
                                name="ar_responsibilities"
                                class="aiz-text-editor"
                                rows="5"
                                placeholder="Responsibilities in Arabic..."
                            >{{ old('ar_responsibilities', $arTranslation?->responsibilities) }}</textarea>
                            @error('ar_responsibilities')
                                <small class="text-danger d-block">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label font-weight-medium">
                                Requirements & Qualifications (Arabic)
                            </label>
                            <textarea
                                name="ar_requirements"
                                class="aiz-text-editor"
                                rows="5"
                                placeholder="Requirements in Arabic..."
                            >{{ old('ar_requirements', $arTranslation?->requirements) }}</textarea>
                            @error('ar_requirements')
                                <small class="text-danger d-block">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label font-weight-medium">
                                Salary Range (Arabic)
                            </label>
                            <input
                                type="text"
                                name="ar_salary_range"
                                dir="rtl"
                                class="form-control"
                                value="{{ old('ar_salary_range', $arTranslation?->salary_range) }}"
                                placeholder="Salary in Arabic"
                            >
                            @error('ar_salary_range')
                                <small class="text-danger d-block">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    {{-- RIGHT COLUMN: General Settings, Deadlines, Status & Actions --}}
    <div class="col-lg-4">

        {{-- Publishing & Settings Card --}}
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0 h6">Vacancy Settings</h5>
            </div>

            <div class="card-body">

                {{-- Status --}}
                <div class="form-group">
                    <label class="form-label font-weight-medium">
                        Status <span class="text-danger">*</span>
                    </label>
                    <select name="status" class="form-control aiz-selectpicker" required>
                        @foreach (['draft' => 'Draft', 'published' => 'Published', 'closed' => 'Closed'] as $value => $label)
                            <option
                                value="{{ $value }}"
                                @selected(old('status', $vacancy->status ?: 'draft') === $value)
                            >
                                {{ __($label) }}
                            </option>
                        @endforeach
                    </select>
                    @error('status')
                        <small class="text-danger d-block">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Employment Type --}}
                <div class="form-group">
                    <label class="form-label font-weight-medium">
                        Employment Type <span class="text-danger">*</span>
                    </label>
                    <select name="employment_type" class="form-control aiz-selectpicker" required>
                        @foreach ([
                            'full_time' => 'Full Time',
                            'part_time' => 'Part Time',
                            'contract' => 'Contract',
                            'temporary' => 'Temporary',
                            'internship' => 'Internship',
                        ] as $value => $label)
                            <option
                                value="{{ $value }}"
                                @selected(old('employment_type', $vacancy->employment_type ?: 'full_time') === $value)
                            >
                                {{ __($label) }}
                            </option>
                        @endforeach
                    </select>
                    @error('employment_type')
                        <small class="text-danger d-block">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Workplace Type --}}
                <div class="form-group">
                    <label class="form-label font-weight-medium">
                        Workplace Type <span class="text-danger">*</span>
                    </label>
                    <select name="workplace_type" class="form-control aiz-selectpicker" required>
                        @foreach ([
                            'onsite' => 'On-site',
                            'remote' => 'Remote',
                            'hybrid' => 'Hybrid',
                        ] as $value => $label)
                            <option
                                value="{{ $value }}"
                                @selected(old('workplace_type', $vacancy->workplace_type ?: 'onsite') === $value)
                            >
                                {{ __($label) }}
                            </option>
                        @endforeach
                    </select>
                    @error('workplace_type')
                        <small class="text-danger d-block">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Application Deadline --}}
                <div class="form-group">
                    <label class="form-label font-weight-medium">
                        Application Deadline
                    </label>
                    <input
                        type="date"
                        name="application_deadline"
                        class="form-control"
                        value="{{ old('application_deadline', $vacancy->application_deadline?->format('Y-m-d')) }}"
                    >
                    @error('application_deadline')
                        <small class="text-danger d-block">{{ $message }}</small>
                    @enderror
                </div>

                {{-- Feature this vacancy --}}
                <div class="form-group mb-0">
                    <div class="d-flex align-items-center">
                        <label class="aiz-switch aiz-switch-success mb-0 mr-2">
                            <input
                                type="checkbox"
                                name="is_featured"
                                value="1"
                                @checked(old('is_featured', $vacancy->is_featured))
                            >
                            <span class="slider round"></span>
                        </label>
                        <span class="font-weight-medium">Feature this Vacancy</span>
                    </div>
                </div>

            </div>
        </div>

        {{-- Actions Card --}}
        <div class="card mb-4">
            <div class="card-body">
                <button type="submit" class="btn btn-primary btn-block">
                    <i class="las la-save mr-1"></i>
                    {{ $vacancy->exists ? __('Update Vacancy') : __('Create Vacancy') }}
                </button>
                <a href="{{ route('job-vacancies.index') }}" class="btn btn-light btn-block mt-2">
                    {{ __('Cancel') }}
                </a>
            </div>
        </div>

    </div>
</div>

{{-- RTL Support script for Arabic summernote editor --}}
<script>
    $(document).ready(function () {
        function applyArabicRtl() {
            var $editable = $('#job-tab-ar').find('.note-editable');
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
            if ($(e.target).attr('id') === 'ar-tab' || $(e.target).attr('href') === '#job-tab-ar') {
                applyArabicRtl();
            }
        });

        // Apply with incremental delays to ensure Summernote is initialized
        setTimeout(applyArabicRtl, 100);
        setTimeout(applyArabicRtl, 400);
        setTimeout(applyArabicRtl, 800);

        // Ensure newly created paragraphs or elements stay RTL on focus and keyup
        $(document).on('focus keyup click', '#job-tab-ar .note-editable', function () {
            $(this).attr('dir', 'rtl');
        });
    });
</script>
