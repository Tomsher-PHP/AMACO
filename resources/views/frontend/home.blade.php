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

    $extractVimeoId = function (?string $urlOrId): ?string {
        if (empty($urlOrId)) {
            return null;
        }
        if (preg_match('/vimeo\.com\/(?:video\/)?(\d+)/i', $urlOrId, $m)) {
            return $m[1];
        }
        if (preg_match('/^\d+$/', trim($urlOrId))) {
            return trim($urlOrId);
        }
        return null;
    };

    $highlightWord = function (string $text, array $words): string {
        $escaped = e($text);
        foreach ($words as $w) {
            if ($w !== '' && stripos($text, $w) !== false) {
                $escaped = preg_replace('/(' . preg_quote(e($w), '/') . ')/i', '<span class="text-primary">$1</span>', $escaped, 1);
                break;
            }
        }
        return $escaped;
    };

    // 1. BANNER
    $bannerMediaType = $settings['banner_media_type'] ?? ($settings['hero_media_type'] ?? 'image');
    $bannerDesktopImgId = ($isAr && !empty($settings['ar_banner_image'])) ? $settings['ar_banner_image'] : ($settings['banner_image'] ?? ($settings['hero_image'] ?? null));
    $bannerMobileImgId = ($isAr && !empty($settings['ar_banner_mobile_image'])) ? $settings['ar_banner_mobile_image'] : ($settings['banner_mobile_image'] ?? $bannerDesktopImgId);
    $bannerDesktopImg = $resolveAsset($bannerDesktopImgId);
    $bannerMobileImg = $resolveAsset($bannerMobileImgId) ?: $bannerDesktopImg;

    $bannerVideoUrl = ($isAr && !empty($settings['ar_banner_video_url'])) ? $settings['ar_banner_video_url'] : ($settings['banner_video_url'] ?? ($settings['hero_video_url'] ?? null));
    $bannerVimeoId = $extractVimeoId($bannerVideoUrl);

    $bannerTitle = $getText('banner_title');
    $bannerSubtitle = $getText('banner_subtitle');
    $bannerDesc = $getText('banner_description');

    // 2. ABOUT
    $aboutSubtitle = $getText('about_subtitle') ?: $getText('group_intro_highlight');
    $aboutTitle = $getText('about_title') ?: $getText('group_intro_title');
    $aboutShortDesc = $getText('about_short_description');
    $aboutDescRaw = $getText('about_description') ?: $getText('group_intro_description');
    $aboutParagraphs = $aboutDescRaw !== '' ? (preg_split('/\R{2,}/', trim($aboutDescRaw)) ?: []) : [];
    $aboutBtnText = $getText('about_button_text') ?: $getText('group_intro_btn_text');
    $aboutBtnLink = $getText('about_button_link') ?: $getText('group_intro_btn_link');
    if (is_string($aboutBtnLink) && $aboutBtnLink !== '' && !str_starts_with($aboutBtnLink, 'http') && !str_starts_with($aboutBtnLink, '#')) {
        $aboutBtnLink = url($aboutBtnLink);
    }

    // 3. MISSION / VISION / VALUES TABS (Directly from DB JSON without Page::getTabs hardcoded fallback)
    $rawTabs = is_array($settings['tabs'] ?? null) ? $settings['tabs'] : [];
    $mvTabs = [];
    foreach ($rawTabs as $tab) {
        $tTabTitle = ($isAr && !empty($tab['ar_tab_title'])) ? $tab['ar_tab_title'] : ($tab['tab_title'] ?? '');
        $tTitle = ($isAr && !empty($tab['ar_title'])) ? $tab['ar_title'] : ($tab['title'] ?? '');
        $tDesc = ($isAr && !empty($tab['ar_description'])) ? $tab['ar_description'] : ($tab['description'] ?? '');
        if ($tTabTitle === '' && $tTitle === '' && $tDesc === '') {
            continue;
        }
        $mvTabs[] = [
            'tab_title' => $tTabTitle,
            'title' => $tTitle,
            'description' => $tDesc,
            'icon' => $resolveAsset($tab['icon'] ?? null),
            'image' => $resolveAsset($tab['image'] ?? null),
        ];
    }

    // 4. STATS INTRO & COUNTERS
    $statsTitle = $getText('stats_title');
    $statsSubtitle = $getText('stats_subtitle');
    $statsDescription = $getText('stats_description');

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

    // 5. SERVICES
    $servicesTitle = $getText('services_title');

    // 6. FEATURES
    $featuresTitle = $getText('features_title');
    $rawFeatures = $settings['features'] ?? ($settings['strategies'] ?? []);
    $features = [];
    if (is_array($rawFeatures)) {
        foreach ($rawFeatures as $f) {
            $fTitle = ($isAr && !empty($f['ar_title'])) ? trim((string) $f['ar_title']) : trim((string) ($f['title'] ?? ''));
            $fDesc = ($isAr && !empty($f['ar_description'])) ? trim((string) $f['ar_description']) : trim((string) ($f['description'] ?? ''));
            if ($fTitle === '' && $fDesc === '') {
                continue;
            }
            $features[] = $f;
        }
    }

    // 7. STRATEGIC VISION
    $strategicTitle = $getText('strategic_vision_title');
    $strategicDesc = $getText('strategic_vision_description');
    $rawStrategicTabs = is_array($settings['strategic_tabs'] ?? null) ? $settings['strategic_tabs'] : [];
    $strategicTabs = [];
    foreach ($rawStrategicTabs as $st) {
        $stLabel = ($isAr && !empty($st['ar_tab_label'])) ? trim((string) $st['ar_tab_label']) : trim((string) ($st['tab_label'] ?? ''));
        $stT = ($isAr && !empty($st['ar_title'])) ? trim((string) $st['ar_title']) : trim((string) ($st['title'] ?? ''));
        $stD = ($isAr && !empty($st['ar_description'])) ? trim((string) $st['ar_description']) : trim((string) ($st['description'] ?? ''));
        if ($stLabel === '' && $stT === '' && $stD === '') {
            continue;
        }
        $strategicTabs[] = $st;
    }

    // 8. NEWS & FAQ TITLES
    $newsTitle = $getText('news_title');
    $faqTitle = $getText('faq_title');
