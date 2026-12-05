@extends('frontend.layouts.app')

@section('content')
@php
    $locale = app()->getLocale() ?: (function_exists('getActiveLanguage') ? getActiveLanguage() : 'en');
    $isAr = in_array(strtolower($locale), ['ar', 'ae'], true);
    $settings = $page_content ?? [];

    $getText = function (string $key, string $arPrefix = 'ar_') use ($isAr, $settings): string {
        $arKey = $arPrefix . $key;
        if ($isAr && !empty($settings[$arKey])) {
            return trim((string) $settings[$arKey]);
        }
        return !empty($settings[$key]) ? trim((string) $settings[$key]) : '';
    };

    $resolveAsset = function ($idOrPath): ?string {
        if (empty($idOrPath)) {
            return null;
        }
        if (is_numeric($idOrPath)) {
            $upload = \App\Models\Upload::find($idOrPath);
            if ($upload) {
                return $upload->external_link ?: asset('storage/' . $upload->file_name);
            }
            return null;
        }
        if (str_starts_with((string) $idOrPath, 'http')) {
            return $idOrPath;
        }
        return asset('storage/' . ltrim((string) $idOrPath, '/'));
    };

    $renderListItems = function (?string $text): array {
        $trimmed = trim((string) $text);
        if ($trimmed === '') {
            return [];
        }
        $lines = preg_split('/\R+/', strip_tags(str_replace(['</li>', '</p>', '<br>', '<br/>', '<br />'], "\n", $trimmed))) ?: [];
        return array_values(array_filter(array_map(function ($line) {
            return trim(ltrim(trim($line), "-•* \t"));
        }, $lines), fn ($l) => $l !== ''));
    };

    // 1. BANNER
    $bannerDesktopImgId = ($isAr && !empty($settings['ar_banner_image']))
        ? $settings['ar_banner_image']
        : ($settings['banner_image'] ?? null);
    $bannerMobileImgId = ($isAr && !empty($settings['ar_banner_mobile_image']))
        ? $settings['ar_banner_mobile_image']
        : ($settings['banner_mobile_image'] ?? $bannerDesktopImgId);
    $bannerDesktopImg = $resolveAsset($bannerDesktopImgId);
    $bannerMobileImg = $resolveAsset($bannerMobileImgId) ?: $bannerDesktopImg;
    $bannerTitle = $getText('banner_title');
    $breadcrumbTitle = $bannerTitle !== ''
        ? $bannerTitle
        : frontend_label('careers', 'Careers', $locale);

    // 2. OVERVIEW
    $overviewSubtitle = $getText('overview_subtitle');
    $overviewTitle = $getText('overview_title');
    $overviewDesc = $getText('overview_description');

    // 3. CTA & APPLICATION FORM
    $ctaTitle = $getText('cta_title');
    $ctaDesc = $getText('cta_description');
    $careersEmail = trim((string) ($settings['careers_email'] ?? ''));
    $formTitle = $getText('form_title');
    $formBtnText = $getText('form_button_text') ?: ($isAr ? 'إرسال الطلب' : 'SUBMIT APPLICATION');
    $formBgImg = $bannerDesktopImg;
@endphp

