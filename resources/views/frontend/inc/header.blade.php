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

    $headerLogo = $resolveAsset(get_setting('header_logo')) ?: $resolveAsset(get_setting('header_logo_white'));

    $drawerSubtitle = get_setting('header_drawer_subtitle', '', $locale);
    $drawerTitle = get_setting('header_drawer_title', '', $locale);
    $drawerDescription = get_setting('header_drawer_description', '', $locale);

    $navItems = [
        ['label' => frontend_label('home', 'Home', $locale), 'url' => route('home'), 'delay' => '100ms'],
        ['label' => frontend_label('about_us', 'About Us', $locale), 'url' => \Illuminate\Support\Facades\Route::has('about') ? route('about') : url('/about'), 'delay' => '150ms'],
        ['label' => frontend_label('shares_and_investment', 'Shares & Investment', $locale), 'url' => \Illuminate\Support\Facades\Route::has('subsidiaries') ? route('subsidiaries') : url('/shares-and-investment'), 'delay' => '200ms'],
        ['label' => frontend_label('services', 'Services', $locale), 'url' => \Illuminate\Support\Facades\Route::has('services') ? route('services') : url('/services'), 'delay' => '250ms'],
        ['label' => frontend_label('news', 'News', $locale), 'url' => \Illuminate\Support\Facades\Route::has('blogs') ? route('blogs') : url('/news'), 'delay' => '300ms'],
        ['label' => frontend_label('careers', 'Careers', $locale), 'url' => \Illuminate\Support\Facades\Route::has('careers') ? route('careers') : url('/careers'), 'delay' => '350ms'],
        ['label' => frontend_label('contact_us', 'Contact Us', $locale), 'url' => \Illuminate\Support\Facades\Route::has('contact') ? route('contact') : url('/contact'), 'delay' => '350ms'],
    ];

    $drawerCompanies = \App\Models\SubsidiaryCompany::published()
        ->orderBy('sort_order')
        ->orderBy('id')
        ->get();
@endphp

<!-- Header Partial -->
<header id="main-header"
    class="fixed top-0 left-0 right-0 z-50 w-full bg-transparent text-white transition-all duration-500 ease-out py-5 px-6 md:px-18">
    <div
        class="mx-auto w-full max-w-full px-0 lg:px-6 sm:max-w-xl md:max-w-3xl lg:max-w-5xl xl:max-w-7xl 2xl:max-w-[1600px] flex items-center justify-between">

        <!-- 1. LOGO -->
        <a href="{{ route('home') }}" class="group relative z-50 flex flex-col items-center focus:outline-none">
            @if ($headerLogo)
                <img id="brand-logo" src="{{ $headerLogo }}" alt=""
                    class="h-14 md:h-16 w-auto transition-all duration-500 ease-out brightness-0 invert group-hover:scale-105" />
            @endif
        </a>

        <!-- 2. MAIN NAVIGATION (Visible on Desktop lg+) -->
        <nav class="hidden lg:flex items-center gap-9 xl:gap-12" aria-label="{{ frontend_label('main_navigation', 'Main Navigation', $locale) }}">
            @foreach ($navItems as $item)
                <a href="{{ $item['url'] }}"
                    class="nav-link relative py-2 text-xs xl:text-sm font-medium uppercase tracking-[0.5px] transition-colors duration-300 hover:text-primary group">{{ $item['label'] }}</a>
            @endforeach
        </nav>

        <!-- 3. LANGUAGE SWITCHER & BURGER MENU BUTTON -->
        <div class="relative z-50 flex items-center gap-3 sm:gap-5">
            <a href="{{ route('language.switch', $isAr ? 'en' : 'ar') }}" id="lang-switch-btn"
                aria-label="{{ $isAr ? frontend_label('switch_to_english', 'Switch to English', $locale) : frontend_label('switch_to_arabic', 'Switch to Arabic', $locale) }}"
                class="lang-switch inline-flex items-center gap-1.5 px-3 py-1.5 border border-current/40 text-xs font-medium tracking-wider uppercase transition-all duration-300 hover:border-primary hover:text-primary cursor-pointer">
                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"></circle>
                    <line x1="2" y1="12" x2="22" y2="12"></line>
                    <path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path>
                </svg>
                <span>{{ $isAr ? 'EN' : 'AR' }}</span>
            </a>

            <button id="burger-btn" type="button" aria-label="{{ frontend_label('toggle_side_panel', 'Toggle Side Panel', $locale) }}"
                aria-expanded="false"
                class="group relative z-50 flex flex-col items-center justify-center gap-[10px] w-[60px] sm:w-[80px] h-11 focus:outline-none cursor-pointer hover:opacity-80 transition-opacity duration-300">
                <span
                    class="burger-line block h-[2px] w-[42px] sm:w-[50px] bg-white transition-all duration-300 ease-in-out origin-center"></span>
                <span
                    class="burger-line block h-[2px] w-[42px] sm:w-[50px] bg-white transition-all duration-300 ease-in-out origin-center"></span>
            </button>
        </div>

    </div>
</header>

<!--side panel-->
<div id="sidepanel-backdrop"
    class="fixed inset-0 z-40 bg-black/60 backdrop-blur-sm opacity-0 pointer-events-none transition-opacity duration-500 ease-in-out">
