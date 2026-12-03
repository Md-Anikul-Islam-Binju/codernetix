@php
    $siteSetting = DB::table('site_settings')->first();
    $baseUrl = 'https://codernetix.com';
    $currentPath = request()->path();
    $canonicalUrl = $currentPath === '/' ? $baseUrl . '/' : $baseUrl . '/' . ltrim($currentPath, '/');
    $pageSeo = [
        '/' => [
            'title' => 'CoderNetix | Software & IT Solutions Company in Bangladesh',
            'description' => 'CoderNetix is a software and IT solutions company in Bangladesh offering custom software, web and mobile app development, and AI/ML solutions.',
        ],
        'about' => [
            'title' => 'About CoderNetix | Software Development Company',
            'description' => 'Learn about CoderNetix, a Bangladesh-based IT solutions company delivering custom software, web applications, mobile apps, and AI/ML solutions.',
        ],
        'service' => [
            'title' => 'Software Development & IT Services | CoderNetix',
            'description' => 'Explore CoderNetix IT services, including custom software development, web and mobile applications, AI/ML solutions, and cloud migration.',
        ],
        'contact' => [
            'title' => 'Contact CoderNetix | IT & Software Solutions',
            'description' => 'Contact CoderNetix in Dhaka, Bangladesh to discuss your software, web development, mobile application, or AI/ML project.',
        ],
    ];
    $defaultSeo = $pageSeo[$currentPath] ?? [
        'title' => 'CoderNetix | Software & IT Solutions',
        'description' => 'Discover custom software, web application, mobile app, and AI/ML solutions from CoderNetix in Bangladesh.',
    ];
    $seoTitle = trim($__env->yieldContent('seo_title', $defaultSeo['title']));
    $seoDescription = trim($__env->yieldContent('seo_description', $defaultSeo['description']));
    $seoTitle = html_entity_decode(html_entity_decode($seoTitle, ENT_QUOTES | ENT_HTML5, 'UTF-8'), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $seoDescription = html_entity_decode(html_entity_decode($seoDescription, ENT_QUOTES | ENT_HTML5, 'UTF-8'), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $logoPath = trim((string) ($siteSetting->logo ?? ''), '/');
    $previewPath = trim((string) ($siteSetting->site_preview_image ?? ''), '/');
    $faviconPath = trim((string) ($siteSetting->favicon ?? ''), '/');
    $logoUrl = $logoPath !== '' ? url($logoPath) : null;
    $socialImageUrl = $previewPath !== '' ? url($previewPath) : $logoUrl;
    $faviconUrl = $faviconPath !== '' ? url($faviconPath) : null;
    $socialProfiles = array_values(array_filter([
        $siteSetting->facebook_link ?? null,
        $siteSetting->linkedin_link ?? null,
        $siteSetting->twitter_link ?? null,
    ], fn ($link) => is_string($link) && filter_var($link, FILTER_VALIDATE_URL)));
    $organizationSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'Organization',
        'name' => 'CoderNetix',
        'url' => $baseUrl . '/',
        'description' => $pageSeo['/']['description'],
    ];
    if ($logoUrl) {
        $organizationSchema['logo'] = $logoUrl;
    }
    if ($socialProfiles) {
        $organizationSchema['sameAs'] = $socialProfiles;
    }
    $pagesActive = request()->routeIs('team', 'product', 'gallery', 'career');
    $rawPhone = trim((string) ($siteSetting->phone ?? ''));
    $phone = str_starts_with($rawPhone, '01') ? '+88' . $rawPhone : $rawPhone;
@endphp
    <!DOCTYPE html>
<html lang="en" class="scroll-smooth [&::-webkit-scrollbar]:w-2 [&::-webkit-scrollbar-track]:bg-[#080808] [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-thumb]:bg-gradient-to-b [&::-webkit-scrollbar-thumb]:from-red-600 [&::-webkit-scrollbar-thumb]:to-[#41BA7E]">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $seoTitle }}</title>
    <meta name="description" content="{{ $seoDescription }}">
    <meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">
    <link rel="canonical" href="{{ $canonicalUrl }}">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="CoderNetix">
    <meta property="og:title" content="{{ $seoTitle }}">
    <meta property="og:description" content="{{ $seoDescription }}">
    <meta property="og:url" content="{{ $canonicalUrl }}">
    @if($socialImageUrl)
        <meta property="og:image" content="{{ $socialImageUrl }}">
        <meta name="twitter:image" content="{{ $socialImageUrl }}">
    @endif
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $seoTitle }}">
    <meta name="twitter:description" content="{{ $seoDescription }}">
    @if($faviconUrl)
        <link rel="icon" href="{{ $faviconUrl }}">
        <link rel="apple-touch-icon" href="{{ $faviconUrl }}">
    @endif
    <script src="{{asset('frontend/js/tailwindcss.js')}}"></script>
    <link href="{{asset('frontend/css/animate.css')}}" rel="stylesheet">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <script type="application/ld+json">
        @json($organizationSchema)
    </script>
    @stack('head')