@endphp

<!--video home banner-->
@if ($bannerTitle !== '' || $bannerSubtitle !== '' || $bannerDesc !== '' || $bannerDesktopImg || $bannerVimeoId)
<section id="home" class="relative min-h-screen w-full overflow-hidden bg-black text-white">

    @if ($bannerMediaType === 'video' && $bannerVimeoId)
        <div class="absolute inset-0 overflow-hidden pointer-events-none z-0">
            <iframe src="https://player.vimeo.com/video/{{ $bannerVimeoId }}?background=1&autoplay=1&loop=1&byline=0&title=0&muted=1"
                class="absolute scale-300 lg:scale-[112%] top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[177.78vh] min-w-full min-h-full h-[56.25vw] pointer-events-none"
                frameborder="0" allow="autoplay; fullscreen" allowfullscreen title="{{ $bannerTitle }}"></iframe>
        </div>
    @elseif ($bannerDesktopImg)
        <div class="absolute inset-0 overflow-hidden pointer-events-none z-0">
            <picture>
                @if ($bannerMobileImg)
                    <source media="(max-width: 767px)" srcset="{{ $bannerMobileImg }}">
                @endif
                <img src="{{ $bannerDesktopImg }}" alt="{{ $bannerTitle }}" class="w-full h-full object-cover object-center" />
            </picture>
        </div>
    @endif

    <div class="absolute inset-0 z-[1] bg-gradient-to-r rtl:bg-gradient-to-l from-black/85 via-black/55 to-black/20 pointer-events-none">
    </div>

    <div
        class="relative z-10 mx-auto w-full max-w-full px-6 sm:max-w-xl md:max-w-3xl lg:max-w-5xl xl:max-w-7xl 2xl:max-w-[1600px] flex flex-col justify-center gap-[50px] lg:gap-[80px] pt-36 sm:pt-40 md:pt-44 pb-14 md:pb-20 min-h-screen flex flex-col justify-between">
        <div class="max-w-2xl pt-4 md:pt-8">
            @if ($bannerTitle !== '')
                <h1
                    class="font-light text-4xl sm:text-5xl md:text-6xl lg:text-7xl xl:text-[76px] uppercase text-white leading-[1.08]">
                    {{ $bannerTitle }}
                </h1>
            @endif
        </div>
        <div class="max-w-xl space-y-3.5 pb-12 md:pb-16">
            @if ($bannerSubtitle !== '')
                <h2 class="text-[20px] lg:text-[25px] font-medium text-white tracking-[0.5px]">
                    {!! nl2br(e($bannerSubtitle)) !!}
                </h2>
            @endif
            @if ($bannerDesc !== '')
                <p class="text-xs sm:text-sm md:text-[18px] text-white font-thin leading-relaxed max-w-lg tracking-[0.5px]">
                    {{ $bannerDesc }}
                </p>
            @endif
        </div>
    </div>

    @if ($aboutSubtitle !== '')
        <a href="#about"
            class="bg-white absolute start-0 w-fit lg:w-1/2 p-[30px] ps-0 lg:ps-[50px] bottom-0 z-10 flex flex-row justify-between items-center hover:bg-zinc-50 transition-colors">
            <div
                class="mx-auto w-full max-w-full px-6 sm:max-w-xl md:max-w-3xl lg:max-w-5xl xl:max-w-7xl 2xl:max-w-[1600px] flex flex-col justify-center gap-[50px] lg:gap-[80px]">
                <span class="text-black text-[15px] font-medium tracking-[0.5px] uppercase">{{ $aboutSubtitle }}</span>
            </div>
            <img src="data:image/svg+xml,%3csvg%20width='30'%20height='30'%20viewBox='0%200%2030%2030'%20fill='none'%20xmlns='http://www.w3.org/2000/svg'%3e%3crect%20width='30'%20height='30'%20fill='%23BD9D54'/%3e%3cpath%20d='M20%2012.5L15%2017.5L10%2012.5'%20stroke-width='1.5'%20stroke-linecap='round'%20stroke-linejoin='round'%20stroke='white'/%3e%3c/svg%3e" class="w-[20px]" alt="" />
        </a>
    @endif

</section>
@endif
<!--//video home banner-->