</div>

<!-- Off-Canvas Side Panel -->
<aside id="sidepanel" aria-hidden="true"
    class="fixed top-0 right-0 rtl:right-auto rtl:left-0 z-40 h-screen w-full sm:w-[400px] lg:w-[480px] bg-white text-zinc-900 shadow-2xl {{ $isAr ? '-translate-x-full' : 'translate-x-full' }} transition-transform duration-500 cubic-bezier(0.22, 1, 0.36, 1) flex flex-col justify-between overflow-y-auto pt-28 pb-10 px-8 sm:px-12">

    <!-- TABLET & MOBILE VIEW ONLY (< 1024px) -->
    <div class="block lg:hidden">
        <nav class="flex flex-col space-y-5">
            @foreach ($navItems as $item)
                <a href="{{ $item['url'] }}"
                    class="panel-item uppercase opacity-0 {{ $isAr ? '-translate-x-6' : 'translate-x-6' }} transition-all duration-500 delay-[{{ $item['delay'] }}] text-2xl font-semibold tracking-wide text-zinc-900 hover:text-amaco-gold hover:translate-x-2">
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>
    </div>

    <!-- DESKTOP VIEW ONLY (>= 1024px) -->
    <div id="desktop-custom-section" class="hidden lg:flex flex-col justify-between h-full">
        <div class="panel-item opacity-0 translate-y-4 transition-all duration-500 delay-150 space-y-6">
            @if (!empty($drawerSubtitle))
                <span class="inline-block text-xs font-medium uppercase tracking-[0.5px] text-primary">
                    {{ $drawerSubtitle }}
                </span>
            @endif
            @if (!empty($drawerTitle))
                <h3 class="text-2xl font-bold text-zinc-900 leading-snug">
                    {{ $drawerTitle }}
                </h3>
            @endif
            @if (!empty($drawerDescription))
                <p class="text-sm text-zinc-600 leading-relaxed">
                    {{ $drawerDescription }}
                </p>
            @endif

            @if ($drawerCompanies->isNotEmpty())
                <div class="grid grid-cols-1 gap-6 pb-[50px]">
                    @foreach ($drawerCompanies as $company)
                        @php
                            $cData = $company->data ?? [];
                            $coverSrc = $resolveAsset($cData['image'] ?? $cData['banner_image'] ?? $company->banner_image);
                            $logoSrc = $resolveAsset($cData['company_logo'] ?? null);
                            $compTitle = ($isAr && !empty($cData['ar_name'])) ? $cData['ar_name'] : $company->name;
                            $compUrl = url('/shares-and-investment/' . $company->slug);
                        @endphp
                        <a href="{{ $compUrl }}"
                            class="group relative w-full aspect-[16/11] min-h-[250px] overflow-hidden bg-zinc-900 cursor-pointer shadow-lg">
                            @if ($coverSrc)
                                <img src="{{ $coverSrc }}" alt="{{ $compTitle }}"
                                    class="absolute inset-0 w-full h-full object-cover object-center transition-transform duration-700 ease-out group-hover:scale-105" />
                            @endif

                            <div
                                class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/40 to-transparent transition-opacity duration-500 group-hover:opacity-90">
                            </div>

                            <div
                                class="default-content absolute bottom-0 start-0 p-[30px] z-10 transition-all duration-400 ease-out group-hover:opacity-0 group-hover:-translate-y-3 pointer-events-none">
                                @if ($logoSrc)
                                    <div class="mb-8">
                                        <img src="{{ $logoSrc }}" alt="{{ $compTitle }}"
                                            class="w-fit h-[70px] brightness-[100]" />
                                    </div>
                                @endif
                                @if (!empty($compTitle))
                                    <h4 class="text-[20px] font-light text-white leading-tight w-[100%]">
                                        {{ $compTitle }}
                                    </h4>
                                @endif
                            </div>

                            <div
                                class="hover-stepped-card p-[20px] pt-0 absolute bg-primary bottom-[30px] start-[30px] w-[75%] z-20 pointer-events-none transition-all duration-500 ease-[cubic-bezier(0.25,1,0.5,1)] translate-y-6 opacity-0 group-hover:translate-y-0 group-hover:opacity-100">
                                <div class="bg-primary py-2 px-2 flex items-center justify-center absolute end-[10px] top-[10px]">
                                    <div class="w-5 h-5 sm:w-6 sm:h-6 bg-white text-primary flex items-center justify-center shadow-sm">
                                        <svg class="w-3 h-3 text-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"
                                            stroke-linecap="round" stroke-linejoin="round">
                                            <polyline points="6 9 12 15 18 9"></polyline>
                                        </svg>
                                    </div>
                                </div>

                                @if ($logoSrc)
                                    <div class="my-3.5">
                                        <img src="{{ $logoSrc }}" alt="{{ $compTitle }}"
                                            class="w-fit h-[65px] brightness-[100]" />
                                    </div>
                                @endif
                                @if (!empty($compTitle))
                                    <h4 class="text-[18px] font-medium text-white leading-tight w-[100%]">
                                        {{ $compTitle }}
                                    </h4>
                                @endif
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</aside>
<!--//side panel-->
