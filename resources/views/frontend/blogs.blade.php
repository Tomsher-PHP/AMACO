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
        : frontend_label('news', 'News', $locale);

    // 2. NEWS SECTION & LISTING
    $newsSubtitle = $getText('news_subtitle');
    $newsTitle = $getText('news_title');
    $topBlogs = $blogs->take(4);
    $remainingBlogs = $blogs->slice(4);
@endphp

<!--inner banner-->
@if ($bannerTitle !== '' || $newsSubtitle !== '' || $bannerDesktopImg)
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

    @if ($newsSubtitle !== '')
        <div
            class="bg-white absolute start-0 w-fit lg:w-1/2 p-[30px] ps-0 lg:ps-[50px] bottom-0 z-10 flex flex-row justify-between">
            <div
                class="mx-auto w-full max-w-full px-6 sm:max-w-xl md:max-w-3xl lg:max-w-5xl xl:max-w-7xl 2xl:max-w-[1600px] flex flex-col justify-center gap-[50px] lg:gap-[80px]">
                <span class="text-black text-[15px] font-medium tracking-[0.5px] uppercase">{{ $newsSubtitle }}</span>
            </div>
            <img src="data:image/svg+xml,%3csvg%20width='30'%20height='30'%20viewBox='0%200%2030%2030'%20fill='none'%20xmlns='http://www.w3.org/2000/svg'%3e%3crect%20width='30'%20height='30'%20fill='%23BD9D54'/%3e%3cpath%20d='M20%2012.5L15%2017.5L10%2012.5'%20stroke-width='1.5'%20stroke-linecap='round'%20stroke-linejoin='round'%20stroke='white'/%3e%3c/svg%3e"
                alt="" class="w-[20px]" />
        </div>
    @endif

</section>
@endif
<!--//inner banner-->

<!--news (featured + top 3)-->
@include('frontend.partials.news_section', ['blogs' => $topBlogs, 'newsTitle' => $newsTitle, 'locale' => $locale])
<!--//news-->

<!--news listing-->
@if ($remainingBlogs->isNotEmpty())
<section class="w-full bg-white">
    <div
        class="mx-auto w-full max-w-full px-6 sm:max-w-xl md:max-w-3xl lg:max-w-5xl xl:max-w-7xl 2xl:max-w-[1600px] flex flex-col justify-center gap-[50px] lg:gap-[100px] py-[50px] lg:py-[100px] border-t border-black/20">

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 lg:gap-12">
            @foreach ($remainingBlogs as $blog)
                @php
                    $bTitle = $blog->getTranslation('name', $locale) ?: $blog->name;
                    $bImg = $resolveAsset($blog->image);
                    $bDate = $blog->blog_date ? \Carbon\Carbon::parse($blog->blog_date)->format('d M Y') : ($blog->created_at ? $blog->created_at->format('d M Y') : '');
                    $bUrl = \Illuminate\Support\Facades\Route::has('blogs.details')
                        ? route('blogs.details', $blog->slug)
                        : url('/news/' . $blog->slug);
                @endphp
                <article class="group flex flex-col cursor-pointer">
                    <a href="{{ $bUrl }}">
                        @if ($bImg)
                            <div class="relative w-full aspect-[4/3] overflow-hidden bg-gray mb-6">
                                <img src="{{ $bImg }}" alt="{{ $bTitle }}"
                                    class="absolute inset-0 w-full h-full object-cover object-center transition-transform duration-700 ease-out group-hover:scale-105" />
                            </div>
                        @endif
                        <div class="flex items-center justify-between text-[18px] text-secondary font-normal mb-3">
                            <span>{{ $bDate }}</span>
                            <span>{{ $blog->reading_time }}</span>
                        </div>
                        <h3
                            class="text-[20px] lg:text-[25px] font-medium text-black leading-tight transition-colors duration-300 group-hover:text-primary">
                            {{ $bTitle }}
                        </h3>
                    </a>
                </article>
            @endforeach
        </div>

    </div>
</section>
@endif
<!--//news listing-->
@endsection