<!--about-->
@if ($aboutTitle !== '' || $aboutShortDesc !== '' || !empty($aboutParagraphs) || $aboutBtnText !== '')
<section id="about"
    class="group justify-between relative w-full overflow-hidden bg-white text-black py-[50px] lg:py-[100px]">

    @include('frontend.partials.about_pattern_svg')

    <div
        class="relative z-10 mx-auto w-full max-w-full px-6 sm:max-w-xl md:max-w-3xl lg:max-w-5xl xl:max-w-7xl 2xl:max-w-[1600px] flex flex-col justify-center gap-[50px] lg:gap-[80px]">
        <div class="flex flex-col justify-between min-h-[75vh]">

            <!-- Left Column -->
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

            <!-- Right Column -->
            <div class="flex justify-end">
                <div class="max-w-xl flex flex-col gap-[30px]">
                    @foreach ($aboutParagraphs as $para)
                        <p class="text-[18px] lg:text-[20px] text-secondary font-normal leading-relaxed max-w-xl">
                            {!! nl2br(e(trim($para))) !!}
                        </p>
                    @endforeach
                    @if ($aboutBtnText !== '')
                        <div class="pt-4">
                            <a href="{{ $aboutBtnLink ?: '#' }}"
                                class="inline-flex items-center gap-2 px-7 py-3.5 bg-primary hover:bg-[#a38540] text-white text-xs sm:text-[15px] font-semibold uppercase tracking-wider transition-all duration-300 hover:gap-3.5 group/btn">
                                <span>{{ $aboutBtnText }}</span>
                                <span class="text-base font-bold transition-transform duration-300 group-hover/btn:translate-x-1">
                                    <svg class="rtl:rotate-180" width="7" height="12" viewBox="0 0 7 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M0.75 0.75L5.75 5.75L0.75 10.75" stroke-width="1.5" stroke-linecap="round"
                                            stroke-linejoin="round" stroke="white" />
                                    </svg>
                                </span>
                            </a>
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>

</section>
@endif
<!--//about-->

<!--mission and Vision-->
@if (!empty($mvTabs))
<section id="mission-vision" class="relative w-full py-[50px] lg:py-[100px] overflow-hidden bg-white">
    <div class="absolute inset-0 z-0 pointer-events-none">
        <img src="{{ asset('frontend/assets/vision-bg-transparent-BxI67w_w.webp') }}" alt="Cityscape Background"
          class="w-full h-full object-cover object-center" />
      </div>
    <div
        class="relative z-10 mx-auto w-full max-w-full px-6 sm:max-w-xl md:max-w-3xl lg:max-w-5xl xl:max-w-7xl 2xl:max-w-[1600px] flex flex-col justify-center gap-[50px] lg:gap-[80px]">

        <div class="w-full mx-auto">

            <div class="flex items-center flex-wrap" role="tablist" aria-label="{{ $isAr ? 'علامات تبويب الرسالة والرؤية والقيم' : 'Mission, Vision and Values Tabs' }}">
                @foreach ($mvTabs as $tIdx => $tabItem)
                    <button type="button" role="tab" id="tab-btn-{{ $tIdx }}" aria-controls="tab-content-{{ $tIdx }}"
                        aria-selected="{{ $tIdx === 0 ? 'true' : 'false' }}"
                        class="tab-btn flex-1 sm:flex-initial py-6 px-6 lg:px-20 text-center text-xs sm:text-sm font-semibold uppercase tracking-wider transition-all duration-300 {{ $tIdx === 0 ? 'bg-primary text-white' : 'bg-[#9E9E9E] hover:bg-[#8f8f8f] text-white border-s border-white/20' }} cursor-pointer select-none"
                        data-target="tab-content-{{ $tIdx }}">
                        {{ $tabItem['tab_title'] }}
                    </button>
                @endforeach
            </div>

            <div class="bg-primary text-white p-8 sm:p-12 md:p-14 lg:p-16">
                @foreach ($mvTabs as $tIdx => $tabItem)
                    @php
                        $tabParagraphs = $tabItem['description'] !== '' ? (preg_split('/\R{2,}/', trim((string) $tabItem['description'])) ?: []) : [];
                    @endphp
                    <div id="tab-content-{{ $tIdx }}"
                        class="tab-panel {{ $tIdx === 0 ? '' : 'hidden' }} grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center"
                        role="tabpanel" aria-labelledby="tab-btn-{{ $tIdx }}">
                        <div class="lg:col-span-6 flex flex-col justify-between space-y-8 sm:space-y-20">
                            @if ($tabItem['icon'])
                                <img src="{{ $tabItem['icon'] }}" alt="{{ $tabItem['tab_title'] }}" class="w-[115px]" />
                            @endif
                            <div class="space-y-4">
                                @if ($tabItem['title'] !== '')
                                    <h3 class="text-2xl sm:text-[30px] font-medium tracking-tight text-white">
                                        {{ $tabItem['title'] }}
                                    </h3>
                                @endif
                                @foreach ($tabParagraphs as $tPara)
                                    <p class="text-[18px] lg:text-[20px] font-normal leading-relaxed text-white max-w-xl">
                                        {!! nl2br(e(trim($tPara))) !!}
                                    </p>
                                @endforeach
                            </div>
                        </div>

                        <div class="lg:col-span-6 flex flex-col">
                            @if ($tabItem['image'])
                                <div class="relative w-full overflow-hidden flex justify-end">
                                    <img src="{{ $tabItem['image'] }}" alt="{{ $tabItem['title'] }}" class="w-[600px]" />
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