<!--inner banner-->
@if ($bannerTitle !== '' || $overviewSubtitle !== '' || $bannerDesktopImg)
<section id="inner-banner"
    class="relative w-full overflow-hidden bg-black text-white min-h-[380px] sm:min-h-[430px] lg:min-h-[500px] flex items-center">

    @if ($bannerDesktopImg)
        <div class="absolute inset-0 z-0 pointer-events-none">
            <picture>
                @if ($bannerMobileImg)
                    <source media="(max-width: 767px)" srcset="{{ $bannerMobileImg }}">
                @endif
                <img src="{{ $bannerDesktopImg }}" alt="{{ $bannerTitle }}"
                    class="w-full h-full object-cover object-center" />
            </picture>
        </div>
    @endif

    <div
        class="absolute inset-0 z-[1] bg-gradient-to-r rtl:bg-gradient-to-l from-[#2c1a11]/90 via-[#5a361a]/70 to-[#8c521b]/60 mix-blend-multiply pointer-events-none">
    </div>

    <div
        class="relative z-10 w-full mx-auto max-w-full px-6 sm:max-w-xl md:max-w-3xl lg:max-w-5xl xl:max-w-7xl 2xl:max-w-[1600px] flex flex-col justify-center gap-[50px] lg:gap-[80px] pt-36 sm:pt-40 md:pt-44 pb-16 sm:pb-20">
        <div class="w-full">

            <nav aria-label="{{ frontend_label('breadcrumb', 'Breadcrumb', $locale) }}" class="mb-4 sm:mb-5">
                <ol class="flex flex-wrap items-center gap-3 sm:gap-5 text-xs sm:text-sm text-white/80 font-normal">
                    <li class="inline-flex items-center">
                        <a href="{{ route('home') }}"
                            class="inline-flex items-center text-white/80 hover:text-white transition-colors duration-200"
                            title="{{ frontend_label('home', 'Home', $locale) }}">
                            <svg width="14" height="13" viewBox="0 0 14 13" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M0.5 6.59328L6.46933 0.716088C6.76267 0.427971 7.23733 0.427971 7.53 0.716088L13.5 6.59328M2 5.1166V11.7617C2 12.1692 2.336 12.5 2.75 12.5H5.5V9.30053C5.5 8.89296 5.836 8.56219 6.25 8.56219H7.75C8.164 8.56219 8.5 8.89296 8.5 9.30053V12.5H11.25C11.664 12.5 12 12.1692 12 11.7617V5.1166M4.5 12.5H10"
                                    stroke-linecap="round" stroke-linejoin="round" stroke="white" />
                            </svg>
                        </a>
                    </li>
                    <li class="text-white/40 select-none">
                        <svg class="rtl:rotate-180" width="7" height="12" viewBox="0 0 7 12" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path d="M0.75 0.75L5.75 5.75L0.75 10.75" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round" stroke="white"></path>
                        </svg>
                    </li>
                    <li class="text-white/90 font-light tracking-wide text-[14px] sm:text-[15px]" aria-current="page">
                        {{ $breadcrumbTitle }}
                    </li>
                </ol>
            </nav>

            @if ($bannerTitle !== '')
                <h1
                    class="font-light text-4xl sm:text-5xl md:text-6xl lg:text-7xl xl:text-[70px] uppercase text-white leading-[1.08]">
                    {{ $bannerTitle }}
                </h1>
            @endif

        </div>
    </div>

    @if ($overviewSubtitle !== '')
        <div
            class="bg-white absolute start-0 w-fit lg:w-1/2 p-[30px] ps-0 lg:ps-[50px] bottom-0 z-10 flex flex-row justify-between">
            <div
                class="mx-auto w-full max-w-full px-6 sm:max-w-xl md:max-w-3xl lg:max-w-5xl xl:max-w-7xl 2xl:max-w-[1600px] flex flex-col justify-center gap-[50px] lg:gap-[80px]">
                <span class="text-black text-[15px] font-medium tracking-[0.5px] uppercase">{{ $overviewSubtitle }}</span>
            </div>
            <img src="data:image/svg+xml,%3csvg%20width='30'%20height='30'%20viewBox='0%200%2030%2030'%20fill='none'%20xmlns='http://www.w3.org/2000/svg'%3e%3crect%20width='30'%20height='30'%20fill='%23BD9D54'/%3e%3cpath%20d='M20%2012.5L15%2017.5L10%2012.5'%20stroke-width='1.5'%20stroke-linecap='round'%20stroke-linejoin='round'%20stroke='white'/%3e%3c/svg%3e"
                alt="" class="w-[20px]" />
        </div>
    @endif

</section>
@endif
<!--//inner banner-->

