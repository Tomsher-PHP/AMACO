@extends('frontend.layouts.app')

@section('content')
@php
    $locale = app()->getLocale() ?: (function_exists('getActiveLanguage') ? getActiveLanguage() : 'en');
    $isAr = in_array(strtolower($locale), ['ar', 'ae'], true);
    $settings = $page_content ?? [];

    $getText = function (string $key) use ($page, $settings, $locale): string {
        if ($page) {
            $val = $page->getContent($key, $locale);
            if (!empty($val)) {
                return (string) $val;
            }
        }
        return !empty($settings[$key]) ? (string) $settings[$key] : '';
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

    $splitParagraphs = function (string $raw): array {
        $trimmed = trim($raw);
        if ($trimmed === '') {
            return [];
        }
        $parts = preg_split('/\R{2,}/', $trimmed) ?: [];
        return array_values(array_filter(array_map('trim', $parts), fn ($p) => $p !== ''));
    };

    // 1. INNER BANNER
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
        : frontend_label('about_us', 'About Us', $locale);

    // 2. ABOUT & STATS
    $aboutSubtitle = $getText('about_subtitle');
    $aboutTitle = $getText('about_title');
    $aboutShortDesc = $getText('about_short_description');
    $aboutParagraphs = $splitParagraphs($getText('about_description'));
    $aboutBtnText = $getText('about_button_text');
    $aboutBtnLink = $getText('about_button_link');
    if (is_string($aboutBtnLink) && $aboutBtnLink !== '' && !str_starts_with($aboutBtnLink, 'http') && !str_starts_with($aboutBtnLink, '#')) {
        $aboutBtnLink = url($aboutBtnLink);
    }

    $counters = [];
    if (is_array($settings['counters'] ?? null)) {
        foreach ($settings['counters'] as $c) {
            $cVal = trim((string) ($c['count'] ?? ''));
            $cLab = ($isAr && !empty($c['ar_label'])) ? trim((string) $c['ar_label']) : trim((string) ($c['label'] ?? ''));
            if ($cVal === '' && $cLab === '') {
                continue;
            }
            $counters[] = $c;
        }
    }

    // 3. CHAIRMAN / PRESIDENT MESSAGE
    $presidentTitle = $getText('president_title');
    $presidentParagraphs = $splitParagraphs($getText('president_message'));
    $presidentVisibleParagraphs = array_slice($presidentParagraphs, 0, 3);
    $presidentMoreParagraphs = array_slice($presidentParagraphs, 3);
    $presidentName = $getText('president_name');
    $presidentDesig = $getText('president_designation');
    $presidentPhoto = $resolveAsset($settings['president_photo'] ?? null);
    $presidentPhone = trim((string) ($settings['president_phone'] ?? ''));
    $presidentEmail = trim((string) ($settings['president_email'] ?? ''));
    $hasChairmanLeft = (bool) $presidentPhoto || $presidentPhone !== '' || $presidentEmail !== '';
    $hasChairman = $hasChairmanLeft
        || $presidentTitle !== ''
        || !empty($presidentParagraphs)
        || $presidentName !== ''
        || $presidentDesig !== '';

    // 4. MISSION, VISION & VALUES
    $mvvTitle = $getText('mvv_section_title');
    $mvvParagraphs = $splitParagraphs($getText('mvv_section_description'));
    $rawTabs = is_array($settings['tabs'] ?? null) ? $settings['tabs'] : [];
    $mvTabs = [];
    foreach ($rawTabs as $tab) {
        $tTabTitle = ($isAr && !empty($tab['ar_tab_title'])) ? trim((string) $tab['ar_tab_title']) : trim((string) ($tab['tab_title'] ?? ''));
        $tTitle = ($isAr && !empty($tab['ar_title'])) ? trim((string) $tab['ar_title']) : trim((string) ($tab['title'] ?? ''));
        $tDesc = ($isAr && !empty($tab['ar_description'])) ? trim((string) $tab['ar_description']) : trim((string) ($tab['description'] ?? ''));
        if ($tTabTitle === '' && $tTitle === '' && $tDesc === '') {
            continue;
        }
        $mvTabs[] = [
            'tab_title' => $tTabTitle,
            'title' => $tTitle,
            'paragraphs' => $splitParagraphs($tDesc),
            'icon' => $resolveAsset($tab['icon'] ?? null),
            'image' => $resolveAsset($tab['image'] ?? null),
        ];
    }

    // 5. HISTORY TIMELINE
    $historyTitle = $getText('history_title');
    $historyDesc = $getText('history_description');
    $rawTimeline = is_array($settings['timeline'] ?? null) ? $settings['timeline'] : [];
    $timelineItems = [];
    $hasTimelineImages = false;
    foreach ($rawTimeline as $tItem) {
        $tYear = trim((string) ($tItem['year'] ?? ''));
        $tTitle = ($isAr && !empty($tItem['ar_title'])) ? trim((string) $tItem['ar_title']) : trim((string) ($tItem['title'] ?? ''));
        $tDesc = ($isAr && !empty($tItem['ar_description'])) ? trim((string) $tItem['ar_description']) : trim((string) ($tItem['description'] ?? ''));
        $tImg = $resolveAsset($tItem['image'] ?? null);
        if ($tYear === '' && $tTitle === '' && $tDesc === '' && !$tImg) {
            continue;
        }
        if ($tImg) {
            $hasTimelineImages = true;
        }
        $timelineItems[] = [
            'year' => $tYear,
            'title' => $tTitle,
            'description' => $tDesc,
            'image' => $tImg,
        ];
    }

    // 6. NEWS
    $newsTitle = $getText('news_title');
@endphp

<!--inner banner-->
@if ($bannerTitle !== '' || $aboutSubtitle !== '' || $bannerDesktopImg)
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
                <ol class="flex items-center gap-5 text-xs sm:text-sm text-white/80 font-normal">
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
                    <li class="text-white/90 font-light tracking-wide text-[15px]" aria-current="page">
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

    @if ($aboutSubtitle !== '')
        <div
            class="bg-white absolute start-0 w-fit lg:w-1/2 p-[30px] ps-0 lg:ps-[50px] bottom-0 z-10 flex flex-row justify-between">
            <div
                class="mx-auto w-full max-w-full px-6 sm:max-w-xl md:max-w-3xl lg:max-w-5xl xl:max-w-7xl 2xl:max-w-[1600px] flex flex-col justify-center gap-[50px] lg:gap-[80px]">
                <span class="text-black text-[15px] font-medium tracking-[0.5px] uppercase">{{ $aboutSubtitle }}</span>
            </div>
            <a href="#about" aria-label="{{ $aboutSubtitle }}" class="flex items-center">
                <svg width="30" height="30" viewBox="0 0 30 30" fill="none" xmlns="http://www.w3.org/2000/svg" class="w-[20px] h-[20px]">
                    <rect width="30" height="30" fill="#BD9D54" />
                    <path d="M20 12.5L15 17.5L10 12.5" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" stroke="white" />
                </svg>
            </a>
        </div>
    @endif

</section>
@endif
<!--//inner banner-->

<!--about-->
@if ($aboutTitle !== '' || $aboutShortDesc !== '' || !empty($aboutParagraphs) || $aboutBtnText !== '' || !empty($counters))
<section id="about"
    class="group justify-between relative w-full overflow-hidden bg-white text-black py-[50px] lg:py-[100px]">

    @include('frontend.partials.about_pattern_svg')

    <div
        class="relative z-10 mx-auto w-full max-w-full px-6 sm:max-w-xl md:max-w-3xl lg:max-w-5xl xl:max-w-7xl 2xl:max-w-[1600px] flex flex-col justify-center gap-[50px] lg:gap-[80px]">

        @if ($aboutTitle !== '' || $aboutShortDesc !== '' || !empty($aboutParagraphs) || $aboutBtnText !== '')
            <div class="flex flex-col justify-between {{ ($aboutTitle !== '' || $aboutShortDesc !== '') && !empty($aboutParagraphs) ? 'min-h-[75vh]' : '' }}">

                @if ($aboutTitle !== '' || $aboutShortDesc !== '')
                    <div class="flex justify-start">
                        <div class="max-w-2xl flex flex-col gap-[30px]">
                            @if ($aboutTitle !== '')
                                <h2
                                    class="text-3xl sm:text-4xl md:text-5xl lg:text-[56px] font-medium tracking-tight text-black leading-[1.12]">
                                    {{ $aboutTitle }}
                                </h2>
                            @endif
                            @if ($aboutShortDesc !== '')
                                <p class="text-[18px] lg:text-[20px] text-secondary font-normal leading-relaxed max-w-xl">
                                    {{ $aboutShortDesc }}
                                </p>
                            @endif
                        </div>
                    </div>
                @endif

                @if (!empty($aboutParagraphs) || $aboutBtnText !== '')
                    <div class="flex justify-end">
                        <div class="max-w-xl flex flex-col gap-[30px]">
                            @foreach ($aboutParagraphs as $para)
                                <p class="text-[18px] lg:text-[20px] text-secondary font-normal leading-relaxed max-w-xl">
                                    {{ $para }}
                                </p>
                            @endforeach
                            @if ($aboutBtnText !== '')
                                <div class="pt-4">
                                    <a href="{{ $aboutBtnLink ?: '#about' }}"
                                        class="inline-flex items-center gap-2 px-7 py-3.5 bg-primary hover:bg-[#a38540] text-white text-xs sm:text-[15px] font-semibold uppercase tracking-wider transition-all duration-300 hover:gap-3.5">
                                        <span>{{ $aboutBtnText }}</span>
                                        <span class="text-base font-bold transition-transform duration-300 group-hover/btn:translate-x-1">
                                            <svg class="rtl:rotate-180" width="7" height="12" viewBox="0 0 7 12" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path d="M0.75 0.75L5.75 5.75L0.75 10.75" stroke-width="1.5"
                                                    stroke-linecap="round" stroke-linejoin="round" stroke="white" />
                                            </svg>
                                        </span>
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                @endif

            </div>
        @endif

        @if (!empty($counters))
            <div id="stats-intro" class="w-full pt-[50px] lg:pt-[100px]">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-8 sm:gap-10 lg:gap-12 pt-6">
                    @foreach ($counters as $counter)
                        @php
                            $rawCount = trim((string) ($counter['count'] ?? '0'));
                            $cleanNumeric = str_replace(',', '', $rawCount);
                            preg_match('/^([^\d]*)(\d+)(.*)$/', $cleanNumeric, $cm);
                            $numStr = $cm[2] ?? '';
                            $numVal = $numStr !== '' ? (int) $numStr : null;
                            $padLen = ($numStr !== '' && strlen($numStr) > 1 && str_starts_with($numStr, '0')) ? strlen($numStr) : null;
                            $suffix = $cm[3] ?? '';
                            $cLabel = ($isAr && !empty($counter['ar_label'])) ? $counter['ar_label'] : ($counter['label'] ?? '');
                            $cIconUrl = $resolveAsset($counter['icon'] ?? null);
                        @endphp
                        <div class="stat-item flex flex-col justify-between">
                            <div class="flex items-center gap-3 sm:gap-6">
                                @if ($cIconUrl)
                                    <img src="{{ $cIconUrl }}" alt="{{ $cLabel }}" class="w-10 h-11 object-contain flex-shrink-0 opacity-75" />
                                @endif
                                <div class="flex flex-col items-baseline text-4xl sm:text-5xl lg:text-6xl font-medium text-black tracking-tight font-primary">
                                    @if (!is_null($numVal))
                                        <div>
                                            <span class="stat-number" data-target="{{ $numVal }}" @if($padLen) data-pad="{{ $padLen }}" @endif>0</span>
                                            @if ($suffix !== '')
                                                <span class="text-primary text-2xl sm:text-3xl lg:text-4xl font-light select-none">{{ $suffix }}</span>
                                            @endif
                                        </div>
                                    @elseif ($rawCount !== '')
                                        <div>{{ $rawCount }}</div>
                                    @endif
                                    @if (!empty($cLabel))
                                        <p class="text-xs sm:text-[18px] font-medium text-secondary mt-2.5 tracking-normal">
                                            {{ $cLabel }}
                                        </p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

    </div>

</section>
@endif
<!--//about-->

<!--chairman message-->
@if ($hasChairman)
<section id="chairman-message" class="w-full overflow-hidden bg-[#241306] text-white">
    <div class="grid grid-cols-1 lg:grid-cols-2 h-full lg:min-h-[95vh]">

        <div class="relative w-full h-[500px] lg:h-full overflow-hidden bg-black">
            @if ($presidentPhoto)
                <img src="{{ $presidentPhoto }}" alt="{{ $presidentName }}"
                    class="absolute w-full h-full object-cover object-top" />
            @endif

            <div
                class="absolute top-6 start-6 sm:top-9 sm:start-9 z-10 w-14 h-14 sm:w-16 sm:h-16 bg-white rounded-full rounded-br-none flex items-center justify-center shadow-lg select-none pointer-events-none">
                <svg class="w-6 h-6 sm:w-7 sm:h-7 text-primary fill-current rotate-180" viewBox="0 0 24 24">
                    <path
                        d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z" />
                </svg>
            </div>

            @if ($presidentPhone !== '' || $presidentEmail !== '')
                <div class="absolute bottom-6 end-6 sm:bottom-8 sm:end-8 z-10 flex items-center gap-3">
                    @if ($presidentPhone !== '')
                        <a href="tel:{{ preg_replace('/\s+/', '', $presidentPhone) }}" aria-label="{{ $presidentPhone }}"
                            class="w-11 h-11 sm:w-12 sm:h-12 bg-white hover:bg-primary text-primary hover:text-white transition-all duration-300 flex items-center justify-center shadow-md group">
                            <svg class="w-5 h-5 stroke-current fill-none" viewBox="0 0 24 24" stroke-width="1.75"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path
                                    d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z">
                                </path>
                            </svg>
                        </a>
                    @endif
                    @if ($presidentEmail !== '')
                        <a href="mailto:{{ $presidentEmail }}" aria-label="{{ $presidentEmail }}"
                            class="w-11 h-11 sm:w-12 sm:h-12 bg-white hover:bg-primary text-primary hover:text-white transition-all duration-300 flex items-center justify-center shadow-md group">
                            <svg class="w-5 h-5 stroke-current fill-none" viewBox="0 0 24 24" stroke-width="1.75"
                                stroke-linecap="round" stroke-linejoin="round">
                                <rect x="2" y="4" width="20" height="16" rx="2"></rect>
                                <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path>
                            </svg>
                        </a>
                    @endif
                </div>
            @endif
        </div>

        <div class="relative flex flex-col justify-center p-8 sm:p-14 md:p-16 lg:p-20 xl:px-24 overflow-hidden">
            <div class="absolute inset-0 z-[1] pointer-events-none"
                style="background: radial-gradient(circle at 95% 95%, rgba(196, 130, 38, 0.85) 0%, rgba(112, 62, 16, 0.72) 42%, rgba(45, 22, 6, 0.96) 82%);">
            </div>

            <div class="relative z-10 max-w-xl">
                @if ($presidentTitle !== '')
                    <h2
                        class="text-3xl sm:text-4xl md:text-5xl lg:text-[56px] font-medium tracking-tight text-white leading-[1.12] mb-[50px]">
                        {{ $presidentTitle }}
                    </h2>
                @endif

                @if (!empty($presidentParagraphs))
                    <div class="space-y-4 sm:space-y-5 text-[18px] lg:text-[20px] text-white/80 font-light leading-relaxed">
                        @foreach ($presidentVisibleParagraphs as $para)
                            <p>{{ $para }}</p>
                        @endforeach

                        @if (!empty($presidentMoreParagraphs))
                            <div id="chairman-more-content"
                                class="overflow-hidden max-h-0 opacity-0 transition-all duration-500 ease-out"
                                aria-hidden="true">
                                <div class="space-y-4 sm:space-y-5 pt-1">
                                    @foreach ($presidentMoreParagraphs as $para)
                                        <p>{{ $para }}</p>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>

                    @if (!empty($presidentMoreParagraphs))
                        <div class="mt-4">
                            <button type="button" id="chairman-read-more-btn" aria-expanded="false"
                                aria-controls="chairman-more-content"
                                data-read-more="{{ frontend_label('read_more', 'Read More', $locale) }}"
                                data-read-less="{{ frontend_label('read_less', 'Read Less', $locale) }}"
                                class="inline-flex items-center gap-2.5 text-xs sm:text-sm font-semibold uppercase tracking-wider text-primary hover:text-white transition-colors duration-300 cursor-pointer select-none group">
                                <span id="chairman-read-more-label">{{ frontend_label('read_more', 'Read More', $locale) }}</span>
                                <svg id="chairman-read-more-icon"
                                    class="w-3.5 h-3.5 stroke-current fill-none transition-transform duration-300 group-hover:translate-y-0.5"
                                    viewBox="0 0 24 24" stroke-width="2.5" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <polyline points="6 9 12 15 18 9"></polyline>
                                </svg>
                            </button>
                        </div>
                    @endif
                @endif

                @if ($presidentName !== '' || $presidentDesig !== '')
                    <div class="mt-8 sm:mt-10 pt-2">
                        @if ($presidentName !== '')
                            <h3 class="text-xl sm:text-3xl font-medium text-white tracking-tight">
                                {{ $presidentName }}
                            </h3>
                        @endif
                        @if ($presidentDesig !== '')
                            <p class="text-[18px] font-normal text-white mt-1">
                                {{ $presidentDesig }}
                            </p>
                        @endif
                    </div>
                @endif
            </div>
        </div>

    </div>
</section>
@endif
<!--//chairman message-->

<!--mission and Vision-->
@if ($mvvTitle !== '' || !empty($mvvParagraphs))
<section class="w-full pt-[50px] lg:pt-[100px] pb-0 bg-gray">
    <div
        class="mx-auto w-full max-w-full px-6 sm:max-w-xl md:max-w-3xl lg:max-w-5xl xl:max-w-7xl 2xl:max-w-[1600px] flex flex-col justify-center gap-[50px] lg:gap-[80px]">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-16 items-start">
            <div class="lg:col-span-7">
                @if ($mvvTitle !== '')
                    <h2
                        class="text-3xl sm:text-4xl md:text-5xl lg:text-[56px] font-medium tracking-tight text-black leading-[1.12] w-full lg:max-w-2xl">
                        {{ $mvvTitle }}
                    </h2>
                @endif
            </div>

            @if (!empty($mvvParagraphs))
                <div class="lg:col-span-5 space-y-4 pt-2 lg:pt-3">
                    @foreach ($mvvParagraphs as $para)
                        <p class="text-[18px] lg:text-[20px] text-secondary font-normal leading-relaxed">
                            {{ $para }}
                        </p>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</section>
@endif

@if (!empty($mvTabs))
<section id="mission-vision" class="relative w-full py-[50px] lg:py-[100px] overflow-hidden bg-gray">
    <div
        class="relative z-10 mx-auto w-full max-w-full px-6 sm:max-w-xl md:max-w-3xl lg:max-w-5xl xl:max-w-7xl 2xl:max-w-[1600px] flex flex-col justify-center gap-[50px] lg:gap-[80px]">

        <div class="w-full mx-auto">
            <div class="flex items-center" role="tablist" aria-label="Mission, Vision and Values Tabs">
                @foreach ($mvTabs as $tIdx => $tab)
                    <button type="button" role="tab" id="tab-btn-{{ $tIdx }}" aria-controls="tab-content-{{ $tIdx }}"
                        aria-selected="{{ $tIdx === 0 ? 'true' : 'false' }}"
                        class="tab-btn flex-1 sm:flex-initial py-6 px-6 lg:px-20 text-center text-xs sm:text-sm font-semibold uppercase tracking-wider transition-all duration-300 {{ $tIdx === 0 ? 'bg-[#BD9D54]' : 'bg-[#9E9E9E] hover:bg-[#8f8f8f] border-s border-white/20' }} text-white cursor-pointer select-none"
                        data-target="tab-content-{{ $tIdx }}">
                        {{ $tab['tab_title'] }}
                    </button>
                @endforeach
            </div>

            <div class="bg-primary text-white p-8 sm:p-12 md:p-14 lg:p-16">
                @foreach ($mvTabs as $tIdx => $tab)
                    <div id="tab-content-{{ $tIdx }}"
                        class="tab-panel {{ $tIdx === 0 ? '' : 'hidden' }} grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center"
                        role="tabpanel" aria-labelledby="tab-btn-{{ $tIdx }}">
                        <div class="lg:col-span-6 flex flex-col justify-between space-y-8 sm:space-y-20">
                            @if ($tab['icon'])
                                <img src="{{ $tab['icon'] }}" alt="{{ $tab['title'] }}" class="w-[115px] h-auto object-contain" />
                            @endif

                            <div class="space-y-4">
                                @if ($tab['title'] !== '')
                                    <h3 class="text-2xl sm:text-[30px] font-medium tracking-tight text-white">
                                        {{ $tab['title'] }}
                                    </h3>
                                @endif
                                @foreach ($tab['paragraphs'] as $para)
                                    <p class="text-[18px] lg:text-[20px] font-normal leading-relaxed text-white max-w-xl">
                                        {{ $para }}
                                    </p>
                                @endforeach
                            </div>
                        </div>

                        <div class="lg:col-span-6 flex flex-col">
                            @if ($tab['image'])
                                <div class="relative w-full overflow-hidden flex justify-end">
                                    <img src="{{ $tab['image'] }}" alt="{{ $tab['title'] }}" class="w-[600px]" />
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

    </div>
</section>
@endif
<!--//mission and Vision-->

<!--history-->
@if ($historyTitle !== '' || $historyDesc !== '' || !empty($timelineItems))
<section class="w-full py-[50px] lg:py-[100px] bg-gray">
    <div
        class="mx-auto w-full max-w-full px-6 sm:max-w-xl md:max-w-3xl lg:max-w-5xl xl:max-w-7xl 2xl:max-w-[1600px] flex flex-col justify-center gap-[50px] lg:gap-[100px]">

        @if ($historyTitle !== '' || $historyDesc !== '')
            <div class="w-full flex justify-center">
                <div class="max-w-2xl space-y-6">
                    @if ($historyTitle !== '')
                        <h2
                            class="text-3xl sm:text-4xl md:text-5xl lg:text-[56px] font-medium tracking-tight text-black leading-[1.12] max-w-2xl">
                            {{ $historyTitle }}
                        </h2>
                    @endif
                    @if ($historyDesc !== '')
                        <p class="text-[18px] lg:text-[20px] text-secondary font-normal leading-relaxed">
                            {{ $historyDesc }}
                        </p>
                    @endif
                </div>
            </div>
        @endif

        @if (!empty($timelineItems))
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-16 items-start">

                @php $firstImgRendered = false; @endphp
                <div class="lg:col-span-4 lg:sticky lg:top-[200px]">
                    <div class="relative w-full aspect-square max-w-[420px] mx-auto lg:mx-0 overflow-hidden bg-gray shadow-sm">
                        @foreach ($timelineItems as $tIdx => $tItem)
                            @if ($tItem['image'])
                                @php $isFirstImg = !$firstImgRendered; $firstImgRendered = true; @endphp
                                <img id="history-img-{{ $tIdx }}" data-index="{{ $tIdx }}" src="{{ $tItem['image'] }}"
                                    alt="{{ $tItem['title'] }}"
                                    class="history-preview-img absolute inset-0 w-full h-full object-cover object-center transition-all duration-700 ease-out {{ $isFirstImg ? 'opacity-100 scale-100' : 'opacity-0 scale-105 pointer-events-none' }}" />
                            @endif
                        @endforeach
                    </div>
                </div>

                <div class="lg:col-span-8 relative">
                    @if (count($timelineItems) > 1)
                        <div
                            class="absolute start-[105px] sm:start-[164px] lg:start-[210px] top-[18px] bottom-[90px] w-[1px] bg-primary/40 pointer-events-none">
                        </div>
                    @endif

                    <div class="flex flex-col">
                        @foreach ($timelineItems as $tIdx => $tItem)
                            <div class="history-item group grid grid-cols-[80px_26px_1fr] sm:grid-cols-[120px_28px_1fr] lg:grid-cols-[150px_28px_1fr] gap-x-3 sm:gap-x-8 lg:gap-x-12 items-start {{ $loop->last ? '' : 'pb-[40px] lg:pb-[55px]' }} cursor-pointer"
                                data-index="{{ $tIdx }}">
                                <div class="text-start">
                                    <span
                                        class="text-3xl sm:text-4xl lg:text-[50px] font-normal tracking-tight text-black leading-none transition-colors duration-300 group-hover:text-primary">
                                        {{ $tItem['year'] }}
                                    </span>
                                </div>

                                <div class="relative z-10 flex justify-center pt-1.5 sm:pt-2.5">
                                    <div
                                        class="w-6 h-6 sm:w-7 sm:h-7 bg-primary text-white flex items-center justify-center transition-transform duration-300 ease-out group-hover:scale-110 shadow-sm">
                                        @if ($loop->last)
                                            <svg class="w-3.5 h-3.5 transition-transform duration-300 group-hover:rotate-90"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round">
                                                <line x1="12" y1="5" x2="12" y2="19"></line>
                                                <line x1="5" y1="12" x2="19" y2="12"></line>
                                            </svg>
                                        @else
                                            <svg class="w-3.5 h-3.5 transition-transform duration-300 group-hover:translate-y-0.5"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round">
                                                <polyline points="6 9 12 15 18 9"></polyline>
                                            </svg>
                                        @endif
                                    </div>
                                </div>

                                <div class="{{ $loop->last ? '' : 'border-b border-black/10 pb-[40px] lg:pb-[55px]' }} space-y-4">
                                    @if ($tItem['title'] !== '')
                                        <h4
                                            class="text-[20px] lg:text-[30px] font-medium text-black leading-[35px] transition-colors duration-300 group-hover:text-primary">
                                            {{ $tItem['title'] }}
                                        </h4>
                                    @endif
                                    @if ($tItem['description'] !== '')
                                        <p
                                            class="text-[18px] lg:text-[20px] text-secondary font-normal leading-relaxed max-w-3xl">
                                            {{ $tItem['description'] }}
                                        </p>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

            </div>
        @endif

    </div>
</section>
@endif
<!--//history-->

<!--news-->
@include('frontend.partials.news_section', [
    'blogs' => $blogs,
    'newsTitle' => $newsTitle,
    'locale' => $locale,
    'resolveAsset' => $resolveAsset,
])
<!--//news-->

@endsection
