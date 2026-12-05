@extends('frontend.layouts.app')

@section('content')
@php
    $locale = app()->getLocale() ?: (function_exists('getActiveLanguage') ? getActiveLanguage() : 'en');
    $isAr = in_array(strtolower($locale), ['ar', 'ae'], true);
    $listing = $listingContent ?? [];
    $details = $detailsContent ?? [];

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

    $getListingText = function (string $key) use ($isAr, $listing): string {
        $arKey = 'ar_' . $key;
        if ($isAr && !empty($listing[$arKey])) {
            return trim((string) $listing[$arKey]);
        }
        return !empty($listing[$key]) ? trim((string) $listing[$key]) : '';
    };

    // Banner
    $bannerDesktopImgId = $details['banner_image']
        ?? (($isAr && !empty($listing['ar_banner_image'])) ? $listing['ar_banner_image'] : ($listing['banner_image'] ?? null))
        ?? $blog->image;
    $bannerMobileImgId = ($isAr && !empty($listing['ar_banner_mobile_image']))
        ? $listing['ar_banner_mobile_image']
        : ($listing['banner_mobile_image'] ?? $bannerDesktopImgId);
    $bannerDesktopImg = $resolveAsset($bannerDesktopImgId);
    $bannerMobileImg = $resolveAsset($bannerMobileImgId) ?: $bannerDesktopImg;

    $bannerTitle = trim((string) ($details['banner_heading'] ?? '')) ?: ($getListingText('banner_title') ?: frontend_label('news', 'News', $locale));
    $bannerSubtitle = trim((string) ($details['banner_subheading'] ?? '')) ?: $getListingText('news_subtitle');

    // Article
    $blogTitle = trim((string) ($blog->getTranslation('name', $locale) ?: $blog->name));
    $blogDesc = trim((string) ($blog->getTranslation('description', $locale) ?: $blog->description));
    $blogHasHtml = $blogDesc !== '' && $blogDesc !== strip_tags($blogDesc);
    $blogImg = $resolveAsset($blog->image);
    $blogDate = $blog->blog_date
        ? \Carbon\Carbon::parse($blog->blog_date)->format('d F Y')
        : ($blog->created_at ? $blog->created_at->format('d F Y') : '');

    // Share URLs
    $shareUrl = urlencode(url()->current());
    $shareTitle = urlencode($blogTitle);
    $linkedinShare = "https://www.linkedin.com/sharing/share-offsite/?url={$shareUrl}";
    $facebookShare = "https://www.facebook.com/sharer/sharer.php?u={$shareUrl}";
    $twitterShare = "https://twitter.com/intent/tweet?url={$shareUrl}&text={$shareTitle}";
    $instagramUrl = get_setting('instagram_link', '') ?: '#';
@endphp

<!--inner banner-->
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
                    <li class="text-white/90 font-light tracking-wide text-[14px] sm:text-[15px]">
                        <a href="{{ route('blogs') }}"
                            class="inline-flex items-center text-white/80 hover:text-white transition-colors duration-200"
                            title="{{ $bannerTitle }}">
                            {{ $bannerTitle }}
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
                        {{ \Illuminate\Support\Str::limit($blogTitle, 55) }}
                    </li>
                </ol>
            </nav>

            <h1
                class="font-light text-4xl sm:text-5xl md:text-6xl lg:text-7xl xl:text-[70px] uppercase text-white leading-[1.08]">
                {{ $bannerTitle }}
            </h1>

        </div>
    </div>

    @if ($bannerSubtitle !== '')
        <div
            class="bg-white absolute start-0 w-fit lg:w-1/2 p-[30px] ps-0 lg:ps-[50px] bottom-0 z-10 flex flex-row justify-between">
            <div
                class="mx-auto w-full max-w-full px-6 sm:max-w-xl md:max-w-3xl lg:max-w-5xl xl:max-w-7xl 2xl:max-w-[1600px] flex flex-col justify-center gap-[50px] lg:gap-[80px]">
                <span class="text-black text-[15px] font-medium tracking-[0.5px] uppercase">{{ $bannerSubtitle }}</span>
            </div>
            <img src="data:image/svg+xml,%3csvg%20width='30'%20height='30'%20viewBox='0%200%2030%2030'%20fill='none'%20xmlns='http://www.w3.org/2000/svg'%3e%3crect%20width='30'%20height='30'%20fill='%23BD9D54'/%3e%3cpath%20d='M20%2012.5L15%2017.5L10%2012.5'%20stroke-width='1.5'%20stroke-linecap='round'%20stroke-linejoin='round'%20stroke='white'/%3e%3c/svg%3e"
                alt="" class="w-[20px]" />
        </div>
    @endif

</section>
<!--//inner banner-->

