<x-public-layout>
    <x-slot:title>{!! config('portfolio.profile.name', 'Randi') !!} — {!! __(config('portfolio.profile.role', 'Web Developer & Software Engineer')) !!}</x-slot:title>
    <x-slot:metaDescription>{{ __(config('portfolio.profile.headline', 'I develop functional web applications, build backend systems, and solve real-world problems through practical software solutions.')) }}</x-slot:metaDescription>
    <x-slot:canonicalUrl>{{ route('home') }}</x-slot:canonicalUrl>

    @pushOnce('head-scripts')
        <script data-hero-init>
            (function() {
                try {
                    if (! window.matchMedia || ! window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                        document.documentElement.classList.add('hero-pending');
                        setTimeout(function() {
                            document.documentElement.classList.remove('hero-pending');
                        }, 450);
                    }
                } catch (_) {}
            })();
        </script>
    @endPushOnce

    @php
        $trackPalettes = [
            'sky' => [
                'bar' => 'bg-sky-500 dark:bg-sky-400',
                'iconWrap' => 'bg-sky-50 dark:bg-sky-950/60 text-sky-600 dark:text-sky-400 border-sky-200 dark:border-sky-800/60',
                'badge' => 'bg-sky-50 dark:bg-sky-950/60 text-sky-700 dark:text-sky-300 border-sky-200 dark:border-sky-800',
                'roadmapBox' => 'bg-sky-50/70 dark:bg-sky-950/30 border-sky-100 dark:border-sky-900/50',
                'stepActive' => 'bg-sky-500 dark:bg-sky-400',
                'stepInactive' => 'bg-sky-200 dark:bg-sky-900/70',
                'link' => 'text-sky-700 dark:text-sky-400 hover:text-sky-800 dark:hover:text-sky-300',
                'titleHover' => 'hover:text-sky-600 dark:hover:text-sky-400',
            ],
            'emerald' => [
                'bar' => 'bg-emerald-500 dark:bg-emerald-400',
                'iconWrap' => 'bg-emerald-50 dark:bg-emerald-950/60 text-emerald-600 dark:text-emerald-400 border-emerald-200 dark:border-emerald-800/60',
                'badge' => 'bg-emerald-50 dark:bg-emerald-950/60 text-emerald-700 dark:text-emerald-300 border-emerald-200 dark:border-emerald-800',
                'roadmapBox' => 'bg-emerald-50/70 dark:bg-emerald-950/30 border-emerald-100 dark:border-emerald-900/50',
                'stepActive' => 'bg-emerald-500 dark:bg-emerald-400',
                'stepInactive' => 'bg-emerald-200 dark:bg-emerald-900/70',
                'link' => 'text-emerald-700 dark:text-emerald-400 hover:text-emerald-800 dark:hover:text-emerald-300',
                'titleHover' => 'hover:text-emerald-600 dark:hover:text-emerald-400',
            ],
            'teal' => [
                'bar' => 'bg-teal-500 dark:bg-teal-400',
                'iconWrap' => 'bg-teal-50 dark:bg-teal-950/60 text-teal-600 dark:text-teal-400 border-teal-200 dark:border-teal-800/60',
                'badge' => 'bg-teal-50 dark:bg-teal-950/60 text-teal-700 dark:text-teal-300 border-teal-200 dark:border-teal-800',
                'roadmapBox' => 'bg-teal-50/70 dark:bg-teal-950/30 border-teal-100 dark:border-teal-900/50',
                'stepActive' => 'bg-teal-500 dark:bg-teal-400',
                'stepInactive' => 'bg-teal-200 dark:bg-teal-900/70',
                'link' => 'text-teal-700 dark:text-teal-400 hover:text-teal-800 dark:hover:text-teal-300',
                'titleHover' => 'hover:text-teal-600 dark:hover:text-teal-400',
            ],
            'blue' => [
                'bar' => 'bg-blue-500 dark:bg-blue-400',
                'iconWrap' => 'bg-blue-50 dark:bg-blue-950/60 text-blue-600 dark:text-blue-400 border-blue-200 dark:border-blue-800/60',
                'badge' => 'bg-blue-50 dark:bg-blue-950/60 text-blue-700 dark:text-blue-300 border-blue-200 dark:border-blue-800',
                'roadmapBox' => 'bg-blue-50/70 dark:bg-blue-950/30 border-blue-100 dark:border-blue-900/50',
                'stepActive' => 'bg-blue-500 dark:bg-blue-400',
                'stepInactive' => 'bg-blue-200 dark:bg-blue-900/70',
                'link' => 'text-blue-700 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300',
                'titleHover' => 'hover:text-blue-600 dark:hover:text-blue-400',
            ],
        ];

        $resolveTrackStyle = static function (\App\Models\LearningPath $path, int $index) use ($trackPalettes): array {
            $slug = strtolower((string) $path->slug);
            $key = match (true) {
                str_contains($slug, 'laravel') => 'sky',
                str_contains($slug, 'php') => 'emerald',
                str_contains($slug, 'git') || str_contains($slug, 'workflow') || str_contains($slug, 'devops') => 'teal',
                default => ['sky', 'emerald', 'teal', 'blue'][$index % 4],
            };

            $icon = match (true) {
                str_contains($slug, 'git') || str_contains($slug, 'workflow') => 'branch',
                str_contains($slug, 'php') => 'code',
                default => 'layers',
            };

            return [
                'theme' => $trackPalettes[$key],
                'icon' => $icon,
            ];
        };

        $articlePalettes = [
            'blue' => [
                'borderTop' => 'border-t-blue-600 dark:border-t-blue-500',
                'header' => 'bg-blue-50 dark:bg-blue-950/40 border-b border-blue-100 dark:border-blue-900/50',
                'pill' => 'bg-blue-600 dark:bg-blue-500 text-white',
                'meta' => 'text-blue-700 dark:text-blue-300',
                'link' => 'text-blue-700 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300',
                'titleHover' => 'hover:text-blue-600 dark:hover:text-blue-400',
            ],
            'emerald' => [
                'borderTop' => 'border-t-emerald-600 dark:border-t-emerald-500',
                'header' => 'bg-emerald-50 dark:bg-emerald-950/40 border-b border-emerald-100 dark:border-emerald-900/50',
                'pill' => 'bg-emerald-600 dark:bg-emerald-500 text-white',
                'meta' => 'text-emerald-700 dark:text-emerald-300',
                'link' => 'text-emerald-700 dark:text-emerald-400 hover:text-emerald-800 dark:hover:text-emerald-300',
                'titleHover' => 'hover:text-emerald-600 dark:hover:text-emerald-400',
            ],
            'cyan' => [
                'borderTop' => 'border-t-cyan-600 dark:border-t-cyan-500',
                'header' => 'bg-cyan-50 dark:bg-cyan-950/40 border-b border-cyan-100 dark:border-cyan-900/50',
                'pill' => 'bg-cyan-600 dark:bg-cyan-500 text-white',
                'meta' => 'text-cyan-700 dark:text-cyan-300',
                'link' => 'text-cyan-700 dark:text-cyan-400 hover:text-cyan-800 dark:hover:text-cyan-300',
                'titleHover' => 'hover:text-cyan-600 dark:hover:text-cyan-400',
            ],
            'teal' => [
                'borderTop' => 'border-t-teal-600 dark:border-t-teal-500',
                'header' => 'bg-teal-50 dark:bg-teal-950/40 border-b border-teal-100 dark:border-teal-900/50',
                'pill' => 'bg-teal-600 dark:bg-teal-500 text-white',
                'meta' => 'text-teal-700 dark:text-teal-300',
                'link' => 'text-teal-700 dark:text-teal-400 hover:text-teal-800 dark:hover:text-teal-300',
                'titleHover' => 'hover:text-teal-600 dark:hover:text-teal-400',
            ],
            'indigo' => [
                'borderTop' => 'border-t-indigo-600 dark:border-t-indigo-500',
                'header' => 'bg-indigo-50 dark:bg-indigo-950/40 border-b border-indigo-100 dark:border-indigo-900/50',
                'pill' => 'bg-indigo-600 dark:bg-indigo-500 text-white',
                'meta' => 'text-indigo-700 dark:text-indigo-300',
                'link' => 'text-indigo-700 dark:text-indigo-400 hover:text-indigo-800 dark:hover:text-indigo-300',
                'titleHover' => 'hover:text-indigo-600 dark:hover:text-indigo-400',
            ],
            'rose' => [
                'borderTop' => 'border-t-rose-600 dark:border-t-rose-500',
                'header' => 'bg-rose-50 dark:bg-rose-950/40 border-b border-rose-100 dark:border-rose-900/50',
                'pill' => 'bg-rose-600 dark:bg-rose-500 text-white',
                'meta' => 'text-rose-700 dark:text-rose-300',
                'link' => 'text-rose-700 dark:text-rose-400 hover:text-rose-800 dark:hover:text-rose-300',
                'titleHover' => 'hover:text-rose-600 dark:hover:text-rose-400',
            ],
        ];

        $resolveArticleTheme = static function (\App\Models\Post $post, int $index) use ($articlePalettes): array {
            $categoryNeedle = strtolower(trim(($post->category?->slug ?? '') . ' ' . ($post->category?->name ?? '')));
            $tagNeedles = $post->tags->pluck('slug')->merge($post->tags->pluck('name'))->implode(' ');
            $combined = trim($categoryNeedle . ' ' . strtolower($tagNeedles));

            $key = match (true) {
                str_contains($categoryNeedle, 'laravel') => 'blue',
                str_contains($categoryNeedle, 'database') || str_contains($categoryNeedle, 'sql') => 'emerald',
                str_contains($categoryNeedle, 'frontend') || str_contains($categoryNeedle, 'ui') => 'cyan',
                str_contains($categoryNeedle, 'devops') || str_contains($categoryNeedle, 'git') => 'teal',
                str_contains($categoryNeedle, 'php') => 'indigo',
                str_contains($combined, 'database') || str_contains($combined, 'sql') || str_contains($combined, 'mysql') || str_contains($combined, 'eloquent') => 'emerald',
                str_contains($combined, 'laravel') => 'blue',
                str_contains($combined, 'tailwind') || str_contains($combined, 'frontend') || str_contains($combined, 'css') || str_contains($combined, 'alpine') => 'cyan',
                str_contains($combined, 'docker') || str_contains($combined, 'deployment') || str_contains($combined, 'git') => 'teal',
                str_contains($combined, 'security') => 'rose',
                str_contains($combined, 'php') || str_contains($combined, 'testing') => 'indigo',
                default => ['blue', 'emerald', 'cyan', 'indigo', 'teal'][$index % 5],
            };

            return $articlePalettes[$key];
        };
    @endphp

    <div class="py-12 space-y-20">
        {{-- 1. Hero Section --}}
        @php
            $profile = config('portfolio.profile', []);
            $rawCvUrl = $profile['cv_url'] ?? null;
            $cvUrl = is_string($rawCvUrl) ? trim($rawCvUrl) : '';
            $hasValidCvUrl = $cvUrl !== '' && \Illuminate\Support\Str::startsWith($cvUrl, ['http://', 'https://', '/']);
            $openToWork = (bool) ($profile['open_to_work'] ?? false);
            $fullName = trim((string) ($profile['name'] ?? 'Randi Mulyana'));
            $nameParts = preg_split('/\s+/', $fullName, 2) ?: [$fullName];
            $firstName = $nameParts[0] ?? $fullName;
            $lastName = $nameParts[1] ?? '';
            $tagline = $profile['tagline'] ?? 'Building digital experiences through clean code, thoughtful architecture, and practical solutions.';
            $portfolioEmail = config('portfolio.social.email');
        @endphp
        <section class="hero-container relative overflow-hidden -mt-12 pt-2 pb-8 sm:pt-3 sm:pb-10 bg-gradient-to-br from-[#070314] via-[#0a0522] to-[#140a33] text-slate-100" data-hero-section>
            {{-- Ambient glow + orbit decorations --}}
            <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
                <div class="hero-ambient-primary absolute -left-24 top-8 h-80 w-80 rounded-full sm:h-[26rem] sm:w-[26rem]"></div>
                <div class="hero-ambient-secondary absolute -right-10 top-24 h-72 w-72 rounded-full sm:h-[24rem] sm:w-[24rem]"></div>

                <div class="hero-orbit hero-orbit-lg"></div>
                <div class="hero-orbit hero-orbit-sm"></div>
                <span class="hero-orbit-dot hero-orbit-dot-a"></span>
                <span class="hero-orbit-dot hero-orbit-dot-b"></span>
                <span class="hero-orbit-dot hero-orbit-dot-c"></span>
            </div>

            <div class="relative z-10 mx-auto max-w-7xl px-4 pt-2 pb-4 sm:px-6 sm:pt-3 sm:pb-5 lg:px-8 lg:pt-4 lg:pb-6">
                <div class="grid grid-cols-1 items-center gap-10 lg:grid-cols-12">
                    {{-- Left Column: Intro, Headline, Meta, CTAs --}}
                    <div class="hero-content min-w-0 text-center lg:col-span-7 lg:text-left">
                        <span class="hero-fade-in-up hero-delay-0 inline-flex items-center gap-2.5 rounded-full border border-violet-500/30 bg-violet-500/10 px-4 py-1.5 text-xs font-semibold text-violet-200 backdrop-blur-sm">
                            <span class="h-2.5 w-2.5 rounded-full bg-gradient-to-tr from-indigo-600 via-violet-400 to-white shadow-[0_0_10px_rgba(167,139,250,0.85)]"></span>
                            {{ __('About Me') }}
                        </span>

                        <h1 class="hero-fade-in-up hero-delay-150 mt-6 text-5xl font-extrabold leading-[1.05] tracking-tight sm:text-6xl xl:text-7xl">
                            <span class="block text-slate-100">{{ __("Hi, I'm") }}</span>
                            <span class="mt-1 block">
                                <span class="text-white">{{ $firstName }}</span>
                                @if ($lastName !== '')
                                    <span class="bg-gradient-to-r from-violet-400 via-purple-400 to-indigo-400 bg-clip-text text-transparent">{{ $lastName }}</span>
                                @endif
                            </span>
                        </h1>

                        <p class="hero-fade-in-up hero-delay-250 mx-auto mt-6 max-w-xl text-base font-normal leading-relaxed text-slate-300 sm:text-lg lg:mx-0">
                            {{ __($tagline) }}
                        </p>

                        {{-- Meta Row: Location, Email, Availability --}}
                        <div class="hero-fade-in-up hero-delay-300 mt-8 flex flex-wrap items-center justify-center gap-x-6 gap-y-3 text-sm text-slate-300 lg:justify-start">
                            @if (! empty($profile['location']))
                                <span class="inline-flex items-center gap-2">
                                    <x-heroicon-o-map-pin class="h-4 w-4 text-violet-400" aria-hidden="true" />
                                    <span>{{ __($profile['location']) }}</span>
                                </span>
                            @endif

                            @if (! empty($portfolioEmail))
                                <a href="mailto:{{ $portfolioEmail }}" class="inline-flex items-center gap-2 transition hover:text-white">
                                    <x-heroicon-o-envelope class="h-4 w-4 text-violet-400" aria-hidden="true" />
                                    <span>{{ $portfolioEmail }}</span>
                                </a>
                            @endif

                            @if ($openToWork)
                                <span class="inline-flex items-center gap-2">
                                    <span class="h-2 w-2 rounded-full bg-emerald-400 shadow-[0_0_12px_rgba(52,211,153,0.9)]" aria-hidden="true"></span>
                                    <span>{{ __('Available for work') }}</span>
                                </span>
                            @endif
                        </div>

                        {{-- Call to Action --}}
                        <div class="hero-fade-in-up hero-delay-350 mt-9 flex flex-col items-stretch justify-center gap-3.5 sm:flex-row sm:items-center lg:justify-start">
                            <a href="{{ route('contact') }}"
                               class="group inline-flex items-center justify-center gap-2 rounded-full bg-gradient-to-r from-violet-600 to-indigo-600 px-7 py-3.5 text-sm font-semibold text-white shadow-[0_10px_30px_rgba(124,58,237,0.45)] transition hover:from-violet-500 hover:to-indigo-500">
                                <x-heroicon-o-paper-airplane class="h-4 w-4" aria-hidden="true" />
                                <span>{{ __("Let's Talk") }}</span>
                                <svg class="h-4 w-4 transition-transform duration-200 group-hover:translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                </svg>
                            </a>

                            @if ($hasValidCvUrl)
                                <a href="{{ $cvUrl }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="inline-flex items-center justify-center gap-2 rounded-full border border-violet-500/40 bg-white/5 px-7 py-3.5 text-sm font-semibold text-slate-100 backdrop-blur transition hover:border-violet-400/70 hover:bg-violet-500/10">
                                    <x-heroicon-o-arrow-down-tray class="h-4 w-4" aria-hidden="true" />
                                    <span>{{ __('Download CV') }}</span>
                                </a>
                            @endif
                        </div>
                    </div>

                    {{-- Right Column: Portrait with Floating Tech Tiles --}}
                    <div class="hero-visual relative mx-auto w-full max-w-md lg:col-span-5 lg:max-w-none">
                        <div class="hero-illustration hero-illustration-float relative flex items-end justify-center pt-0">
                            <div class="hero-photo-blob" aria-hidden="true"></div>

                            <div class="hero-photo-frame">
                                <img src="{{ asset('images/profile/randi-mulyana.webp') }}"
                                     alt="{{ $fullName }}"
                                     width="1000"
                                     height="1410"
                                     fetchpriority="high"
                                     class="hero-photo">
                            </div>

                            {{-- Floating decorative tiles --}}
                            <div class="hero-tech-tile hero-tech-tile-code" aria-hidden="true">
                                <x-heroicon-o-code-bracket class="h-7 w-7 text-violet-400 sm:h-8 sm:w-8" />
                            </div>

                            <div class="hero-tech-tile hero-tech-tile-laravel" aria-hidden="true">
                                <svg viewBox="0 0 50 52" class="h-9 w-9 sm:h-11 sm:w-11" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M49.626 11.564a.809.809 0 0 1 .028.209v10.972a.8.8 0 0 1-.402.694l-9.209 5.302V39.25c0 .286-.152.55-.4.694L20.42 51.01c-.044.025-.092.041-.14.058-.018.006-.035.017-.054.022a.805.805 0 0 1-.41 0c-.022-.006-.042-.018-.063-.026-.044-.016-.09-.03-.132-.054L.402 39.944A.801.801 0 0 1 0 39.25V6.334c0-.072.01-.142.028-.21.006-.023.02-.044.028-.067.015-.042.029-.085.051-.124.015-.026.037-.047.055-.071.023-.032.044-.065.072-.093.023-.022.052-.038.077-.058.03-.023.058-.05.091-.069h.001L9.612.33a.804.804 0 0 1 .803 0l9.208 5.311h.002c.033.02.061.045.091.069.026.02.054.036.077.058.028.028.049.06.072.093.018.024.04.045.055.071.022.04.036.082.051.124.009.023.022.044.028.068a.809.809 0 0 1 .028.209v20.559l7.605-4.38V11.773c0-.072.01-.142.028-.21.007-.023.02-.044.028-.067.015-.042.029-.085.052-.124.014-.026.036-.047.054-.071.023-.032.044-.065.072-.093.023-.022.052-.038.077-.058.03-.024.058-.05.091-.069h.002l9.208-5.311a.804.804 0 0 1 .803 0l9.208 5.311c.033.02.061.045.091.069.026.02.054.036.077.058.028.028.05.06.072.093.018.024.04.045.055.071.022.04.036.082.051.124.009.023.022.044.028.068Zm-1.577 10.72V13.16l-3.337 1.922-4.267 2.457v9.124l7.604-4.38Zm-9.208 16.504V29.66l-4.201 2.4-13.816 7.892v9.216l18.017-10.38ZM1.605 7.721v31.066l17.614 10.149v-9.214L10.01 34.51c-.002 0-.002-.001-.003-.002l-.002-.001c-.032-.019-.06-.044-.089-.067-.026-.02-.055-.036-.078-.059-.001 0-.002 0-.002-.001-.027-.027-.047-.059-.07-.09-.019-.025-.041-.047-.057-.074h-.001c-.02-.036-.033-.076-.047-.114-.01-.026-.024-.05-.03-.076-.018-.067-.028-.137-.028-.208V12.345l-4.267-2.457-3.337-1.922Zm8.409-5.768L2.411 6.335l7.603 4.38 7.602-4.38-7.602-4.382Zm4.675 30.894 3.732-2.15V9.112l-3.337 1.922-4.267 2.457v19.893l3.872 2.23v-.767ZM38.84 7.394l-7.603 4.38 7.603 4.381 7.603-4.381-7.603-4.38Zm-8.407 15.146 7.604 4.38v-9.124l-4.267-2.457-3.337-1.922v9.123ZM20.016 38.58l13.663-7.805 4.349-2.485-7.603-4.379-9.193 5.293-.008.005-10.793 6.214 9.585 3.157Z" fill="#FF3B2F"/>
                                </svg>
                            </div>

                            <div class="hero-tech-tile hero-tech-tile-node" aria-hidden="true">
                                <svg viewBox="0 0 24 24" class="h-7 w-7 sm:h-8 sm:w-8" fill="none">
                                    <path d="M12 2L20.66 7V17L12 22L3.34 17V7L12 2Z" stroke="#84cc16" stroke-width="1.8" fill="#84cc16" fill-opacity="0.16" />
                                    <text x="12" y="15" text-anchor="middle" fill="#a3e635" font-size="8.5" font-weight="800" font-family="ui-sans-serif, system-ui, sans-serif">JS</text>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Scroll Hint --}}
                <div class="hero-fade-in-up hero-delay-450 mt-6 flex items-center justify-center gap-3 text-[11px] font-semibold uppercase tracking-[0.25em] text-slate-400 lg:mt-4 lg:justify-start">
                    <span class="hero-mouse" aria-hidden="true"></span>
                    <span>{{ __('Scroll to explore') }}</span>
                    <span class="h-px w-20 bg-gradient-to-r from-violet-500/60 to-transparent" aria-hidden="true"></span>
                </div>
            </div>
        </section>

        {{-- 2. Introduction Section --}}
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 rounded-3xl border border-gray-200 dark:border-gray-700 p-8 sm:p-12 shadow-sm max-w-4xl mx-auto text-center space-y-4">
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white tracking-tight">
                    {{ __('About My Work & Philosophy') }}
                </h2>
                <p class="text-base sm:text-lg text-gray-600 dark:text-gray-300 leading-relaxed font-normal">
                    {{ __(config('portfolio.profile.bio', 'Passionate software engineer focused on building production-grade web systems, clean backend architecture, and sharing practical programming knowledge.')) }}
                </p>
                <div class="pt-2">
                    <a href="{{ route('about') }}" class="inline-flex items-center text-sm font-semibold text-indigo-600 dark:text-indigo-400 hover:text-indigo-700 dark:hover:text-indigo-300 hover:underline underline-offset-4 transition">
                        {{ __('Learn more about my background') }}
                    </a>
                </div>
            </div>
        </section>

        {{-- 3. Featured Projects Section (Browser Showcase + Application Screenshot) --}}
        <section id="featured-projects" class="scroll-mt-24 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <div class="flex items-center justify-between flex-wrap gap-4 border-b border-gray-200 dark:border-gray-800 pb-5">
                <div>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-gray-900 dark:text-white tracking-tight">
                        {{ __('Featured Projects') }}
                    </h2>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                        {{ __('Production software engineering and practical solutions built with modern stacks.') }}
                    </p>
                </div>
                <a href="{{ route('projects.index') }}" class="text-sm font-semibold text-indigo-600 dark:text-indigo-400 hover:text-indigo-700 dark:hover:text-indigo-300 hover:underline underline-offset-4 transition">
                    {{ __('View All Projects') }}
                </a>
            </div>

            @if ($featuredProjects->isNotEmpty())
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach ($featuredProjects as $project)
                        <article class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 border-t-2 border-t-indigo-600 dark:border-t-indigo-400 overflow-hidden shadow-sm hover:shadow-md transition flex flex-col">
                            {{-- Browser Chrome Bar + Screenshot Frame --}}
                            <a href="{{ route('projects.show', $project) }}" class="block group">
                                <div class="flex items-center justify-between px-3.5 py-2 bg-gray-100 dark:bg-gray-900/90 border-b border-gray-200 dark:border-gray-700">
                                    <div class="flex items-center gap-1.5" aria-hidden="true">
                                        <span class="w-2 h-2 rounded-full bg-gray-300 dark:bg-gray-600"></span>
                                        <span class="w-2 h-2 rounded-full bg-gray-300 dark:bg-gray-600"></span>
                                        <span class="w-2 h-2 rounded-full bg-gray-300 dark:bg-gray-600"></span>
                                    </div>
                                    <span class="text-[11px] font-mono text-gray-500 dark:text-gray-400 truncate max-w-[180px]">
                                        {{ ($project->live_url ? parse_url($project->live_url, PHP_URL_HOST) : null) ?: 'app/' . $project->slug }}
                                    </span>
                                </div>

                                <div class="aspect-video bg-gray-50 dark:bg-gray-950 overflow-hidden border-b border-gray-100 dark:border-gray-700/80">
                                    <img src="{{ $project->screenshotUrl() }}"
                                         alt="{{ __('Application screenshot of :title', ['title' => $project->title]) }}"
                                         loading="lazy"
                                         class="w-full h-full object-cover object-top group-hover:scale-[1.02] transition duration-300">
                                </div>
                            </a>

                            <div class="p-6 flex-1 flex flex-col justify-between space-y-4">
                                <div class="space-y-3">
                                    <div class="flex items-center justify-between gap-2">
                                        @if ($project->category)
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-indigo-50 dark:bg-indigo-950/60 text-indigo-700 dark:text-indigo-300 border border-indigo-200/80 dark:border-indigo-800/60">
                                                {{ $project->category->name }}
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-indigo-50 dark:bg-indigo-950/60 text-indigo-700 dark:text-indigo-300 border border-indigo-200/80 dark:border-indigo-800/60">
                                                {{ __('Showcase') }}
                                            </span>
                                        @endif

                                        <span class="text-xs font-medium text-gray-500 dark:text-gray-400">
                                            {{ __(ucfirst(str_replace('_', ' ', $project->status))) }}
                                        </span>
                                    </div>

                                    <h3 class="text-xl font-bold text-gray-900 dark:text-white leading-snug">
                                        <a href="{{ route('projects.show', $project) }}" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition">
                                            {{ $project->title }}
                                        </a>
                                    </h3>

                                    <p class="text-sm text-gray-600 dark:text-gray-300 line-clamp-2 leading-relaxed">
                                        {{ $project->short_description ?: $project->description }}
                                    </p>

                                    @if ($project->technologies->isNotEmpty())
                                        <div class="flex flex-wrap gap-1.5 pt-1">
                                            @foreach ($project->technologies->take(4) as $technology)
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-medium bg-gray-100 dark:bg-gray-700/70 text-gray-700 dark:text-gray-300">
                                                    {{ $technology->name }}
                                                </span>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>

                                <div class="pt-4 border-t border-gray-100 dark:border-gray-700/60 flex items-center justify-between">
                                    @if ($project->role)
                                        <span class="text-xs text-gray-500 dark:text-gray-400 truncate pr-3">
                                            {{ $project->role }}
                                        </span>
                                    @endif
                                    <a href="{{ route('projects.show', $project) }}" class="shrink-0 text-sm font-semibold text-indigo-600 dark:text-indigo-400 hover:text-indigo-700 dark:hover:text-indigo-300 hover:underline underline-offset-4 transition">
                                        {{ __('Case Study') }}
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="text-center py-12 bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 p-8 space-y-2">
                    <p class="text-base font-semibold text-gray-800 dark:text-gray-200">{{ __('No featured projects available yet.') }}</p>
                    <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('Check out all completed engineering projects in the portfolio showcase.') }}</p>
                    <div class="pt-3">
                        <a href="{{ route('projects.index') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-xl text-xs font-semibold text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                            {{ __('Explore All Projects') }}
                        </a>
                    </div>
                </div>
            @endif
        </section>

        {{-- 4. Learning Platform Section (Per-Track Accent Color + Path/Progress Visual) --}}
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <div class="flex items-center justify-between flex-wrap gap-4 border-b border-gray-200 dark:border-gray-800 pb-5">
                <div>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-gray-900 dark:text-white tracking-tight">
                        {{ __('Learning Platform') }}
                    </h2>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                        {{ __('Structured, free learning tracks to master software development step by step.') }}
                    </p>
                </div>
                <a href="{{ route('learn.index') }}" class="text-sm font-semibold text-indigo-600 dark:text-indigo-400 hover:text-indigo-700 dark:hover:text-indigo-300 hover:underline underline-offset-4 transition">
                    {{ __('View All Tracks') }}
                </a>
            </div>

            @if ($learningPaths->isNotEmpty())
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach ($learningPaths as $path)
                        @php
                            ['theme' => $theme, 'icon' => $trackIcon] = $resolveTrackStyle($path, $loop->index);
                            $totalSteps = 5;
                            $filledSteps = max(1, min($totalSteps, (int) $path->lessons_count));
                        @endphp
                        <article class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 overflow-hidden shadow-sm hover:shadow-md transition flex flex-col">
                            {{-- Consistent Per-Track Top Accent Bar --}}
                            <div class="h-1.5 w-full {{ $theme['bar'] }}"></div>

                            <div class="p-6 flex-1 flex flex-col justify-between space-y-5">
                                <div class="space-y-4">
                                    {{-- Track Icon + Level / Duration Metadata --}}
                                    <div class="flex items-start justify-between gap-4">
                                        <div class="w-12 h-12 rounded-2xl border flex items-center justify-center shrink-0 {{ $theme['iconWrap'] }}" aria-hidden="true">
                                            @if ($trackIcon === 'branch')
                                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M6 3v12m0 0a3 3 0 103 3H9a3 3 0 00-3-3zm12-9a3 3 0 10-3 3m3-3a3 3 0 11-3-3m3 3v3a3 3 0 01-3 3H9" />
                                                </svg>
                                            @elseif ($trackIcon === 'code')
                                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 9l3 3-3 3m5 0h3M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                </svg>
                                            @else
                                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                                </svg>
                                            @endif
                                        </div>

                                        <div class="flex flex-wrap items-center justify-end gap-2">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $theme['badge'] }}">
                                                {{ __(ucfirst($path->difficulty)) }}
                                            </span>
                                            @if ($path->estimated_duration)
                                                <span class="text-xs font-medium text-gray-500 dark:text-gray-400">
                                                    {{ $path->estimated_duration }}
                                                </span>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="space-y-2">
                                        <h3 class="text-xl font-bold text-gray-900 dark:text-white leading-snug">
                                            <a href="{{ route('learn.show', $path) }}" class="transition {{ $theme['titleHover'] }}">
                                                {{ $path->title }}
                                            </a>
                                        </h3>

                                        @if ($path->description)
                                            <p class="text-sm text-gray-600 dark:text-gray-300 line-clamp-2 leading-relaxed">
                                                {{ $path->description }}
                                            </p>
                                        @endif
                                    </div>

                                    {{-- Visual Learning Roadmap / Step Progress Indicator --}}
                                    <div class="rounded-xl border p-3.5 space-y-2.5 {{ $theme['roadmapBox'] }}">
                                        <div class="flex items-center justify-between text-xs">
                                            <span class="font-semibold text-gray-700 dark:text-gray-200">
                                                {{ __('Curriculum Track') }}
                                            </span>
                                            <span class="font-semibold text-gray-600 dark:text-gray-300">
                                                {{ $path->lessons_count }} {{ $path->lessons_count === 1 ? __('lesson') : __('lessons') }}
                                            </span>
                                        </div>

                                        <div class="flex items-center gap-1.5" aria-hidden="true">
                                            @for ($step = 1; $step <= $totalSteps; $step++)
                                                <span class="h-1.5 flex-1 rounded-full {{ $step <= $filledSteps ? $theme['stepActive'] : $theme['stepInactive'] }}"></span>
                                            @endfor
                                        </div>

                                        <div class="flex items-center justify-between text-[11px] font-medium text-gray-500 dark:text-gray-400">
                                            <span>{{ __('Step 1: Concepts') }}</span>
                                            <span>{{ __('Practice') }}</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="pt-4 border-t border-gray-100 dark:border-gray-700/60 flex items-center justify-between">
                                    <span class="text-xs font-medium text-gray-500 dark:text-gray-400">
                                        {{ __('Self-paced modules') }}
                                    </span>
                                    <a href="{{ route('learn.show', $path) }}" class="text-sm font-semibold hover:underline underline-offset-4 transition {{ $theme['link'] }}">
                                        {{ __('Start Track') }}
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="text-center py-12 bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 p-8 space-y-2">
                    <p class="text-base font-semibold text-gray-800 dark:text-gray-200">{{ __('No learning paths published yet.') }}</p>
                    <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('Curriculum tracks are currently in development.') }}</p>
                </div>
            @endif
        </section>

        {{-- 5. Latest Articles Section (Category & Tag Color-Coded Editorial Headers) --}}
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <div class="flex items-center justify-between flex-wrap gap-4 border-b border-gray-200 dark:border-gray-800 pb-5">
                <div>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-gray-900 dark:text-white tracking-tight">
                        {{ __('Latest Articles') }}
                    </h2>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                        {{ __('Deep dives into backend architecture, programming techniques, and engineering tutorials.') }}
                    </p>
                </div>
                <a href="{{ route('blog.index') }}" class="text-sm font-semibold text-indigo-600 dark:text-indigo-400 hover:text-indigo-700 dark:hover:text-indigo-300 hover:underline underline-offset-4 transition">
                    {{ __('View All Articles') }}
                </a>
            </div>

            @if ($latestPosts->isNotEmpty())
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach ($latestPosts as $post)
                        @php
                            $articleTheme = $resolveArticleTheme($post, $loop->index);
                        @endphp
                        <article class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 border-t-4 {{ $articleTheme['borderTop'] }} overflow-hidden shadow-sm hover:shadow-md transition flex flex-col">
                            {{-- Color-Coded Category Header Band --}}
                            <div class="px-6 py-4 {{ $articleTheme['header'] }} flex items-center justify-between gap-3">
                                <div class="flex items-center gap-2 min-w-0">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold truncate {{ $articleTheme['pill'] }}">
                                        {{ $post->category?->name ?? __(ucfirst(str_replace('_', ' ', $post->type))) }}
                                    </span>
                                    @if ($post->category)
                                        <span class="text-xs font-medium {{ $articleTheme['meta'] }} truncate">
                                            {{ __(ucfirst(str_replace('_', ' ', $post->type))) }}
                                        </span>
                                    @endif
                                </div>

                                @if ($post->reading_time)
                                    <span class="shrink-0 text-xs font-semibold {{ $articleTheme['meta'] }}">
                                        {{ $post->reading_time }} {{ __('min read') }}
                                    </span>
                                @endif
                            </div>

                            <div class="p-6 flex-1 flex flex-col justify-between space-y-5">
                                <div class="space-y-3">
                                    <h3 class="text-xl font-bold text-gray-900 dark:text-white leading-snug">
                                        <a href="{{ route('blog.show', $post) }}" class="transition {{ $articleTheme['titleHover'] }}">
                                            {{ $post->title }}
                                        </a>
                                    </h3>

                                    @if ($post->excerpt)
                                        <p class="text-sm text-gray-600 dark:text-gray-300 line-clamp-3 leading-relaxed">
                                            {{ $post->excerpt }}
                                        </p>
                                    @endif

                                    @if ($post->tags->isNotEmpty())
                                        <div class="flex flex-wrap gap-1.5 pt-1">
                                            @foreach ($post->tags->take(3) as $tag)
                                                <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-medium bg-gray-100 dark:bg-gray-700/70 text-gray-600 dark:text-gray-300">
                                                    #{{ $tag->name }}
                                                </span>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>

                                <div class="pt-4 border-t border-gray-100 dark:border-gray-700/60 flex items-center justify-between text-xs text-gray-500 dark:text-gray-400">
                                    <time datetime="{{ $post->published_at?->toIso8601String() }}">
                                        {{ $post->published_at?->format('M d, Y') }}
                                    </time>
                                    <a href="{{ route('blog.show', $post) }}" class="text-sm font-semibold hover:underline underline-offset-4 transition {{ $articleTheme['link'] }}">
                                        {{ __('Read Article') }}
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @else
                <div class="text-center py-12 bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 p-8 space-y-2">
                    <p class="text-base font-semibold text-gray-800 dark:text-gray-200">{{ __('No articles published yet.') }}</p>
                    <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('Technical articles and guides will be published soon.') }}</p>
                </div>
            @endif
        </section>

        {{-- 6. Skills Section --}}
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <div class="border-b border-gray-200 dark:border-gray-800 pb-5">
                <h2 class="text-2xl sm:text-3xl font-extrabold text-gray-900 dark:text-white tracking-tight">
                    {{ __('Technical Skills & Stacks') }}
                </h2>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                    {{ __('Technologies, frameworks, and engineering tools applied across production software.') }}
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach ($skills as $categoryName => $skillList)
                    <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 p-6 shadow-sm space-y-4">
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white border-b border-gray-100 dark:border-gray-700 pb-2">
                            {{ __($categoryName) }}
                        </h3>
                        <div class="flex flex-wrap gap-2">
                            @foreach ($skillList as $skill)
                                <span class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-semibold bg-gray-100 dark:bg-gray-700/60 text-gray-800 dark:text-gray-200 border border-gray-200 dark:border-gray-600">
                                    {{ $skill }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- 7. About / Journey Preview Section (Plain Heading Without Eyebrow Label) --}}
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-indigo-50 dark:bg-indigo-950/40 border border-indigo-100 dark:border-indigo-900/50 rounded-3xl p-8 sm:p-12 flex flex-col md:flex-row items-center justify-between gap-8">
                <div class="space-y-3 max-w-2xl">
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-gray-900 dark:text-white tracking-tight">
                        {{ __('Developer Journey') }}
                    </h2>
                    <p class="text-base text-gray-600 dark:text-gray-300 leading-relaxed">
                        {{ __('From fundamentals to production systems — a clear timeline documenting progression through core programming, Laravel architecture, real-world deployment, and engineering case studies.') }}
                    </p>
                </div>
                <div class="shrink-0">
                    <a href="{{ route('about') }}"
                       class="inline-flex items-center px-6 py-3.5 bg-indigo-600 dark:bg-indigo-500 text-white rounded-xl text-sm font-semibold shadow-sm hover:bg-indigo-700 dark:hover:bg-indigo-600 transition">
                        {{ __('View Developer Journey') }}
                    </a>
                </div>
            </div>
        </section>

        {{-- 8. Concluding CTA Section --}}
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="bg-gray-900 dark:bg-gray-800/90 dark:border dark:border-gray-700 rounded-3xl p-8 sm:p-16 text-white max-w-4xl mx-auto space-y-6 shadow-xl">
                <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight">
                    {{ __('Ready to explore projects or level up your skills?') }}
                </h2>
                <p class="text-base sm:text-lg text-gray-300 max-w-2xl mx-auto leading-relaxed">
                    {{ __('Explore detailed architecture case studies in projects or follow step-by-step curriculum tracks in the learning platform.') }}
                </p>
                <div class="flex flex-wrap items-center justify-center gap-4 pt-2">
                    <a href="{{ route('projects.index') }}"
                       class="inline-flex items-center px-6 py-3.5 bg-white text-gray-900 rounded-xl text-sm font-semibold shadow-sm hover:bg-gray-100 transition">
                        <span>{{ __('Explore Projects') }}</span>
                        <svg class="ml-2 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </a>
                    <a href="{{ route('learn.index') }}"
                       class="inline-flex items-center px-6 py-3.5 border border-gray-600 text-gray-200 rounded-xl text-sm font-semibold hover:bg-gray-800 hover:border-gray-500 hover:text-white transition">
                        {{ __('Browse Learning Tracks') }}
                    </a>
                </div>
            </div>
        </section>
    </div>
</x-public-layout>