<!--careers-listing-section-->
@if ($overviewTitle !== '' || $overviewDesc !== '' || $vacancies->isNotEmpty())
<section class="w-full py-[50px] lg:py-[100px] bg-white">
    <div
        class="mx-auto w-full max-w-full px-6 sm:max-w-xl md:max-w-3xl lg:max-w-5xl xl:max-w-7xl 2xl:max-w-[1600px] flex flex-col justify-center gap-[50px] lg:gap-[80px]">

        @if ($overviewTitle !== '' || $overviewDesc !== '')
            <div class="w-full flex justify-center">
                <div class="max-w-2xl space-y-6">
                    @if ($overviewTitle !== '')
                        <h2
                            class="text-3xl sm:text-4xl md:text-5xl lg:text-[56px] font-medium tracking-tight text-black leading-[1.12]">
                            {!! nl2br(e($overviewTitle)) !!}
                        </h2>
                    @endif
                    @if ($overviewDesc !== '')
                        <p class="text-[18px] lg:text-[20px] text-secondary font-normal leading-relaxed">
                            {!! nl2br(e($overviewDesc)) !!}
                        </p>
                    @endif
                </div>
            </div>
        @endif

        @if ($vacancies->isNotEmpty())
            <div class="w-full flex flex-col divide-y divide-black/10 border-b border-black/10" id="careers-accordion">
                @foreach ($vacancies as $vIdx => $vacancy)
                    @php
                        $isFirst = ($vIdx === 0);
                        $vTitle = trim((string) ($vacancy->getTranslation('title', $locale) ?: $vacancy->title));
                        $vCompany = trim((string) ($vacancy->getTranslation('company_name', $locale) ?: $vacancy->company_name));
                        $vLocation = trim((string) ($vacancy->getTranslation('location', $locale) ?: $vacancy->location));
                        $vTypeRaw = trim((string) ($vacancy->getTranslation('employment_type', $locale) ?: $vacancy->employment_type));
                        $vTypeKey = strtolower(str_replace(['-', ' '], '_', $vTypeRaw));
                        $vType = $vTypeRaw !== '' ? frontend_label($vTypeKey, ucwords(str_replace(['-', '_'], ' ', $vTypeRaw)), $locale) : '';
                        $vWorkplaceRaw = trim((string) ($vacancy->getTranslation('workplace_type', $locale) ?: $vacancy->workplace_type));
                        $vWorkplaceKey = strtolower(str_replace(['-', ' '], '_', $vWorkplaceRaw));
                        $vWorkplace = $vWorkplaceRaw !== '' ? frontend_label($vWorkplaceKey, ucwords(str_replace(['-', '_'], ' ', $vWorkplaceRaw)), $locale) : '';
                        $vDeadline = $vacancy->application_deadline ? $vacancy->application_deadline->format('d M Y') : '';
                        $vSalary = trim((string) ($vacancy->salary_range ?? ''));
                        $vDesc = trim((string) ($vacancy->getTranslation('description', $locale) ?: $vacancy->description));
                        $vDesc = preg_replace('/\s*style\s*=\s*("|\').*?\1/i', '', $vDesc) ?? $vDesc;
                        $vDescHasHtml = $vDesc !== '' && $vDesc !== strip_tags($vDesc);
                        $vRespItems = $renderListItems($vacancy->getTranslation('responsibilities', $locale) ?: $vacancy->responsibilities);
                        $vReqItems = $renderListItems($vacancy->getTranslation('requirements', $locale) ?: $vacancy->requirements);
                    @endphp
                    <div class="career-item transition-colors duration-300 {{ $isFirst ? 'bg-gray' : 'bg-white' }}"
                        data-open="{{ $isFirst ? 'true' : 'false' }}">
                        <button type="button"
                            class="career-trigger w-full py-7 sm:py-8 px-6 sm:px-10 grid grid-cols-1 md:grid-cols-12 items-center gap-4 text-start cursor-pointer focus:outline-none group">
                            <div class="md:col-span-6">
                                <h3
                                    class="text-[20px] sm:text-[24px] lg:text-[26px] font-medium text-black transition-colors duration-300 group-hover:text-primary">
                                    {{ $vTitle }}
                                </h3>
                            </div>
                            <div class="md:col-span-6 flex items-center justify-between">
                                <span class="text-[15px] sm:text-[16px] text-secondary font-normal w-1/2">
                                    {{ $vLocation }}
                                </span>
                                <span class="text-[15px] sm:text-[16px] text-secondary uppercase font-normal w-1/3">
                                    {{ $vType }}
                                </span>
                                <div
                                    class="w-6 h-6 bg-primary text-white shrink-0 flex items-center justify-center transition-transform duration-300">
                                    <svg class="career-icon w-3.5 h-3.5 transition-transform duration-300 rtl:rotate-180 {{ $isFirst ? 'rotate-90' : '' }}"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="9 18 15 12 9 6"></polyline>
                                    </svg>
                                </div>
                            </div>
                        </button>

                        <div
                            class="career-content overflow-hidden transition-all duration-500 ease-in-out {{ $isFirst ? 'max-h-[2500px] opacity-100' : 'max-h-0 opacity-0' }}">
                            <div class="px-6 sm:px-10 pb-8 sm:pb-12 pt-6 sm:pt-8 border-t border-black/10 space-y-8">

                                @if ($vCompany !== '' || $vWorkplace !== '' || $vDeadline !== '' || $vSalary !== '')
                                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 pb-6 border-b border-black/10">
                                        @if ($vCompany !== '')
                                            <div class="space-y-1">
                                                <span class="block text-xs font-medium uppercase tracking-wider text-black/60">
                                                    {{ frontend_label('company', 'Company', $locale) }}
                                                </span>
                                                <p class="text-[15px] sm:text-[16px] font-medium text-black">
                                                    {{ $vCompany }}
                                                </p>
                                            </div>
                                        @endif

                                        @if ($vWorkplace !== '')
                                            <div class="space-y-1">
                                                <span class="block text-xs font-medium uppercase tracking-wider text-black/60">
                                                    {{ frontend_label('workplace_type', 'Workplace Type', $locale) }}
                                                </span>
                                                <p class="text-[15px] sm:text-[16px] uppercase font-medium text-black">
                                                    {{ $vWorkplace }}
                                                </p>
                                            </div>
                                        @endif

                                        @if ($vDeadline !== '')
                                            <div class="space-y-1">
                                                <span class="block text-xs font-medium uppercase tracking-wider text-black/60">
                                                    {{ frontend_label('application_deadline', 'Application Deadline', $locale) }}
                                                </span>
                                                <p class="text-[15px] sm:text-[16px] font-medium text-black">
                                                    {{ $vDeadline }}
                                                </p>
                                            </div>
                                        @endif

                                        @if ($vSalary !== '')
                                            <div class="space-y-1">
                                                <span class="block text-xs font-medium uppercase tracking-wider text-black/60">
                                                    {{ frontend_label('salary_range', 'Salary Range', $locale) }}
                                                </span>
                                                <p class="text-[15px] sm:text-[16px] font-medium text-black">
                                                    {{ $vSalary }}
                                                </p>
                                            </div>
                                        @endif
                                    </div>
                                @endif

                                @if ($vDesc !== '')
                                    <div class="space-y-3">
                                        <h4 class="text-[16px] sm:text-[18px] font-medium text-black">
                                            {{ frontend_label('about_the_role', 'About The Role', $locale) }}
                                        </h4>
                                        <div class="text-[16px] sm:text-[18px] text-secondary font-normal leading-relaxed space-y-3">
                                            @if ($vDescHasHtml)
                                                {!! $vDesc !!}
                                            @else
                                                <p>{!! nl2br(e($vDesc)) !!}</p>
                                            @endif
                                        </div>
                                    </div>
                                @endif

                                @if (!empty($vRespItems) || !empty($vReqItems))
                                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 lg:gap-12 pt-2">
                                        @if (!empty($vRespItems))
                                            <div class="space-y-4">
                                                <h4 class="text-[16px] sm:text-[18px] font-medium text-black">
                                                    {{ frontend_label('key_responsibilities', 'Key Responsibilities', $locale) }}
                                                </h4>
                                                <ul
                                                    class="list-disc ps-5 space-y-2.5 text-[16px] sm:text-[18px] text-secondary font-normal leading-relaxed">
                                                    @foreach ($vRespItems as $rLine)
                                                        <li>{{ $rLine }}</li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        @endif

                                        @if (!empty($vReqItems))
                                            <div class="space-y-4">
                                                <h4 class="text-[16px] sm:text-[18px] font-medium text-black">
                                                    {{ frontend_label('requirements', 'Requirements', $locale) }}
                                                </h4>
                                                <ul
                                                    class="list-disc ps-5 space-y-2.5 text-[16px] sm:text-[18px] text-secondary font-normal leading-relaxed">
                                                    @foreach ($vReqItems as $reqLine)
                                                        <li>{{ $reqLine }}</li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        @endif
                                    </div>
                                @endif

                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

    </div>