<!--news details-->
<section class="w-full py-[50px] lg:py-[100px] bg-white">
    <div
        class="mx-auto w-full max-w-full px-6 sm:max-w-xl md:max-w-3xl lg:max-w-5xl xl:max-w-7xl 2xl:max-w-[1600px] flex flex-col justify-center gap-[50px] lg:gap-[80px]">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-[80px] items-start">

            <!-- Left Column: Main Article Content (Spanning 8 columns) -->
            <div class="lg:col-span-8 flex flex-col space-y-8">

                <div class="space-y-4">
                    <h1
                        class="text-3xl sm:text-4xl lg:text-[46px] font-medium tracking-tight text-black leading-[1.15]">
                        {{ $blogTitle }}
                    </h1>
                    <div class="flex items-center justify-between text-[18px] text-secondary font-normal pt-2">
                        <span>{{ $blogDate }}</span>
                        <span>{{ $blog->reading_time }}</span>
                    </div>
                </div>

                @if ($blogImg)
                    <div class="relative w-full aspect-[16/10] overflow-hidden">
                        <img src="{{ $blogImg }}" alt="{{ $blogTitle }}"
                            class="absolute inset-0 w-full h-full object-cover object-center" />
                    </div>
                @endif

                @if ($blogDesc !== '')
                    <div class="space-y-6 text-[18px] lg:text-[20px] text-secondary font-normal leading-relaxed pt-4">
                        @if ($blogHasHtml)
                            {!! $blogDesc !!}
                        @else
                            <p>{!! nl2br(e($blogDesc)) !!}</p>
                        @endif
                    </div>
                @endif

            </div>

            <!-- Right Column: Sidebar (Recent News & Share Via) (Spanning 4 columns) -->
            <div class="lg:col-span-4 flex flex-col space-y-10 lg:sticky lg:top-[150px]">

                @if ($recentBlogs->isNotEmpty())
                    <div>
                        <h3
                            class="text-[20px] sm:text-[25px] font-medium text-black mb-3 border-b border-black/20 pb-3">
                            {{ frontend_label('recent_news', 'Recent News', $locale) }}
                        </h3>

                        <div class="flex flex-col divide-y divide-black/20">
                            @foreach ($recentBlogs as $rBlog)
                                @php
                                    $rTitle = $rBlog->getTranslation('name', $locale) ?: $rBlog->name;
                                    $rImg = $resolveAsset($rBlog->image);
                                    $rDate = $rBlog->blog_date
                                        ? \Carbon\Carbon::parse($rBlog->blog_date)->format('d M Y')
                                        : ($rBlog->created_at ? $rBlog->created_at->format('d M Y') : '');
                                    $rUrl = route('blogs.details', $rBlog->slug);
                                @endphp
                                <article class="group py-5">
                                    <a href="{{ $rUrl }}" class="flex items-center gap-4">
                                        @if ($rImg)
                                            <div class="relative w-30 h-20 shrink-0 overflow-hidden bg-gray">
                                                <img src="{{ $rImg }}" alt="{{ $rTitle }}"
                                                    class="absolute inset-0 w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" />
                                            </div>
                                        @endif
                                        <div class="flex-1 flex flex-col space-y-1.5">
                                            <div
                                                class="flex items-center justify-between text-[12px] text-secondary font-normal">
                                                <span>{{ $rDate }}</span>
                                                <span>{{ $rBlog->reading_time }}</span>
                                            </div>
                                            <h4
                                                class="text-[15px] sm:text-[16px] font-medium text-black leading-snug transition-colors duration-300 group-hover:text-primary line-clamp-2">
                                                {{ $rTitle }}
                                            </h4>
                                        </div>
                                    </a>
                                </article>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="{{ $recentBlogs->isNotEmpty() ? 'border-t border-black/10 pt-6' : '' }} space-y-4">
                    <div class="space-y-3">
                        <span class="text-[15px] font-medium tracking-relaxed uppercase text-black/60 block">
                            {{ frontend_label('share_via', 'Share via', $locale) }}
                        </span>
                        <div class="flex items-center gap-2.5">
                            @if ($instagramUrl !== '#')
                                <a href="{{ $instagramUrl }}" aria-label="{{ frontend_label('instagram', 'Instagram', $locale) }}" target="_blank" rel="noopener noreferrer"
                                    class="w-8 h-8 rounded-full bg-[#BD9D54] hover:bg-[#a38540] text-white flex items-center justify-center transition-colors duration-300 text-xs shadow-sm">
                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                                        <path
                                            d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z" />
                                    </svg>
                                </a>
                            @endif

                            <a href="{{ $linkedinShare }}" aria-label="{{ frontend_label('linkedin', 'LinkedIn', $locale) }}" target="_blank" rel="noopener noreferrer"
                                class="w-8 h-8 rounded-full bg-[#BD9D54] hover:bg-[#a38540] text-white flex items-center justify-center transition-colors duration-300 text-xs shadow-sm">
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                                    <path
                                        d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z" />
                                </svg>
                            </a>

                            <a href="{{ $facebookShare }}" aria-label="{{ frontend_label('facebook', 'Facebook', $locale) }}" target="_blank" rel="noopener noreferrer"
                                class="w-8 h-8 rounded-full bg-[#BD9D54] hover:bg-[#a38540] text-white flex items-center justify-center transition-colors duration-300 text-xs shadow-sm">
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                                    <path
                                        d="M9 8h-3v4h3v12h5v-12h3.642l.358-4h-4v-1.667c0-.955.192-1.333 1.115-1.333h2.885v-5h-3.808c-3.596 0-5.192 1.583-5.192 4.615v3.385z" />
                                </svg>
                            </a>

                            <a href="{{ $twitterShare }}" aria-label="{{ frontend_label('twitter', 'X (Twitter)', $locale) }}" target="_blank" rel="noopener noreferrer"
                                class="w-8 h-8 rounded-full bg-[#BD9D54] hover:bg-[#a38540] text-white flex items-center justify-center transition-colors duration-300 text-xs shadow-sm">
                                <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24">
                                    <path
                                        d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z" />
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>
</section>
<!--//news details-->
@endsection
