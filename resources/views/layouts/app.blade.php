<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover, interactive-widget=resizes-content">
    <meta name="description" content="{{ __('ui.meta_desc') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name', 'Bangkiang Jaran'))</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preload" as="image" href="{{ asset('images/sejarah-bangkiang-waterfall.webp') }}" fetchpriority="high">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL@20..48,100..700,0..1&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,600;9..40,700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/ui.js'])
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js" integrity="sha384-g4NTh/Iv5PPU4xPyhEWqPcwtNXOvdaDI8LLnyYfyNZOjKJeYQyjzQ9X5275eBjpt" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js" integrity="sha384-Z3REaz79l2IaAZqJsSABtTbhjgOUYyV3p90XNnAPCSHg3EMTz1fouunq9WZRtj3d" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@14.3.0/swiper-bundle.min.css" integrity="sha384-xkKzAc7JSlGq3SLCZHugx/i0gfYZf6kaFzg3v9/wz0HtsAFYPLz7aUvCFTac8KBk" crossorigin="anonymous" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="https://unpkg.com/lenis@1.3.27/dist/lenis.css" integrity="sha384-gvLq/iOMNnPchdosgVym5huSVkKipHCQaqSw2Eg0V52Mzmlf169ZOsXcNc2cNu8x" crossorigin="anonymous" referrerpolicy="no-referrer">
    <style>
        @view-transition { navigation: auto; }
        /* Lock horizontal scroll at root — prevents swipe left/right on mobile */
        html, body { overflow-x: clip; }
        @supports not (overflow: clip) { html, body { overflow-x: hidden; } }
        ::selection { background: #1B3A2D; color: #F7F3EE; }
        .material-symbols-outlined { font-family: 'Material Symbols Outlined' !important; font-variation-settings: 'FILL' 0, 'wght' 300, 'GRAD' 0, 'opsz' 24; }
        .icon-fill { font-variation-settings: 'FILL' 1, 'wght' 300, 'GRAD' 0, 'opsz' 24; }
        [x-cloak] { display: none !important; }

        /* ─── Navbar ─── */
        #main-nav {
            transition:
                transform 0.30s cubic-bezier(0.4,0,0.2,1),
                background 0.32s ease,
                border-color 0.32s ease,
                box-shadow 0.32s ease;
            will-change: transform;
        }
        #main-nav.nav-hidden   { transform: translate3d(0,-110%,0); }
        #main-nav.nav-awaiting-hero { visibility: hidden; pointer-events: none; }

        /* dark mode — over hero images */
        #main-nav.nav-dark-clear  { background: transparent; border-color: transparent; box-shadow: none; }
        #main-nav.nav-transparent { background: transparent; border-color: transparent; box-shadow: none; }
        #main-nav.nav-dark-tinted { background: rgba(10,20,14,0.55); backdrop-filter: blur(14px); -webkit-backdrop-filter: blur(14px); border-color: rgba(255,255,255,0.06); }
        #main-nav.nav-dark-solid  { background: rgba(10,20,14,0.96); backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px); border-color: rgba(255,255,255,0.05); box-shadow: 0 1px 0 rgba(255,255,255,0.03); }

        /* light mode — over ivory/white pages */
        #main-nav.nav-light       { background: rgba(247,243,238,0.97); backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px); border-color: rgba(27,58,45,0.08); box-shadow: 0 10px 32px rgba(9,42,32,0.09); }

        /* mobile: slim bar, lighter glass so it doesn't read as a huge black slab */
        @media (max-width: 767px) {
            #main-nav.nav-dark-tinted { background: rgba(10,20,14,0.40); backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px); }
            #main-nav.nav-dark-solid  { background: rgba(10,20,14,0.85); backdrop-filter: blur(16px); -webkit-backdrop-filter: blur(16px); }
            #main-nav.nav-light       { background: rgba(247,243,238,0.96); }
        }

        /* nav link tokens — use CSS custom props so :hover works */
        .nav-link {
            color: var(--nav-link-color, #4B5563);
            transition: color 0.2s;
        }
        .nav-link:hover {
            color: var(--nav-link-hover, #1B3A2D);
        }

        /* ─── Mobile menu ─── */
        /* Closed menu must NOT take layout height inside the fixed header —
           otherwise the invisible dropdown inflates the navbar's black
           background into a thick slab on mobile. */
        #mobileMenu {
            transition:
                opacity 0.22s ease,
                transform 0.22s cubic-bezier(0.4,0,0.2,1),
                max-height 0.24s ease,
                visibility 0.24s;
            transform-origin: top;
            overflow: hidden;
        }
        #mobileMenu.menu-open {
            opacity: 1;
            transform: scaleY(1);
            pointer-events: auto;
            visibility: visible;
            max-height: calc(100vh - var(--bj-nav-height, 48px));
            max-height: calc(100dvh - var(--bj-nav-height, 48px));
            overflow-y: auto;
            -webkit-overflow-scrolling: touch;
        }
        #mobileMenu.menu-close {
            opacity: 0;
            transform: scaleY(0.97);
            pointer-events: none;
            visibility: hidden;
            max-height: 0;
        }

        @media (prefers-reduced-motion: reduce) {
            #main-nav, #mobileMenu { transition: none; }
        }

        /* ─── Misc ─── */
        .blur-jungle  { background: radial-gradient(ellipse at center, rgba(74,124,89,0.10) 0%, transparent 70%); }
        .blur-teal    { background: radial-gradient(ellipse at center, rgba(127,175,138,0.07) 0%, transparent 70%); }
        .blur-sunrise { background: radial-gradient(ellipse at center, rgba(201,169,110,0.07) 0%, transparent 70%); }

        .soft-lift { transition: transform 0.4s cubic-bezier(0.22,1,0.36,1), box-shadow 0.4s cubic-bezier(0.22,1,0.36,1); }
        .soft-lift:hover { transform: translateY(-3px); box-shadow: 0 8px 30px rgba(0,0,0,0.06); }

        .fade-in { opacity:0; transform:translateY(24px); transition:all 0.7s cubic-bezier(0.22,1,0.36,1); }
        .fade-in.show { opacity:1; transform:translateY(0); }
        .fade-in-left { opacity:0; transform:translateX(-30px); transition:all 0.7s cubic-bezier(0.22,1,0.36,1); }
        .fade-in-left.show { opacity:1; transform:translateX(0); }
        .fade-in-right { opacity:0; transform:translateX(30px); transition:all 0.7s cubic-bezier(0.22,1,0.36,1); }
        .fade-in-right.show { opacity:1; transform:translateX(0); }

        @keyframes sway { 0%,100%{transform:rotate(0deg);}50%{transform:rotate(2deg);} }
        .sway { animation:sway 6s ease-in-out infinite; transform-origin:bottom center; }
        @keyframes pulse-soft { 0%,100%{opacity:1;}50%{opacity:0.6;} }
        .pulse-soft { animation:pulse-soft 3s ease-in-out infinite; }

        .divider-leaf { height:1px; background:linear-gradient(to right,transparent,rgba(75,83,99,0.12),transparent); }
        .divider-gold { height:1px; background:linear-gradient(to right,transparent,rgba(156,163,175,0.15),transparent); }

    </style>
    <link rel="stylesheet" href="{{ asset('css/booking-operations.css') . '?v=' . filemtime(public_path('css/booking-operations.css')) }}">
    @stack('styles')
    <link rel="stylesheet" href="{{ asset('css/site.css') }}">
    <link rel="stylesheet" href="{{ asset('css/visual-refresh.css') }}">
    <link rel="stylesheet" href="{{ asset('css/responsive-refinement.css') . '?v=' . filemtime(public_path('css/responsive-refinement.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/transaction-refinement.css') }}">
    @if (Route::is('landing'))<link rel="stylesheet" href="{{ asset('css/home-stitch.css') . '?v=' . filemtime(public_path('css/home-stitch.css')) }}">@endif
    @if (Route::is('restoran'))<link rel="stylesheet" href="{{ asset('css/restaurant-stitch.css') . '?v=' . filemtime(public_path('css/restaurant-stitch.css')) }}">@endif
    <link rel="stylesheet" href="{{ asset('css/typography-motion.css') . '?v=' . filemtime(public_path('css/typography-motion.css')) }}">
    @if (Route::is('landing', 'restoran', 'tiket.index'))
    <link rel="stylesheet" href="{{ asset('css/marketing-editorial.css') . '?v=' . filemtime(public_path('css/marketing-editorial.css')) }}">
    @endif
    <link rel="stylesheet" href="{{ asset('css/nature-refresh.css') . '?v=' . filemtime(public_path('css/nature-refresh.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/waterfall-experience.css') . '?v=' . filemtime(public_path('css/waterfall-experience.css')) }}">
    @if (Route::is('landing', 'restoran'))
    <link rel="stylesheet" href="{{ asset('css/home-flow.css') . '?v=' . filemtime(public_path('css/home-flow.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/photo-viewer.css') . '?v=' . filemtime(public_path('css/photo-viewer.css')) }}">
    @endif
    <link rel="stylesheet" href="{{ asset('css/section-refinement.css') . '?v=' . filemtime(public_path('css/section-refinement.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/page-transitions.css') . '?v=' . filemtime(public_path('css/page-transitions.css')) }}">
    @if (Route::is('landing', 'restoran'))<link rel="stylesheet" href="{{ asset('css/hero-film.css') . '?v=' . filemtime(public_path('css/hero-film.css')) }}">@endif
    @if (Route::is('restoran'))<link rel="stylesheet" href="{{ asset('css/restaurant-film.css') . '?v=' . filemtime(public_path('css/restaurant-film.css')) }}">@endif
    <script>window.BJ_I18N = @json(require lang_path((is_file(lang_path(app()->getLocale().'/js.php')) ? app()->getLocale() : 'id').'/js.php'));</script>
