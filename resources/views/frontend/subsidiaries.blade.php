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
        : frontend_label('shares_and_investment', 'Shares & Investment', $locale);

    // 2. OVERVIEW
    $overviewSubtitle = $getText('overview_subtitle');
    $overviewTitle = $getText('overview_title');
    $overviewDesc = $getText('overview_description');

    // 3. FAQ & NEWS TITLES
    $faqTitle = $getText('faq_title');
    $newsTitle = $getText('news_title');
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

    @if ($overviewSubtitle !== '')
        <div
            class="bg-white absolute start-0 w-fit lg:w-1/2 p-[30px] ps-0 lg:ps-[50px] bottom-0 z-10 flex flex-row justify-between">
            <div
                class="mx-auto w-full max-w-full px-6 sm:max-w-xl md:max-w-3xl lg:max-w-5xl xl:max-w-7xl 2xl:max-w-[1600px] flex flex-col justify-center gap-[50px] lg:gap-[80px]">
                <span class="text-black text-[15px] font-medium tracking-[0.5px] uppercase">{{ $overviewSubtitle }}</span>
            </div>
            <a href="#companies" aria-label="{{ $overviewSubtitle }}" class="flex items-center">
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

<!--companies-->
@if ($overviewTitle !== '' || $overviewDesc !== '' || $subsidiaries->isNotEmpty())
<section id="companies" class="w-full py-[50px] lg:py-[100px] bg-white">
    <div
        class="mx-auto w-full max-w-full px-6 sm:max-w-xl md:max-w-3xl lg:max-w-5xl xl:max-w-7xl 2xl:max-w-[1600px] flex flex-col justify-center gap-[50px] lg:gap-[100px]">

        @if ($overviewTitle !== '' || $overviewDesc !== '')
            <div class="w-full flex justify-center">
                <div class="max-w-2xl space-y-6">
                    @if ($overviewTitle !== '')
                        <h2
                            class="text-3xl sm:text-4xl md:text-5xl lg:text-[56px] font-medium tracking-tight text-black leading-[1.12] max-w-2xl">
                            {{ $overviewTitle }}
                        </h2>
                    @endif
                    @if ($overviewDesc !== '')
                        <p class="text-[18px] lg:text-[20px] text-secondary font-normal leading-relaxed">
                            {{ $overviewDesc }}
                        </p>
                    @endif
                </div>
            </div>
        @endif

        @if ($subsidiaries->isNotEmpty())
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 sm:gap-8">
                @foreach ($subsidiaries as $company)
                    @php
                        $cData = $company->data ?? [];
                        $coverImg = $resolveAsset($cData['image'] ?? $cData['banner_image'] ?? $company->banner_image);
                        $logoImg = $resolveAsset($cData['company_logo'] ?? null);
                        $compName = ($isAr && !empty($cData['ar_name'])) ? $cData['ar_name'] : $company->name;
                        $compUrl = \Illuminate\Support\Facades\Route::has('subsidiaries.show')
                            ? route('subsidiaries.show', $company->slug)
                            : url('/shares-and-investment/' . $company->slug);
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
                                <div
                                    class="w-5 h-5 sm:w-6 sm:h-6 bg-white text-primary flex items-center justify-center shadow-sm">
                                    <svg class="w-3 h-3 text-primary" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="3" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <polyline points="6 9 12 15 18 9"></polyline>
                                    </svg>
                                </div>
                            </div>

                            @if ($logoImg)
                                <div class="mb-3.5">
                                    <img src="{{ $logoImg }}" alt="{{ $compName }}"
                                        class="w-fit h-[100px]" />
                                </div>
                            @endif
                            <h4 class="text-[20px] lg:text-[30px] font-medium text-white leading-tight w-[80%]">
                                {{ $compName }}
                            </h4>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif

    </div>
</section>
@endif
<!--//companies-->

<!--faq-->
@include('frontend.partials.faq_section', [
    'faqs' => $faqs,
    'faqTitle' => $faqTitle,
    'locale' => $locale,
])
<!--//faq-->

<!--news-->
@include('frontend.partials.news_section', [
    'blogs' => $blogs,
    'newsTitle' => $newsTitle,
    'locale' => $locale,
    'resolveAsset' => $resolveAsset,
])
<!--//news-->

@endsection