<!--comapnies intro-->
@if ($statsTitle !== '' || $statsSubtitle !== '' || $statsDescription !== '' || !empty($counters))
<section id="stats-intro" class="w-full py-[50px] lg:py-[100px] bg-white">
    <div
        class="mx-auto w-full max-w-full px-6 sm:max-w-xl md:max-w-3xl lg:max-w-5xl xl:max-w-7xl 2xl:max-w-[1600px] flex flex-col justify-center gap-[50px] lg:gap-[80px]">

        @if ($statsTitle !== '' || $statsSubtitle !== '' || $statsDescription !== '')
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-16 items-start pb-0 sm:pb-20 lg:pb-24">
                <div class="lg:col-span-7">
                    @if ($statsTitle !== '')
                        <h2
                            class="text-3xl sm:text-4xl md:text-5xl lg:text-[56px] font-medium tracking-tight text-black leading-[1.12]">
                            {!! $highlightWord($statsTitle, ['AMACO', 'أماكو']) !!}
                        </h2>
                    @endif
                </div>

                <div class="lg:col-span-5 space-y-4 pt-2 lg:pt-3">
                    @if ($statsSubtitle !== '')
                        <h3 class="text-[20px] lg:text-[25px] font-medium text-black tracking-[0.5px]">
                            {{ $statsSubtitle }}
                        </h3>
                    @endif
                    @if ($statsDescription !== '')
                        <p class="text-[18px] lg:text-[20px] text-secondary font-normal leading-relaxed">
                            {{ $statsDescription }}
                        </p>
                    @endif
                </div>
            </div>
        @endif

        @if (!empty($counters))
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

                            <div class="flex flex-col items-baseline text-4xl sm:text-5xl lg:text-6xl font-medium text-black tracking-tight">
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
                                    <p class="text-[18px] font-medium text-secondary mt-2.5 tracking-normal">
                                        {{ $cLabel }}
                                    </p>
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
<!--//comapnies intro-->

<!--companies-->
@if ($subsidiaries->isNotEmpty())
<section id="sectors" class="w-full pt-0 bg-white text-black">
    <div
        class="mx-auto w-full max-w-full px-6 sm:max-w-xl md:max-w-3xl lg:max-w-5xl xl:max-w-7xl 2xl:max-w-[1600px] flex flex-col justify-center gap-[50px] lg:gap-[80px]">

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 sm:gap-8">
            @foreach ($subsidiaries as $company)
                @php
                    $cData = $company->data ?? [];
                    $coverImg = $resolveAsset($cData['banner_image'] ?? $company->banner_image);
                    $logoImg = $resolveAsset($cData['company_logo'] ?? null);
                    $compName = ($isAr && !empty($cData['ar_name'])) ? $cData['ar_name'] : $company->name;
                    $compUrl = url('/subsidiaries/' . $company->slug);
                @endphp
                <a href="{{ $compUrl }}"
                    class="group relative w-full aspect-[16/11] min-h-[380px] lg:min-h-[460px] overflow-hidden bg-zinc-900 cursor-pointer shadow-lg">
                    @if ($coverImg)
                        <img src="{{ $coverImg }}" alt="{{ $compName }}"
                            class="absolute inset-0 w-full h-full object-cover object-center transition-transform duration-700 ease-out group-hover:scale-105" />
                    @endif

                    <div
                        class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/40 to-transparent transition-opacity duration-500 group-hover:opacity-90">
                    </div>

                    <div
                        class="default-content absolute bottom-0 start-0 p-[30px] sm:p-[50px] z-10 transition-all duration-400 ease-out group-hover:opacity-0 group-hover:-translate-y-3 pointer-events-none">
                        @if ($logoImg)
                            <div class="mb-8">
                                <img src="{{ $logoImg }}" alt="{{ $compName }}"
                                    class="w-fit h-[100px] brightness-[100]" />
                            </div>
                        @endif
                        <h4 class="text-[20px] lg:text-[30px] font-medium text-white leading-tight w-[80%]">
                            {{ $compName }}
                        </h4>
                    </div>

                    <div
                        class="hover-stepped-card p-[30px] pt-0 absolute bg-primary bottom-[30px] start-[30px] w-[60%] z-20 pointer-events-none transition-all duration-500 ease-[cubic-bezier(0.25,1,0.5,1)] translate-y-6 opacity-0 group-hover:translate-y-0 group-hover:opacity-100">
                        <div class="absolute top-[-50px] start-0 w-[80%] h-[50px] bg-primary"></div>

                        <div
                            class="bg-primary py-2.5 px-3.5 sm:px-4 flex items-center justify-center absolute end-[15px] top-[15px]">
                            <div class="w-5 h-5 sm:w-6 sm:h-6 bg-white text-primary flex items-center justify-center shadow-sm">
                                <svg class="w-3 h-3 text-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                                    <polyline points="6 9 12 15 18 9"></polyline>
                                </svg>
                            </div>
                        </div>

                        @if ($logoImg)
                            <div class="mb-3.5">
                                <img src="{{ $logoImg }}" alt="{{ $compName }}"
                                    class="w-fit h-[100px] brightness-[100]" />
                            </div>
                        @endif
                        <h4 class="text-[20px] lg:text-[30px] font-medium text-white leading-tight w-[80%]">
                            {{ $compName }}
                        </h4>
                    </div>
                </a>
            @endforeach
        </div>

    </div>
</section>
@endif
<!--//companies-->

