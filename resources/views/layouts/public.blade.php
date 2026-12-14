<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ isset($title) ? $title . ' — ' . config('app.name', 'Randz.dev') : config('app.name', 'Randz.dev') . ' — Portfolio' }}</title>

        <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
        <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">

        @if (! empty($metaRobots))
            <meta name="robots" content="{{ $metaRobots }}">
        @endif

        @if (! empty($metaDescription))
            <meta name="description" content="{{ $metaDescription }}">
        @endif

        @if (! empty($canonicalUrl))
            <link rel="canonical" href="{{ $canonicalUrl }}">
        @endif

        @php
            $pageTitle = isset($title) ? trim(strip_tags((string) $title)) : config('app.name', 'Randz.dev') . ' — Portfolio';
            $pageDescription = ! empty($metaDescription)
                ? trim(strip_tags((string) $metaDescription))
                : __(config('portfolio.profile.headline', 'I develop functional web applications, build backend systems, and solve real-world problems through practical software solutions.'));
            $pageUrl = ! empty($canonicalUrl) ? (string) $canonicalUrl : url()->current();
            $pageType = ! empty($metaType) ? (string) $metaType : 'website';
            $pageImage = ! empty($metaImage) ? (string) $metaImage : null;
            if ($pageImage && ! \Illuminate\Support\Str::startsWith($pageImage, ['http://', 'https://'])) {
                $pageImage = url($pageImage);
            }
        @endphp

        <!-- Open Graph / Facebook -->
        <meta property="og:site_name" content="{{ config('app.name', 'Randz.dev') }}">
        <meta property="og:title" content="{{ $pageTitle }}">
        <meta property="og:description" content="{{ $pageDescription }}">
        <meta property="og:url" content="{{ $pageUrl }}">
        <meta property="og:type" content="{{ $pageType }}">
        @if (! empty($pageImage))
            <meta property="og:image" content="{{ $pageImage }}">
        @endif

        <!-- Twitter / X Card -->
        <meta name="twitter:card" content="{{ ! empty($twitterCard) ? $twitterCard : (! empty($pageImage) ? 'summary_large_image' : 'summary') }}">
        <meta name="twitter:title" content="{{ $pageTitle }}">
        <meta name="twitter:description" content="{{ $pageDescription }}">
        @if (! empty($pageImage))
            <meta name="twitter:image" content="{{ $pageImage }}">
        @endif

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Theme Initialization (prevents flash of unthemed content) -->
        <script data-theme-init>
            (function() {
                try {
                    const theme = localStorage.getItem('theme') || 'system';
                    const isDark = theme === 'dark' || (theme === 'system' && window.matchMedia('(prefers-color-scheme: dark)').matches);
                    if (isDark) {
                        document.documentElement.classList.add('dark');
                    } else {
                        document.documentElement.classList.remove('dark');
                    }
                } catch (_) {}
            })();
        </script>

        @stack('head-scripts')

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-gray-50 dark:bg-gray-900 text-gray-900 dark:text-gray-100 flex flex-col min-h-screen transition-colors duration-200">
        @php
            $headerProfile = config('portfolio.profile', []);
            $headerRawCvUrl = $headerProfile['cv_url'] ?? null;
            $headerCvUrl = is_string($headerRawCvUrl) ? trim($headerRawCvUrl) : '';
            $hasHeaderCvUrl = $headerCvUrl !== '' && \Illuminate\Support\Str::startsWith($headerCvUrl, ['http://', 'https://', '/']);
        @endphp

        <!-- Navigation -->
        <header x-data="{ mobileMenuOpen: false, aboutMenuOpen: false }"
                @keydown.escape.window="mobileMenuOpen = false; aboutMenuOpen = false"
                class="print-hidden bg-white/95 dark:bg-gray-900/95 backdrop-blur-sm border-b border-gray-200 dark:border-gray-800 sticky top-0 z-30 transition-colors duration-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16 items-center">
                    <div class="flex items-center space-x-8">
                        <a href="{{ url('/') }}" class="group flex items-center gap-2.5 font-bold text-lg text-gray-900 dark:text-white">
                            <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-violet-500 to-indigo-600 text-sm font-black text-white shadow-lg shadow-violet-500/30">R</span>
                            <span class="tracking-tight transition group-hover:text-violet-600 dark:group-hover:text-violet-300">{{ config('app.name', 'Randz.dev') }}</span>
                        </a>

                        <nav aria-label="{{ __('Primary Navigation') }}" class="hidden md:flex space-x-6 text-sm font-medium">
                            <a href="{{ route('home') }}"
                               class="relative transition {{ request()->routeIs('home') ? 'font-semibold text-gray-900 after:absolute after:-bottom-0.5 after:left-0 after:h-0.5 after:w-full after:rounded-full after:bg-gradient-to-r after:from-violet-500 after:to-indigo-500 dark:text-white' : 'text-gray-600 dark:text-gray-300 hover:text-violet-600 dark:hover:text-violet-300' }}">
                                {{ __('Home') }}
                            </a>
                            <div class="relative" @mouseenter="aboutMenuOpen = true" @mouseleave="aboutMenuOpen = false">
                                <button type="button"
                                        @click="aboutMenuOpen = ! aboutMenuOpen"
                                        :aria-expanded="aboutMenuOpen.toString()"
                                        aria-haspopup="true"
                                        aria-controls="about-dropdown"
                                        class="relative inline-flex items-center gap-1 transition {{ request()->routeIs('about') || request()->routeIs('certificates.*') ? 'font-semibold text-gray-900 after:absolute after:-bottom-0.5 after:left-0 after:h-0.5 after:w-full after:rounded-full after:bg-gradient-to-r after:from-violet-500 after:to-indigo-500 dark:text-white' : 'text-gray-600 dark:text-gray-300 hover:text-violet-600 dark:hover:text-violet-300' }}">
                                    {{ __('About') }}
                                    <svg class="h-3.5 w-3.5 transition-transform duration-200" :class="{ 'rotate-180': aboutMenuOpen }" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </button>

                                <div id="about-dropdown"
                                     x-show="aboutMenuOpen"
                                     x-cloak
                                     x-transition:enter="transition ease-out duration-150"
                                     x-transition:enter-start="opacity-0 translate-y-1"
                                     x-transition:enter-end="opacity-100 translate-y-0"
                                     x-transition:leave="transition ease-in duration-100"
                                     x-transition:leave-start="opacity-100 translate-y-0"
                                     x-transition:leave-end="opacity-0 translate-y-1"
                                     class="absolute left-0 top-full pt-3 w-64">
                                    <div class="rounded-2xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-2 shadow-xl shadow-gray-900/5 dark:shadow-black/30">
                                        <a href="{{ route('about') }}#about-me" class="block rounded-lg px-3 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-violet-50 dark:hover:bg-violet-950/60 hover:text-violet-700 dark:hover:text-violet-300 transition">
                                            {{ __('About Me') }}
                                        </a>
                                        @if ($hasHeaderCvUrl)
                                            <a href="{{ $headerCvUrl }}" target="_blank" rel="noopener noreferrer" class="flex items-center justify-between rounded-lg px-3 py-2 text-sm font-semibold text-gray-700 dark:text-gray-300 hover:bg-violet-50 dark:hover:bg-violet-950/60 hover:text-violet-700 dark:hover:text-violet-300 transition">
                                                <span>{{ __('Resume / CV') }}</span>
                                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                                </svg>
                                            </a>
                                        @endif
                                        <a href="{{ route('about') }}#experience" class="block rounded-lg px-3 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-violet-50 dark:hover:bg-violet-950/60 hover:text-violet-700 dark:hover:text-violet-300 transition">
                                            {{ __('Experience') }}
                                        </a>
                                        <a href="{{ route('about') }}#skills" class="block rounded-lg px-3 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-violet-50 dark:hover:bg-violet-950/60 hover:text-violet-700 dark:hover:text-violet-300 transition">
                                            {{ __('Skills') }}
                                        </a>
                                        <a href="{{ route('about') }}#journey" class="block rounded-lg px-3 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-violet-50 dark:hover:bg-violet-950/60 hover:text-violet-700 dark:hover:text-violet-300 transition">
                                            {{ __('Journey') }}
                                        </a>
                                        <a href="{{ route('about') }}#education" class="block rounded-lg px-3 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-violet-50 dark:hover:bg-violet-950/60 hover:text-violet-700 dark:hover:text-violet-300 transition">
                                            {{ __('Education') }}
                                        </a>
                                        <a href="{{ route('certificates.index') }}" class="block rounded-lg px-3 py-2 text-sm font-semibold text-gray-700 dark:text-gray-300 hover:bg-violet-50 dark:hover:bg-violet-950/60 hover:text-violet-700 dark:hover:text-violet-300 transition">
                                            {{ __('Certifications & Achievements') }}
                                        </a>
                                        <div class="my-1 border-t border-gray-100 dark:border-gray-700"></div>
                                        <a href="{{ route('contact') }}" class="block rounded-lg px-3 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-violet-50 dark:hover:bg-violet-950/60 hover:text-violet-700 dark:hover:text-violet-300 transition">
                                            {{ __('Contact Me') }}
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <a href="{{ route('projects.index') }}"
                               class="relative transition {{ request()->routeIs('projects.*') ? 'font-semibold text-gray-900 after:absolute after:-bottom-0.5 after:left-0 after:h-0.5 after:w-full after:rounded-full after:bg-gradient-to-r after:from-violet-500 after:to-indigo-500 dark:text-white' : 'text-gray-600 dark:text-gray-300 hover:text-violet-600 dark:hover:text-violet-300' }}">
                                {{ __('Projects') }}
                            </a>
                            <a href="{{ route('blog.index') }}"
                               class="relative transition {{ request()->routeIs('blog.*') ? 'font-semibold text-gray-900 after:absolute after:-bottom-0.5 after:left-0 after:h-0.5 after:w-full after:rounded-full after:bg-gradient-to-r after:from-violet-500 after:to-indigo-500 dark:text-white' : 'text-gray-600 dark:text-gray-300 hover:text-violet-600 dark:hover:text-violet-300' }}">
                                {{ __('Blog') }}
                            </a>
                            <a href="{{ route('learn.index') }}"
                               class="relative transition {{ request()->routeIs('learn.*') ? 'font-semibold text-gray-900 after:absolute after:-bottom-0.5 after:left-0 after:h-0.5 after:w-full after:rounded-full after:bg-gradient-to-r after:from-violet-500 after:to-indigo-500 dark:text-white' : 'text-gray-600 dark:text-gray-300 hover:text-violet-600 dark:hover:text-violet-300' }}">
                                {{ __('Learn') }}
                            </a>
                            <a href="{{ route('contact') }}"
                               class="relative transition {{ request()->routeIs('contact*') ? 'font-semibold text-gray-900 after:absolute after:-bottom-0.5 after:left-0 after:h-0.5 after:w-full after:rounded-full after:bg-gradient-to-r after:from-violet-500 after:to-indigo-500 dark:text-white' : 'text-gray-600 dark:text-gray-300 hover:text-violet-600 dark:hover:text-violet-300' }}">
                                {{ __('Contact') }}
                            </a>
                        </nav>
                    </div>

                    <div class="flex items-center gap-1.5 sm:gap-2.5">
                        <a href="{{ route('search') }}"
                           class="inline-flex transition {{ request()->routeIs('search') ? 'text-indigo-600 dark:text-indigo-400' : 'text-gray-600 dark:text-gray-300 hover:text-violet-600 dark:hover:text-violet-300' }} p-2 rounded-xl hover:bg-gray-100 dark:hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                           title="{{ __('Search') }}"
                           aria-label="{{ __('Search') }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </a>

                        {{-- Language Switcher (EN / ID) --}}
                        <div class="inline-flex items-center rounded-xl border border-gray-200 dark:border-gray-700 bg-gray-100/80 dark:bg-gray-800/80 p-0.5 text-[11px] sm:text-xs font-semibold"
                             role="group"
                             aria-label="{{ __('Language selector') }}"
                             data-language-switcher>
                            <form method="POST" action="{{ route('locale.update') }}" class="inline">
                                @csrf
                                <input type="hidden" name="locale" value="en">
                                <button type="submit"
                                        data-set-locale="en"
                                        aria-pressed="{{ app()->getLocale() === 'en' ? 'true' : 'false' }}"
                                        class="px-2 py-1 rounded-lg transition cursor-pointer {{ app()->getLocale() === 'en' ? 'bg-white dark:bg-gray-700 text-violet-600 dark:text-violet-300 shadow-xs' : 'text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white' }}">
                                    EN
                                </button>
                            </form>
                            <form method="POST" action="{{ route('locale.update') }}" class="inline">
                                @csrf
                                <input type="hidden" name="locale" value="id">
                                <button type="submit"
                                        data-set-locale="id"
                                        aria-pressed="{{ app()->getLocale() === 'id' ? 'true' : 'false' }}"
                                        class="px-2 py-1 rounded-lg transition cursor-pointer {{ app()->getLocale() === 'id' ? 'bg-white dark:bg-gray-700 text-violet-600 dark:text-violet-300 shadow-xs' : 'text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white' }}">
                                    ID
                                </button>
                            </form>
                        </div>

                        {{-- Theme Toggle Component --}}
                        <x-theme-toggle />

                        @if ($hasHeaderCvUrl)
                            <a href="{{ $headerCvUrl }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="hidden lg:inline-flex items-center px-3.5 py-1.5 rounded-lg bg-gradient-to-r from-violet-600 to-indigo-600 text-white text-xs font-semibold shadow-sm hover:from-violet-500 hover:to-indigo-500 transition">
                                {{ __('Resume / CV') }}
                            </a>
                        @endif

                        <div class="hidden sm:flex items-center gap-2">
                            @auth
                                <a href="{{ route('dashboard') }}" class="text-sm font-medium text-gray-700 dark:text-gray-300 hover:text-indigo-600 dark:hover:text-indigo-400 transition px-2 py-1">
                                    {{ __('Dashboard') }}
                                </a>
                            @else
                                <a href="{{ route('login') }}" class="text-sm font-medium text-gray-600 dark:text-gray-300 hover:text-violet-600 dark:hover:text-violet-300 transition px-2 py-1">
                                    {{ __('Log in') }}
                                </a>
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="inline-flex items-center px-3.5 py-1.5 bg-gray-900 dark:bg-gray-100 text-white dark:text-gray-900 text-xs font-semibold rounded-lg hover:bg-gray-800 dark:hover:bg-gray-200 transition">
                                        {{ __('Register') }}
                                    </a>
                                @endif
                            @endauth
                        </div>

                        <button type="button"
                                @click="mobileMenuOpen = ! mobileMenuOpen"
                                :aria-expanded="mobileMenuOpen.toString()"
                                aria-controls="mobile-public-navigation"
                                aria-label="{{ __('Toggle navigation menu') }}"
                                data-mobile-nav-trigger
                                class="md:hidden inline-flex items-center justify-center p-2 rounded-xl text-gray-600 dark:text-gray-300 hover:text-violet-600 dark:hover:text-violet-300 hover:bg-gray-100 dark:hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition">
                            <svg :class="{'hidden': mobileMenuOpen, 'block': ! mobileMenuOpen}" class="block h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                            <svg :class="{'block': mobileMenuOpen, 'hidden': ! mobileMenuOpen}" class="hidden h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Mobile Navigation Drawer -->
            <div id="mobile-public-navigation"
                 data-mobile-nav-menu
                 :class="{'block': mobileMenuOpen, 'hidden': ! mobileMenuOpen}"
                 class="hidden md:hidden border-t border-gray-200 dark:border-gray-800 bg-white dark:bg-gray-900 transition-colors duration-200">
                <nav aria-label="{{ __('Mobile Navigation') }}" class="px-4 py-3 space-y-1 text-sm font-medium">
                    <a href="{{ route('home') }}"
                       class="block px-3 py-2 rounded-lg transition {{ request()->routeIs('home') ? 'bg-violet-50 dark:bg-violet-950/60 text-violet-600 dark:text-violet-400 font-semibold' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800' }}">
                        {{ __('Home') }}
                    </a>
                    <a href="{{ route('about') }}"
                       class="block px-3 py-2 rounded-lg transition {{ request()->routeIs('about') || request()->routeIs('certificates.*') ? 'bg-violet-50 dark:bg-violet-950/60 text-violet-600 dark:text-violet-400 font-semibold' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800' }}">
                        {{ __('About') }}
                    </a>
                    <div class="ml-3 border-l border-gray-200 dark:border-gray-700 pl-3 space-y-1">
                        <a href="{{ route('about') }}#about-me"
                           class="block px-3 py-1.5 rounded-lg text-xs font-medium text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 hover:text-violet-600 dark:hover:text-violet-300 transition">
                            {{ __('About Me') }}
                        </a>
                        <a href="{{ route('about') }}#experience"
                           class="block px-3 py-1.5 rounded-lg text-xs font-medium text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 hover:text-violet-600 dark:hover:text-violet-300 transition">
                            {{ __('Experience') }}
                        </a>
                        <a href="{{ route('about') }}#skills"
                           class="block px-3 py-1.5 rounded-lg text-xs font-medium text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 hover:text-violet-600 dark:hover:text-violet-300 transition">
                            {{ __('Skills') }}
                        </a>
                        <a href="{{ route('about') }}#journey"
                           class="block px-3 py-1.5 rounded-lg text-xs font-medium text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 hover:text-violet-600 dark:hover:text-violet-300 transition">
                            {{ __('Journey') }}
                        </a>
                        <a href="{{ route('about') }}#education"
                           class="block px-3 py-1.5 rounded-lg text-xs font-medium text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 hover:text-violet-600 dark:hover:text-violet-300 transition">
                            {{ __('Education') }}
                        </a>
                        <a href="{{ route('certificates.index') }}"
                           class="block px-3 py-1.5 rounded-lg text-xs font-semibold text-gray-600 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 hover:text-violet-600 dark:hover:text-violet-300 transition">
                            {{ __('Certifications & Achievements') }}
                        </a>
                    </div>
                    <a href="{{ route('projects.index') }}"
                       class="block px-3 py-2 rounded-lg transition {{ request()->routeIs('projects.*') ? 'bg-violet-50 dark:bg-violet-950/60 text-violet-600 dark:text-violet-400 font-semibold' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800' }}">
                        {{ __('Projects') }}
                    </a>
                    <a href="{{ route('blog.index') }}"
                       class="block px-3 py-2 rounded-lg transition {{ request()->routeIs('blog.*') ? 'bg-violet-50 dark:bg-violet-950/60 text-violet-600 dark:text-violet-400 font-semibold' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800' }}">
                        {{ __('Blog') }}
                    </a>
                    <a href="{{ route('learn.index') }}"
                       class="block px-3 py-2 rounded-lg transition {{ request()->routeIs('learn.*') ? 'bg-violet-50 dark:bg-violet-950/60 text-violet-600 dark:text-violet-400 font-semibold' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800' }}">
                        {{ __('Learn') }}
                    </a>
                    <a href="{{ route('contact') }}"
                       class="block px-3 py-2 rounded-lg transition {{ request()->routeIs('contact*') ? 'bg-violet-50 dark:bg-violet-950/60 text-violet-600 dark:text-violet-400 font-semibold' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800' }}">
                        {{ __('Contact') }}
                    </a>

                    @if ($hasHeaderCvUrl)
                        <a href="{{ $headerCvUrl }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="block mx-1 mt-2 px-3 py-2 text-center rounded-lg bg-gradient-to-r from-violet-600 to-indigo-600 text-white font-semibold hover:from-violet-500 hover:to-indigo-500 transition">
                            {{ __('Resume / CV') }}
                        </a>
                    @endif

                    <div class="sm:hidden pt-3 mt-2 border-t border-gray-200 dark:border-gray-800 flex items-center gap-3 px-1">
                        @auth
                            <a href="{{ route('dashboard') }}" class="w-full text-center px-3 py-2 rounded-lg bg-indigo-600 text-white font-semibold hover:bg-indigo-700 transition">
                                {{ __('Dashboard') }}
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="flex-1 text-center px-3 py-2 rounded-lg border border-gray-300 dark:border-gray-700 text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800 transition">
                                {{ __('Log in') }}
                            </a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="flex-1 text-center px-3 py-2 rounded-lg bg-gray-900 dark:bg-gray-100 text-white dark:text-gray-900 font-semibold hover:bg-gray-800 dark:hover:bg-gray-200 transition">
                                    {{ __('Register') }}
                                </a>
                            @endif
                        @endauth
                    </div>
                </nav>
            </div>
        </header>

        <!-- Main Content -->
        <main class="grow">
            {{ $slot }}
        </main>

        <!-- Footer -->
        <footer class="print-hidden bg-white dark:bg-gray-950 border-t border-gray-200 dark:border-gray-800 mt-16 transition-colors duration-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-8 pb-10 border-b border-gray-200 dark:border-gray-800">
                    {{-- Brand & Status Column --}}
                    <div class="sm:col-span-2 lg:col-span-5 space-y-4">
                        <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5 font-bold text-lg text-gray-900 dark:text-white hover:text-indigo-600 dark:hover:text-indigo-400 transition">
                            <x-application-logo class="h-7 w-auto fill-current text-indigo-600 dark:text-indigo-400" />
                            <span>{{ config('app.name', 'Randz.dev') }}</span>
                        </a>

                        <p class="text-sm text-gray-600 dark:text-gray-400 max-w-sm leading-relaxed">
                            {{ __(config('portfolio.profile.headline', 'I develop functional web applications, build backend systems, and solve real-world problems through practical software solutions.')) }}
                        </p>

                        <div>
                            <a href="{{ url('/up') }}"
                               rel="nofollow"
                               class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-medium bg-emerald-50 dark:bg-emerald-950/50 text-emerald-700 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800/60 hover:bg-emerald-100 dark:hover:bg-emerald-900/60 transition">
                                <span class="w-2 h-2 rounded-full bg-emerald-500" aria-hidden="true"></span>
                                <span>{{ __('All systems operational') }}</span>
                            </a>
                        </div>
                    </div>

                    {{-- Quick Navigation Column --}}
                    <div class="lg:col-span-2 space-y-3">
                        <h3 class="text-xs font-semibold uppercase tracking-wider text-gray-900 dark:text-gray-100">
                            {{ __('Navigation') }}
                        </h3>
                        <ul class="space-y-2.5 text-sm text-gray-600 dark:text-gray-400">
                            <li>
                                <a href="{{ route('home') }}" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition">
                                    {{ __('Home') }}
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('projects.index') }}" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition">
                                    {{ __('Projects') }}
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('learn.index') }}" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition">
                                    {{ __('Learning') }}
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('blog.index') }}" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition">
                                    {{ __('Blog') }}
                                </a>
                            </li>
                        </ul>
                    </div>

                    {{-- Resources & Contact Column --}}
                    <div class="lg:col-span-2 space-y-3">
                        <h3 class="text-xs font-semibold uppercase tracking-wider text-gray-900 dark:text-gray-100">
                            {{ __('Resources') }}
                        </h3>
                        <ul class="space-y-2.5 text-sm text-gray-600 dark:text-gray-400">
                            <li>
                                <a href="{{ route('about') }}" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition">
                                    {{ __('About') }}
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('certificates.index') }}" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition">
                                    {{ __('Certificates') }}
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('contact') }}" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition">
                                    {{ __('Contact') }}
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('sitemap') }}" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition">
                                    {{ __('Sitemap') }}
                                </a>
                            </li>
                        </ul>
                    </div>

                    {{-- Connect / Social Column --}}
                    <div class="sm:col-span-2 lg:col-span-3 space-y-3">
                        <h3 class="text-xs font-semibold uppercase tracking-wider text-gray-900 dark:text-gray-100">
                            {{ __('Connect') }}
                        </h3>
                        <ul class="space-y-2.5 text-sm text-gray-600 dark:text-gray-400">
                            @if (! empty(config('portfolio.social.github')))
                                <li>
                                    <a href="{{ config('portfolio.social.github') }}"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       class="group inline-flex items-center gap-2.5 hover:text-indigo-600 dark:hover:text-indigo-300 transition-colors duration-200">
                                        <span class="inline-flex items-center justify-center w-7 h-7 rounded-md bg-gray-100 dark:bg-slate-800/60 border border-gray-200 dark:border-slate-700 text-gray-500 dark:text-slate-400 group-hover:bg-indigo-50 dark:group-hover:bg-indigo-500/10 group-hover:border-indigo-300 dark:group-hover:border-indigo-500/40 group-hover:text-indigo-600 dark:group-hover:text-indigo-300 transition-colors duration-200 shrink-0">
                                            <x-si-github class="w-4 h-4" aria-hidden="true" />
                                        </span>
                                        <span>{{ __('GitHub') }}</span>
                                    </a>
                                </li>
                            @endif
                            @if (! empty(config('portfolio.social.linkedin')))
                                <li>
                                    <a href="{{ config('portfolio.social.linkedin') }}"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       class="group inline-flex items-center gap-2.5 hover:text-indigo-600 dark:hover:text-indigo-300 transition-colors duration-200">
                                        <span class="inline-flex items-center justify-center w-7 h-7 rounded-md bg-gray-100 dark:bg-slate-800/60 border border-gray-200 dark:border-slate-700 text-gray-500 dark:text-slate-400 group-hover:bg-indigo-50 dark:group-hover:bg-indigo-500/10 group-hover:border-indigo-300 dark:group-hover:border-indigo-500/40 group-hover:text-indigo-600 dark:group-hover:text-indigo-300 transition-colors duration-200 shrink-0">
                                            <x-linkedin-icon class="w-4 h-4" aria-hidden="true" />
                                        </span>
                                        <span>{{ __('LinkedIn') }}</span>
                                    </a>
                                </li>
                            @endif
                            @if (! empty(config('portfolio.social.email')))
                                <li>
                                    <a href="mailto:{{ config('portfolio.social.email') }}"
                                       class="group inline-flex items-center gap-2.5 hover:text-indigo-600 dark:hover:text-indigo-300 transition-colors duration-200">
                                        <span class="inline-flex items-center justify-center w-7 h-7 rounded-md bg-gray-100 dark:bg-slate-800/60 border border-gray-200 dark:border-slate-700 text-gray-500 dark:text-slate-400 group-hover:bg-indigo-50 dark:group-hover:bg-indigo-500/10 group-hover:border-indigo-300 dark:group-hover:border-indigo-500/40 group-hover:text-indigo-600 dark:group-hover:text-indigo-300 transition-colors duration-200 shrink-0">
                                            <x-heroicon-o-envelope class="w-4 h-4" aria-hidden="true" />
                                        </span>
                                        <span>{{ config('portfolio.social.email') }}</span>
                                    </a>
                                </li>
                            @endif
                        </ul>
                    </div>
                </div>

                <div class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-gray-500 dark:text-gray-400">
                    <p>&copy; {{ date('Y') }} {{ config('app.name', 'Randz.dev') }}. {{ __('Portfolio & Programming Learning Platform.') }}</p>
                    <p class="text-gray-400 dark:text-gray-500">{{ __('Build. Learn. Document. Share.') }}</p>
                </div>
            </div>
        </footer>
    </body>
</html>