</section>
@endif
<!--//careers-listing-section-->

<!--career-form-submission-section-->
@if ($ctaTitle !== '' || $ctaDesc !== '' || $careersEmail !== '' || $formTitle !== '')
<section class="relative z-10 w-full bg-gray overflow-hidden">
    <div class="grid grid-cols-1 lg:grid-cols-2 min-h-[750px] lg:min-h-[880px]">

        <!-- Left Column: Career Content & Email -->
        <div
            class="relative z-10 bg-gray flex flex-col justify-center py-[50px] lg:py-[100px] px-6 sm:px-12 lg:ps-[max(3rem,calc((100vw-1600px)/3+3rem))] lg:pe-16 xl:pe-24">
            <div class="max-w-[580px] w-full space-y-8 lg:space-y-10">

                @if ($ctaTitle !== '' || $ctaDesc !== '')
                    <div class="space-y-6">
                        @if ($ctaTitle !== '')
                            <h2
                                class="text-3xl sm:text-4xl md:text-5xl lg:text-[56px] font-medium tracking-tight text-black leading-[1.12]">
                                {!! nl2br(e($ctaTitle)) !!}
                            </h2>
                        @endif
                        @if ($ctaDesc !== '')
                            <p class="text-[18px] lg:text-[20px] text-secondary font-normal leading-relaxed">
                                {!! nl2br(e($ctaDesc)) !!}
                            </p>
                        @endif
                    </div>
                @endif

                @if ($careersEmail !== '')
                    <div class="pt-2">
                        <a href="mailto:{{ $careersEmail }}"
                            class="text-[22px] sm:text-[26px] lg:text-[30px] font-normal text-primary hover:text-black transition-colors duration-300 break-all">
                            {{ $careersEmail }}
                        </a>
                    </div>
                @endif

            </div>
        </div>

        <!-- Right Column: Skyline Background & Application Form -->
        <div
            class="relative flex flex-col justify-center py-[50px] lg:py-[100px] px-6 sm:px-12 lg:ps-16 xl:ps-24 lg:pe-[max(3rem,calc((100vw-1640px)/2+3rem))] overflow-hidden bg-black">

            @if ($formBgImg)
                <img src="{{ $formBgImg }}" alt=""
                    class="absolute inset-0 w-full h-full object-cover object-center opacity-45 pointer-events-none" />
            @endif

            <div
                class="absolute inset-0 bg-gradient-to-br from-[#1a0f05]/95 via-[#3d240c]/85 to-primary/75 pointer-events-none">
            </div>

            <div class="relative z-10 max-w-[620px] w-full space-y-10">

                @if ($formTitle !== '')
                    <h2
                        class="text-3xl sm:text-4xl md:text-5xl lg:text-[56px] font-medium tracking-tight text-white leading-[1.12]">
                        {!! nl2br(e($formTitle)) !!}
                    </h2>
                @endif

                <div id="career-feedback" class="hidden p-4 border border-white/40 text-white text-sm" role="status" aria-live="polite"></div>

                @if (session('success'))
                    <div class="p-4 bg-white/15 border border-white/40 text-white text-sm">
                        {{ session('success') }}
                    </div>
                @endif

                <form id="career-application-form" action="{{ route('careers.apply') }}" method="POST"
                    enctype="multipart/form-data" class="space-y-4 sm:space-y-5" novalidate>
                    @csrf

                    <!-- Row 1: Name & Email -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5">
                        <div>
                            <input type="text" name="candidate_name"
                                placeholder="{{ frontend_label('name', 'Name', $locale) }}" required
                                class="w-full h-[58px] px-5 bg-white text-black placeholder-secondary text-[15px] font-normal focus:outline-none focus:ring-2 focus:ring-primary transition-all duration-300" />
                        </div>
                        <div>
                            <input type="email" name="email"
                                placeholder="{{ frontend_label('email', 'Email', $locale) }}" required
                                class="w-full h-[58px] px-5 bg-white text-black placeholder-secondary text-[15px] font-normal focus:outline-none focus:ring-2 focus:ring-primary transition-all duration-300" />
                        </div>
                    </div>

                    <!-- Row 2: Phone with Country Code & Custom Position Dropdown -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5">
                        <div>
                            <div
                                class="flex h-[58px] bg-white focus-within:ring-2 focus-within:ring-primary transition-all duration-300">
                                <select name="country_code" aria-label="Country Code"
                                    class="h-full bg-transparent text-black text-[15px] font-normal px-3 border-e border-black/10 focus:outline-none cursor-pointer shrink-0">
                                    <option value="+971" selected>+971 (UAE)</option>
                                    <option value="+966">+966 (KSA)</option>
                                    <option value="+974">+974 (QAT)</option>
                                    <option value="+968">+968 (OMN)</option>
                                    <option value="+973">+973 (BHR)</option>
                                    <option value="+965">+965 (KWT)</option>
                                    <option value="+44">+44 (UK)</option>
                                    <option value="+1">+1 (USA)</option>
                                </select>
                                <input type="tel" name="phone"
                                    placeholder="{{ frontend_label('phone_number', 'Phone Number', $locale) }}" required
                                    class="w-full h-full px-4 bg-transparent text-black placeholder-secondary text-[15px] font-normal focus:outline-none" />
                            </div>
                        </div>

                        <!-- Custom Styled Position Dropdown Component -->
                        <div>
                            <div class="relative w-full" id="custom-dropdown">
                                <input type="hidden" name="job_vacancy_id" id="position-input" value="" required />

                                <button type="button" id="dropdown-trigger"
                                    class="w-full h-[58px] px-5 bg-white text-secondary text-[15px] font-normal flex items-center justify-between cursor-pointer focus:outline-none focus:ring-2 focus:ring-primary transition-all duration-300 group">
                                    <span id="dropdown-selected-text" class="truncate">
                                        {{ frontend_label('select_position', 'Select Position / Department', $locale) }}
                                    </span>
                                    <svg id="dropdown-chevron"
                                        class="w-4 h-4 text-secondary transition-transform duration-300 shrink-0 ms-2 group-hover:text-black"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <polyline points="6 9 12 15 18 9"></polyline>
                                    </svg>
                                </button>

                                <div id="dropdown-menu"
                                    class="absolute left-0 right-0 top-[calc(100%+6px)] bg-white shadow-2xl rounded-xl border border-black/10 overflow-hidden z-50 opacity-0 translate-y-2 pointer-events-none transition-all duration-300 max-h-[280px] overflow-y-auto divide-y divide-black/5">
                                    @foreach ($vacancies as $vacancy)
                                        @php
                                            $optTitle = trim((string) ($vacancy->getTranslation('title', $locale) ?: $vacancy->title));
                                        @endphp
                                        <div class="dropdown-option px-5 py-3.5 text-[15px] text-black font-normal hover:bg-primary/10 hover:text-primary cursor-pointer transition-colors duration-200"
                                            data-value="{{ $vacancy->id }}">
                                            {{ $optTitle }}
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Row 3: Styled Attach your CV File Input -->
                    <div>
                        <label
                            class="w-full h-[58px] px-5 bg-white text-secondary text-[15px] font-normal flex items-center justify-between cursor-pointer focus-within:ring-2 focus-within:ring-primary transition-all duration-300 group">
                            <span id="cv-file-label" class="truncate flex items-center gap-3">
                                <svg class="w-5 h-5 text-primary shrink-0" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                    <polyline points="17 8 12 3 7 8"></polyline>
                                    <line x1="12" y1="3" x2="12" y2="15"></line>
                                </svg>
                                <span id="cv-file-text"
                                    class="text-secondary group-hover:text-black transition-colors duration-200">
                                    {{ frontend_label('attach_your_cv', 'Attach your CV (PDF, DOC, DOCX)', $locale) }}
                                </span>
                            </span>
                            <span
                                class="text-xs uppercase tracking-wider bg-black/5 px-3 py-1.5 rounded text-black font-medium shrink-0 ms-2">
                                {{ frontend_label('browse', 'Browse', $locale) }}
                            </span>
                            <input type="file" name="cv" id="cv-file-input" accept=".pdf,.doc,.docx" class="sr-only" required />
                        </label>
                    </div>

                    <!-- Row 4: Message -->
                    <div>
                        <textarea name="cover_letter" rows="4"
                            placeholder="{{ frontend_label('message_cover_note', 'Message / Cover Note', $locale) }}" required
                            class="w-full p-5 bg-white text-black placeholder-secondary text-[15px] font-normal focus:outline-none focus:ring-2 focus:ring-primary transition-all duration-300 resize-none"></textarea>
                    </div>

                    <!-- Submit Button -->
                    <div class="pt-3">
                        <button id="career-submit-btn" type="submit"
                            class="inline-flex items-center justify-center bg-primary text-white text-[13px] font-normal uppercase tracking-wider px-9 h-[54px] transition-colors duration-300 hover:bg-black cursor-pointer shadow-lg disabled:opacity-60 disabled:cursor-not-allowed">
                            {{ $formBtnText }}
                        </button>
                    </div>

                </form>

            </div>
        </div>

    </div>