<!--services-->
@if ($servicesTitle !== '' || $services->isNotEmpty())
<section id="services" class="w-full py-[50px] sm:py-[100px] bg-white text-black overflow-hidden">
    <div
        class="mx-auto w-full max-w-full px-6 sm:max-w-xl md:max-w-3xl lg:max-w-5xl xl:max-w-7xl 2xl:max-w-[1600px] flex flex-col justify-center gap-[50px] lg:gap-[80px]">

        @if ($servicesTitle !== '')
            <div class="mb-0 sm:mb-16 lg:mb-20 flex justify-center">
                <h2
                    class="text-3xl sm:text-4xl md:text-5xl lg:text-[56px] font-medium tracking-tight text-black leading-[1.12] max-w-xl">
                    {!! $highlightWord($servicesTitle, ['SOLUTION', 'الحل']) !!}
                </h2>
            </div>
        @endif

        @if ($services->isNotEmpty())
            <div class="relative w-full">
                <div class="overflow-hidden w-full">
                    <div id="services-track"
                        class="flex transition-transform duration-500 ease-out will-change-transform -mx-3 cursor-grab select-none">

                        @foreach ($services as $service)
                            @php
                                $svcImage = $resolveAsset($service->image ?? $service->banner_image);
                                $svcName = $service->getTranslation('name', $locale) ?: $service->name;
                                $svcDesc = strip_tags((string) ($service->getTranslation('short_description', $locale) ?: $service->getTranslation('description', $locale)));
                                $svcContactUrl = \Illuminate\Support\Facades\Route::has('contact') ? route('contact') : url('/contact');
                            @endphp
                            <div class="service-card flex-shrink-0 w-full sm:w-1/2 lg:w-1/4 px-3">
                                <div
                                    class="group relative w-full h-[460px] sm:h-[490px] lg:h-[520px] overflow-hidden bg-zinc-900 cursor-pointer shadow-md">
                                    @if ($svcImage)
                                        <img src="{{ $svcImage }}" alt="{{ $svcName }}"
                                            class="w-full h-full object-cover object-center transition-transform duration-700 ease-out group-hover:scale-105" />
                                    @endif
                                    <div
                                        class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/25 to-transparent transition-opacity duration-400 group-hover:opacity-0">
                                    </div>

                                    <div
                                        class="absolute bottom-6 start-6 sm:bottom-8 sm:start-8 z-10 transition-all duration-400 group-hover:opacity-0 group-hover:translate-y-2 pointer-events-none">
                                        <h4 class="text-[25px] font-medium text-white tracking-relaxed">
                                            {{ $svcName }}
                                        </h4>
                                    </div>

                                    <div
                                        class="absolute inset-0 z-20 bg-[#BD9D54]/92 backdrop-blur-[1px] p-6 sm:p-8 flex flex-col justify-between opacity-0 translate-y-4 transition-all duration-500 cubic-bezier(0.25, 1, 0.5, 1) group-hover:opacity-100 group-hover:translate-y-0 text-white">
                                        <div>
                                            <span class="text-xs sm:text-sm font-medium tracking-widest text-white/90">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                            <h4 class="text-xl sm:text-2xl font-medium text-white mt-2 tracking-tight">{{ $svcName }}</h4>
                                        </div>
                                        @if ($svcDesc !== '')
                                            <p class="text-[18px] text-white leading-relaxed font-normal my-auto line-clamp-5">
                                                {{ \Illuminate\Support\Str::limit($svcDesc, 170) }}
                                            </p>
                                        @endif
                                        <a href="{{ $svcContactUrl }}"
                                            class="inline-flex items-center gap-1.5 text-xs font-semibold uppercase tracking-wider text-white hover:underline mt-auto group/link">
                                            <span>{{ $isAr ? 'استفسر الآن' : 'Enquire Now' }}</span>
                                            <svg class="rtl:rotate-180" width="7" height="12" viewBox="0 0 7 12" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path d="M0.75 0.75L5.75 5.75L0.75 10.75" stroke-width="1.5"
                                                    stroke-linecap="round" stroke-linejoin="round" stroke="white"></path>
                                            </svg>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach

                    </div>
                </div>

                <div class="flex items-center gap-3.5 mt-8 sm:mt-10">
                    <button id="services-prev" type="button" aria-label="{{ $isAr ? 'الخدمات السابقة' : 'Previous services' }}"
                        class="w-11 h-11 sm:w-12 sm:h-12 bg-white hover:bg-zinc-100 text-zinc-800 border border-zinc-200 flex items-center justify-center transition-all duration-300 shadow-sm cursor-pointer disabled:opacity-35 disabled:cursor-not-allowed select-none">
                        <svg class="w-4 h-4 rtl:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                            stroke-linecap="round" stroke-linejoin="round">
                            <line x1="19" y1="12" x2="5" y2="12"></line>
                            <polyline points="12 19 5 12 12 5"></polyline>
                        </svg>
                    </button>
                    <button id="services-next" type="button" aria-label="{{ $isAr ? 'الخدمات التالية' : 'Next services' }}"
                        class="w-11 h-11 sm:w-12 sm:h-12 bg-[#BD9D54] hover:bg-[#a68843] text-white flex items-center justify-center transition-all duration-300 shadow-sm cursor-pointer disabled:opacity-35 disabled:cursor-not-allowed select-none">
                        <svg class="w-4 h-4 rtl:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                            stroke-linecap="round" stroke-linejoin="round">
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                            <polyline points="12 5 19 12 12 19"></polyline>
                        </svg>
                    </button>
                </div>

            </div>
        @endif

    </div>
