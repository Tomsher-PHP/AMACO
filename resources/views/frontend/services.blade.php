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
        : frontend_label('services', 'Services', $locale);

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

<!--Services-->
@if ($overviewTitle !== '' || $overviewDesc !== '' || $services->isNotEmpty())
<section class="w-full py-[50px] lg:py-[100px] bg-white overflow-hidden">
    <div
        class="mx-auto w-full max-w-full px-6 sm:max-w-xl md:max-w-3xl lg:max-w-5xl xl:max-w-7xl 2xl:max-w-[1600px] flex flex-col justify-center gap-[50px] lg:gap-[80px]">

        @if ($overviewTitle !== '' || $overviewDesc !== '')
            <div class="w-full flex justify-center mb-[0px] lg:mb-[100px]">
                <div class="max-w-2xl space-y-6">
                    @if ($overviewTitle !== '')
                        <h2
                            class="text-3xl sm:text-4xl md:text-5xl lg:text-[56px] font-medium tracking-tight text-black leading-[1.12] max-w-2xl">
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

        @if ($services->isNotEmpty())
            <div class="space-y-8 lg:space-y-12">
                @foreach ($services as $service)
                    @php
                        $svcTitle = $service->getTranslation('title', $locale) ?: ($service->getTranslation('name', $locale) ?: ($service->title ?: $service->name));
                        $svcDesc = $service->getTranslation('short_description', $locale) ?: ($service->getTranslation('description', $locale) ?: ($service->short_description ?: ''));
                        $svcImg = $resolveAsset($service->image);
                        $svcUrl = \Illuminate\Support\Facades\Route::has('services.show')
                            ? route('services.show', $service->slug)
                            : url('/services/' . $service->slug);
                    @endphp
                    <a href="{{ $svcUrl }}"
                        class="service-list-card group relative grid grid-cols-1 lg:grid-cols-2 bg-[#FAF9F7] overflow-hidden opacity-0 translate-y-8 transition-all duration-700 ease-[cubic-bezier(0.22,1,0.36,1)] hover:shadow-xl">
                        <div
                            class="relative w-full aspect-[16/10] lg:aspect-auto lg:min-h-[400px] xl:min-h-[440px] overflow-hidden bg-zinc-200">
                            @if ($svcImg)
                                <img src="{{ $svcImg }}" alt="{{ $svcTitle }}"
                                    class="w-full h-full object-cover object-center transition-transform duration-700 ease-out group-hover:scale-105" />
                            @endif
                        </div>

                        <div class="relative p-8 sm:p-12 lg:p-16 xl:p-20 flex flex-col justify-between">
                            <div class="space-y-4">
                                <h3
                                    class="text-2xl sm:text-[28px] lg:text-[32px] font-medium tracking-tight text-black transition-colors duration-300 group-hover:text-primary">
                                    {{ $svcTitle }}
                                </h3>
                                @if ($svcDesc !== '')
                                    <p class="text-[18px] lg:text-[20px] text-secondary font-normal leading-relaxed max-w-xl">
                                        {{ \Illuminate\Support\Str::limit(strip_tags($svcDesc), 260) }}
                                    </p>
                                @endif
                            </div>

                            <div class="border-t border-black/10 pt-6 mt-10 flex items-center justify-between">
                                <span
                                    class="text-[14px] sm:text-[15px] font-medium uppercase tracking-[0.5px] text-black transition-colors duration-300 group-hover:text-primary">
                                    {{ frontend_label('enquire_now', 'Enquire Now', $locale) }}
                                </span>
                                <span
                                    class="w-7 h-7 sm:w-8 sm:h-8 bg-primary group-hover:bg-black text-white flex items-center justify-center transition-all duration-300 group-hover:translate-x-1 rtl:group-hover:-translate-x-1 shadow-sm">
                                    <svg class="rtl:rotate-180" width="7" height="12" viewBox="0 0 7 12" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path d="M0.75 0.75L5.75 5.75L0.75 10.75" stroke-width="1.5"
                                            stroke-linecap="round" stroke-linejoin="round" stroke="white" />
                                    </svg>
                                </span>
                            </div>

                            <div
                                class="absolute bottom-0 start-0 h-[3px] w-0 bg-primary transition-all duration-500 ease-out group-hover:w-full">
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif

    </div>
</section>
@endif
<!--//Services-->

<!--faq-->
@include('frontend.partials.faq_section', ['faqs' => $faqs, 'faqTitle' => $faqTitle, 'locale' => $locale])
<!--//faq-->

<!--news-->
@include('frontend.partials.news_section', ['blogs' => $blogs, 'newsTitle' => $newsTitle, 'locale' => $locale])
<!--//news-->
@endsection
