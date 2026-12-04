@php
    $locale = app()->getLocale() ?: (function_exists('getActiveLanguage') ? getActiveLanguage() : 'en');
    $isAr = in_array(strtolower($locale), ['ar', 'ae'], true);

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

    $ctaTitle = get_setting('footer_cta_title', '', $locale);
    $ctaDesc = get_setting('footer_cta_description', '', $locale);
    $ctaBtnText = get_setting('footer_cta_btn_text', '', $locale);
    $ctaBtnUrl = get_setting('footer_cta_btn_url', '');
    if (is_string($ctaBtnUrl) && $ctaBtnUrl !== '' && !str_starts_with($ctaBtnUrl, 'http') && !str_starts_with($ctaBtnUrl, '#')) {
        $ctaBtnUrl = url($ctaBtnUrl);
    }

    $footerLogo = $resolveAsset(get_setting('footer_logo'));
    $socialTitle = get_setting('footer_social_title', '', $locale);

    $companiesTitle = get_setting('footer_companies_title', '', $locale);
    $compLabels = json_decode((string) get_setting('footer_companies_labels', '[]', $locale), true);
    if (!is_array($compLabels)) {
        $compLabels = [];
    }
    $compLinks = json_decode((string) get_setting('footer_companies_links', '[]'), true);
    if (!is_array($compLinks)) {
        $compLinks = [];
    }

    $usefulTitle = get_setting('footer_useful_links_title', '', $locale);
    $usefulLabels = json_decode((string) get_setting('footer_useful_links_labels', '[]', $locale), true);
    if (!is_array($usefulLabels)) {
        $usefulLabels = [];
    }
    $usefulUrls = json_decode((string) get_setting('footer_useful_links_urls', '[]'), true);
    if (!is_array($usefulUrls)) {
        $usefulUrls = [];
    }

    $reachTitle = get_setting('footer_reach_title', '', $locale);
    $officeAddress = get_setting('footer_office_address', '', $locale);
    $officePhone = get_setting('footer_office_phone', '');
    $officeEmails = array_values(array_filter(array_map('trim', explode(',', (string) get_setting('footer_office_email', '')))));

    $factoryTitle = get_setting('footer_factory_title', '', $locale);
    $factoryAddress = get_setting('footer_factory_address', '', $locale);
    $factoryPhone = get_setting('footer_factory_phone', '');
    $factoryEmails = array_values(array_filter(array_map('trim', explode(',', (string) get_setting('footer_factory_email', '')))));

    $copyrightRaw = (string) get_setting('frontend_copyright_text', '', $locale);
    if ($copyrightRaw === '') {
        $copyrightRaw = frontend_label('footer_copyright', '', $locale);
    }
    $copyrightText = str_replace('{{year}}', date('Y'), $copyrightRaw);
    $designedByText = get_setting('footer_designed_by_text', '', $locale);
    $designedByUrl = get_setting('footer_designed_by_url', '');

    $socials = [
        'instagram' => get_setting('instagram_link', ''),
        'linkedin'  => get_setting('linkedin_link', ''),
        'facebook'  => get_setting('facebook_link', ''),
        'twitter'   => get_setting('twitter_link', ''),
    ];
    $hasAnySocial = collect($socials)->filter()->isNotEmpty();
@endphp