</section>
@endif
<!--//services-->

<!--features-->
@if ($featuresTitle !== '' || !empty($features))
<section id="features" class="w-full pt-0 pb-[50px] lg:pb-[100px] bg-white text-black">
    <div
        class="mx-auto w-full max-w-full px-6 sm:max-w-xl md:max-w-3xl lg:max-w-5xl xl:max-w-7xl 2xl:max-w-[1600px] flex flex-col justify-center gap-[50px] lg:gap-[80px]">

        @if ($featuresTitle !== '')
            <div class="mb-0 max-w-4xl">
                <h2
                    class="text-3xl sm:text-4xl md:text-5xl lg:text-[56px] font-medium tracking-tight text-black leading-[1.12] max-w-3xl">
                    {{ $featuresTitle }}
                </h2>
            </div>
        @endif

        @if (!empty($features))
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 sm:gap-8">
                @foreach ($features as $feature)
                    @php
                        $fTitle = ($isAr && !empty($feature['ar_title'])) ? $feature['ar_title'] : ($feature['title'] ?? '');
                        $fDesc = ($isAr && !empty($feature['ar_description'])) ? $feature['ar_description'] : ($feature['description'] ?? '');
                        $fIcon = $resolveAsset($feature['icon'] ?? null);
                    @endphp
                    <div
                        class="feature-card group relative p-10 sm:p-12 lg:p-14 transition-all duration-500 ease-out cursor-pointer flex flex-col justify-between h-fit sm:min-h-[420px] bg-[#FAF9F7] text-black hover:bg-primary hover:text-white hover:shadow-xl">
                        <div class="mb-12">
                            @if ($fIcon)
                                <div class="w-16 h-16 text-primary transition-all duration-500">
                                    <img src="{{ $fIcon }}" alt="{{ $fTitle }}"
                                        class="w-16 h-16 object-contain group-hover:brightness-1000" />
                                </div>
                            @endif
                        </div>

                        <div class="space-y-4">
                            @if ($fTitle !== '')
                                <h3
                                    class="text-[25px] font-medium tracking-relaxed transition-colors duration-500 text-black group-hover:text-white">
                                    {{ $fTitle }}
                                </h3>
                            @endif
                            @if ($fDesc !== '')
                                <p
                                    class="text-sm sm:text-[18px] font-normal leading-relaxed transition-colors duration-500 text-secondary group-hover:text-white">
                                    {{ $fDesc }}
                                </p>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

    </div>
</section>
@endif
<!--//features-->

