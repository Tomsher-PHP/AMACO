@extends('frontend.layouts.app')

@section('content')
@php
    $locale = app()->getLocale() ?: (function_exists('getActiveLanguage') ? getActiveLanguage() : 'en');
    $isAr = in_array(strtolower($locale), ['ar', 'ae'], true);
    $cData = $company->data ?? [];

    $getField = function (string $key, string $arKey = '') use ($isAr, $cData, $company): string {
        if ($isAr && $arKey !== '' && !empty($cData[$arKey])) {
            return trim((string) $cData[$arKey]);
        }
        if (!empty($cData[$key])) {
            return trim((string) $cData[$key]);
        }
        if (isset($company->{$key}) && !empty($company->{$key})) {
            return trim((string) $company->{$key});
        }
        return '';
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

    $splitParagraphs = function (?string $text): array {
        $trimmed = trim((string) $text);
        if ($trimmed === '') {
            return [];
        }
        $parts = preg_split('/\R{2,}/', $trimmed) ?: [];
        return array_values(array_filter(array_map('trim', $parts), fn ($p) => $p !== ''));
    };

    // 1. BANNER & IDENTITY
    $companyName = $getField('name', 'ar_name');
    $bannerHeading = $getField('banner_heading', 'ar_banner_heading') ?: $companyName;
    $bannerDesktopImg = $resolveAsset($cData['banner_image'] ?? $company->banner_image ?? $cData['image'] ?? null);
    $bannerMobileImg = $resolveAsset($cData['banner_mobile_image'] ?? null) ?: $bannerDesktopImg;
    $companyLogo = $resolveAsset($cData['company_logo'] ?? null);
    $profileDocUrl = $resolveAsset($cData['profile_document'] ?? null);
    $profileBtnText = $getField('profile_button_text', 'ar_profile_button_text');

    // 2. OVERVIEW, ISO, POINTS, COUNTERS
    $tagline = $getField('tagline', 'ar_tagline');
    $overviewHeading = $getField('overview_heading', 'ar_overview_heading') ?: $tagline;
    $overviewParagraphs = $splitParagraphs($getField('overview', 'ar_overview'));
    $isoImages = $resolveAssetsList($cData['iso_images'] ?? '');

    $rawPoints = is_array($cData['points'] ?? null) ? $cData['points'] : [];
    $points = [];
    foreach ($rawPoints as $pt) {
        $pLabel = ($isAr && !empty($pt['ar_label'])) ? trim((string) $pt['ar_label']) : trim((string) ($pt['label'] ?? ''));
        $pValue = ($isAr && !empty($pt['ar_value'])) ? trim((string) $pt['ar_value']) : trim((string) ($pt['value'] ?? ''));
        $pUrl = trim((string) ($pt['url'] ?? ''));
        if ($pLabel !== '' || $pValue !== '' || $pUrl !== '') {
            $points[] = [
                'label' => $pLabel,
                'value' => $pValue,
                'url' => $pUrl,
            ];
        }
    }
    if (!empty($company->website_url) && empty(array_filter($points, fn ($p) => $p['url'] !== ''))) {
        $points[] = [
            'label' => $isAr ? 'زيارة الموقع' : 'Visit Website',
            'value' => preg_replace('#^https?://#', '', rtrim((string) $company->website_url, '/')),
            'url' => $company->website_url,
        ];
    }

    $rawCounters = is_array($cData['counters'] ?? null) ? $cData['counters'] : [];
    $counters = [];
    foreach ($rawCounters as $cnt) {
        $cRaw = trim((string) ($cnt['count'] ?? ''));
        $cLab = ($isAr && !empty($cnt['ar_label'])) ? trim((string) $cnt['ar_label']) : trim((string) ($cnt['label'] ?? ''));
        if ($cRaw !== '' || $cLab !== '') {
            preg_match('/^([0-9]+(?:\.[0-9]+)?)(.*)$/', $cRaw, $m);
            $counters[] = [
                'target' => $m[1] ?? $cRaw,
                'suffix' => trim((string) ($m[2] ?? '')),
                'label' => $cLab,
                'icon' => $resolveAsset($cnt['icon'] ?? null),
            ];
        }
    }

    // 3. GALLERY
    $galleryImages = $resolveAssetsList($cData['gallery_images'] ?? '');

    // 4. COMPANY SERVICES
    $servicesTitle = $getField('services_title', 'ar_services_title');
    $servicesDesc = $getField('services_description', 'ar_services_description');
    $topCompanyServices = $companyServices->take(2);
    $restCompanyServices = $companyServices->slice(2);

    // 5. GOALS
    $goalsTitle = $getField('goals_title', 'ar_goals_title');
    $rawGoals = is_array($cData['goals'] ?? null) ? $cData['goals'] : [];
    $goals = [];
    foreach ($rawGoals as $gItem) {
        $gTitle = ($isAr && !empty($gItem['ar_title'])) ? trim((string) $gItem['ar_title']) : trim((string) ($gItem['title'] ?? ''));
        $gIcon = $resolveAsset($gItem['icon'] ?? null);
        $gBullets = [];
        foreach ((array) ($gItem['items'] ?? []) as $b) {
            $bText = ($isAr && !empty($b['ar_text'])) ? trim((string) $b['ar_text']) : trim((string) ($b['text'] ?? ''));
            if ($bText !== '') {
                $gBullets[] = $bText;
            }
        }
        if ($gTitle !== '' || !empty($gBullets)) {
            $goals[] = [
                'icon' => $gIcon,
                'title' => $gTitle,
                'items' => $gBullets,
            ];
        }
    }

    // 6. CONTACT & MAP
    $mapUrlRaw = trim((string) ($cData['map_url'] ?? ''));
    $contactAddress = $getField('contact_address', 'ar_contact_address');
    $mapUrl = '';
    if ($mapUrlRaw !== '') {
        if (preg_match('/<iframe[^>]+src=["\']([^"\']+)["\']/i', $mapUrlRaw, $m)) {
            $mapUrlRaw = html_entity_decode(trim($m[1]), ENT_QUOTES, 'UTF-8');
        }
        if (str_contains($mapUrlRaw, '123456789') || str_contains($mapUrlRaw, '1700000000000')) {
            if ($contactAddress !== '') {
                $mapUrl = 'https://maps.google.com/maps?q=' . urlencode($contactAddress) . '&z=14&output=embed';
            } elseif (preg_match('/!2d(-?\d+(?:\.\d+)?)!3d(-?\d+(?:\.\d+)?)/', $mapUrlRaw, $pbCoords)) {
                $mapUrl = 'https://maps.google.com/maps?q=' . $pbCoords[2] . ',' . $pbCoords[1] . '&z=15&output=embed';
            }
        } elseif (str_contains($mapUrlRaw, '/maps/embed') || str_contains($mapUrlRaw, 'output=embed')) {
            $mapUrl = $mapUrlRaw;
        } elseif (preg_match('/@(-?\d+(?:\.\d+)?),(-?\d+(?:\.\d+)?)/', $mapUrlRaw, $coords)) {
            $mapUrl = 'https://maps.google.com/maps?q=' . $coords[1] . ',' . $coords[2] . '&z=15&output=embed';
        } elseif (preg_match('/[?&](?:q|query)=([^&]+)/', $mapUrlRaw, $qMatch)) {
            $mapUrl = 'https://maps.google.com/maps?q=' . $qMatch[1] . '&output=embed';
        } elseif (str_contains($mapUrlRaw, 'google.com/maps') || str_contains($mapUrlRaw, 'maps.google.com')) {
            $separator = str_contains($mapUrlRaw, '?') ? '&' : '?';
            $mapUrl = $mapUrlRaw . $separator . 'output=embed';
        } elseif ($contactAddress !== '') {
            $mapUrl = 'https://maps.google.com/maps?q=' . urlencode($contactAddress) . '&output=embed';
        } else {
            $mapUrl = $mapUrlRaw;
        }
    }
    $contactEmail = trim((string) ($cData['contact_email'] ?? ''));
    $contactEmailSub = $getField('contact_email_subtitle', 'ar_contact_email_subtitle') ?: ($isAr ? 'راسلنا عبر البريد الإلكتروني' : 'Please mail us at');
    $contactPhone = trim((string) ($cData['contact_phone'] ?? ''));
    $contactPhoneSub = $getField('contact_phone_subtitle', 'ar_contact_phone_subtitle') ?: ($isAr ? 'اتصل بنا على' : 'Call us at');
    $contactAddressSub = $getField('contact_address_subtitle', 'ar_contact_address_subtitle') ?: ($isAr ? 'العنوان' : 'Address');
    $formHeading = $getField('form_heading', 'ar_form_heading');
    $formBtnText = $getField('form_button_text', 'ar_form_button_text') ?: ($isAr ? 'ابدأ محادثة' : 'Start A Conversation');
    $socialHeading = $getField('social_heading', 'ar_social_heading') ?: ($isAr ? 'تواصل معنا' : 'Connect With Us');
    $contactBgImg = $resolveAsset($cData['image'] ?? $cData['banner_image'] ?? $company->banner_image ?? null);

    $companySocials = [
        'instagram' => trim((string) ($cData['instagram_url'] ?? '')),
        'linkedin' => trim((string) ($cData['linkedin_url'] ?? '')),
        'facebook' => trim((string) ($cData['facebook_url'] ?? '')),
        'twitter' => trim((string) ($cData['twitter_url'] ?? '')),
    ];
    $hasCompanySocials = collect($companySocials)->filter()->isNotEmpty();

    // 8. FAQ
    $faqTitle = $getField('faq_title', 'ar_faq_title');
@endphp

<!--company banner-->
<section id="inner-banner"
    class="relative w-full flex flex-col justify-between overflow-hidden bg-black text-white min-h-[560px] sm:min-h-[640px] lg:min-h-screen">

    @if ($bannerDesktopImg)
        <div class="absolute inset-0 z-0 pointer-events-none">
            <picture>
                @if ($bannerMobileImg)
                    <source media="(max-width: 767px)" srcset="{{ $bannerMobileImg }}">
                @endif
                <img src="{{ $bannerDesktopImg }}" alt="{{ $bannerHeading }}"
                    class="w-full h-full object-cover object-center" />
            </picture>
        </div>
    @endif

    <div
        class="absolute inset-0 z-[1] bg-gradient-to-r rtl:bg-gradient-to-l from-[#2c1a11]/90 via-[#5a361a]/70 to-[#8c521b]/60 mix-blend-multiply pointer-events-none">
    </div>

    <div
        class="absolute inset-0 z-[2] bg-gradient-to-r rtl:bg-gradient-to-l from-black/60 via-black/25 to-transparent pointer-events-none">
    </div>

    <div
        class="relative z-10 flex-1 w-full mx-auto max-w-full px-6 sm:max-w-xl md:max-w-3xl lg:max-w-5xl xl:max-w-7xl 2xl:max-w-[1600px] flex flex-col justify-between gap-12 pt-36 sm:pt-44 md:pt-52 pb-28 sm:pb-32 lg:pb-36">

        <div>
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
                        <a href="{{ route('subsidiaries') }}"
                            class="inline-flex items-center text-white/80 hover:text-white transition-colors duration-200"
                            title="{{ frontend_label('shares_and_investment', 'Shares & Investment', $locale) }}">
                            {{ frontend_label('shares_and_investment', 'Shares & Investment', $locale) }}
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
                        {{ $companyName }}
                    </li>
                </ol>
            </nav>

            @if ($bannerHeading !== '')
                <h1
                    class="font-light text-4xl sm:text-5xl md:text-6xl lg:text-7xl xl:text-[70px] uppercase text-white leading-[1.08] max-w-2xl">
                    {{ $bannerHeading }}
                </h1>
            @endif
        </div>

        <div class="w-full flex flex-col sm:flex-row sm:items-end justify-between gap-8 pt-6">
            <div>
                @if ($companyLogo)
                    <img src="{{ $companyLogo }}" alt="{{ $companyName }}"
                        class="w-[120px] sm:w-[140px] lg:w-[150px] brightness-[100]" />
                @endif
            </div>

            @if ($profileDocUrl && $profileBtnText !== '')
                <a href="{{ $profileDocUrl }}" download target="_blank" rel="noopener noreferrer"
                    class="group/dl relative mt-[50px] lg:mt-0 mb-[-63px] lg:mb-[-40px] bg-white hover:bg-zinc-50 text-black p-6 sm:p-7 pt-5 sm:pt-6 w-[210px] sm:w-[235px] shadow-xl transition-all duration-300 hover:-translate-y-1 flex flex-col justify-between self-start sm:self-end cursor-pointer">
                    <div
                        class="absolute -top-3.5 sm:-top-4 left-0 rtl:left-auto rtl:right-0 w-[68%] h-3.5 sm:h-4 bg-white group-hover/dl:bg-zinc-50 transition-colors duration-300">
                    </div>

                    <div class="mb-5 sm:mb-6 text-primary">
                        <svg class="w-4 h-4 sm:w-[18px] sm:h-[18px] stroke-current fill-none transition-transform duration-300 group-hover/dl:translate-y-0.5"
                            viewBox="0 0 24 24" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                            <polyline points="7 10 12 15 17 10"></polyline>
                            <line x1="12" y1="15" x2="12" y2="3"></line>
                        </svg>
                    </div>

                    <span class="text-[15px] font-medium uppercase tracking-[0.5px] text-black leading-[1.35]">
                        {!! nl2br(e($profileBtnText)) !!}
                    </span>
                </a>
            @endif
        </div>

    </div>

    <div
        class="bg-white hidden lg:flex absolute start-0 w-fit lg:w-1/2 p-[30px] ps-0 lg:ps-[50px] bottom-0 z-10 flex-row justify-between">
        <div
            class="mx-auto w-full max-w-full px-6 sm:max-w-xl md:max-w-3xl lg:max-w-5xl xl:max-w-7xl 2xl:max-w-[1600px] flex flex-col justify-center gap-[50px] lg:gap-[80px]">
            <span class="text-black text-[15px] font-medium tracking-[0.5px] uppercase">{{ $isAr ? 'شركاتنا' : 'Our Companies' }}</span>
        </div>
        <img src="data:image/svg+xml,%3csvg%20width='30'%20height='30'%20viewBox='0%200%2030%2030'%20fill='none'%20xmlns='http://www.w3.org/2000/svg'%3e%3crect%20width='30'%20height='30'%20fill='%23BD9D54'/%3e%3cpath%20d='M20%2012.5L15%2017.5L10%2012.5'%20stroke-width='1.5'%20stroke-linecap='round'%20stroke-linejoin='round'%20stroke='white'/%3e%3c/svg%3e"
            alt="" class="w-[20px]" />
    </div>

</section>
<!--//company banner-->

<!--company-overview-->
@if ($overviewHeading !== '' || !empty($isoImages) || !empty($overviewParagraphs) || !empty($points) || !empty($counters))
<section class="w-full py-[50px] lg:py-[100px] bg-white">
    <div
        class="mx-auto w-full max-w-full px-6 sm:max-w-xl md:max-w-3xl lg:max-w-5xl xl:max-w-7xl 2xl:max-w-[1600px] flex flex-col justify-center gap-[50px] lg:gap-[80px]">

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-[50px] lg:gap-16 items-start">

            <!-- Left Column: Title & ISO Certifications -->
            <div class="lg:col-span-5 xl:col-span-6 space-y-[40px] lg:space-y-[65px] lg:sticky lg:top-[120px]">
                @if ($overviewHeading !== '')
                    <h2
                        class="text-3xl sm:text-4xl md:text-5xl lg:text-[56px] font-medium tracking-tight text-black leading-[1.12] max-w-xl">
                        {{ $overviewHeading }}
                    </h2>
                @endif

                @if (!empty($isoImages))
                    <div class="flex flex-wrap items-center gap-6 sm:gap-8">
                        @foreach ($isoImages as $isoUrl)
                            <div class="group cursor-pointer">
                                <img src="{{ $isoUrl }}" alt="{{ $companyName }}"
                                    class="w-[88px] h-[88px] sm:w-[105px] sm:h-[105px] object-contain transition-transform duration-500 ease-out group-hover:scale-110" />
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Right Column: Descriptions, Specs Table & Counter Metrics -->
            <div class="lg:col-span-7 xl:col-span-6 flex flex-col gap-[45px] lg:gap-[65px]">

                @if (!empty($overviewParagraphs))
                    <div class="space-y-6">
                        @foreach ($overviewParagraphs as $para)
                            <p class="text-[18px] lg:text-[20px] text-secondary font-normal leading-relaxed">
                                {{ $para }}
                            </p>
                        @endforeach
                    </div>
                @endif

                @if (!empty($points))
                    <div class="flex flex-col border-b border-black/10">
                        @foreach ($points as $pt)
                            <div
                                class="group grid grid-cols-12 items-center py-5 sm:py-6 {{ !$loop->last ? 'border-b border-black/10' : '' }} transition-colors duration-300 hover:bg-gray/50">
                                <span
                                    class="col-span-6 text-[14px] sm:text-[16px] font-medium uppercase tracking-wider text-black transition-transform duration-300 group-hover:translate-x-1 rtl:group-hover:-translate-x-1">
                                    {{ $pt['label'] }}
                                </span>
                                @if ($pt['url'] !== '')
                                    <div class="col-span-6">
                                        <a href="{{ $pt['url'] }}" target="_blank" rel="noopener noreferrer"
                                            class="inline-flex items-center gap-3 text-[16px] sm:text-[18px] text-secondary font-normal hover:text-primary transition-colors duration-300 group/link">
                                            <span>{{ $pt['value'] ?: $pt['url'] }}</span>
                                            <svg class="w-4 h-4 text-primary transition-transform duration-300 ease-out group-hover/link:translate-x-0.5 rtl:group-hover/link:-translate-x-0.5 group-hover/link:-translate-y-0.5"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round">
                                                <line x1="7" y1="17" x2="17" y2="7"></line>
                                                <polyline points="7 7 17 7 17 17"></polyline>
                                            </svg>
                                        </a>
                                    </div>
                                @else
                                    <span class="col-span-6 text-[16px] sm:text-[18px] text-secondary font-normal">
                                        {{ $pt['value'] }}
                                    </span>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif

                @if (!empty($counters))
                    <div class="grid grid-cols-2 gap-8 pt-2">
                        @foreach ($counters as $cnt)
                            <div class="group flex items-start gap-4 sm:gap-5">
                                @if ($cnt['icon'])
                                    <div class="pt-2 sm:pt-3 text-black/20 transition-colors duration-300 group-hover:text-primary">
                                        <img src="{{ $cnt['icon'] }}" alt="{{ $cnt['label'] }}" class="w-10 h-10 object-contain" />
                                    </div>
                                @endif
                                <div class="space-y-1.5">
                                    <div class="flex items-baseline leading-none">
                                        <span
                                            class="counter-value text-4xl sm:text-5xl lg:text-[64px] font-normal tracking-tight text-black"
                                            data-target="{{ $cnt['target'] }}">{{ $cnt['target'] }}</span>
                                        @if ($cnt['suffix'] !== '')
                                            <span
                                                class="text-2xl sm:text-3xl lg:text-[42px] font-light text-primary ms-1">{{ $cnt['suffix'] }}</span>
                                        @endif
                                    </div>
                                    @if ($cnt['label'] !== '')
                                        <p class="text-[14px] sm:text-[15px] text-black font-normal">
                                            {{ $cnt['label'] }}
                                        </p>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

            </div>

        </div>

    </div>
</section>
@endif
<!--//company-overview-->

<!--image-scroll-gallery-->
@if (!empty($galleryImages))
<section id="scroll-gallery-section" class="w-full py-[0px] lg:py-[100px] bg-white overflow-hidden">
    <div id="scroll-gallery-container"
        class="mx-auto w-full max-w-full px-6 sm:max-w-xl md:max-w-3xl lg:max-w-5xl xl:max-w-7xl 2xl:max-w-[1600px] flex flex-col justify-center gap-[50px] lg:gap-[80px]">

        <div id="scroll-gallery-track"
            class="flex items-start gap-6 sm:gap-8 lg:gap-[45px] will-change-transform">
            @foreach ($galleryImages as $gUrl)
                <div class="gallery-item shrink-0 w-[82vw] sm:w-[45vw] lg:w-[calc((100%-90px)/3)] overflow-hidden group">
                    <img src="{{ $gUrl }}" alt="{{ $companyName }}"
                        class="w-full h-auto block object-cover transition-transform duration-700 ease-out group-hover:scale-105" />
                </div>
            @endforeach
        </div>

    </div>
</section>
@endif
<!--//image-scroll-gallery-->

<!--company services-->
@if ($servicesTitle !== '' || $servicesDesc !== '' || $companyServices->isNotEmpty())
<section class="w-full py-[50px] lg:py-[100px] !pt-[50px] bg-white">
    <div
        class="mx-auto w-full max-w-full px-6 sm:max-w-xl md:max-w-3xl lg:max-w-5xl xl:max-w-7xl 2xl:max-w-[1600px] flex flex-col justify-center gap-[50px] lg:gap-[100px]">

        @if ($servicesTitle !== '' || $servicesDesc !== '')
            <div class="w-full flex justify-center">
                <div class="max-w-2xl space-y-6">
                    @if ($servicesTitle !== '')
                        <h2
                            class="text-3xl sm:text-4xl md:text-5xl lg:text-[56px] font-medium tracking-tight text-black leading-[1.12] max-w-2xl">
                            {{ $servicesTitle }}
                        </h2>
                    @endif
                    @if ($servicesDesc !== '')
                        <p class="text-[18px] lg:text-[20px] text-secondary font-normal leading-relaxed">
                            {{ $servicesDesc }}
                        </p>
                    @endif
                </div>
            </div>
        @endif

        @if ($companyServices->isNotEmpty())
            <div class="flex flex-col space-y-[30px]">
                @if ($topCompanyServices->isNotEmpty())
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 sm:gap-8">
                        @foreach ($topCompanyServices as $svc)
                            @php
                                $svcTitle = $svc->getTranslation('title', $locale) ?: ($svc->getTranslation('name', $locale) ?: ($svc->title ?: $svc->name));
                                $svcImg = $resolveAsset($svc->image);
                                $svcUrl = \Illuminate\Support\Facades\Route::has('services.show') ? route('services.show', $svc->slug) : '#contact';
                            @endphp
                            <a href="{{ $svcUrl }}"
                                class="group relative w-full aspect-[16/11] min-h-[380px] lg:min-h-[460px] overflow-hidden bg-zinc-900 cursor-pointer shadow-lg">
                                @if ($svcImg)
                                    <img src="{{ $svcImg }}" alt="{{ $svcTitle }}"
                                        class="absolute inset-0 w-full h-full object-cover object-center transition-transform duration-700 ease-out group-hover:scale-105" />
                                @endif

                                <div
                                    class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/40 to-transparent transition-opacity duration-500 group-hover:opacity-90">
                                </div>

                                <div
                                    class="default-content absolute bottom-0 start-0 p-[30px] sm:p-[50px] z-10 transition-all duration-400 ease-out group-hover:opacity-0 group-hover:-translate-y-3 pointer-events-none">
                                    <h4 class="text-[20px] lg:text-[25px] font-light text-white leading-tight w-[80%]">
                                        {{ $svcTitle }}
                                    </h4>
                                </div>

                                <div
                                    class="hover-stepped-card p-[30px] pt-0 absolute bg-primary bottom-[30px] start-[30px] w-[60%] z-20 pointer-events-none transition-all duration-500 ease-[cubic-bezier(0.25,1,0.5,1)] translate-y-6 opacity-0 group-hover:translate-y-0 group-hover:opacity-100">
                                    <div class="absolute top-[-30px] start-0 w-[80%] h-[30px] bg-primary"></div>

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
                                    <h4 class="text-[20px] lg:text-[25px] font-light text-white leading-tight w-[80%]">
                                        {{ $svcTitle }}
                                    </h4>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif

                @if ($restCompanyServices->isNotEmpty())
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 sm:gap-8">
                        @foreach ($restCompanyServices as $svc)
                            @php
                                $svcTitle = $svc->getTranslation('title', $locale) ?: ($svc->getTranslation('name', $locale) ?: ($svc->title ?: $svc->name));
                                $svcImg = $resolveAsset($svc->image);
                                $svcUrl = \Illuminate\Support\Facades\Route::has('services.show') ? route('services.show', $svc->slug) : '#contact';
                            @endphp
                            <a href="{{ $svcUrl }}"
                                class="group relative w-full aspect-[16/11] min-h-[380px] lg:min-h-[460px] overflow-hidden bg-zinc-900 cursor-pointer shadow-lg">
                                @if ($svcImg)
                                    <img src="{{ $svcImg }}" alt="{{ $svcTitle }}"
                                        class="absolute inset-0 w-full h-full object-cover object-center transition-transform duration-700 ease-out group-hover:scale-105" />
                                @endif

                                <div
                                    class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/40 to-transparent transition-opacity duration-500 group-hover:opacity-90">
                                </div>

                                <div
                                    class="default-content absolute bottom-0 start-0 p-[30px] sm:p-[50px] z-10 transition-all duration-400 ease-out group-hover:opacity-0 group-hover:-translate-y-3 pointer-events-none">
                                    <h4 class="text-[20px] lg:text-[25px] font-light text-white leading-tight w-[80%]">
                                        {{ $svcTitle }}
                                    </h4>
                                </div>

                                <div
                                    class="hover-stepped-card p-[30px] pt-0 absolute bg-primary bottom-[30px] start-[30px] w-[80%] z-20 pointer-events-none transition-all duration-500 ease-[cubic-bezier(0.25,1,0.5,1)] translate-y-6 opacity-0 group-hover:translate-y-0 group-hover:opacity-100">
                                    <div class="absolute top-[-30px] start-0 w-[80%] h-[30px] bg-primary"></div>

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
                                    <h4 class="text-[20px] lg:text-[25px] font-light text-white leading-tight w-[100%]">
                                        {{ $svcTitle }}
                                    </h4>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        @endif

    </div>
</section>
@endif
<!--//company services-->

<!--company goals-->
@if ($goalsTitle !== '' || !empty($goals))
<section id="company-goals" class="w-full py-[50px] lg:py-[100px] bg-gray text-black overflow-hidden">
    <div
        class="mx-auto w-full max-w-full px-6 sm:max-w-xl md:max-w-3xl lg:max-w-5xl xl:max-w-7xl 2xl:max-w-[1600px] flex flex-col justify-center gap-[50px] lg:gap-[80px]">

        @if ($goalsTitle !== '')
            <div class="mb-0 sm:mb-16 lg:mb-20 flex justify-center">
                <h2
                    class="text-3xl sm:text-4xl md:text-5xl lg:text-[56px] font-medium tracking-tight text-black leading-[1.12] max-w-2xl">
                    {!! nl2br(e($goalsTitle)) !!}
                </h2>
            </div>
        @endif

        @if (!empty($goals))
            <div class="relative w-full">
                <div class="overflow-hidden w-full">
                    <div id="goals-track"
                        class="flex transition-transform duration-500 ease-out will-change-transform -mx-3 sm:-mx-4 cursor-grab select-none">

                        @foreach ($goals as $goal)
                            <div class="goal-card flex-shrink-0 w-full sm:w-1/2 lg:w-1/3 px-3 sm:px-4">
                                <div
                                    class="group relative p-10 sm:p-12 lg:p-14 transition-all duration-500 ease-out cursor-pointer flex flex-col justify-start min-h-[420px] sm:min-h-[450px] bg-white text-black hover:bg-primary hover:text-white hover:shadow-xl h-full">
                                    @if ($goal['icon'])
                                        <div class="mb-10">
                                            <div class="w-16 h-16 transition-all duration-500">
                                                <img src="{{ $goal['icon'] }}" alt="{{ $goal['title'] }}"
                                                    class="w-16 h-16 object-contain transition-all duration-500 group-hover:brightness-0 group-hover:invert"
                                                    draggable="false" />
                                            </div>
                                        </div>
                                    @endif

                                    <div class="space-y-5">
                                        @if ($goal['title'] !== '')
                                            <h3
                                                class="text-[20px] sm:text-[25px] font-medium tracking-relaxed leading-snug transition-colors duration-500 text-black group-hover:text-white">
                                                {{ $goal['title'] }}
                                            </h3>
                                        @endif
                                        @if (!empty($goal['items']))
                                            <ul
                                                class="space-y-3.5 text-[18px] text-secondary font-normal transition-colors duration-500 group-hover:text-white">
                                                @foreach ($goal['items'] as $bText)
                                                    <li class="flex items-start gap-5">
                                                        <span
                                                            class="w-2 h-2 mt-2 flex-shrink-0 bg-black group-hover:bg-white transition-colors duration-500"></span>
                                                        <span>{{ $bText }}</span>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach

                    </div>
                </div>

                <div class="flex items-center gap-3.5 mt-8 sm:mt-10">
                    <button id="goals-prev" type="button" aria-label="{{ $isAr ? 'الأهداف السابقة' : 'Previous goals' }}"
                        class="w-11 h-11 sm:w-12 sm:h-12 bg-primary hover:bg-[#a68843] text-white flex items-center justify-center transition-all duration-300 shadow-sm cursor-pointer disabled:bg-primary/45 disabled:cursor-not-allowed select-none">
                        <svg class="w-4 h-4 rtl:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                            stroke-linecap="round" stroke-linejoin="round">
                            <line x1="19" y1="12" x2="5" y2="12"></line>
                            <polyline points="12 19 5 12 12 5"></polyline>
                        </svg>
                    </button>
                    <button id="goals-next" type="button" aria-label="{{ $isAr ? 'الأهداف التالية' : 'Next goals' }}"
                        class="w-11 h-11 sm:w-12 sm:h-12 bg-primary hover:bg-[#a68843] text-white flex items-center justify-center transition-all duration-300 shadow-sm cursor-pointer disabled:bg-primary/45 disabled:cursor-not-allowed select-none">
                        <svg class="w-4 h-4 rtl:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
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
<!--//company goals-->

<!--company contact-->
@if ($mapUrl !== '' || $contactEmail !== '' || $contactPhone !== '' || $contactAddress !== '' || $company->enquiry_enabled || $hasCompanySocials)
<section id="contact" class="w-full overflow-hidden bg-primary text-white">
    <div class="grid grid-cols-1 lg:grid-cols-2 min-h-[680px] lg:min-h-[780px]">

        <!-- Left Column: Interactive Google Map + Floating Contact Info Card -->
        <div
            class="relative w-full min-h-[520px] sm:min-h-[580px] lg:min-h-full flex flex-col justify-end bg-zinc-200 overflow-hidden">
            @if ($mapUrl !== '')
                <iframe src="{{ $mapUrl }}"
                    class="absolute inset-0 z-0 w-full h-full border-0"
                    style="position: absolute; inset: 0; width: 100%; height: 100%; border: 0;"
                    allow="fullscreen" loading="eager"
                    referrerpolicy="no-referrer-when-downgrade" title="{{ $companyName }} {{ $isAr ? 'خريطة الموقع' : 'Location Map' }}"></iframe>
            @endif

            @if ($contactEmail !== '' || $contactPhone !== '' || $contactAddress !== '')
                <div
                    class="relative z-10 m-5 sm:m-8 lg:m-10 xl:m-20 bg-white text-black p-7 sm:p-10 lg:p-12 shadow-2xl divide-y divide-black/15">

                    @if ($contactEmail !== '')
                        <div class="flex items-center gap-5 sm:gap-6 {{ ($contactPhone !== '' || $contactAddress !== '') ? 'pb-6 sm:pb-7' : '' }}">
                            <div
                                class="w-11 h-11 sm:w-12 sm:h-12 bg-primary text-white flex items-center justify-center flex-shrink-0 shadow-sm">
                                <svg class="w-5 h-5 stroke-current fill-none" viewBox="0 0 24 24" stroke-width="1.6"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="2" y="4" width="20" height="16" rx="2"></rect>
                                    <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path>
                                </svg>
                            </div>
                            <div>
                                <span class="block text-xs sm:text-[14px] text-secondary font-normal mb-0.5">
                                    {{ $contactEmailSub }}
                                </span>
                                <a href="mailto:{{ $contactEmail }}"
                                    class="text-[18px] lg:text-[20px] font-medium text-black hover:text-primary transition-colors duration-300">
                                    {{ $contactEmail }}
                                </a>
                            </div>
                        </div>
                    @endif

                    @if ($contactPhone !== '')
                        <div class="flex items-center gap-5 sm:gap-6 {{ $contactEmail !== '' ? 'pt-6 sm:pt-7' : '' }} {{ $contactAddress !== '' ? 'pb-6 sm:pb-7' : '' }}">
                            <div
                                class="w-11 h-11 sm:w-12 sm:h-12 bg-primary text-white flex items-center justify-center flex-shrink-0 shadow-sm">
                                <svg class="w-5 h-5 stroke-current fill-none" viewBox="0 0 24 24" stroke-width="1.6"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path
                                        d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z">
                                    </path>
                                </svg>
                            </div>
                            <div>
                                <span class="block text-xs sm:text-[14px] text-secondary font-normal mb-0.5">
                                    {{ $contactPhoneSub }}
                                </span>
                                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $contactPhone) }}" dir="ltr"
                                    class="text-[18px] lg:text-[20px] font-medium text-black hover:text-primary transition-colors duration-300">
                                    {{ $contactPhone }}
                                </a>
                            </div>
                        </div>
                    @endif

                    @if ($contactAddress !== '')
                        <div class="flex items-center gap-5 sm:gap-6 {{ ($contactEmail !== '' || $contactPhone !== '') ? 'pt-6 sm:pt-7' : '' }}">
                            <div
                                class="w-11 h-11 sm:w-12 sm:h-12 bg-primary text-white flex items-center justify-center flex-shrink-0 shadow-sm">
                                <svg class="w-5 h-5 stroke-current fill-none" viewBox="0 0 24 24" stroke-width="1.6"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                                    <circle cx="12" cy="10" r="3"></circle>
                                </svg>
                            </div>
                            <div>
                                <span class="block text-xs sm:text-[14px] text-secondary font-normal mb-0.5">
                                    {{ $contactAddressSub }}
                                </span>
                                <p class="text-[18px] lg:text-[20px] font-medium text-black">
                                    {{ $contactAddress }}
                                </p>
                            </div>
                        </div>
                    @endif

                </div>
            @endif
        </div>

        <!-- Right Column: Gold Background with Contact Form -->
        <div class="relative flex flex-col justify-center p-8 sm:p-14 md:p-16 lg:p-20 xl:px-24 overflow-hidden bg-primary">
            @if ($contactBgImg)
                <div class="absolute inset-0 z-0 pointer-events-none opacity-20 mix-blend-multiply">
                    <img src="{{ $contactBgImg }}" alt=""
                        class="w-full h-full object-cover object-bottom" />
                </div>
            @endif

            <div class="absolute inset-0 z-[1] pointer-events-none"
                style="background: linear-gradient(135deg, rgba(189, 157, 84, 0.85) 0%, rgba(168, 134, 62, 0.72) 100%);">
            </div>

            <div class="relative z-10 max-w-2xl w-full">
                @if ($formHeading !== '')
                    <h2
                        class="text-3xl sm:text-4xl md:text-5xl lg:text-[56px] font-medium tracking-tight text-white leading-[1.12] mb-10 sm:mb-12">
                        {!! nl2br(e($formHeading)) !!}
                    </h2>
                @endif

                @if (session('success'))
                    <div class="mb-6 p-4 bg-white/15 border border-white/40 text-white text-sm">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-6 p-4 bg-black/25 border border-white/40 text-white text-sm space-y-1">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <div id="enquiry-feedback" class="hidden mb-6 p-4 border border-white/40 text-[#007e00] bg-white text-sm" role="status" aria-live="polite"></div>

                @if ($company->enquiry_enabled)
                    <form id="company-enquiry-form" action="{{ route('subsidiaries.enquire', $company->slug) }}" method="POST" class="space-y-8" novalidate>
                        @csrf
                        <input type="text" name="website_confirmation" value="" class="hidden" tabindex="-1" autocomplete="off" />

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-8 gap-y-8">
                            <div>
                                <input type="text" name="name" value="{{ old('name') }}"
                                    placeholder="{{ frontend_label('name', 'Name', $locale) }}" required
                                    class="w-full bg-transparent border-b border-white/40 focus:border-white text-white placeholder-white/85 py-3 text-[15px] sm:text-[16px] font-normal focus:outline-none transition-colors duration-300" />
                            </div>
                            <div>
                                <input type="email" name="email" value="{{ old('email') }}"
                                    placeholder="{{ frontend_label('email', 'Email', $locale) }}" required
                                    class="w-full bg-transparent border-b border-white/40 focus:border-white text-white placeholder-white/85 py-3 text-[15px] sm:text-[16px] font-normal focus:outline-none transition-colors duration-300" />
                            </div>
                            <div>
                                <input type="tel" name="phone" value="{{ old('phone') }}"
                                    placeholder="{{ frontend_label('phone', 'Phone', $locale) }}"
                                    class="w-full bg-transparent border-b border-white/40 focus:border-white text-white placeholder-white/85 py-3 text-[15px] sm:text-[16px] font-normal focus:outline-none transition-colors duration-300" />
                            </div>
                            <div>
                                <input type="text" name="subject" value="{{ old('subject') }}"
                                    placeholder="{{ frontend_label('subject', 'Subject', $locale) }}"
                                    class="w-full bg-transparent border-b border-white/40 focus:border-white text-white placeholder-white/85 py-3 text-[15px] sm:text-[16px] font-normal focus:outline-none transition-colors duration-300" />
                            </div>
                            <div class="sm:col-span-2">
                                <textarea name="message" rows="2"
                                    placeholder="{{ frontend_label('message', 'Message', $locale) }}" required
                                    class="w-full bg-transparent border-b border-white/40 focus:border-white text-white placeholder-white/85 py-3 text-[15px] sm:text-[16px] font-normal focus:outline-none transition-colors duration-300 resize-none">{{ old('message') }}</textarea>
                            </div>
                        </div>

                        <div class="pt-2">
                            <button id="enquiry-submit-btn" type="submit"
                                class="px-9 py-4 bg-white hover:bg-black text-black hover:text-white text-xs sm:text-[13px] font-semibold uppercase tracking-[0.5px] transition-all duration-300 shadow-md cursor-pointer disabled:opacity-60 disabled:cursor-not-allowed">
                                {{ $formBtnText }}
                            </button>
                        </div>
                    </form>
                @endif

                @if ($hasCompanySocials)
                    <div class="mt-14 sm:mt-16 space-y-3">
                        <span
                            class="text-[12px] sm:text-[13px] font-medium tracking-wider uppercase text-white/90 block">
                            {{ $socialHeading }}
                        </span>
                        <div class="flex items-center gap-2.5">
                            @if ($companySocials['instagram'] !== '')
                                <a href="{{ $companySocials['instagram'] }}" aria-label="{{ frontend_label('instagram', 'Instagram', $locale) }}" target="_blank" rel="noopener noreferrer"
                                    class="w-8 h-8 rounded-full bg-white hover:bg-black text-primary hover:text-white flex items-center justify-center transition-colors duration-300 text-xs shadow-sm">
                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                                        <path
                                            d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z" />
                                    </svg>
                                </a>
                            @endif

                            @if ($companySocials['linkedin'] !== '')
                                <a href="{{ $companySocials['linkedin'] }}" aria-label="{{ frontend_label('linkedin', 'LinkedIn', $locale) }}" target="_blank" rel="noopener noreferrer"
                                    class="w-8 h-8 rounded-full bg-white hover:bg-black text-primary hover:text-white flex items-center justify-center transition-colors duration-300 text-xs shadow-sm">
                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                                        <path
                                            d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z" />
                                    </svg>
                                </a>
                            @endif

                            @if ($companySocials['facebook'] !== '')
                                <a href="{{ $companySocials['facebook'] }}" aria-label="{{ frontend_label('facebook', 'Facebook', $locale) }}" target="_blank" rel="noopener noreferrer"
                                    class="w-8 h-8 rounded-full bg-white hover:bg-black text-primary hover:text-white flex items-center justify-center transition-colors duration-300 text-xs shadow-sm">
                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                                        <path
                                            d="M9 8h-3v4h3v12h5v-12h3.642l.358-4h-4v-1.667c0-.955.192-1.333 1.115-1.333h2.885v-5h-3.808c-3.596 0-5.192 1.583-5.192 4.615v3.385z" />
                                    </svg>
                                </a>
                            @endif

                            @if ($companySocials['twitter'] !== '')
                                <a href="{{ $companySocials['twitter'] }}" aria-label="{{ frontend_label('twitter', 'X (Twitter)', $locale) }}" target="_blank" rel="noopener noreferrer"
                                    class="w-8 h-8 rounded-full bg-white hover:bg-black text-primary hover:text-white flex items-center justify-center transition-colors duration-300 text-xs shadow-sm">
                                    <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24">
                                        <path
                                            d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z" />
                                    </svg>
                                </a>
                            @endif
                        </div>
                    </div>
                @endif

            </div>
        </div>

    </div>
</section>
@endif
<!--//company contact-->

<!--faq-->
@include('frontend.partials.faq_section', ['faqs' => $faqs, 'faqTitle' => $faqTitle, 'locale' => $locale])
<!--//faq-->
@endsection

@push('scripts')
@if ($company->enquiry_enabled)
    <script src="{{ asset('assets/js/jquery-3.6.1.min.js') }}"></script>
    <script src="{{ asset('assets/js/jquery.validate.min.js') }}"></script>
    <script>
        (function () {
            function initCompanyEnquiryForm() {
                var $ = window.jQuery;
                if (!$ || !$.fn || !$.fn.validate) return;

                var $form = $('#company-enquiry-form');
                if (!$form.length || $form.data('validator')) return;

            var $feedback = $('#enquiry-feedback');
            var $submitBtn = $('#enquiry-submit-btn');
            var defaultBtnText = $.trim($submitBtn.text());
            var sendingText = @json($isAr ? 'جاري الإرسال...' : 'SENDING...');
            var fallbackErrorText = @json($isAr ? 'حدث خطأ أثناء إرسال الاستفسار. يرجى المحاولة مرة أخرى.' : 'Something went wrong while sending your enquiry. Please try again.');

            function showFeedback(message, isError) {
                $feedback
                    .removeClass('hidden bg-white/15 bg-black/25')
                    .addClass(isError ? 'bg-black/25' : 'bg-white/15')
                    .html(message);
            }

            $form.validate({
                errorElement: 'span',
                errorClass: 'enquiry-error',
                errorPlacement: function (error, element) {
                    error.addClass('block text-xs text-red mt-1.5 font-medium');
                    error.insertAfter(element);
                },
                rules: {
                    name: {
                        required: true,
                        minlength: 2,
                        maxlength: 150
                    },
                    email: {
                        required: true,
                        email: true,
                        maxlength: 255
                    },
                    phone: {
                        maxlength: 40
                    },
                    subject: {
                        maxlength: 255
                    },
                    message: {
                        required: true,
                        minlength: 5,
                        maxlength: 5000
                    }
                },
                messages: {
                    name: {
                        required: @json($isAr ? 'يرجى إدخال الاسم.' : 'Please enter your name.'),
                        minlength: @json($isAr ? 'يجب أن لا يقل الاسم عن حرفين.' : 'Name must be at least 2 characters.'),
                        maxlength: @json($isAr ? 'يجب ألا يتجاوز الاسم 150 حرفاً.' : 'Name cannot exceed 150 characters.')
                    },
                    email: {
                        required: @json($isAr ? 'يرجى إدخال البريد الإلكتروني.' : 'Please enter your email address.'),
                        email: @json($isAr ? 'يرجى إدخال بريد إلكتروني صحيح.' : 'Please enter a valid email address.'),
                        maxlength: @json($isAr ? 'يجب ألا يتجاوز البريد الإلكتروني 255 حرفاً.' : 'Email cannot exceed 255 characters.')
                    },
                    phone: {
                        maxlength: @json($isAr ? 'يجب ألا يتجاوز رقم الهاتف 40 حرفاً.' : 'Phone cannot exceed 40 characters.')
                    },
                    subject: {
                        maxlength: @json($isAr ? 'يجب ألا يتجاوز الموضوع 255 حرفاً.' : 'Subject cannot exceed 255 characters.')
                    },
                    message: {
                        required: @json($isAr ? 'يرجى كتابة رسالتك.' : 'Please enter your message.'),
                        minlength: @json($isAr ? 'يجب أن لا تقل الرسالة عن 5 أحرف.' : 'Message must be at least 5 characters.'),
                        maxlength: @json($isAr ? 'يجب ألا تتجاوز الرسالة 5000 حرف.' : 'Message cannot exceed 5000 characters.')
                    }
                },
                highlight: function (element) {
                    $(element).removeClass('border-white/40').addClass('border-white');
                },
                unhighlight: function (element) {
                    $(element).removeClass('border-white').addClass('border-white/40');
                },
                submitHandler: function (form) {
                    $feedback.addClass('hidden').empty();
                    $submitBtn.prop('disabled', true).text(sendingText);

                    $.ajax({
                        url: $form.attr('action'),
                        method: 'POST',
                        data: $form.serialize(),
                        dataType: 'json',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    }).done(function (res) {
                        showFeedback($('<div>').text(res.message || '').html(), false);
                        form.reset();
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
                document.addEventListener('DOMContentLoaded', initCompanyEnquiryForm);
            } else {
                initCompanyEnquiryForm();
            }
        })();
    </script>
@endif
@endpush
