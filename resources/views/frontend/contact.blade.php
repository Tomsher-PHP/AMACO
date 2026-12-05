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

    $normalizeMapUrl = function (?string $raw): string {
        $raw = trim((string) $raw);
        if ($raw === '') {
            return '';
        }
        if (preg_match('/<iframe[^>]+src=["\']([^"\']+)["\']/i', $raw, $m)) {
            $raw = html_entity_decode(trim($m[1]), ENT_QUOTES, 'UTF-8');
        }
        if (str_contains($raw, '123456789') || str_contains($raw, '1700000000000')) {
            if (preg_match('/!2d(-?\d+(?:\.\d+)?)!3d(-?\d+(?:\.\d+)?)/', $raw, $pbCoords)) {
                return 'https://maps.google.com/maps?q=' . $pbCoords[2] . ',' . $pbCoords[1] . '&z=14&output=embed';
            }
            return 'https://maps.google.com/maps?q=Dubai+UAE&z=12&output=embed';
        }
        if (str_contains($raw, '/maps/embed') || str_contains($raw, 'output=embed')) {
            return $raw;
        }
        if (preg_match('/@(-?\d+(?:\.\d+)?),(-?\d+(?:\.\d+)?)/', $raw, $coords)) {
            return 'https://maps.google.com/maps?q=' . $coords[1] . ',' . $coords[2] . '&z=15&output=embed';
        }
        if (preg_match('/[?&](?:q|query)=([^&]+)/', $raw, $qMatch)) {
            return 'https://maps.google.com/maps?q=' . $qMatch[1] . '&output=embed';
        }
        if (str_contains($raw, 'google.com/maps') || str_contains($raw, 'maps.google.com')) {
            $separator = str_contains($raw, '?') ? '&' : '?';
            return $raw . $separator . 'output=embed';
        }
        return $raw;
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
        : frontend_label('contact_us', 'Contact Us', $locale);

    // 2. FORM & MAP
    $formSubtitle = $getText('form_subtitle');
    $formTitle = $getText('form_title');
    $formDesc = $getText('form_description');
    $formBtnText = $getText('form_button_text') ?: ($isAr ? 'إرسال النموذج' : 'SUBMIT FORM');
    $mapUrl = $normalizeMapUrl($settings['map_iframe'] ?? ($settings['google_map_url'] ?? ''));

    // 3. INFO & LOCATIONS
    $infoTitle = $getText('info_title');
    $infoDesc = $getText('info_description');

    $generalEmailSub = $getText('general_email_subtitle');
    $generalEmailTitle = $getText('general_email_title');
    $generalEmail = trim((string) ($settings['general_email'] ?? ''));

    $salesEmailSub = $getText('sales_email_subtitle');
    $salesEmailTitle = $getText('sales_email_title');
    $salesEmail = trim((string) ($settings['sales_email'] ?? ''));

    $phoneSub = $getText('phone_subtitle');
    $phoneTitle = $getText('phone_title');
    $phoneNumber = trim((string) ($settings['phone_number'] ?? ''));

    $rawLocations = is_array($settings['contact_locations'] ?? null) ? $settings['contact_locations'] : [];
    $locations = [];
    foreach ($rawLocations as $loc) {
        $lTitle = ($isAr && !empty($loc['ar_title'])) ? trim((string) $loc['ar_title']) : trim((string) ($loc['title'] ?? ''));
        $lAddress = ($isAr && !empty($loc['ar_address'])) ? trim((string) $loc['ar_address']) : trim((string) ($loc['address'] ?? ''));
        $lEmail = trim((string) ($loc['email'] ?? ''));
        $lPhone = trim((string) ($loc['phone'] ?? ''));
        $lImg = $resolveAsset($loc['image'] ?? null);
        $lMap = trim((string) ($loc['map_url'] ?? ''));
        if ($lTitle !== '' || $lAddress !== '' || $lEmail !== '' || $lPhone !== '' || $lImg) {
            $locations[] = [
                'title' => $lTitle,
                'address' => $lAddress,
                'email' => $lEmail,
                'phone' => $lPhone,
                'image' => $lImg,
                'map_url' => $lMap,
            ];
        }
    }
@endphp

<!--inner banner-->
@if ($bannerTitle !== '' || $formSubtitle !== '' || $bannerDesktopImg)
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

    @if ($formSubtitle !== '')
        <div
            class="bg-white absolute start-0 w-fit lg:w-1/2 p-[30px] ps-0 lg:ps-[50px] bottom-0 z-10 flex flex-row justify-between">
            <div
                class="mx-auto w-full max-w-full px-6 sm:max-w-xl md:max-w-3xl lg:max-w-5xl xl:max-w-7xl 2xl:max-w-[1600px] flex flex-col justify-center gap-[50px] lg:gap-[80px]">
                <span class="text-black text-[15px] font-medium tracking-[0.5px] uppercase">{{ $formSubtitle }}</span>
            </div>
            <img src="data:image/svg+xml,%3csvg%20width='30'%20height='30'%20viewBox='0%200%2030%2030'%20fill='none'%20xmlns='http://www.w3.org/2000/svg'%3e%3crect%20width='30'%20height='30'%20fill='%23BD9D54'/%3e%3cpath%20d='M20%2012.5L15%2017.5L10%2012.5'%20stroke-width='1.5'%20stroke-linecap='round'%20stroke-linejoin='round'%20stroke='white'/%3e%3c/svg%3e"
                alt="" class="w-[20px]" />
        </div>
    @endif

</section>
@endif
<!--//inner banner-->

<!--contact-form-map-section-->
<section class="relative z-10 w-full bg-white overflow-hidden">
    <div class="grid grid-cols-1 lg:grid-cols-2 min-h-[750px] lg:min-h-[880px]">

        <!-- Left Column: Content & Contact Form -->
        <div
            class="flex flex-col justify-center py-[50px] lg:py-[100px] px-6 sm:px-12 lg:ps-[max(3rem,calc((100vw-1600px)/3+3rem))] lg:pe-16 xl:pe-24">
            <div class="w-full space-y-10">

                @if ($formTitle !== '' || $formDesc !== '')
                    <div class="space-y-6">
                        @if ($formTitle !== '')
                            <h2
                                class="text-3xl sm:text-4xl md:text-5xl lg:text-[56px] font-medium tracking-tight text-black leading-[1.12]">
                                {!! nl2br(e($formTitle)) !!}
                            </h2>
                        @endif
                        @if ($formDesc !== '')
                            <p class="text-[18px] lg:text-[20px] text-secondary font-normal leading-relaxed">
                                {!! nl2br(e($formDesc)) !!}
                            </p>
                        @endif
                    </div>
                @endif

                <div id="contact-feedback" class="hidden p-4 border text-sm" role="status" aria-live="polite"></div>

                @if (session('success'))
                    <div class="p-4 bg-primary/10 border border-primary text-black text-sm">
                        {{ session('success') }}
                    </div>
                @endif

                <form id="contact-us-form" action="{{ route('contact.submit') }}" method="POST"
                    class="space-y-4 sm:space-y-5" novalidate>
                    @csrf

                    <!-- Row 1: Name & Email -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5">
                        <div>
                            <input type="text" name="name"
                                placeholder="{{ frontend_label('name', 'Name', $locale) }}" required
                                class="w-full h-[58px] px-5 bg-gray text-black placeholder-secondary text-[15px] font-normal focus:outline-none focus:ring-1 focus:ring-primary transition-all duration-300" />
                        </div>
                        <div>
                            <input type="email" name="email"
                                placeholder="{{ frontend_label('email', 'Email', $locale) }}" required
                                class="w-full h-[58px] px-5 bg-gray text-black placeholder-secondary text-[15px] font-normal focus:outline-none focus:ring-1 focus:ring-primary transition-all duration-300" />
                        </div>
                    </div>

                    <!-- Row 2: Phone & Subject -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5">
                        <div>
                            <input type="tel" name="phone"
                                placeholder="{{ frontend_label('phone', 'Phone', $locale) }}" required
                                class="w-full h-[58px] px-5 bg-gray text-black placeholder-secondary text-[15px] font-normal focus:outline-none focus:ring-1 focus:ring-primary transition-all duration-300" />
                        </div>
                        <div>
                            <input type="text" name="subject"
                                placeholder="{{ frontend_label('subject', 'Subject', $locale) }}" required
                                class="w-full h-[58px] px-5 bg-gray text-black placeholder-secondary text-[15px] font-normal focus:outline-none focus:ring-1 focus:ring-primary transition-all duration-300" />
                        </div>
                    </div>

                    <!-- Row 3: Message -->
                    <div>
                        <textarea name="message" rows="4"
                            placeholder="{{ frontend_label('message', 'Message', $locale) }}" required
                            class="w-full p-5 bg-gray text-black placeholder-secondary text-[15px] font-normal focus:outline-none focus:ring-1 focus:ring-primary transition-all duration-300 resize-none"></textarea>
                    </div>

                    <!-- Submit Button -->
                    <div class="pt-3">
                        <button id="contact-submit-btn" type="submit"
                            class="inline-flex items-center justify-center bg-primary text-white text-[15px] font-normal uppercase tracking-wider px-9 h-[54px] transition-colors duration-300 hover:bg-black cursor-pointer disabled:opacity-60 disabled:cursor-not-allowed">
                            {{ $formBtnText }}
                        </button>
                    </div>

                </form>

            </div>
        </div>

        <!-- Right Column: Full-Bleed Map -->
        <div class="relative w-full min-h-[450px] lg:min-h-full bg-gray overflow-hidden">
            @if ($mapUrl !== '')
                <iframe title="{{ $breadcrumbTitle }}" src="{{ $mapUrl }}"
                    class="absolute inset-0 z-0 w-full h-full border-0"
                    style="position: absolute; inset: 0; width: 100%; height: 100%; border: 0;"
                    allow="fullscreen" loading="eager" referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            @endif
        </div>

    </div>
</section>
<!--//contact-form-map-section-->

<!--address listing-->
@if ($infoTitle !== '' || $infoDesc !== '' || $generalEmail !== '' || $salesEmail !== '' || $phoneNumber !== '' || !empty($locations))
<section class="relative z-10 w-full py-[50px] lg:py-[100px] bg-gray">
    <div
        class="mx-auto w-full max-w-full px-6 sm:max-w-xl md:max-w-3xl lg:max-w-5xl xl:max-w-7xl 2xl:max-w-[1600px] flex flex-col justify-center gap-[50px] lg:gap-[80px]">

        @if ($infoTitle !== '' || $infoDesc !== '')
            <div class="w-full flex justify-center">
                <div class="max-w-2xl space-y-6">
                    @if ($infoTitle !== '')
                        <h2
                            class="text-3xl sm:text-4xl md:text-5xl lg:text-[56px] font-medium tracking-tight text-black leading-[1.12]">
                            {!! nl2br(e($infoTitle)) !!}
                        </h2>
                    @endif
                    @if ($infoDesc !== '')
                        <p class="text-[18px] lg:text-[20px] text-secondary font-normal leading-relaxed">
                            {!! nl2br(e($infoDesc)) !!}
                        </p>
                    @endif
                </div>
            </div>
        @endif

        @if ($generalEmail !== '' || $salesEmail !== '' || $phoneNumber !== '')
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8">
                @if ($generalEmail !== '')
                    <div class="bg-white p-8 sm:p-10 flex flex-col justify-between">
                        <div class="flex items-center gap-4 pb-6 border-b border-black/10">
                            <div class="w-12 h-12 bg-primary text-white shrink-0 flex items-center justify-center">
                                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="2" y="4" width="20" height="16" rx="2"></rect>
                                    <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path>
                                </svg>
                            </div>
                            <div class="space-y-0.5">
                                @if ($generalEmailSub !== '')
                                    <p class="text-[13px] text-secondary font-normal">{{ $generalEmailSub }}</p>
                                @endif
                                @if ($generalEmailTitle !== '')
                                    <h4 class="text-[16px] sm:text-[18px] font-medium text-black">{{ $generalEmailTitle }}</h4>
                                @endif
                            </div>
                        </div>
                        <div class="pt-6">
                            <a href="mailto:{{ $generalEmail }}"
                                class="text-[16px] sm:text-[18px] font-normal text-black hover:text-primary transition-colors duration-300">
                                {{ $generalEmail }}
                            </a>
                        </div>
                    </div>
                @endif

                @if ($salesEmail !== '')
                    <div class="bg-white p-8 sm:p-10 flex flex-col justify-between">
                        <div class="flex items-center gap-4 pb-6 border-b border-black/10">
                            <div class="w-12 h-12 bg-primary text-white shrink-0 flex items-center justify-center">
                                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                    <rect x="2" y="4" width="20" height="16" rx="2"></rect>
                                    <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path>
                                </svg>
                            </div>
                            <div class="space-y-0.5">
                                @if ($salesEmailSub !== '')
                                    <p class="text-[13px] text-secondary font-normal">{{ $salesEmailSub }}</p>
                                @endif
                                @if ($salesEmailTitle !== '')
                                    <h4 class="text-[16px] sm:text-[18px] font-medium text-black">{{ $salesEmailTitle }}</h4>
                                @endif
                            </div>
                        </div>
                        <div class="pt-6">
                            <a href="mailto:{{ $salesEmail }}"
                                class="text-[16px] sm:text-[18px] font-normal text-black hover:text-primary transition-colors duration-300">
                                {{ $salesEmail }}
                            </a>
                        </div>
                    </div>
                @endif

                @if ($phoneNumber !== '')
                    <div class="bg-white p-8 sm:p-10 flex flex-col justify-between">
                        <div class="flex items-center gap-4 pb-6 border-b border-black/10">
                            <div class="w-12 h-12 bg-primary text-white shrink-0 flex items-center justify-center">
                                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path
                                        d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z">
                                    </path>
                                </svg>
                            </div>
                            <div class="space-y-0.5">
                                @if ($phoneSub !== '')
                                    <p class="text-[13px] text-secondary font-normal">{{ $phoneSub }}</p>
                                @endif
                                @if ($phoneTitle !== '')
                                    <h4 class="text-[16px] sm:text-[18px] font-medium text-black">{{ $phoneTitle }}</h4>
                                @endif
                            </div>
                        </div>
                        <div class="pt-6">
                            <a href="tel:{{ preg_replace('/[^0-9+]/', '', $phoneNumber) }}" dir="ltr"
                                class="text-[16px] sm:text-[18px] font-normal text-black hover:text-primary transition-colors duration-300">
                                {{ $phoneNumber }}
                            </a>
                        </div>
                    </div>
                @endif
            </div>
        @endif

        @if (!empty($locations))
            <div class="flex flex-col gap-8 lg:gap-10">
                @foreach ($locations as $loc)
                    <div class="bg-white grid grid-cols-1 lg:grid-cols-12 overflow-hidden">
                        @if ($loc['image'])
                            <div class="lg:col-span-6 relative min-h-[320px] sm:min-h-[420px] lg:min-h-[500px] overflow-hidden bg-gray">
                                <img src="{{ $loc['image'] }}" alt="{{ $loc['title'] }}"
                                    class="absolute inset-0 w-full h-full object-cover object-center" />
                            </div>
                        @endif

                        <div class="{{ $loc['image'] ? 'lg:col-span-6' : 'lg:col-span-12' }} p-8 sm:p-12 lg:p-16 xl:p-20 flex flex-col justify-center">
                            @if ($loc['title'] !== '')
                                <h3
                                    class="text-[24px] sm:text-[28px] lg:text-[32px] font-medium text-black leading-snug mb-8 lg:mb-10 max-w-md">
                                    {{ $loc['title'] }}
                                </h3>
                            @endif

                            <div class="flex flex-col divide-y divide-black/10">
                                @if ($loc['email'] !== '')
                                    <div class="flex items-start gap-4 py-5 first:pt-0">
                                        <div class="w-9 h-9 bg-primary text-white shrink-0 flex items-center justify-center mt-0.5">
                                            <svg class="w-4 h-4 rtl:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                                <rect x="2" y="4" width="20" height="16" rx="2"></rect>
                                                <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path>
                                            </svg>
                                        </div>
                                        <div class="space-y-0.5">
                                            <p class="text-[12px] text-secondary font-normal">{{ $isAr ? 'راسلنا عبر البريد الإلكتروني' : 'Please mail us at' }}</p>
                                            <a href="mailto:{{ $loc['email'] }}"
                                                class="text-[16px] sm:text-[18px] font-normal text-black hover:text-primary transition-colors duration-300 block">
                                                {{ $loc['email'] }}
                                            </a>
                                        </div>
                                    </div>
                                @endif

                                @if ($loc['phone'] !== '')
                                    <div class="flex items-start gap-4 py-5 first:pt-0">
                                        <div class="w-9 h-9 bg-primary text-white shrink-0 flex items-center justify-center mt-0.5">
                                            <svg class="w-4 h-4 rtl:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                                <path
                                                    d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z">
                                                </path>
                                            </svg>
                                        </div>
                                        <div class="space-y-0.5">
                                            <p class="text-[12px] text-secondary font-normal">{{ $isAr ? 'اتصل بنا على' : 'Call us at' }}</p>
                                            <a href="tel:{{ preg_replace('/[^0-9+]/', '', $loc['phone']) }}" dir="ltr"
                                                class="text-[16px] sm:text-[18px] font-normal text-black hover:text-primary transition-colors duration-300 block">
                                                {{ $loc['phone'] }}
                                            </a>
                                        </div>
                                    </div>
                                @endif

                                @if ($loc['address'] !== '')
                                    <div class="flex items-start gap-4 py-5 first:pt-0 last:pb-0">
                                        <div class="w-9 h-9 bg-primary text-white shrink-0 flex items-center justify-center mt-0.5">
                                            <svg class="w-4 h-4 rtl:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                                                <circle cx="12" cy="10" r="3"></circle>
                                            </svg>
                                        </div>
                                        <div class="space-y-0.5">
                                            <p class="text-[12px] text-secondary font-normal">{{ $isAr ? 'العنوان' : 'Address' }}</p>
                                            @if ($loc['map_url'] !== '')
                                                <a href="{{ $loc['map_url'] }}" target="_blank" rel="noopener noreferrer"
                                                    class="text-[16px] sm:text-[18px] font-normal text-black hover:text-primary transition-colors duration-300 leading-relaxed max-w-md block">
                                                    {{ $loc['address'] }}
                                                </a>
                                            @else
                                                <p class="text-[16px] sm:text-[18px] font-normal text-black leading-relaxed max-w-md">
                                                    {{ $loc['address'] }}
                                                </p>
                                            @endif
                                        </div>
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
<!--//address listing-->
@endsection

@push('scripts')
    <script src="{{ asset('assets/js/jquery-3.6.1.min.js') }}"></script>
    <script src="{{ asset('assets/js/jquery.validate.min.js') }}"></script>
    <script>
        (function () {
            function initContactForm() {
                var $ = window.jQuery;
                if (!$ || !$.fn || !$.fn.validate) return;

                var $form = $('#contact-us-form');
                if (!$form.length || $form.data('validator')) return;

                var $feedback = $('#contact-feedback');
                var $submitBtn = $('#contact-submit-btn');
                var defaultBtnText = $.trim($submitBtn.text());
                var sendingText = {!! json_encode($isAr ? 'جاري الإرسال...' : 'SENDING...') !!};
                var fallbackErrorText = {!! json_encode($isAr ? 'حدث خطأ أثناء إرسال الرسالة. يرجى المحاولة مرة أخرى.' : 'Something went wrong while sending your message. Please try again.') !!};

                function showFeedback(message, isError) {
                    $feedback
                        .removeClass('hidden bg-primary/10 border-primary text-black bg-red-50 border-red-300 text-red-700')
                        .addClass(isError ? 'bg-red-50 border-red-300 text-red-700' : 'bg-primary/10 border-primary text-black')
                        .html(message);
                }

                $form.validate({
                    errorElement: 'span',
                    errorClass: 'contact-error',
                    errorPlacement: function (error, element) {
                        error.addClass('block text-xs text-red-600 mt-1.5 font-medium');
                        error.insertAfter(element);
                    },
                    rules: {
                        name: {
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
                            minlength: 6,
                            maxlength: 40
                        },
                        subject: {
                            required: true,
                            minlength: 2,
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
                            required: {!! json_encode($isAr ? 'يرجى إدخال الاسم.' : 'Please enter your name.') !!},
                            minlength: {!! json_encode($isAr ? 'يجب أن لا يقل الاسم عن حرفين.' : 'Name must be at least 2 characters.') !!}
                        },
                        email: {
                            required: {!! json_encode($isAr ? 'يرجى إدخال البريد الإلكتروني.' : 'Please enter your email address.') !!},
                            email: {!! json_encode($isAr ? 'يرجى إدخال بريد إلكتروني صحيح.' : 'Please enter a valid email address.') !!}
                        },
                        phone: {
                            required: {!! json_encode($isAr ? 'يرجى إدخال رقم الهاتف.' : 'Please enter your phone number.') !!},
                            minlength: {!! json_encode($isAr ? 'يرجى إدخال رقم هاتف صحيح.' : 'Please enter a valid phone number.') !!}
                        },
                        subject: {
                            required: {!! json_encode($isAr ? 'يرجى إدخال الموضوع.' : 'Please enter a subject.') !!},
                            minlength: {!! json_encode($isAr ? 'يجب أن لا يقل الموضوع عن حرفين.' : 'Subject must be at least 2 characters.') !!}
                        },
                        message: {
                            required: {!! json_encode($isAr ? 'يرجى كتابة رسالتك.' : 'Please enter your message.') !!},
                            minlength: {!! json_encode($isAr ? 'يجب أن لا تقل الرسالة عن 5 أحرف.' : 'Message must be at least 5 characters.') !!}
                        }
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
                document.addEventListener('DOMContentLoaded', initContactForm);
            } else {
                initContactForm();
            }
        })();
    </script>
@endpush