<!--phases (Strategic Vision)-->
@if ($strategicTitle !== '' || $strategicDesc !== '' || !empty($strategicTabs))
<section id="strategic-vision" class="w-full bg-gray text-black overflow-hidden">

    @if ($strategicTitle !== '' || $strategicDesc !== '')
        <div
            class="mx-auto w-full max-w-full px-6 sm:max-w-xl md:max-w-3xl lg:max-w-5xl xl:max-w-7xl 2xl:max-w-[1600px] flex flex-col justify-center gap-[50px] lg:gap-[80px] py-[50px] lg:py-[100px]">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-14 items-start">
                <div class="lg:col-span-6">
                    @if ($strategicTitle !== '')
                        <h2
                            class="text-3xl sm:text-4xl md:text-5xl lg:text-[56px] font-medium tracking-tight text-black leading-[1.12] max-w-3xl">
                            {{ $strategicTitle }}
                        </h2>
                    @endif
                </div>
                <div class="lg:col-span-6">
                    @if ($strategicDesc !== '')
                        <p class="text-[18px] lg:text-[20px] text-secondary font-normal leading-relaxed">
                            {{ $strategicDesc }}
                        </p>
                    @endif
                </div>
            </div>
        </div>
    @endif

    @if (!empty($strategicTabs))
        <div id="vision-parallax-container"
            class="relative w-full h-fit lg:min-h-screen overflow-hidden flex items-center bg-zinc-900">

            @foreach ($strategicTabs as $stIdx => $stTab)
                @php
                    $stBg = $resolveAsset($stTab['bg_image'] ?? null);
                @endphp
                <div id="vision-bg-phase{{ $stIdx + 1 }}"
                    class="vision-bg-layer absolute inset-0 w-full h-[120%] -top-[10%] bg-cover bg-center will-change-transform {{ $stIdx === 0 ? 'z-10' : 'z-0' }}"
                    @if ($stBg) style="background-image: url('{{ $stBg }}'); {{ $stIdx === 0 ? 'background-position: center 30%;' : 'background-position: center;' }}" @endif>
                    <div class="absolute inset-0 bg-gradient-to-r from-black/40 via-transparent to-black/30"></div>
                </div>
            @endforeach

            <div
                class="relative z-10 w-full mx-auto max-w-full px-6 sm:max-w-xl md:max-w-3xl lg:max-w-5xl xl:max-w-7xl 2xl:max-w-[1600px] flex flex-col justify-center gap-[50px] lg:gap-[80px] py-6 sm:py-24">
                <div class="flex justify-end">

                    <div class="w-full max-w-[620px] shadow-2xl backdrop-blur-xs">

                        <div class="flex items-center w-full" role="tablist">
                            @foreach ($strategicTabs as $stIdx => $stTab)
                                @php
                                    $tabLabel = ($isAr && !empty($stTab['ar_tab_label'])) ? $stTab['ar_tab_label'] : ($stTab['tab_label'] ?? '');
                                @endphp
                                <button type="button" role="tab" id="vision-tab-btn-{{ $stIdx + 1 }}" data-phase="{{ $stIdx + 1 }}"
                                    aria-selected="{{ $stIdx === 0 ? 'true' : 'false' }}"
                                    class="vision-tab-btn flex-1 py-4 sm:py-5 text-center text-xs sm:text-sm font-medium tracking-wider uppercase transition-all duration-300 backdrop-blur-6xl {{ $stIdx === 0 ? 'bg-primary text-white' : 'bg-[#0B1528] text-white/70 hover:text-white' }} cursor-pointer select-none">
                                    {{ $tabLabel }}
                                </button>
                            @endforeach
                        </div>

                        <div class="bg-primary text-white p-8 sm:p-12 lg:p-14">
                            @foreach ($strategicTabs as $stIdx => $stTab)
                                @php
                                    $stTitle = ($isAr && !empty($stTab['ar_title'])) ? $stTab['ar_title'] : ($stTab['title'] ?? '');
                                    $stDesc = ($isAr && !empty($stTab['ar_description'])) ? $stTab['ar_description'] : ($stTab['description'] ?? '');
                                    $stBtnText = ($isAr && !empty($stTab['ar_button_text'])) ? $stTab['ar_button_text'] : ($stTab['button_text'] ?? '');
                                    $stBtnLink = $stTab['button_link'] ?? '';
                                    if (is_string($stBtnLink) && $stBtnLink !== '' && !str_starts_with($stBtnLink, 'http') && !str_starts_with($stBtnLink, '#')) {
                                        $stBtnLink = url($stBtnLink === '/contact-us' ? '/contact' : $stBtnLink);
                                    }
                                    $stIcon = $resolveAsset($stTab['icon'] ?? null);
                                @endphp
                                <div id="vision-panel-{{ $stIdx + 1 }}"
                                    class="vision-tab-panel {{ $stIdx === 0 ? 'flex' : 'hidden' }} flex-col justify-between space-y-10 animate-fadeIn">
                                    <div class="flex flex-col items-start justify-between gap-10">
                                        @if ($stTitle !== '')
                                            <h3 class="text-2xl sm:text-[25px] font-medium tracking-[0.5px] text-white w-[60%]">
                                                {{ $stTitle }}
                                            </h3>
                                        @endif
                                        @if ($stIcon)
                                            <div class="flex-shrink-0 w-20 h-20 text-white">
                                                <img src="{{ $stIcon }}" alt="{{ $stTitle }}" class="w-full h-full object-contain" />
                                            </div>
                                        @endif
                                    </div>

                                    @if ($stDesc !== '')
                                        <p class="text-[18px] lg:text-[20px] font-normal leading-relaxed text-white">
                                            {{ $stDesc }}
                                        </p>
                                    @endif

                                    @if ($stBtnText !== '')
                                        <div class="pt-4 border-t border-white/20">
                                            <a href="{{ $stBtnLink ?: '#' }}"
                                                class="inline-flex items-center gap-2 text-xs sm:text-sm font-semibold uppercase tracking-wider text-white hover:underline group/link">
                                                <span>{{ $stBtnText }}</span>
                                                <svg class="rtl:rotate-180" width="7" height="12" viewBox="0 0 7 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M0.75 0.75L5.75 5.75L0.75 10.75" stroke-width="1.5" stroke-linecap="round"
                                                        stroke-linejoin="round" stroke="white"></path>
                                                </svg>
                                            </a>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>

                    </div>

                </div>
            </div>

        </div>
    @endif

</section>
@endif
<!--//phases-->