</section>
@endif
<!--//career-form-submission-section-->
@endsection

@push('scripts')
    <script src="{{ asset('assets/js/jquery-3.6.1.min.js') }}"></script>
    <script src="{{ asset('assets/js/jquery.validate.min.js') }}"></script>
    <script>
        (function () {
            function initCareerForm() {
                var $ = window.jQuery;
                if (!$ || !$.fn || !$.fn.validate) return;

                var $form = $('#career-application-form');
                if (!$form.length || $form.data('validator')) return;

                var $feedback = $('#career-feedback');
                var $submitBtn = $('#career-submit-btn');
                var defaultBtnText = $.trim($submitBtn.text());
                var sendingText = {!! json_encode($isAr ? 'جاري الإرسال...' : 'SUBMITTING...') !!};
                var defaultCvText = {!! json_encode(frontend_label('attach_your_cv', 'Attach your CV (PDF, DOC, DOCX)', $locale)) !!};
                var defaultPosText = {!! json_encode(frontend_label('select_position', 'Select Position / Department', $locale)) !!};
                var fallbackErrorText = {!! json_encode($isAr ? 'حدث خطأ أثناء إرسال الطلب. يرجى المحاولة مرة أخرى.' : 'Something went wrong while submitting your application. Please try again.') !!};

                $('#cv-file-input').on('change', function () {
                    var $textEl = $('#cv-file-text');
                    if (this.files && this.files.length > 0) {
                        $textEl.text(this.files[0].name).removeClass('text-secondary').addClass('text-black font-medium');
                    } else {
                        $textEl.text(defaultCvText).addClass('text-secondary').removeClass('text-black font-medium');
                    }
                    if ($form.data('validator')) {
                        $(this).valid();
                    }
                });

                function showFeedback(message, isError) {
                    $feedback
                        .removeClass('hidden bg-white/15 bg-black/25')
                        .addClass(isError ? 'bg-black/25' : 'bg-white/15')
                        .html(message);
                }

                $form.validate({
                    ignore: [],
                    errorElement: 'span',
                    errorClass: 'career-error',
                    errorPlacement: function (error, element) {
                        error.addClass('block text-xs text-white mt-1.5 font-medium');
                        if (element.attr('name') === 'phone') {
                            error.insertAfter(element.closest('.flex'));
                        } else if (element.attr('name') === 'cv') {
                            error.insertAfter(element.closest('label'));
                        } else if (element.attr('name') === 'job_vacancy_id') {
                            error.insertAfter('#custom-dropdown');
                        } else {
                            error.insertAfter(element);
                        }
                    },
                    rules: {
                        candidate_name: {
                            required: true,
                            minlength: 2,
                            maxlength: 255
                        },
                        email: {
                            required: true,
                            email: true,
                            maxlength: 255
                        },
                        phone: {
                            required: true,
                            maxlength: 40
                        },
                        job_vacancy_id: {
                            required: true
                        },
                        cv: {
                            required: true
                        },
                        cover_letter: {
                            required: true,
                            minlength: 5,
                            maxlength: 10000
                        }
                    },
                    messages: {
                        candidate_name: {
                            required: {!! json_encode($isAr ? 'يرجى إدخال الاسم.' : 'Please enter your name.') !!},
                            minlength: {!! json_encode($isAr ? 'يجب أن لا يقل الاسم عن حرفين.' : 'Name must be at least 2 characters.') !!}
                        },
                        email: {
                            required: {!! json_encode($isAr ? 'يرجى إدخال البريد الإلكتروني.' : 'Please enter your email address.') !!},
                            email: {!! json_encode($isAr ? 'يرجى إدخال بريد إلكتروني صحيح.' : 'Please enter a valid email address.') !!}
                        },
                        phone: {
                            required: {!! json_encode($isAr ? 'يرجى إدخال رقم الهاتف.' : 'Please enter your phone number.') !!}
                        },
                        job_vacancy_id: {
                            required: {!! json_encode($isAr ? 'يرجى اختيار الوظيفة.' : 'Please select a position.') !!}
                        },
                        cv: {
                            required: {!! json_encode($isAr ? 'يرجى إرفاق السيرة الذاتية (PDF, DOC, DOCX).' : 'Please attach your CV (PDF, DOC, DOCX).') !!}
                        },
                        cover_letter: {
                            required: {!! json_encode($isAr ? 'يرجى كتابة رسالة أو خطاب التقديم.' : 'Please enter your message or cover note.') !!},
                            minlength: {!! json_encode($isAr ? 'يجب أن لا تقل الرسالة عن 5 أحرف.' : 'Message must be at least 5 characters.') !!}
                        }
                    },
                    submitHandler: function (form) {
                        $feedback.addClass('hidden').empty();
                        $submitBtn.prop('disabled', true).text(sendingText);

                        var formData = new FormData(form);

                        $.ajax({
                            url: $form.attr('action'),
                            method: 'POST',
                            data: formData,
                            processData: false,
                            contentType: false,
                            dataType: 'json',
                            headers: {
                                'Accept': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        }).done(function (res) {
                            showFeedback($('<div>').text(res.message || '').html(), false);
                            form.reset();
                            $('#position-input').val('');
                            $('#dropdown-selected-text').text(defaultPosText).addClass('text-secondary').removeClass('text-black');
                            $('#cv-file-text').text(defaultCvText).addClass('text-secondary').removeClass('text-black font-medium');
                        }).fail(function (xhr) {
                            if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                                var msgs = [];
                                $.each(xhr.responseJSON.errors, function (field, fieldErrors) {
                                    if (Array.isArray(fieldErrors)) {
                                        $.each(fieldErrors, function (_, msg) {
                                            msgs.push('<p>' + $('<div>').text(msg).html() + '</p>');
                                        });
                                    }
                                });
                                showFeedback(msgs.join('') || fallbackErrorText, true);
                            } else {
                                var errMsg = (xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : fallbackErrorText;
                                showFeedback($('<div>').text(errMsg).html(), true);
                            }
                        }).always(function () {
                            $submitBtn.prop('disabled', false).text(defaultBtnText);
                        });

                        return false;
                    }
                });
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initCareerForm);
            } else {
                initCareerForm();
            }
        })();
    </script>
@endpush