</head>
<body data-page="{{ Route::currentRouteName() }}" data-motion-profile="balanced" class="bj-public bj-nature {{ Route::is('landing', 'restoran', 'tiket.index') ? 'bj-marketing' : '' }} bg-ivory text-ink font-sans antialiased min-h-screen flex flex-col overflow-x-clip {{ Route::is('profile.*') ? 'bj-account' : '' }}">
    <a class="bj-skip-link" href="#main-content">{{ app()->getLocale() === 'id' ? 'Langsung ke konten' : 'Skip to content' }}</a>

    {{-- Navigation --}}
    {{-- data-nav="dark"  → over hero (transparent→solid dark)  --}}
    {{-- data-nav="light" → over ivory pages (always light)     --}}
    <header id="main-nav"
            data-nav="{{ $navMode ?? (View::hasSection('nav-mode') ? View::getSection('nav-mode') : 'light') }}"
            @if (Route::is('landing', 'restoran')) data-nav-after-hero inert aria-hidden="true" @endif
            class="fixed top-0 left-0 right-0 z-50 border-b border-transparent {{ Route::is('landing', 'restoran') ? 'nav-hidden nav-awaiting-hero' : '' }}"
            aria-label="{{ __('panel.navigasi_utama_7573') }}">
        <div id="nav-bar" class="max-w-7xl mx-auto px-gutter">
            <div class="flex items-center justify-between h-12 md:h-[68px]">

                {{-- Logo --}}
                <a href="{{ route('landing') }}" id="nav-logo" class="bj-site-brand flex-shrink-0 transition-colors duration-300" aria-label="Bangkiang Jaran | {{ __('messages.home') }}">
                    <span class="bj-site-brand__copy"><strong>Bangkiang Jaran</strong><small>Waterfall · Gianyar</small></span>
                </a>

                {{-- Desktop links --}}
                <nav class="bj-desktop-nav hidden xl:flex items-center" aria-label="{{ __('panel.menu_desktop_f4e0') }}">
                    @php
                        $currentRoute = Route::currentRouteName();
                        $links = [
                            ['route' => 'landing',                    'label' => __('messages.home'),            'icon' => 'home'],
                            ['route' => 'restoran',                   'label' => __('messages.resto_title_nav'), 'icon' => 'restaurant'],
                            ['route' => 'tiket.index',                'label' => __('messages.tickets'),         'icon' => 'confirmation_number'],
                        ];
                        if(auth()->check() && auth()->user()->role === 'wisatawan') {
                            $links[] = ['route' => 'wisatawan.pemesanan.riwayat', 'label' => __('messages.history'), 'icon' => 'history'];
                        }
                    @endphp

                    <div class="bj-desktop-nav__links">
                    @foreach($links as $link)
                    <a href="{{ route($link['route']) }}"
                       class="nav-link relative font-sans text-sm px-4 py-3 transition-all duration-200 {{ $currentRoute === $link['route'] ? 'nav-active' : '' }}">
                        {{ $link['label'] }}
                        @if($currentRoute === $link['route'])
                        <span class="bj-nav-active-mark" aria-hidden="true"></span>
                        @endif
                    </a>
                    @endforeach
                    </div>

                    <div class="bj-desktop-nav__actions">
                    <div id="nav-divider" class="w-px h-4 mx-1 transition-colors duration-300"></div>

                    @auth
                    @if(Auth::user()->role === 'pengelola')
                    <a href="{{ route('pengelola.dashboard') }}" class="nav-link font-sans text-sm px-4 py-2">Dashboard</a>
                    @endif
                    {{-- User pill --}}
                    <a href="{{ route('profile.edit') }}"
                       class="nav-link inline-flex items-center gap-2 font-sans text-sm px-3.5 py-1.5 rounded-full transition-all duration-200">
                        <span class="w-6 h-6 rounded-full bg-forest/15 flex items-center justify-center text-[10px] font-semibold text-forest uppercase leading-none flex-shrink-0">
                            {{ substr(Auth::user()->name ?? Auth::user()->username, 0, 1) }}
                        </span>
                        <span class="max-w-[100px] truncate">{{ Auth::user()->username }}</span>
                    </a>
                    <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit"
                       id="nav-logout"
                       class="font-sans text-sm px-4 py-2 rounded-full border transition-all duration-200 hover:opacity-80">
                        {{ __('messages.logout') }}
                    </button></form>
                    @else
                    <a href="{{ route('login') }}"
                       class="nav-link font-sans text-sm px-4 py-2 rounded-full transition-all duration-200">
                        {{ __('messages.login') }}
                    </a>
                    @endauth

                    {{-- Lang toggle --}}
                    <a href="{{ route('lang.switch', app()->getLocale() === 'id' ? 'en' : 'id') }}"
                       id="nav-lang-toggle"
                       class="nav-link relative inline-flex items-center gap-0.5 font-sans text-sm px-3 py-2 rounded-full transition-all duration-200 flex-shrink-0"
                       title="{{ app()->getLocale() === 'id' ? 'Switch to English' : 'Ganti ke Bahasa Indonesia' }}">
                        <span class="material-symbols-outlined text-[15px]" style="font-variation-settings:'FILL' 0;">translate</span>
                        <span class="font-semibold text-xs tracking-wide">{{ app()->getLocale() === 'id' ? 'EN' : 'ID' }}</span>
                    </a>
                    </div>
                </nav>

                {{-- Hamburger --}}
                <button id="mobileMenuBtn"
                        class="xl:hidden w-11 h-11 flex items-center justify-center rounded-lg transition-colors duration-200"
                        id-icon="menuIcon"
                        aria-label="{{ __('messages.open_menu') }}" aria-expanded="false" aria-controls="mobileMenu">
                    <span class="material-symbols-outlined text-[18px]" id="menuIcon">menu</span>
                </button>

            </div>
        </div>

        {{-- Mobile menu --}}
        <div id="mobileMenu"
             class="menu-close xl:hidden"
             style="background: rgba(10,18,14,0.97); backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px); border-top: 1px solid rgba(255,255,255,0.06);"
             aria-label="{{ __('panel.menu_mobile_fa87') }}" aria-hidden="true" inert>
            <div class="max-w-7xl mx-auto px-gutter py-2.5 pb-4 space-y-0.5">
                <a href="{{ route('landing') }}"          class="nav-mobile-link flex items-center gap-3 font-sans text-sm text-white/75 hover:text-white hover:bg-white/6 px-3 py-2 rounded-xl transition-all"><span class="material-symbols-outlined text-base text-white/30">home</span>{{ __('messages.home') }}</a>
                <a href="{{ route('restoran') }}"         class="nav-mobile-link flex items-center gap-3 font-sans text-sm text-white/75 hover:text-white hover:bg-white/6 px-3 py-2 rounded-xl transition-all"><span class="material-symbols-outlined text-base text-white/30">restaurant</span>{{ __('messages.resto_title_nav') }}</a>
                <a href="{{ route('tiket.index') }}"      class="nav-mobile-link flex items-center gap-3 font-sans text-sm text-white/75 hover:text-white hover:bg-white/6 px-3 py-2 rounded-xl transition-all"><span class="material-symbols-outlined text-base text-white/30">confirmation_number</span>{{ __('messages.tickets') }}</a>
                @auth
                @if(Auth::user()->role === 'wisatawan')
                <a href="{{ route('wisatawan.pemesanan.riwayat') }}" class="nav-mobile-link flex items-center gap-3 font-sans text-sm text-white/75 hover:text-white hover:bg-white/6 px-3 py-2 rounded-xl transition-all"><span class="material-symbols-outlined text-base text-white/30">history</span>{{ __('messages.history') }}</a>
                @else
                <a href="{{ route('pengelola.dashboard') }}" class="nav-mobile-link flex items-center gap-3 font-sans text-sm text-white/75 hover:text-white hover:bg-white/6 px-3 py-2 rounded-xl transition-all"><span class="material-symbols-outlined text-base text-white/30">space_dashboard</span>Dashboard</a>
                @endif
                <a href="{{ route('profile.edit') }}"     class="nav-mobile-link flex items-center gap-3 font-sans text-sm text-white/75 hover:text-white hover:bg-white/6 px-3 py-2 rounded-xl transition-all"><span class="material-symbols-outlined text-base text-white/30">person</span>{{ Auth::user()->username }}</a>
                <div class="pt-2 mt-1 border-t border-white/8 flex gap-2">
                    <form method="POST" action="{{ route('logout') }}">@csrf<button type="submit" class="flex-1 flex items-center justify-center gap-2 font-sans text-sm text-white/70 border border-white/15 py-1.5 rounded-xl hover:bg-white/8 transition-all">
                        <span class="material-symbols-outlined text-base">logout</span>{{ __('messages.logout') }}
                    </button></form>
                    <a href="{{ route('lang.switch', app()->getLocale() === 'id' ? 'en' : 'id') }}"
                       class="inline-flex items-center justify-center gap-1 font-sans text-xs font-semibold text-white/70 border border-white/15 px-4 py-1.5 rounded-xl hover:text-white hover:bg-white/8 transition-all">
                        <span class="material-symbols-outlined text-[14px]">translate</span>
                        {{ app()->getLocale() === 'id' ? 'EN' : 'ID' }}
                    </a>
                </div>
                @else
                <div class="pt-2 mt-1 border-t border-white/8 flex gap-2">
                    <a href="{{ route('login') }}"    class="flex-1 flex items-center justify-center font-sans text-sm text-white/70 border border-white/15 py-1.5 rounded-xl hover:bg-white/8 transition-all">{{ __('messages.login') }}</a>
                    <a href="{{ route('register') }}" class="flex-1 flex items-center justify-center font-sans text-sm font-medium text-white bg-forest py-1.5 rounded-xl hover:bg-leaf transition-all">{{ __('messages.register') }}</a>
                    <a href="{{ route('lang.switch', app()->getLocale() === 'id' ? 'en' : 'id') }}"
                       class="inline-flex items-center justify-center gap-1 font-sans text-xs font-semibold text-white/70 border border-white/15 px-4 py-1.5 rounded-xl hover:text-white hover:bg-white/8 transition-all">
                        <span class="material-symbols-outlined text-[14px]">translate</span>
                        {{ app()->getLocale() === 'id' ? 'EN' : 'ID' }}
                    </a>
                </div>
                @endauth
            </div>
        </div>
    </header>

    {{-- Content --}}
    <main id="main-content" tabindex="-1" class="flex-grow">
        @yield('content')
        {{ $slot ?? '' }}
    </main>

    {{-- Footer --}}
    <footer class="bj-water-footer">
        <div class="max-w-7xl mx-auto px-gutter pt-14 pb-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-10 md:gap-16">
                <div class="md:col-span-1">
                    <a class="bj-water-footer__brand" href="{{ route('landing') }}">Bangkiang<br>Jaran.</a>
                    <p class="font-sans text-sm mt-3 max-w-xs leading-relaxed">{{ app()->getLocale() === 'en' ? 'A waterfall in Bakbakan Village, Gianyar, Bali.' : 'Air terjun di Desa Bakbakan, Gianyar, Bali.' }}</p>
                    <div class="flex items-center gap-3 mt-6">
                        <a href="https://www.instagram.com/bangkiangjaranwaterfall?igsh=MWhnZzBvZXlpZ2h6bw==" target="_blank" rel="noopener"
                           class="w-9 h-9 rounded-full flex items-center justify-center transition-all hover:-translate-y-0.5"
                           style="background:rgba(255,255,255,0.07); color:rgba(247,243,238,0.6);"
                           aria-label="Instagram">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
                        </a>
                        <a href="https://www.tiktok.com/@bangkiang.jaran.w?_r=1&_t=ZS-98KJbSvTEWe" target="_blank" rel="noopener"
                           class="w-9 h-9 rounded-full flex items-center justify-center transition-all hover:-translate-y-0.5"
                           style="background:rgba(255,255,255,0.07); color:rgba(247,243,238,0.6);"
                           aria-label="TikTok">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.15 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z"/></svg>
                        </a>
                        @if(config('payment.contact_whatsapp'))
                        <a href="https://wa.me/{{ config('payment.contact_whatsapp') }}?text={{ urlencode(app()->getLocale() === 'en' ? 'Hello Bangkiang Jaran, I would like to ask a question.' : 'Halo Pengelola Bangkiang Jaran, saya ingin bertanya.') }}" target="_blank" rel="noopener"
                           class="w-9 h-9 rounded-full flex items-center justify-center transition-all hover:-translate-y-0.5"
                           style="background:rgba(255,255,255,0.07); color:rgba(247,243,238,0.6);"
                           aria-label="{{ __('ui.whatsapp_official') }}">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                        </a>
                        @endif
                    </div>
                </div>

                <div>
                    <h4 class="font-sans text-xs uppercase tracking-[0.12em] mb-4" style="color:rgba(247,243,238,0.3);">{{ __('messages.nav_title') }}</h4>
                    <ul class="space-y-2.5">
                        <li><a href="{{ route('landing') }}" class="font-sans text-sm transition-colors hover:text-white" style="color:rgba(247,243,238,0.55);">{{ __('messages.home') }}</a></li>
                        <li><a href="{{ route('restoran') }}" class="font-sans text-sm transition-colors hover:text-white" style="color:rgba(247,243,238,0.55);">{{ __('messages.resto_title_nav') }}</a></li>
                        <li><a href="{{ route('landing') }}#lokasi" class="font-sans text-sm transition-colors hover:text-white" style="color:rgba(247,243,238,0.55);">{{ __('messages.location') }}</a></li>
                        <li><a href="{{ route('tiket.index') }}" class="font-sans text-sm transition-colors hover:text-white" style="color:rgba(247,243,238,0.55);">{{ __('messages.tickets') }}</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="bj-footer-contact-title">{{ __('messages.contact_title') }}</h4>
                    <address class="bj-footer-contact">
                        <a href="{{ $destination->values()['maps_url'] }}" target="_blank" rel="noopener noreferrer"><span class="material-symbols-outlined" aria-hidden="true">location_on</span><span><strong>{{ $destination->localized('address') }}</strong></span></a>
                        <div><span class="material-symbols-outlined" aria-hidden="true">schedule</span><span><small>{{ app()->getLocale() === 'en' ? 'Visiting hours' : 'Jam kunjungan' }}</small><strong>{{ $destination->localized('operating_hours') }}</strong></span></div>
                        @if(config('payment.contact_whatsapp'))
                        <a href="https://wa.me/{{ config('payment.contact_whatsapp') }}?text={{ urlencode(app()->getLocale() === 'en' ? 'Hello Bangkiang Jaran, I would like to ask about the tour / tickets.' : 'Halo Pengelola Bangkiang Jaran, saya ingin bertanya seputar wisata / tiket.') }}" target="_blank" rel="noopener noreferrer" style="color:rgba(247,243,238,0.75);" class="flex items-center gap-2 hover:text-white transition-colors">
                            <span class="material-symbols-outlined text-emerald-400" aria-hidden="true">chat</span>
                            <span><small>{{ __('ui.whatsapp_official') }}</small><strong>{{ config('payment.contact_whatsapp_display', '0821-1145-4935') }}</strong></span>
                        </a>
                        @endif
                        <a class="bj-footer-contact-route" href="{{ route('landing') }}#lokasi">{{ app()->getLocale() === 'en' ? 'Plan your route' : 'Rencanakan rute kunjungan' }}<span class="material-symbols-outlined" aria-hidden="true">north_east</span></a>
                    </address>
                </div>
            </div>

            <div class="mt-12 pt-6 flex flex-col sm:flex-row items-center justify-between gap-3"
                 style="border-top: 1px solid rgba(255,255,255,0.06);">
                <p class="font-sans text-xs" style="color:rgba(247,243,238,0.3);">&copy; {{ date('Y') }} Bangkiang Jaran Waterfall. {{ __('messages.copyright_reserved') }}</p>
                <p class="font-sans text-xs" style="color:rgba(247,243,238,0.2);">Gianyar, Bali, Indonesia</p>
            </div>
        </div>
    </footer>

    @if(config('payment.contact_whatsapp'))
    <aside class="fixed bottom-6 right-6 z-40" aria-label="{{ __('panel.kontak_whatsapp_4f1c') }}">
        <a href="https://wa.me/{{ config('payment.contact_whatsapp') }}?text={{ urlencode(app()->getLocale() === 'en' ? 'Hello Bangkiang Jaran, I would like to ask a question.' : 'Halo Pengelola Air Terjun Bangkiang Jaran, saya ingin bertanya.') }}" 
           target="_blank" 
           rel="noopener noreferrer"
           class="flex items-center gap-2.5 bg-[#25D366] hover:bg-[#20bd5a] text-white px-4 py-3 rounded-full shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-1 focus:outline-none focus:ring-2 focus:ring-[#25D366] focus:ring-offset-2"
           title="{{ __('ui.whatsapp_official') }}: {{ config('payment.contact_whatsapp_display', '0821-1145-4935') }}">
            <svg class="w-5 h-5 fill-current shrink-0" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
            <span class="font-sans text-xs font-semibold tracking-wide hidden sm:inline-block">{{ __('ui.whatsapp_official') }}</span>
        </a>
    </aside>
    @endif

    <script>
    (function () {
        const nav      = document.getElementById('main-nav');
        const logo     = document.getElementById('nav-logo');
        const navLinks = nav.querySelectorAll('.nav-link');
        const divider  = document.getElementById('nav-divider');
        const logout   = document.getElementById('nav-logout');
        const register = document.getElementById('nav-register');
        const menuBtn  = document.getElementById('mobileMenuBtn');
        const menuIcon = document.getElementById('menuIcon');
        const mobileMenu = document.getElementById('mobileMenu');

        /* ── Determine page mode ── */
        const mode = nav.dataset.nav || 'light';   // 'dark' | 'light'
        const afterHero = nav.hasAttribute('data-nav-after-hero');

        /* ── Token sets ── */
        const DARK = {
            clear:  'nav-dark-clear',
            tinted: 'nav-dark-tinted',
            solid:  'nav-dark-solid',
            logoColor:    '#ffffff',
            linkColor:    'rgba(255,255,255,0.78)',
            linkHover:    '#ffffff',
            dividerColor: 'rgba(255,255,255,0.12)',
            logoutBorder: 'rgba(255,255,255,0.22)',
            logoutColor:  'rgba(255,255,255,0.78)',
            registerBg:   'transparent',
            registerBorder: 'rgba(255,255,255,0.25)',
            registerColor:  '#ffffff',
            menuBtnColor:   '#ffffff',
        };
        const LIGHT = {
            clear:  'nav-light',
            tinted: 'nav-light',
            solid:  'nav-light',
            logoColor:    '#1B3A2D',
            linkColor:    '#4B5563',
            linkHover:    '#1B3A2D',
            dividerColor: 'rgba(27,58,45,0.12)',
            logoutBorder: 'rgba(27,58,45,0.2)',
            logoutColor:  '#4B5563',
            registerBg:   '#1B3A2D',
            registerBorder: 'transparent',
            registerColor:  '#ffffff',
            menuBtnColor:   '#1B3A2D',
        };
        /* Hero tokens remain available; landing navigation is hidden until the hero ends. */
        const HERO = {
            clear:  'nav-transparent',
            tinted: 'nav-transparent',
            solid:  'nav-light',
            logoColor:    '#ffffff',
            linkColor:    'rgba(255,255,255,0.85)',
            linkHover:    '#ffffff',
            dividerColor: 'rgba(255,255,255,0.2)',
            logoutBorder: 'rgba(255,255,255,0.25)',
            logoutColor:  'rgba(255,255,255,0.85)',
            registerBg:   'rgba(27,58,45,0.85)',
            registerBorder: 'transparent',
            registerColor:  '#ffffff',
            menuBtnColor:   '#ffffff',
        };

        const T = mode === 'light' ? LIGHT : (mode === 'hero' ? HERO : DARK);

        /* ── Apply visual tokens ── */
        function applyTokens(tokens) {
            if (activeTokens === tokens) return;
            if (logo)     logo.style.color = tokens.logoColor;
            if (divider)  divider.style.backgroundColor = tokens.dividerColor;
            if (menuBtn)  menuBtn.style.color = tokens.menuBtnColor;

            // Set CSS custom props on nav — .nav-link picks them up via var()
            nav.style.setProperty('--nav-link-color', tokens.linkColor);
            nav.style.setProperty('--nav-link-hover', tokens.linkHover);

            if (logout) {
                logout.style.color        = tokens.logoutColor;
                logout.style.borderColor  = tokens.logoutBorder;
                logout.style.background   = 'transparent';
            }
            if (register) {
                register.style.backgroundColor = tokens.registerBg;
                register.style.borderColor      = tokens.registerBorder;
                register.style.color            = tokens.registerColor;
                register.style.border           = tokens.registerBg !== 'transparent'
                    ? 'none'
                    : '1px solid ' + tokens.registerBorder;
            }
            activeTokens = tokens;
        }

        /* ── Navbar state machine ── */
        let lastY        = window.scrollY;
        let hidden       = false;
        let menuOpen     = false;
        let ticking      = false;
        let activeNavClass = '';
        let activeTokens = null;
        let scrollTravel = 0;
        let scrollDirection = 0;
        let navHeight = nav.offsetHeight || 88;
        let heroBoundary = document.getElementById('hero-section')?.offsetHeight || 0;

        function clearNavClasses() {
            nav.classList.remove(
                'nav-dark-clear','nav-dark-tinted','nav-dark-solid',
                'nav-transparent',
                'nav-light','nav-hidden'
            );
        }

        function setNav(cls) {
            if (activeNavClass === cls) return;
            clearNavClasses();
            nav.classList.add(cls);
            activeNavClass = cls;
        }

        function update() {
            const curr  = Math.max(0, Math.min(window.scrollY, document.documentElement.scrollHeight - innerHeight));
            const delta = curr - lastY;
            if (afterHero) {
                // Landing navigation stays visible outside the hero in either scroll direction.
                const overHero = curr < heroBoundary;
                if (overHero && menuOpen) { closeMenu(); return; }
                hidden = overHero;
                scrollTravel = 0;
                nav.classList.toggle('nav-awaiting-hero', overHero);
                nav.inert = overHero;
                nav.setAttribute('aria-hidden', String(overHero));
                if (overHero && nav.contains(document.activeElement)) document.activeElement.blur();
                setNav(overHero ? 'nav-hidden' : LIGHT.solid);
                if (!overHero) applyTokens(LIGHT);
                lastY = curr;
                ticking = false;
                return;
            }
            if (menuOpen || curr <= navHeight) {
                hidden = false; scrollTravel = 0;
            } else if (Math.abs(delta) > .5) {
                const nextDirection = Math.sign(delta);
                if (nextDirection !== scrollDirection) scrollTravel = 0;
                scrollDirection = nextDirection;
                scrollTravel += Math.abs(delta);
                if (nextDirection > 0 && scrollTravel >= 10) hidden = true;
                if (nextDirection < 0 && scrollTravel >= 6) hidden = false;
            }
            const overHero = mode === 'hero' && curr < heroBoundary - navHeight && !menuOpen;
            const solidTokens = mode === 'hero' || menuOpen ? LIGHT : T;
            if (hidden) setNav('nav-hidden');
            else {
                setNav(overHero ? 'nav-transparent' : solidTokens.solid);
                applyTokens(overHero ? HERO : solidTokens);
            }
            lastY = curr;
            ticking = false;
        }

        if (nav) {
            applyTokens(T);
            update();
            window.addEventListener('scroll', function() {
                if (!ticking) { requestAnimationFrame(update); ticking = true; }
            }, { passive: true });
            const measureNav = () => {
                // Measure the bar alone: the open dropdown must not inflate its own offset.
                navHeight = document.getElementById('nav-bar').offsetHeight + (parseFloat(getComputedStyle(nav).paddingTop) || 0);
                const hero = document.getElementById('hero-section');
                heroBoundary = hero ? hero.getBoundingClientRect().bottom + window.scrollY : 0;
                document.documentElement.style.setProperty('--bj-nav-height', navHeight + 'px');
                update();
            };
            const navObserver = new ResizeObserver(measureNav);
            navObserver.observe(nav);
            const heroSection = document.getElementById('hero-section');
            if (heroSection) navObserver.observe(heroSection);
            window.addEventListener('resize', measureNav, { passive: true });
            nav.addEventListener('focusin', () => { hidden = false; scrollTravel = 0; update(); });
            measureNav();
        }

        /* ── Mobile menu ── */
        function openMenu() {
            menuOpen = true;
            mobileMenu.classList.replace('menu-close','menu-open');
            mobileMenu.inert = false;
            mobileMenu.setAttribute('aria-hidden', 'false');
            menuIcon.textContent = 'close';
            menuBtn.setAttribute('aria-expanded','true');
            setNav(LIGHT.solid);
            applyTokens(LIGHT);
            document.body.style.overflow = 'hidden';
            mobileMenu.querySelector('a')?.focus({ preventScroll: true });
        }
        function closeMenu() {
            menuOpen = false;
            mobileMenu.classList.replace('menu-open','menu-close');
            mobileMenu.inert = true;
            mobileMenu.setAttribute('aria-hidden', 'true');
            menuIcon.textContent = 'menu';
            menuBtn.setAttribute('aria-expanded','false');
            document.body.style.overflow = '';
            update();
        }

        if (menuBtn && mobileMenu) {
            menuBtn.addEventListener('click', function() { menuOpen ? closeMenu() : openMenu(); });
            mobileMenu.querySelectorAll('a').forEach(function(a) { a.addEventListener('click', closeMenu); });
            document.addEventListener('click', function(e) { if (menuOpen && !nav.contains(e.target)) closeMenu(); });
            document.addEventListener('keydown', function(e) {
                if (!menuOpen) return;
                if (e.key === 'Escape') { closeMenu(); menuBtn.focus({ preventScroll: true }); }
                if (e.key === 'Tab') {
                    const links = mobileMenu.querySelectorAll('a');
                    const lastLink = links[links.length - 1];
                    if (e.shiftKey && document.activeElement === menuBtn) { e.preventDefault(); lastLink?.focus(); }
                    else if (!e.shiftKey && document.activeElement === lastLink) { e.preventDefault(); menuBtn.focus(); }
                }
            });
            window.addEventListener('resize', function() { if (window.innerWidth >= 1280 && menuOpen) closeMenu(); });
        }

    })();

    /* Motion runtime is initialized centrally in public/js/site.js. */
    </script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@14.3.0/swiper-bundle.min.js" integrity="sha384-nimz5qRuF8SOYqiuzkhgKleYiz6jIj9pUhB/LlAAsbB6I3fI9v9s5RMwMTzEyOAY" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://unpkg.com/lenis@1.3.27/dist/lenis.min.js" integrity="sha384-R18XzqnxvVLEF+BYfhpmDx30v7eP83fAckyfoRzK7/Uf6nGqufcmsk0eAKo7S3RU" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script defer src="{{ asset('js/site.js') . '?v=' . filemtime(public_path('js/site.js')) }}"></script>
    <script defer src="{{ asset('js/nature-refresh.js') . '?v=' . filemtime(public_path('js/nature-refresh.js')) }}"></script>
    <script defer src="{{ asset('js/waterfall-experience.js') . '?v=' . filemtime(public_path('js/waterfall-experience.js')) }}"></script>
    @if (Route::is('landing', 'restoran'))
    <script defer src="{{ asset('js/photo-slideshow.js') . '?v=' . filemtime(public_path('js/photo-slideshow.js')) }}"></script>
    <script defer src="{{ asset('js/home-flow.js') . '?v=' . filemtime(public_path('js/home-flow.js')) }}"></script>
    @include('partials.photo-viewer')
    <script defer src="{{ asset('js/photo-viewer.js') . '?v=' . filemtime(public_path('js/photo-viewer.js')) }}"></script>
    @endif
    <script defer src="{{ asset('js/section-refinement.js') . '?v=' . filemtime(public_path('js/section-refinement.js')) }}"></script>
    <script defer src="{{ asset('js/booking-operations.js') . '?v=' . filemtime(public_path('js/booking-operations.js')) }}"></script>
    @stack('scripts')
    @if (Route::is('restoran'))<script defer src="{{ asset('js/restaurant-film.js') . '?v=' . filemtime(public_path('js/restaurant-film.js')) }}"></script>@endif
</body>
</html>