<!--news-->
@if ($blogs->isNotEmpty())
<section id="news" class="w-full py-[50px] lg:py-[100px] bg-white text-black">
    <div
        class="mx-auto w-full max-w-full px-6 sm:max-w-xl md:max-w-3xl lg:max-w-5xl xl:max-w-7xl 2xl:max-w-[1600px] flex flex-col justify-center gap-[50px] lg:gap-[80px]">

        @if ($newsTitle !== '')
            <div class="mb-0">
                <h2
                    class="text-3xl sm:text-4xl md:text-5xl lg:text-[56px] font-medium tracking-tight text-black leading-[1.12]">
                    {{ $newsTitle }}
                </h2>
            </div>
        @endif

        @php
            $featuredBlog = $blogs->first();
            $otherBlogs = $blogs->slice(1);
        @endphp

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-[100px]">

            @if ($featuredBlog)
                @php
                    $fBlogTitle = $featuredBlog->getTranslation('name', $locale) ?: $featuredBlog->name;
                    $fBlogImg = $resolveAsset($featuredBlog->image);
                    $fBlogDate = $featuredBlog->blog_date ? \Carbon\Carbon::parse($featuredBlog->blog_date)->format('d M Y') : ($featuredBlog->created_at ? $featuredBlog->created_at->format('d M Y') : '');
                    $fBlogUrl = \Illuminate\Support\Facades\Route::has('blogs.details') ? route('blogs.details', $featuredBlog->slug) : url('/blogs/' . $featuredBlog->slug);
                @endphp
                <article class="lg:col-span-6 group cursor-pointer">
                    <a href="{{ $fBlogUrl }}" class="block">
                        @if ($fBlogImg)
                            <div class="relative w-full aspect-[16/10] overflow-hidden bg-zinc-100 shadow-sm mb-6">
                                <img src="{{ $fBlogImg }}" alt="{{ $fBlogTitle }}"
                                    class="w-full h-full object-cover object-center transition-transform duration-700 ease-out group-hover:scale-105" />
                            </div>
                        @endif

                        <div class="flex items-center justify-between text-[18px] text-secondary font-normal mb-3">
                            <span>{{ $fBlogDate }}</span>
                            <span>{{ $featuredBlog->reading_time }}</span>
                        </div>

                        <h3
                            class="text-[20px] lg:text-[25px] font-medium text-black leading-tight transition-colors duration-300 group-hover:text-primary hover:underline">
                            {{ $fBlogTitle }}
                        </h3>
                    </a>
                </article>
            @endif

            @if ($otherBlogs->isNotEmpty())
                <div class="lg:col-span-6 flex flex-col divide-y divide-zinc-200">
                    @foreach ($otherBlogs as $blog)
                        @php
                            $bTitle = $blog->getTranslation('name', $locale) ?: $blog->name;
                            $bImg = $resolveAsset($blog->image);
                            $bDate = $blog->blog_date ? \Carbon\Carbon::parse($blog->blog_date)->format('d M Y') : ($blog->created_at ? $blog->created_at->format('d M Y') : '');
                            $bUrl = \Illuminate\Support\Facades\Route::has('blogs.details') ? route('blogs.details', $blog->slug) : url('/blogs/' . $blog->slug);
                        @endphp
                        <article class="group cursor-pointer {{ $loop->first ? 'pb-8 pt-0' : ($loop->last ? 'pt-8' : 'pb-8 pt-8') }}">
                            <a href="{{ $bUrl }}" class="flex items-start gap-6 sm:gap-8">
                                @if ($bImg)
                                    <div class="flex-shrink-0 w-28 h-24 sm:w-36 sm:h-28 overflow-hidden bg-zinc-100 shadow-sm">
                                        <img src="{{ $bImg }}" alt="{{ $bTitle }}"
                                            class="w-full h-full object-cover object-center transition-transform duration-700 ease-out group-hover:scale-105" />
                                    </div>
                                @endif
                                <div class="flex-1 flex flex-col justify-between h-full">
                                    <div class="flex items-center justify-between text-[18px] text-secondary font-normal mb-2.5">
                                        <span>{{ $bDate }}</span>
                                        <span>{{ $blog->reading_time }}</span>
                                    </div>
                                    <h4
                                        class="text-[20px] lg:text-[25px] font-medium text-black leading-tight transition-colors duration-300 group-hover:text-primary group-hover:underline max-w-[90%]">
                                        {{ $bTitle }}
                                    </h4>
                                </div>
                            </a>
                        </article>
                    @endforeach
                </div>
            @endif

        </div>

    </div>
</section>
@endif
<!--//news-->

<!--faq-->
@if ($faqs->isNotEmpty())
<section id="faq" class="w-full py-[50px] lg:py-[100px] bg-gray text-black">
    <div
        class="mx-auto w-full max-w-full px-6 sm:max-w-xl md:max-w-3xl lg:max-w-5xl xl:max-w-7xl 2xl:max-w-[1600px] flex flex-col justify-center gap-[50px] lg:gap-[80px]">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-start">

            <div class="lg:col-span-5 lg:sticky lg:top-28">
                @if ($faqTitle !== '')
                    <h2
                        class="text-3xl sm:text-4xl md:text-5xl lg:text-[56px] font-medium tracking-tight text-black leading-[1.12] max-w-xl">
                        {{ $faqTitle }}
                    </h2>
                @endif
            </div>

            <div class="lg:col-span-7 divide-y divide-black/20">
                @foreach ($faqs as $faqIdx => $faq)
                    @php
                        $isOpenByDefault = ($faqIdx === 0);
                        $faqQ = $faq->getTranslation('question', $locale) ?: $faq->question;
                        $faqA = $faq->getTranslation('answer', $locale) ?: $faq->answer;
                    @endphp
                    <div class="faq-item py-6 sm:py-7">
                        <button type="button"
                            class="faq-btn w-full flex items-center justify-between text-start group cursor-pointer select-none focus:outline-none"
                            aria-expanded="{{ $isOpenByDefault ? 'true' : 'false' }}">
                            <span
                                class="text-[20px] lg:text-[25px] font-medium text-black tracking-tight transition-colors duration-300 group-hover:text-primary pe-6">
                                {{ $faqQ }}
                            </span>
                            <span
                                class="faq-icon flex-shrink-0 w-6 h-6 flex items-center justify-center text-primary text-[40px] font-light leading-none transition-transform duration-300">
                                +
                            </span>
                        </button>
                        <div class="faq-content overflow-hidden {{ $isOpenByDefault ? '' : 'max-h-0' }} transition-all duration-500 ease-in-out">
                            <div
                                class="pt-4 sm:pt-5 text-[18px] lg:text-[20px] text-secondary font-normal leading-relaxed max-w-3xl">
                                {!! nl2br(e($faqA)) !!}
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

        </div>
    </div>
</section>
@endif
<!--//faq-->
@endsection