</head>
<body class="bg-black font-sans antialiased">
<canvas id="particlesCanvas" aria-hidden="true" class="pointer-events-none fixed inset-0 z-0 h-full w-full"></canvas>
<header id="navbar" class="fixed left-0 top-0 z-50 w-full translate-y-0 border-b border-white/20 bg-transparent text-white transition-all duration-500 ease-in-out">
    <nav class="container mx-auto flex items-center justify-between px-5 py-5 lg:px-8">
        <a href="{{ route('home') }}" class="relative z-50 flex items-center gap-2">
            @if($logoUrl)
                <img src="{{ $logoUrl }}" alt="CoderNetix logo" class="h-auto w-[15rem]">
            @else
                <span class="text-2xl font-bold text-[#41BA7E]">CoderNetix</span>
            @endif
        </a>
        <ul class="mx-auto hidden items-center gap-8 text-md font-semibold lg:flex [&_.active]:text-red-500">
            <li>
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active text-red-500' : '' }} nav-link transition-colors duration-300 hover:text-[#41BA7E]" @if(request()->routeIs('home')) aria-current="page" @endif>
                    Home
                </a>
            </li>
            <li>
                <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active text-red-500' : '' }} nav-link transition-colors duration-300 hover:text-[#41BA7E]" @if(request()->routeIs('about')) aria-current="page" @endif>
                    About Us
                </a>
            </li>
            <li>
                <a href="{{ route('service') }}" class="{{ request()->routeIs('service') ? 'active text-red-500' : '' }} nav-link transition-colors duration-300 hover:text-[#41BA7E]" @if(request()->routeIs('service')) aria-current="page" @endif>
                    Services
                </a>
            </li>
            <li>
                <a href="{{ route('project') }}" class="{{ request()->routeIs('project') ? 'active text-red-500' : '' }} nav-link transition-colors duration-300 hover:text-[#41BA7E]" @if(request()->routeIs('project')) aria-current="page" @endif>
                    Project
                </a>
            </li>
            <li class="group relative">
                <button type="button" class="{{ $pagesActive ? 'active text-red-500' : '' }} nav-link flex items-center gap-1 transition-colors duration-300 hover:text-[#41BA7E]">
                    Pages
                    <i class="bx bx-chevron-down text-xl transition-transform duration-300 group-hover:rotate-180 group-focus-within:rotate-180"></i>
                </button>
                <div class="invisible absolute left-0 top-full w-52 translate-y-3 pt-5 opacity-0 transition-all duration-300 group-hover:visible group-hover:translate-y-0 group-hover:opacity-100 group-focus-within:visible group-focus-within:translate-y-0 group-focus-within:opacity-100">
                    <div class="overflow-hidden rounded-xl border border-white/10 bg-black py-2 text-white shadow-2xl">
                        <a href="{{ route('team') }}" class="{{ request()->routeIs('team') ? 'active text-red-500' : '' }} block px-5 py-3 transition-colors hover:bg-[#41BA7E]/10 hover:text-[#41BA7E]" @if(request()->routeIs('team')) aria-current="page" @endif>
                            Team
                        </a>
                        <a href="{{ route('product') }}" class="{{ request()->routeIs('product') ? 'active text-red-500' : '' }} block px-5 py-3 transition-colors hover:bg-[#41BA7E]/10 hover:text-[#41BA7E]" @if(request()->routeIs('product')) aria-current="page" @endif>
                            Product
                        </a>
                        <a href="{{ route('gallery') }}" class="{{ request()->routeIs('gallery') ? 'active text-red-500' : '' }} block px-5 py-3 transition-colors hover:bg-[#41BA7E]/10 hover:text-[#41BA7E]" @if(request()->routeIs('gallery')) aria-current="page" @endif>
                            Gallery
                        </a>
                        <a href="{{ route('career') }}" class="{{ request()->routeIs('career') ? 'active text-red-500' : '' }} block px-5 py-3 transition-colors hover:bg-[#41BA7E]/10 hover:text-[#41BA7E]" @if(request()->routeIs('career')) aria-current="page" @endif>
                            Career
                        </a>
                    </div>
                </div>
            </li>
        </ul>
        <a href="{{ route('contact') }}" class="hidden items-center gap-2 rounded-full {{ request()->routeIs('contact') ? 'bg-red-500' : 'bg-[#41BA7E]' }} px-7 py-3 text-sm font-bold text-white shadow-lg shadow-green-500/20 transition-all duration-300 hover:-translate-y-1 hover:bg-[#EF4444] lg:inline-flex" @if(request()->routeIs('contact')) aria-current="page" @endif>
            Contact Us
            <i class="bx bx-right-arrow-alt text-xl"></i>
        </a>
        <button id="menuToggle" type="button" class="relative z-50 flex h-11 w-11 items-center justify-center rounded-lg border border-white/20 text-3xl text-white transition-colors hover:border-[#41BA7E] hover:text-[#41BA7E] lg:hidden" aria-label="Toggle menu" aria-expanded="false" aria-controls="mobileMenu">
            <i id="menuIcon" class="bx bx-menu"></i>
        </button>
    </nav>
    <div id="mobileMenu" class="hidden border-t border-white/10 bg-black text-white shadow-xl lg:hidden">
        <div class="flex flex-col gap-1 px-6 py-5 text-base font-semibold">
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active text-red-500' : '' }} mobile-link rounded-lg px-3 py-3 transition-colors hover:bg-white/5" @if(request()->routeIs('home')) aria-current="page" @endif>
                Home
            </a>
            <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active text-red-500' : '' }} mobile-link rounded-lg px-3 py-3 transition-colors hover:bg-white/5 hover:text-[#41BA7E]" @if(request()->routeIs('about')) aria-current="page" @endif>
                About
            </a>
            <a href="{{ route('service') }}" class="{{ request()->routeIs('service') ? 'active text-red-500' : '' }} mobile-link rounded-lg px-3 py-3 transition-colors hover:bg-white/5 hover:text-[#41BA7E]" @if(request()->routeIs('service')) aria-current="page" @endif>
                Services
            </a>
            <a href="{{ route('project') }}" class="{{ request()->routeIs('project') ? 'active text-red-500' : '' }} mobile-link rounded-lg px-3 py-3 transition-colors hover:bg-white/5 hover:text-[#41BA7E]" @if(request()->routeIs('project')) aria-current="page" @endif>
                Project
            </a>
            <button id="pagesToggle" type="button" class="{{ $pagesActive ? 'active text-red-500' : '' }} flex w-full items-center justify-between rounded-lg px-3 py-3 text-left transition-colors hover:bg-white/5 hover:text-[#41BA7E]" aria-expanded="false" aria-controls="pagesMenu">
                Pages
                <i id="pagesIcon" class="bx bx-chevron-down text-xl transition-transform duration-300"></i>
            </button>
            <div id="pagesMenu" class="hidden space-y-1 border-l-2 border-[#41BA7E] pl-4">
                <a href="{{ route('team') }}" class="{{ request()->routeIs('team') ? 'active text-red-500' : '' }} mobile-link block rounded-lg px-3 py-2 transition-colors hover:bg-white/5 hover:text-[#41BA7E]" @if(request()->routeIs('team')) aria-current="page" @endif>
                    Team
                </a>
                <a href="{{ route('product') }}" class="{{ request()->routeIs('product') ? 'active text-red-500' : '' }} mobile-link block rounded-lg px-3 py-2 transition-colors hover:bg-white/5 hover:text-[#41BA7E]" @if(request()->routeIs('product')) aria-current="page" @endif>
                    Product
                </a>
                <a href="{{ route('gallery') }}" class="{{ request()->routeIs('gallery') ? 'active text-red-500' : '' }} mobile-link block rounded-lg px-3 py-2 transition-colors hover:bg-white/5 hover:text-[#41BA7E]" @if(request()->routeIs('gallery')) aria-current="page" @endif>
                    Gallery
                </a>
                <a href="{{ route('career') }}" class="{{ request()->routeIs('career') ? 'active text-red-500' : '' }} mobile-link block rounded-lg px-3 py-2 transition-colors hover:bg-white/5 hover:text-[#41BA7E]" @if(request()->routeIs('career')) aria-current="page" @endif>
                    Career
                </a>
            </div>
            <a href="{{ route('contact') }}" class="mobile-link mt-4 rounded-full {{ request()->routeIs('contact') ? 'bg-red-500' : 'bg-[#41BA7E]' }} px-6 py-3 text-center font-bold text-white transition-colors duration-300 hover:bg-[#EF4444]" @if(request()->routeIs('contact')) aria-current="page" @endif>
                Contact Us
            </a>
        </div>
    </div>
