<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="robots" content="noindex, nofollow">

        <title>{{ $code }} — {{ $title }} — {{ config('app.name', 'Randz.dev') }}</title>

        <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
        <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">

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

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="font-sans antialiased bg-gray-50 dark:bg-gray-900 text-gray-900 dark:text-gray-100 flex flex-col min-h-screen transition-colors duration-200">
        <header class="bg-white/95 dark:bg-gray-900/95 backdrop-blur-sm border-b border-gray-200 dark:border-gray-800">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16 items-center">
                    <a href="{{ url('/') }}" class="flex items-center space-x-2 font-bold text-lg text-gray-900 dark:text-white hover:text-indigo-600 dark:hover:text-indigo-400 transition">
                        <x-application-logo class="h-8 w-auto fill-current text-indigo-600 dark:text-indigo-400" />
                        <span>{{ config('app.name', 'Randz.dev') }}</span>
                    </a>

                    <x-theme-toggle />
                </div>
            </div>
        </header>

        <main class="grow flex items-center justify-center px-4 sm:px-6 lg:px-8 py-16">
            <div class="max-w-xl w-full bg-white dark:bg-gray-800 rounded-3xl border border-gray-200 dark:border-gray-700 p-8 sm:p-12 shadow-sm text-center space-y-6">
                <div class="inline-flex items-center px-3.5 py-1.5 rounded-full text-xs font-bold tracking-wider uppercase {{ $badgeClass ?? 'bg-indigo-50 dark:bg-indigo-950/60 text-indigo-700 dark:text-indigo-300 border border-indigo-100 dark:border-indigo-900/50' }}">
                    {{ __('Error') }} {{ $code }}
                </div>

                <div class="space-y-3">
                    <h1 class="text-3xl sm:text-4xl font-extrabold text-gray-900 dark:text-white tracking-tight">
                        {{ $heading }}
                    </h1>
                    <p class="text-base text-gray-600 dark:text-gray-300 leading-relaxed">
                        {{ $description }}
                    </p>
                </div>

                <div class="flex flex-wrap items-center justify-center gap-3 pt-2">
                    <a href="{{ url('/') }}"
                       class="inline-flex items-center px-5 py-2.5 bg-indigo-600 dark:bg-indigo-500 text-white rounded-xl text-sm font-semibold shadow-sm hover:bg-indigo-700 dark:hover:bg-indigo-600 transition">
                        {{ __('Back to Home') }}
                    </a>

                    <button type="button"
                            onclick="window.history.length > 1 ? window.history.back() : window.location.assign('{{ url('/') }}')"
                            class="inline-flex items-center px-5 py-2.5 bg-white dark:bg-gray-900 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-300 rounded-xl text-sm font-semibold hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                        {{ __('Go Back') }}
                    </button>
                </div>
            </div>
        </main>

        <footer class="bg-white dark:bg-gray-950 border-t border-gray-200 dark:border-gray-800 py-8 transition-colors duration-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-sm text-gray-500 dark:text-gray-400 space-y-2">
                <p>&copy; {{ date('Y') }} {{ config('app.name', 'Randz.dev') }}. {{ __('Portfolio & Programming Learning Platform.') }}</p>
                <p class="text-xs text-gray-400 dark:text-gray-500">{{ __('Build. Learn. Document. Share.') }}</p>
            </div>
        </footer>
    </body>
</html>