<!-- Footer Partial -->
<footer class="relative w-full overflow-hidden bg-primary text-white px-[30px]">

    <div class="absolute inset-0 overflow-hidden pointer-events-none z-0">
        <iframe src="https://player.vimeo.com/video/1245347802?background=1&autoplay=1&loop=1&byline=0&title=0&muted=1"
        class="absolute scale-300 lg:scale-200 top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[300vw] h-[300vh] min-w-full min-h-full pointer-events-none opacity-80"
        style="width: max(100vw, 177.78vh); height: max(100vh, 56.25vw);" frameborder="0" allow="autoplay; fullscreen"
        allowfullscreen title="Footer Background Video"></iframe>
    </div>

    <!-- Foreground Content -->
    <div class="relative z-10 w-full">

        <!-- Top CTA Section -->
        @if (!empty($ctaTitle) || !empty($ctaDesc) || !empty($ctaBtnText))
            <div
                class="mx-auto w-full max-w-full px-0 sm:max-w-xl md:max-w-3xl lg:max-w-5xl xl:max-w-7xl 2xl:max-w-[1600px] py-[50px] lg:py-[100px] flex justify-center">
                <div class="max-w-2xl space-y-6">
                    @if (!empty($ctaTitle))
                        <h2
                            class="text-3xl sm:text-4xl md:text-5xl lg:text-[56px] font-medium tracking-tight text-white leading-[1.12] max-w-2xl">
                            {{ $ctaTitle }}
                        </h2>
                    @endif
                    @if (!empty($ctaDesc))
                        <p class="text-[18px] lg:text-[20px] text-white font-normal leading-relaxed">
                            {{ $ctaDesc }}
                        </p>
                    @endif
                    @if (!empty($ctaBtnText))
                        <div class="pt-2">
                            <a href="{{ $ctaBtnUrl ?: '#' }}"
                                class="inline-flex items-center gap-3 px-8 py-4 bg-white text-zinc-900 text-xs sm:text-sm font-semibold tracking-wider uppercase transition-all duration-300 group hover:bg-primary hover:text-white shadow-lg group">
                                <span>{{ $ctaBtnText }}</span>
                                <span class="text-xs transition-transform duration-300 group-hover:translate-x-1 rtl:group-hover:-translate-x-1">
                                    <svg class="rtl:rotate-180" width="7" height="12" viewBox="0 0 7 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M0.75 0.75L5.75 5.75L0.75 10.75" stroke-width="1.5" stroke-linecap="round"
                                            stroke-linejoin="round" stroke="var(--color-primary)" class="group-hover:stroke-white"></path>
                                    </svg>
                                </span>
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        @endif

        <!-- White Bottom Footer Bar -->
        <div class="w-full bg-white text-black pt-16 sm:pt-20 pb-10 mb-[30px] {{ (empty($ctaTitle) && empty($ctaDesc) && empty($ctaBtnText)) ? 'mt-[30px]' : '' }}">
            <div
                class="mx-auto w-full max-w-full px-6 sm:max-w-xl md:max-w-3xl lg:max-w-5xl xl:max-w-7xl 2xl:max-w-[1600px] flex flex-col justify-center">

                <!-- Main Footer Links -->
                <div class="flex flex-col lg:flex-row items-start justify-between gap-8 lg:gap-10 border-b border-zinc-200">

                    <!-- Col 1: Brand Logo & Social Icons -->
                    <div
                        class="w-full flex flex-col justify-between h-[-webkit-fill-available] h-[stretch] space-y-8 pb-[50px] border-b border-black/20 lg:border-0">
                        <div>
                            @if ($footerLogo)
                                <a href="{{ route('home') }}" class="inline-block">
                                    <img src="{{ $footerLogo }}" alt=""
                                        class="h-25 w-auto object-contain" />
                                </a>
                            @endif
                        </div>

                        @if (!empty($socialTitle) || $hasAnySocial)
                            <div class="space-y-3">
                                @if (!empty($socialTitle))
                                    <span class="text-[15px] font-medium tracking-relaxed uppercase text-black/60 block">
                                        {{ $socialTitle }}
                                    </span>
                                @endif
                                @if ($hasAnySocial)
                                    <div class="flex items-center gap-2.5">
                                        @if (!empty($socials['instagram']))
                                            <a href="{{ $socials['instagram'] }}" aria-label="{{ frontend_label('instagram', 'Instagram', $locale) }}" target="_blank" rel="noopener noreferrer"
                                                class="w-8 h-8 rounded-full bg-[#BD9D54] hover:bg-[#a38540] text-white flex items-center justify-center transition-colors duration-300 text-xs shadow-sm">
                                                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                                                    <path
                                                        d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z" />
                                                </svg>
                                            </a>
                                        @endif

                                        @if (!empty($socials['linkedin']))
                                            <a href="{{ $socials['linkedin'] }}" aria-label="{{ frontend_label('linkedin', 'LinkedIn', $locale) }}" target="_blank" rel="noopener noreferrer"
                                                class="w-8 h-8 rounded-full bg-[#BD9D54] hover:bg-[#a38540] text-white flex items-center justify-center transition-colors duration-300 text-xs shadow-sm">
                                                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                                                    <path
                                                        d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z" />
                                                </svg>
                                            </a>
                                        @endif

                                        @if (!empty($socials['facebook']))
                                            <a href="{{ $socials['facebook'] }}" aria-label="{{ frontend_label('facebook', 'Facebook', $locale) }}" target="_blank" rel="noopener noreferrer"
                                                class="w-8 h-8 rounded-full bg-[#BD9D54] hover:bg-[#a38540] text-white flex items-center justify-center transition-colors duration-300 text-xs shadow-sm">
                                                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24">
                                                    <path
                                                        d="M9 8h-3v4h3v12h5v-12h3.642l.358-4h-4v-1.667c0-.955.192-1.333 1.115-1.333h2.885v-5h-3.808c-3.596 0-5.192 1.583-5.192 4.615v3.385z" />
                                                </svg>
                                            </a>
                                        @endif

                                        @if (!empty($socials['twitter']))
                                            <a href="{{ $socials['twitter'] }}" aria-label="{{ frontend_label('twitter', 'X (Twitter)', $locale) }}" target="_blank" rel="noopener noreferrer"
                                                class="w-8 h-8 rounded-full bg-[#BD9D54] hover:bg-[#a38540] text-white flex items-center justify-center transition-colors duration-300 text-xs shadow-sm">
                                                <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 24 24">
                                                    <path
                                                        d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z" />
                                                </svg>
                                            </a>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        @endif
                    </div>

                    <!-- Vertical Divider -->
                    <div class="hidden lg:block w-px bg-zinc-200 self-stretch"></div>

                    <!-- Col 2: Companies -->
                    <div class="w-full space-y-4 pb-[50px] border-b border-black/20 lg:border-0">
                        @if (!empty($companiesTitle))
                            <h4 class="text-[15px] font-medium tracking-relaxed uppercase text-black/60">
                                {{ $companiesTitle }}
                            </h4>
                        @endif
                        @if (!empty($compLabels))
                            <ul class="space-y-3 text-[16px] text-black font-normal leading-relaxed text-black">
                                @foreach ($compLabels as $k => $cLabel)
                                    @if (!empty($cLabel))
                                        @php
                                            $cHref = $compLinks[$k] ?? '#';
                                            if ($cHref !== '#' && !str_starts_with($cHref, 'http')) {
                                                $cHref = url($cHref);
                                            }
                                        @endphp
                                        <li>
                                            <a href="{{ $cHref }}" class="hover:text-primary transition-colors duration-300">{{ $cLabel }}</a>
                                        </li>
                                    @endif
                                @endforeach
                            </ul>
                        @endif
                    </div>

                    <!-- Col 3: Useful Links -->
                    <div class="w-full lg:w-[70%] space-y-4 pb-[50px] border-b border-black/20 lg:border-0">
                        @if (!empty($usefulTitle))
                            <h4 class="text-[15px] font-medium tracking-relaxed uppercase text-black/60">
                                {{ $usefulTitle }}
                            </h4>
                        @endif
                        @if (!empty($usefulLabels))
                            <ul class="space-y-3 text-[16px] text-black font-normal leading-relaxed text-black">
                                @foreach ($usefulLabels as $k => $uLabel)
                                    @if (!empty($uLabel))
                                        @php
                                            $uHref = $usefulUrls[$k] ?? '#';
                                            if ($uHref !== '#' && !str_starts_with($uHref, 'http')) {
                                                $uHref = url($uHref);
                                            }
                                        @endphp
                                        <li>
                                            <a href="{{ $uHref }}" class="hover:text-primary transition-colors duration-300">{{ $uLabel }}</a>
                                        </li>
                                    @endif
                                @endforeach
                            </ul>
                        @endif
                    </div>

                    <!-- Col 4: Reach To Us -->
                    <div class="w-full space-y-4 pb-[50px] border-b border-black/20 lg:border-0">
                        @if (!empty($reachTitle))
                            <h4 class="text-[15px] font-medium tracking-relaxed uppercase text-black/60">
                                {{ $reachTitle }}
                            </h4>
                        @endif
                        <div class="space-y-5">
                            @if (!empty($officeAddress))
                                <div class="flex items-start gap-3">
                                    <span class="text-secondary mt-1.5">
                                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M12 2.25C14.188 2.25 16.2868 3.11884 17.834 4.66602C19.3812 6.21319 20.25 8.31196 20.25 10.5C20.25 14.3461 18.2303 17.3366 16.2861 19.3271C15.3094 20.3272 14.3349 21.0934 13.6045 21.6094C13.2388 21.8677 12.9327 22.0647 12.7158 22.1982C12.6073 22.2651 12.5204 22.3156 12.46 22.3506C12.4298 22.3681 12.4065 22.3821 12.3896 22.3916C12.3812 22.3963 12.374 22.3996 12.3691 22.4023C12.3668 22.4037 12.3648 22.4054 12.3633 22.4062L12.3613 22.4072C12.361 22.4074 12.3603 22.4078 12 21.75L12.3604 22.4082C12.136 22.5311 11.864 22.5311 11.6396 22.4082L12 21.75L11.6387 22.4072L11.6367 22.4062C11.6352 22.4054 11.6332 22.4037 11.6309 22.4023C11.626 22.3996 11.6188 22.3963 11.6104 22.3916C11.5935 22.3821 11.5702 22.3681 11.54 22.3506C11.4796 22.3156 11.3927 22.2651 11.2842 22.1982C11.0673 22.0647 10.7612 21.8677 10.3955 21.6094C9.66506 21.0934 8.69062 20.3272 7.71387 19.3271C5.76974 17.3366 3.75 14.3461 3.75 10.5C3.75 8.31196 4.61884 6.21319 6.16602 4.66602C7.71319 3.11884 9.81196 2.25 12 2.25ZM12 3.75C10.2098 3.75 8.49243 4.46069 7.22656 5.72656C5.96069 6.99243 5.25 8.70979 5.25 10.5C5.25 13.7958 6.98032 16.4303 8.78613 18.2793C9.68426 19.1989 10.585 19.9064 11.2607 20.3838C11.5583 20.594 11.8119 20.7575 12 20.875C12.1881 20.7575 12.4417 20.594 12.7393 20.3838C13.415 19.9064 14.3157 19.1989 15.2139 18.2793C17.0197 16.4303 18.75 13.7958 18.75 10.5C18.75 8.70979 18.0393 6.99243 16.7734 5.72656C15.5076 4.46069 13.7902 3.75 12 3.75ZM12 6.75C12.9946 6.75 13.9481 7.14537 14.6514 7.84863C15.3546 8.55189 15.75 9.50544 15.75 10.5C15.75 11.4946 15.3546 12.4481 14.6514 13.1514C13.9481 13.8546 12.9946 14.25 12 14.25C11.0054 14.25 10.0519 13.8546 9.34863 13.1514C8.64537 12.4481 8.25 11.4946 8.25 10.5C8.25 9.50544 8.64537 8.55189 9.34863 7.84863C10.0519 7.14537 11.0054 6.75 12 6.75ZM12 8.25C11.4033 8.25 10.8311 8.48722 10.4092 8.90918C9.98722 9.33114 9.75 9.90326 9.75 10.5C9.75 11.0967 9.98722 11.6689 10.4092 12.0908C10.8311 12.5128 11.4033 12.75 12 12.75C12.5967 12.75 13.1689 12.5128 13.5908 12.0908C14.0128 11.6689 14.25 11.0967 14.25 10.5C14.25 9.90326 14.0128 9.33114 13.5908 8.90918C13.1689 8.48722 12.5967 8.25 12 8.25Z"
                                                fill="black" />
                                        </svg>
                                    </span>
                                    <p class="text-[16px] text-black font-normal leading-relaxed">{{ $officeAddress }}</p>
                                </div>
                            @endif

                            @if (!empty($officePhone))
                                <div class="flex items-center gap-3">
                                    <span class="text-secondary">
                                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M2.25 6.75C2.25 15.034 8.966 21.75 17.25 21.75H19.5C20.0967 21.75 20.669 21.5129 21.091 21.091C21.5129 20.669 21.75 20.0967 21.75 19.5V18.128C21.75 17.612 21.399 17.162 20.898 17.037L16.475 15.931C16.035 15.821 15.573 15.986 15.302 16.348L14.332 17.641C14.05 18.017 13.563 18.183 13.122 18.021C11.4849 17.4191 9.99815 16.4686 8.76478 15.2352C7.53141 14.0018 6.58087 12.5151 5.979 10.878C5.817 10.437 5.983 9.95 6.359 9.668L7.652 8.698C8.015 8.427 8.179 7.964 8.069 7.525L6.963 3.102C6.90214 2.85869 6.76172 2.6427 6.56405 2.48834C6.36638 2.33397 6.1228 2.25008 5.872 2.25H4.5C3.90326 2.25 3.33097 2.48705 2.90901 2.90901C2.48705 3.33097 2.25 3.90326 2.25 4.5V6.75Z"
                                                stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" stroke="black" />
                                        </svg>
                                    </span>
                                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $officePhone) }}" dir="ltr"
                                        class="text-[16px] text-black font-normal leading-relaxed hover:text-primary transition-colors duration-300">
                                        {{ $officePhone }}
                                    </a>
                                </div>
                            @endif

                            @if (!empty($officeEmails))
                                <div class="flex items-center gap-3">
                                    <span class="text-secondary">
                                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M21.75 6.99349V6.993V6.75C21.75 6.15326 21.5129 5.58097 21.091 5.15901C20.669 4.73705 20.0967 4.5 19.5 4.5H4.5C3.90326 4.5 3.33097 4.73705 2.90901 5.15901C2.48705 5.58097 2.25 6.15326 2.25 6.75V6.994V6.9945M21.75 6.99349V17.25C21.75 17.8467 21.5129 18.419 21.091 18.841C20.669 19.2629 20.0967 19.5 19.5 19.5H4.5C3.90326 19.5 3.33097 19.2629 2.90901 18.841C2.48705 18.419 2.25 17.8467 2.25 17.25V6.9945M21.75 6.99349C21.75 7.37747 21.6517 7.75505 21.4644 8.0903C21.2771 8.42569 21.0071 8.70754 20.68 8.909L13.18 13.524C12.8252 13.7425 12.4167 13.8582 12 13.8582C11.5833 13.8582 11.1748 13.7425 10.82 13.524L3.32 8.91C2.99292 8.70854 2.72287 8.42669 2.53557 8.0913C2.34835 7.75605 2.25004 7.37847 2.25 6.9945"
                                                stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" stroke="black" />
                                        </svg>
                                    </span>
                                    <div class="flex flex-col">
                                        @foreach ($officeEmails as $email)
                                            <a href="mailto:{{ $email }}"
                                                class="text-[16px] text-black font-normal leading-relaxed hover:text-primary transition-colors duration-300">
                                                {{ $email }}
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Col 5: Factory Address -->
                    <div class="w-full space-y-4 pb-[50px]">
                        @if (!empty($factoryTitle))
                            <h4 class="text-[15px] font-medium tracking-relaxed uppercase text-black/60">
                                {{ $factoryTitle }}
                            </h4>
                        @endif
                        <div class="space-y-5">
                            @if (!empty($factoryAddress))
                                <div class="flex items-start gap-3">
                                    <span class="text-secondary mt-1.5">
                                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M12 2.25C14.188 2.25 16.2868 3.11884 17.834 4.66602C19.3812 6.21319 20.25 8.31196 20.25 10.5C20.25 14.3461 18.2303 17.3366 16.2861 19.3271C15.3094 20.3272 14.3349 21.0934 13.6045 21.6094C13.2388 21.8677 12.9327 22.0647 12.7158 22.1982C12.6073 22.2651 12.5204 22.3156 12.46 22.3506C12.4298 22.3681 12.4065 22.3821 12.3896 22.3916C12.3812 22.3963 12.374 22.3996 12.3691 22.4023C12.3668 22.4037 12.3648 22.4054 12.3633 22.4062L12.3613 22.4072C12.361 22.4074 12.3603 22.4078 12 21.75L12.3604 22.4082C12.136 22.5311 11.864 22.5311 11.6396 22.4082L12 21.75L11.6387 22.4072L11.6367 22.4062C11.6352 22.4054 11.6332 22.4037 11.6309 22.4023C11.626 22.3996 11.6188 22.3963 11.6104 22.3916C11.5935 22.3821 11.5702 22.3681 11.54 22.3506C11.4796 22.3156 11.3927 22.2651 11.2842 22.1982C11.0673 22.0647 10.7612 21.8677 10.3955 21.6094C9.66506 21.0934 8.69062 20.3272 7.71387 19.3271C5.76974 17.3366 3.75 14.3461 3.75 10.5C3.75 8.31196 4.61884 6.21319 6.16602 4.66602C7.71319 3.11884 9.81196 2.25 12 2.25ZM12 3.75C10.2098 3.75 8.49243 4.46069 7.22656 5.72656C5.96069 6.99243 5.25 8.70979 5.25 10.5C5.25 13.7958 6.98032 16.4303 8.78613 18.2793C9.68426 19.1989 10.585 19.9064 11.2607 20.3838C11.5583 20.594 11.8119 20.7575 12 20.875C12.1881 20.7575 12.4417 20.594 12.7393 20.3838C13.415 19.9064 14.3157 19.1989 15.2139 18.2793C17.0197 16.4303 18.75 13.7958 18.75 10.5C18.75 8.70979 18.0393 6.99243 16.7734 5.72656C15.5076 4.46069 13.7902 3.75 12 3.75ZM12 6.75C12.9946 6.75 13.9481 7.14537 14.6514 7.84863C15.3546 8.55189 15.75 9.50544 15.75 10.5C15.75 11.4946 15.3546 12.4481 14.6514 13.1514C13.9481 13.8546 12.9946 14.25 12 14.25C11.0054 14.25 10.0519 13.8546 9.34863 13.1514C8.64537 12.4481 8.25 11.4946 8.25 10.5C8.25 9.50544 8.64537 8.55189 9.34863 7.84863C10.0519 7.14537 11.0054 6.75 12 6.75ZM12 8.25C11.4033 8.25 10.8311 8.48722 10.4092 8.90918C9.98722 9.33114 9.75 9.90326 9.75 10.5C9.75 11.0967 9.98722 11.6689 10.4092 12.0908C10.8311 12.5128 11.4033 12.75 12 12.75C12.5967 12.75 13.1689 12.5128 13.5908 12.0908C14.0128 11.6689 14.25 11.0967 14.25 10.5C14.25 9.90326 14.0128 9.33114 13.5908 8.90918C13.1689 8.48722 12.5967 8.25 12 8.25Z"
                                                fill="black" />
                                        </svg>
                                    </span>
                                    <p class="text-[16px] text-black font-normal leading-relaxed">{{ $factoryAddress }}</p>
                                </div>
                            @endif

                            @if (!empty($factoryPhone))
                                <div class="flex items-center gap-3">
                                    <span class="text-secondary">
                                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M2.25 6.75C2.25 15.034 8.966 21.75 17.25 21.75H19.5C20.0967 21.75 20.669 21.5129 21.091 21.091C21.5129 20.669 21.75 20.0967 21.75 19.5V18.128C21.75 17.612 21.399 17.162 20.898 17.037L16.475 15.931C16.035 15.821 15.573 15.986 15.302 16.348L14.332 17.641C14.05 18.017 13.563 18.183 13.122 18.021C11.4849 17.4191 9.99815 16.4686 8.76478 15.2352C7.53141 14.0018 6.58087 12.5151 5.979 10.878C5.817 10.437 5.983 9.95 6.359 9.668L7.652 8.698C8.015 8.427 8.179 7.964 8.069 7.525L6.963 3.102C6.90214 2.85869 6.76172 2.6427 6.56405 2.48834C6.36638 2.33397 6.1228 2.25008 5.872 2.25H4.5C3.90326 2.25 3.33097 2.48705 2.90901 2.90901C2.48705 3.33097 2.25 3.90326 2.25 4.5V6.75Z"
                                                stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" stroke="black" />
                                        </svg>
                                    </span>
                                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $factoryPhone) }}" dir="ltr"
                                        class="text-[16px] text-black font-normal leading-relaxed hover:text-primary transition-colors duration-300">
                                        {{ $factoryPhone }}
                                    </a>
                                </div>
                            @endif

                            @if (!empty($factoryEmails))
                                <div class="flex items-center gap-3">
                                    <span class="text-secondary -mt-4">
                                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M21.75 6.99349V6.993V6.75C21.75 6.15326 21.5129 5.58097 21.091 5.15901C20.669 4.73705 20.0967 4.5 19.5 4.5H4.5C3.90326 4.5 3.33097 4.73705 2.90901 5.15901C2.48705 5.58097 2.25 6.15326 2.25 6.75V6.994V6.9945M21.75 6.99349V17.25C21.75 17.8467 21.5129 18.419 21.091 18.841C20.669 19.2629 20.0967 19.5 19.5 19.5H4.5C3.90326 19.5 3.33097 19.2629 2.90901 18.841C2.48705 18.419 2.25 17.8467 2.25 17.25V6.9945M21.75 6.99349C21.75 7.37747 21.6517 7.75505 21.4644 8.0903C21.2771 8.42569 21.0071 8.70754 20.68 8.909L13.18 13.524C12.8252 13.7425 12.4167 13.8582 12 13.8582C11.5833 13.8582 11.1748 13.7425 10.82 13.524L3.32 8.91C2.99292 8.70854 2.72287 8.42669 2.53557 8.0913C2.34835 7.75605 2.25004 7.37847 2.25 6.9945"
                                                stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" stroke="black" />
                                        </svg>
                                    </span>
                                    <div class="flex flex-col">
                                        @foreach ($factoryEmails as $email)
                                            <a href="mailto:{{ $email }}"
                                                class="text-[16px] text-black font-normal leading-relaxed hover:text-primary transition-colors duration-300">
                                                {{ $email }}
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                </div>

                <!-- Bottom Copyright Row -->
                @if (!empty($copyrightText) || !empty($designedByText))
                    <div
                        class="pt-0 lg:pt-8 flex flex-col sm:flex-row items-center justify-between text-[15px] text-secondary gap-4 font-normal">
                        <p class="w-full">
                            {{ $copyrightText }}
                        </p>
                        @if (!empty($designedByText))
                            <p class="w-full text-left lg:text-right rtl:text-right rtl:lg:text-left">
                                @if (!empty($designedByUrl))
                                    <a href="{{ $designedByUrl }}" target="_blank" rel="noopener noreferrer" class="text-primary">{{ $designedByText }}</a>
                                @else
                                    {{ $designedByText }}
                                @endif
                            </p>
                        @endif
                    </div>
                @endif

            </div>
        </div>

    </div>

</footer>
