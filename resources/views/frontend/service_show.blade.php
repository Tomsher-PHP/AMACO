@extends('frontend.layouts.app')

@section('content')
@php
    $locale = app()->getLocale() ?: (function_exists('getActiveLanguage') ? getActiveLanguage() : 'en');
    $isAr = in_array(strtolower($locale), ['ar', 'ae'], true);
    $listing = $listingContent ?? [];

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

    $resolveAssetsList = function ($idsCsv) use ($resolveAsset): array {
        if (empty($idsCsv)) {
            return [];
        }
        $ids = is_array($idsCsv) ? $idsCsv : explode(',', (string) $idsCsv);
        $urls = [];
        foreach ($ids as $id) {
            $id = trim((string) $id);
            if ($id !== '') {
                $url = $resolveAsset($id);
                if ($url) {
                    $urls[] = $url;
                }
            }
        }
        return $urls;
    };

    $getListingText = function (string $key) use ($isAr, $listing): string {
        $arKey = 'ar_' . $key;
        if ($isAr && !empty($listing[$arKey])) {
            return trim((string) $listing[$arKey]);
        }
        return !empty($listing[$key]) ? trim((string) $listing[$key]) : '';
    };

    $serviceName = trim((string) ($service->getTranslation('name', $locale) ?: $service->name));
    $serviceTitle = trim((string) ($service->getTranslation('title', $locale) ?: $serviceName));
    $serviceDesc = trim((string) ($service->getTranslation('description', $locale) ?: ($service->getTranslation('short_description', $locale) ?: '')));
    $serviceHasHtml = $serviceDesc !== '' && $serviceDesc !== strip_tags($serviceDesc);

    $bannerImg = $resolveAsset($service->banner_image ?: $service->image ?: ($listing['banner_image'] ?? null));
    $galleryImages = $resolveAssetsList($service->gallery_images ?? '');

    $faqTitle = $getListingText('faq_title') ?: frontend_label('faqs', 'FAQs', $locale);
    $newsTitle = $getListingText('news_title') ?: frontend_label('news', 'News', $locale);
@endphp

<!--inner banner-->
<section id="inner-banner"
    class="relative w-full overflow-hidden bg-black text-white min-h-[380px] sm:min-h-[430px] lg:min-h-[500px] flex items-center">

    @if ($bannerImg)
        <div class="absolute inset-0 z-0 pointer-events-none">
            <img src="{{ $bannerImg }}" alt="{{ $serviceName }}"
                class="w-full h-full object-cover object-center" />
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
                    <li class="text-white/90 font-light tracking-wide text-[14px] sm:text-[15px]">
                        <a href="{{ route('services') }}"
                            class="inline-flex items-center text-white/80 hover:text-white transition-colors duration-200"
                            title="{{ frontend_label('services', 'Services', $locale) }}">
                            {{ frontend_label('services', 'Services', $locale) }}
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
                        {{ $serviceName }}
                    </li>
                </ol>
            </nav>

            @if ($serviceName !== '')
                <h1
                    class="font-light text-4xl sm:text-5xl md:text-6xl lg:text-7xl xl:text-[70px] uppercase text-white leading-[1.08]">
                    {{ $serviceName }}
                </h1>
            @endif

        </div>
    </div>

    <div
        class="bg-white hidden lg:flex absolute start-0 w-fit lg:w-1/2 p-[30px] ps-0 lg:ps-[50px] bottom-0 z-10 flex-row justify-between">
        <div
            class="mx-auto w-full max-w-full px-6 sm:max-w-xl md:max-w-3xl lg:max-w-5xl xl:max-w-7xl 2xl:max-w-[1600px] flex flex-col justify-center gap-[50px] lg:gap-[80px]">
            <span class="text-black text-[15px] font-medium tracking-[0.5px] uppercase">{{ frontend_label('services', 'Services', $locale) }}</span>
        </div>
        <img src="data:image/svg+xml,%3csvg%20width='30'%20height='30'%20viewBox='0%200%2030%2030'%20fill='none'%20xmlns='http://www.w3.org/2000/svg'%3e%3crect%20width='30'%20height='30'%20fill='%23BD9D54'/%3e%3cpath%20d='M20%2012.5L15%2017.5L10%2012.5'%20stroke-width='1.5'%20stroke-linecap='round'%20stroke-linejoin='round'%20stroke='white'/%3e%3c/svg%3e"
            alt="" class="w-[20px]" />
    </div>

</section>
<!--//inner banner-->

<!--Service details-->
@if ($serviceTitle !== '' || $serviceDesc !== '' || !empty($galleryImages))
<section id="scroll-gallery-section" class="w-full py-[50px] lg:py-[100px] bg-white overflow-hidden">
    <div id="scroll-gallery-container" class="max-w-[1640px] mx-auto px-6 lg:px-0">

        @if ($serviceTitle !== '' || $serviceDesc !== '')
            <div class="w-full flex justify-center mb-[50px] lg:mb-[100px]">
                <div class="max-w-2xl space-y-6">
                    @if ($serviceTitle !== '')
                        <h2
                            class="text-3xl sm:text-4xl md:text-5xl lg:text-[56px] font-medium tracking-tight text-black leading-[1.12] max-w-2xl">
                            {{ $serviceTitle }}
                        </h2>
                    @endif
                    @if ($serviceDesc !== '')
                        <div class="text-[18px] lg:text-[20px] text-secondary font-normal leading-relaxed space-y-4">
                            @if ($serviceHasHtml)
                                {!! $serviceDesc !!}
                            @else
                                <p>{!! nl2br(e($serviceDesc)) !!}</p>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        @endif

        @if (!empty($galleryImages))
            <div id="scroll-gallery-track"
                class="flex items-start gap-6 sm:gap-8 lg:gap-[45px] will-change-transform">
                @foreach ($galleryImages as $gUrl)
                    <div class="gallery-item shrink-0 w-[82vw] sm:w-[45vw] lg:w-[calc((100%-90px)/3)] overflow-hidden group">
                        <img src="{{ $gUrl }}" alt="{{ $serviceName }}"
                            class="w-full h-auto block object-cover transition-transform duration-700 ease-out group-hover:scale-105" />
                    </div>
                @endforeach
            </div>
        @endif

    </div>
</section>
@endif
<!--//Service details-->

<!--faq-->
@include('frontend.partials.faq_section', ['faqs' => $faqs, 'faqTitle' => $faqTitle, 'locale' => $locale])
<!--//faq-->

<!--news-->
@include('frontend.partials.news_section', ['blogs' => $blogs, 'newsTitle' => $newsTitle, 'locale' => $locale])
<!--//news-->
@endsection