</header>
@yield('content')
<footer id="footer" class="relative z-10 overflow-hidden border-t border-[#41BA7E]/30 bg-black text-white">
    <div class="pointer-events-none absolute -left-32 top-0 h-72 w-72 rounded-full bg-red-600/10 blur-3xl"></div>
    <div class="pointer-events-none absolute -right-32 bottom-0 h-72 w-72 rounded-full bg-[#41BA7E]/10 blur-3xl"></div>
    <div class="relative mx-auto container px-5 pt-16 lg:px-8 lg:pt-20">
        <div class="grid grid-cols-2 gap-x-4 gap-y-12 sm:gap-x-8 lg:grid-cols-12 lg:gap-10">
            <div class="col-span-2 lg:col-span-4">
                <a href="{{ route('home') }}" class="mb-6 inline-flex items-center gap-2">
                    @if($logoUrl)
                        <img src="{{ $logoUrl }}" alt="CoderNetix logo" class="h-auto w-[20rem]">
                    @else
                        <span class="text-2xl font-bold text-[#41BA7E]">CoderNetix</span>
                    @endif
                </a>
                <p class="max-w-sm text-sm leading-8 text-gray-400">Codernetix is a technology-driven company delivering innovative software solutions, web applications, and digital services that help businesses grow and succeed.</p>
                <div class="mt-7 flex items-center gap-3">
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-[#41BA7E]/30 bg-[#41BA7E]/10 text-[#41BA7E]">
                                <i class="bx bx-shield-quarter text-2xl"></i>
                            </span>
                    <div>
                        <p class="text-sm font-semibold text-white">Building Digital Excellence</p>
                        <p class="mt-1 text-xs text-gray-500">Innovation • Quality • Reliability</p>
                    </div>
                </div>
            </div>
            <div class="col-span-1 min-w-0 lg:col-span-2">
                <h3 class="mb-5 text-lg font-bold text-white lg:mb-7 lg:text-xl">Quick Links</h3>
                <span class="mb-7 block h-[3px] w-12 rounded-full bg-[#41BA7E]"></span>
                <ul class="space-y-4">
                    <li>
                        <a href="{{ route('home') }}" class="group flex items-center gap-1 sm:gap-2 text-sm text-gray-400 transition-colors duration-300 hover:text-[#41BA7E]">
                            <i class="bx bx-chevron-right shrink-0 text-lg text-red-500 transition-transform duration-300 group-hover:translate-x-1"></i>
                            Home
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('about') }}" class="group flex items-center gap-1 sm:gap-2 text-sm text-gray-400 transition-colors duration-300 hover:text-[#41BA7E]">
                            <i class="bx bx-chevron-right shrink-0 text-lg text-red-500 transition-transform duration-300 group-hover:translate-x-1"></i>
                            About Us
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('service') }}" class="group flex items-center gap-1 sm:gap-2 text-sm text-gray-400 transition-colors duration-300 hover:text-[#41BA7E]">
                            <i class="bx bx-chevron-right shrink-0 text-lg text-red-500 transition-transform duration-300 group-hover:translate-x-1"></i>
                            Services
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('project') }}" class="group flex items-center gap-1 sm:gap-2 text-sm text-gray-400 transition-colors duration-300 hover:text-[#41BA7E]">
                            <i class="bx bx-chevron-right shrink-0 text-lg text-red-500 transition-transform duration-300 group-hover:translate-x-1"></i>
                            Projects
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('team') }}" class="group flex items-center gap-1 sm:gap-2 text-sm text-gray-400 transition-colors duration-300 hover:text-[#41BA7E]">
                            <i class="bx bx-chevron-right shrink-0 text-lg text-red-500 transition-transform duration-300 group-hover:translate-x-1"></i>
                            Our Team
                        </a>
                    </li>
                </ul>
            </div>
            <div class="col-span-1 min-w-0 lg:col-span-2">
                <h3 class="mb-5 text-lg font-bold text-white lg:mb-7 lg:text-xl">Support</h3>
                <span class="mb-7 block h-[3px] w-12 rounded-full bg-red-500"></span>
                <ul class="space-y-4">
                    <li>
                        <a href="{{ route('privacy.policy') }}" class="group flex items-center gap-1 sm:gap-2 text-sm text-gray-400 transition-colors duration-300 hover:text-red-500">
                            <i class="bx bx-chevron-right shrink-0 text-lg text-[#41BA7E] transition-transform duration-300 group-hover:translate-x-1"></i>
                            Privacy Policy
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('contact') }}" class="group flex items-center gap-1 sm:gap-2 text-sm text-gray-400 transition-colors duration-300 hover:text-red-500">
                            <i class="bx bx-chevron-right shrink-0 text-lg text-[#41BA7E] transition-transform duration-300 group-hover:translate-x-1"></i>
                            Contact Us
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('career') }}" class="group flex items-center gap-1 sm:gap-2 text-sm text-gray-400 transition-colors duration-300 hover:text-red-500">
                            <i class="bx bx-chevron-right shrink-0 text-lg text-[#41BA7E] transition-transform duration-300 group-hover:translate-x-1"></i>
                            Careers
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('gallery') }}" class="group flex items-center gap-1 sm:gap-2 text-sm text-gray-400 transition-colors duration-300 hover:text-red-500">
                            <i class="bx bx-chevron-right shrink-0 text-lg text-[#41BA7E] transition-transform duration-300 group-hover:translate-x-1"></i>
                            Gallery
                        </a>
                    </li>
                </ul>
            </div>
            <div class="col-span-2 min-w-0 lg:col-span-4">
                <h3 class="mb-7 text-xl font-bold text-white">Contact Info</h3>
                <span class="mb-7 block h-[3px] w-12 rounded-full bg-gradient-to-r from-red-500 to-green-500"></span>
                <ul class="space-y-5">
                    <li class="flex items-start gap-3">
                        <i class="bx bxs-map shrink-0 text-2xl text-[#41BA7E]"></i>
                        <span class="text-sm leading-7 text-gray-400">{{ $siteSetting->address ?? '' }}</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <i class="bx bxs-envelope shrink-0 text-2xl text-red-500"></i>
                        <a href="mailto:{{ $siteSetting->email ?? '' }}" class="break-all text-sm text-gray-400 transition-colors duration-300 hover:text-[#41BA7E]">
                            {{ $siteSetting->email ?? '' }}
                        </a>
                    </li>
                    <li class="flex items-center gap-3">
                        <i class="bx bxs-phone shrink-0 text-2xl text-[#41BA7E]"></i>
                        <a href="tel:{{ $phone }}" class="text-sm text-gray-400 transition-colors duration-300 hover:text-red-500">
                            {{ $phone }}
                        </a>
                    </li>
                </ul>
                <div class="mt-8">
                    <h4 class="mb-4 text-sm font-semibold text-white">Follow Us</h4>
                    <div class="flex flex-wrap items-center gap-3">
                        @if(filter_var($siteSetting->facebook_link ?? '', FILTER_VALIDATE_URL) && in_array(parse_url($siteSetting->facebook_link, PHP_URL_SCHEME), ['http', 'https']))
                            <a href="{{ $siteSetting->facebook_link }}" target="_blank" rel="noopener noreferrer" aria-label="Facebook" class="flex h-11 w-11 items-center justify-center rounded-full border border-[#41BA7E]/40 bg-[#41BA7E]/10 text-[#41BA7E] transition-all duration-300 hover:-translate-y-1 hover:border-red-500 hover:bg-red-500 hover:text-white hover:shadow-[0_0_18px_rgba(239,68,68,0.3)]">
                                <i class="bx bxl-facebook text-xl"></i>
                            </a>
                        @endif
                        @if(filter_var($siteSetting->twitter_link ?? '', FILTER_VALIDATE_URL) && in_array(parse_url($siteSetting->twitter_link, PHP_URL_SCHEME), ['http', 'https']))
                            <a href="{{ $siteSetting->twitter_link }}" target="_blank" rel="noopener noreferrer" aria-label="Twitter" class="flex h-11 w-11 items-center justify-center rounded-full border border-red-500/40 bg-red-500/10 text-red-500 transition-all duration-300 hover:-translate-y-1 hover:border-[#41BA7E] hover:bg-[#41BA7E] hover:text-black hover:shadow-[0_0_18px_rgba(65,186,126,0.3)]">
                                <i class="bx bxl-twitter text-xl"></i>
                            </a>
                        @endif
                        @if(filter_var($siteSetting->linkedin_link ?? '', FILTER_VALIDATE_URL) && in_array(parse_url($siteSetting->linkedin_link, PHP_URL_SCHEME), ['http', 'https']))
                            <a href="{{ $siteSetting->linkedin_link }}" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn" class="flex h-11 w-11 items-center justify-center rounded-full border border-[#41BA7E]/40 bg-[#41BA7E]/10 text-[#41BA7E] transition-all duration-300 hover:-translate-y-1 hover:border-red-500 hover:bg-red-500 hover:text-white hover:shadow-[0_0_18px_rgba(239,68,68,0.3)]">
                                <i class="bx bxl-linkedin text-xl"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        <div class="mt-16 border-t border-white/10 py-7">
            <div class="flex flex-col items-center justify-between gap-4 text-center md:flex-row md:text-left">
                <p class="text-sm text-gray-500">
                    &copy; <span id="footerYear">{{ now()->year }}</span>
                    <span class="font-semibold text-[#41BA7E]">Codernetix.</span>
                    All Rights Reserved.
                </p>
                <p class="text-sm text-gray-500">
                    Designed with
                    <i class="bx bxs-heart text-red-500"></i>
                    by
                    <a href="{{ route('home') }}" class="font-semibold text-[#41BA7E] transition-colors duration-300 hover:text-red-500">
                        Codernetix
                    </a>
                </p>
            </div>
        </div>
    </div>
    <button id="backToTop" type="button" aria-label="Back to top" class="fixed bottom-6 right-6 z-50 flex h-12 w-12 translate-y-5 items-center justify-center rounded-full border border-[#41BA7E] bg-[#41BA7E] text-black opacity-0 pointer-events-none shadow-[0_0_20px_rgba(65,186,126,0.3)] transition-all duration-300 hover:-translate-y-1 hover:border-red-500 hover:bg-red-500 hover:text-white hover:shadow-[0_0_25px_rgba(239,68,68,0.35)]">
        <i class="bx bx-up-arrow-alt text-3xl"></i>
    </button>
</footer>
<script src="{{asset('frontend/js/script.js')}}"></script>
<script src="{{asset('frontend/js/slider.js')}}"></script>
<script src="{{asset('frontend/js/services.js')}}"></script>
<script src="{{asset('frontend/js/projects.js')}}"></script>
<script src="{{asset('frontend/js/particle-animation.js')}}"></script>
<script src="{{asset('frontend/js/client-slider.js')}}"></script>
@stack('scripts')
</body>
</html>
