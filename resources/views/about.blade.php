<x-public-layout>
    <x-slot:title>{{ __('About') }}</x-slot:title>
    <x-slot:metaDescription>{{ __('Learn more about :name, software engineering background, developer journey, and technical skillset.', ['name' => $profile['name'] ?? 'Randi']) }}</x-slot:metaDescription>
    <x-slot:canonicalUrl>{{ route('about') }}</x-slot:canonicalUrl>

    @php
        $rawCvUrl = $profile['cv_url'] ?? null;
        $cvUrl = is_string($rawCvUrl) ? trim($rawCvUrl) : '';
        $hasValidCvUrl = $cvUrl !== '' && \Illuminate\Support\Str::startsWith($cvUrl, ['http://', 'https://', '/']);
        $openToWork = (bool) ($profile['open_to_work'] ?? false);
        $targetRoles = config('portfolio.target_roles', []);
        $highlights = config('portfolio.highlights', []);
    @endphp

    <div class="py-12 space-y-16">
        {{-- Sticky In-Page Subnav --}}
        <nav aria-label="{{ __('About Sections') }}"
             class="sticky top-16 z-20 -mt-12 border-b border-gray-200/80 dark:border-gray-800 bg-gray-50/90 dark:bg-gray-900/90 backdrop-blur-sm">
            <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
                <ul class="flex items-center gap-1.5 overflow-x-auto py-2.5 text-sm font-medium">
                    @foreach ([
                        ['anchor' => 'about-me', 'label' => __('About Me')],
                        ['anchor' => 'experience', 'label' => __('Experience')],
                        ['anchor' => 'skills', 'label' => __('Skills')],
                        ['anchor' => 'journey', 'label' => __('Journey')],
                        ['anchor' => 'education', 'label' => __('Education')],
                        ['anchor' => 'certifications', 'label' => __('Certifications')],
                    ] as $sectionLink)
                        <li class="shrink-0">
                            <a href="#{{ $sectionLink['anchor'] }}"
                               class="inline-flex items-center whitespace-nowrap rounded-lg px-3 py-1.5 text-gray-600 dark:text-gray-400 hover:bg-white dark:hover:bg-gray-800 hover:text-violet-600 dark:hover:text-violet-300 hover:shadow-sm transition">
                                {{ $sectionLink['label'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </nav>

        {{-- Profile Header --}}
        <section id="about-me" class="scroll-mt-36 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white dark:bg-gray-800 rounded-3xl border border-gray-200 dark:border-gray-700 p-8 sm:p-12 shadow-sm space-y-8">
                <div class="flex flex-col sm:flex-row items-center sm:items-start gap-8">
                    <div class="flex-shrink-0">
                        @if (! empty($profile['avatar']))
                            <img src="{{ $profile['avatar'] }}" alt="{{ $profile['name'] ?? 'Randi' }}" class="w-24 h-24 sm:w-28 sm:h-28 rounded-full object-cover border-4 border-indigo-50 dark:border-indigo-950/60 shadow-sm">
                        @else
                            <div class="w-24 h-24 sm:w-28 sm:h-28 rounded-full bg-gradient-to-tr from-indigo-600 to-purple-600 text-white font-extrabold text-3xl sm:text-4xl flex items-center justify-center shadow-md">
                                {{ strtoupper(substr($profile['name'] ?? 'R', 0, 1)) }}
                            </div>
                        @endif
                    </div>

                    <div class="flex-1 space-y-4 text-center sm:text-left">
                        <div class="flex flex-wrap items-center justify-center sm:justify-start gap-2">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-indigo-50 dark:bg-indigo-950/50 text-indigo-700 dark:text-indigo-300">
                                {{ __($profile['role'] ?? 'Web Developer & Software Engineer') }}
                            </span>
                            @if ($openToWork)
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 dark:bg-emerald-950/50 text-emerald-700 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800/60">
                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500" aria-hidden="true"></span>
                                    {{ __('Open to Work') }}
                                </span>
                            @endif
                        </div>

                        <h1 class="text-3xl sm:text-4xl font-extrabold text-gray-900 dark:text-white tracking-tight">
                            {{ $profile['name'] ?? 'Randi' }}
                        </h1>

                        <p class="text-base sm:text-lg text-gray-600 dark:text-gray-300 leading-relaxed font-normal">
                            {{ ! empty($profile['bio']) ? __($profile['bio']) : '' }}
                        </p>

                        @if (! empty($targetRoles))
                            <div class="flex flex-wrap items-center justify-center sm:justify-start gap-2">
                                @foreach ($targetRoles as $targetRole)
                                    <span class="inline-flex items-center rounded-lg border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-700/50 px-2.5 py-1 text-xs font-semibold text-gray-700 dark:text-gray-300">
                                        {{ __($targetRole) }}
                                    </span>
                                @endforeach
                            </div>
                        @endif

                        <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-center sm:justify-start gap-3 pt-2">
                            @if ($hasValidCvUrl)
                                <a href="{{ $cvUrl }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-violet-600 to-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-sm hover:from-violet-500 hover:to-indigo-500 transition">
                                    <x-heroicon-o-arrow-down-tray class="h-4 w-4" aria-hidden="true" />
                                    <span>{{ __('Download CV') }}</span>
                                </a>
                            @endif
                            <a href="{{ route('contact') }}"
                               class="inline-flex items-center justify-center gap-2 rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 px-5 py-3 text-sm font-semibold text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                                <x-heroicon-o-envelope class="h-4 w-4" aria-hidden="true" />
                                <span>{{ __('Contact Me') }}</span>
                            </a>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2 text-sm text-gray-600 dark:text-gray-300 text-left">
                            @if (! empty($profile['location']))
                                <div class="bg-gray-50 dark:bg-gray-700/50 border border-gray-100 dark:border-gray-700 rounded-xl p-3.5 flex items-start space-x-3">
                                    <svg class="w-5 h-5 text-indigo-600 dark:text-indigo-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    <div>
                                        <span class="block text-xs font-semibold uppercase text-gray-400 dark:text-gray-400">{{ __('Location') }}</span>
                                        <span class="font-medium text-gray-800 dark:text-gray-200">{{ __($profile['location']) }}</span>
                                    </div>
                                </div>
                            @endif

                            @if (! empty($profile['education']))
                                <div class="bg-gray-50 dark:bg-gray-700/50 border border-gray-100 dark:border-gray-700 rounded-xl p-3.5 flex items-start space-x-3">
                                    <svg class="w-5 h-5 text-indigo-600 dark:text-indigo-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                                    </svg>
                                    <div>
                                        <span class="block text-xs font-semibold uppercase text-gray-400 dark:text-gray-400">{{ __('Education') }}</span>
                                        <span class="font-medium text-gray-800 dark:text-gray-200">{{ __($profile['education']) }}</span>
                                    </div>
                                </div>
                            @endif

                            @if (! empty($profile['current_focus']))
                                <div class="bg-gray-50 dark:bg-gray-700/50 border border-gray-100 dark:border-gray-700 rounded-xl p-3.5 flex items-start space-x-3 sm:col-span-2">
                                    <svg class="w-5 h-5 text-indigo-600 dark:text-indigo-400 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                    </svg>
                                    <div>
                                        <span class="block text-xs font-semibold uppercase text-gray-400 dark:text-gray-400">{{ __('Current Focus') }}</span>
                                        <span class="font-medium text-gray-800 dark:text-gray-200">{{ __($profile['current_focus']) }}</span>
                                    </div>
                                </div>
                            @endif
                        </div>

                        @if (! empty($social))
                            <div class="flex items-center justify-center sm:justify-start space-x-4 pt-3 border-t border-gray-100 dark:border-gray-700 text-sm">
                                @if (! empty($social['github']))
                                    <a href="{{ $social['github'] }}" target="_blank" rel="noopener noreferrer" class="font-semibold text-gray-700 dark:text-gray-300 hover:text-indigo-600 dark:hover:text-indigo-400 transition">
                                        {{ __('GitHub') }}
                                    </a>
                                @endif
                                @if (! empty($social['linkedin']))
                                    <a href="{{ $social['linkedin'] }}" target="_blank" rel="noopener noreferrer" class="font-semibold text-gray-700 dark:text-gray-300 hover:text-indigo-600 dark:hover:text-indigo-400 transition">
                                        {{ __('LinkedIn') }}
                                    </a>
                                @endif
                                @if (! empty($social['email']))
                                    <a href="mailto:{{ $social['email'] }}" class="font-semibold text-gray-700 dark:text-gray-300 hover:text-indigo-600 dark:hover:text-indigo-400 transition">
                                        {{ __('Email') }}
                                    </a>
                                @endif
                                @if (! empty($social['website']))
                                    <a href="{{ $social['website'] }}" target="_blank" rel="noopener noreferrer" class="font-semibold text-gray-700 dark:text-gray-300 hover:text-indigo-600 dark:hover:text-indigo-400 transition">
                                        {{ __('Website') }}
                                    </a>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            @if (! empty($highlights))
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
                    @foreach ($highlights as $highlight)
                        <div class="rounded-2xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-4 sm:p-5 shadow-sm">
                            <p class="text-2xl sm:text-3xl font-extrabold text-gray-900 dark:text-white">{{ $highlight['value'] }}</p>
                            <p class="mt-1 text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">{{ __($highlight['label']) }}</p>
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        {{-- Work Experience --}}
        @if (! empty($experience))
            <section id="experience" class="scroll-mt-36 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
                <div class="space-y-3 border-b border-gray-200 dark:border-gray-800 pb-5">
                    <p class="flex items-center gap-2 text-[11px] font-bold uppercase tracking-[0.25em] text-violet-600 dark:text-violet-400">
                        <span class="h-1.5 w-1.5 rounded-full bg-violet-500" aria-hidden="true"></span>
                        01 / {{ __('Experience') }}
                    </p>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-gray-900 dark:text-white tracking-tight">
                        {{ __('Professional Experience') }}
                    </h2>
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        {{ __('My professional journey in developing web applications and building digital solutions.') }}
                    </p>
                </div>

                <div class="relative space-y-4 border-l border-violet-200 dark:border-violet-900/60 pl-4 sm:pl-6">
                    @foreach ($experience as $job)
                        <div class="relative">
                            <span class="absolute -left-[1.6rem] top-8 h-2.5 w-2.5 rounded-full bg-violet-500 ring-4 ring-gray-50 dark:ring-gray-900 sm:-left-[1.9rem]" aria-hidden="true"></span>

                            <div class="rounded-2xl border border-gray-200 dark:border-gray-700/80 bg-white dark:bg-gray-800/80 p-5 sm:p-6 shadow-sm">
                                <div class="grid gap-5 md:grid-cols-[auto_1fr] xl:grid-cols-[auto_1fr_auto] xl:items-start">
                                    <span class="inline-flex h-11 w-11 items-center justify-center rounded-xl border border-violet-100 dark:border-violet-900/60 bg-violet-50 dark:bg-violet-950/60 text-violet-600 dark:text-violet-300">
                                        @switch($job['icon'] ?? 'briefcase')
                                            @case('code')
                                                <x-heroicon-o-code-bracket class="h-5 w-5" aria-hidden="true" />
                                            @break

                                            @case('users')
                                                <x-heroicon-o-users class="h-5 w-5" aria-hidden="true" />
                                            @break

                                            @default
                                                <x-heroicon-o-briefcase class="h-5 w-5" aria-hidden="true" />
                                        @endswitch
                                    </span>

                                    <div class="min-w-0 space-y-1">
                                        <h3 class="text-base font-bold text-gray-900 dark:text-white">
                                            {{ __($job['role']) }}
                                        </h3>
                                        <p class="text-sm text-gray-600 dark:text-gray-400">
                                            {{ __($job['company']) }}
                                            @if (! empty($job['location']))
                                                <span aria-hidden="true">·</span> {{ __($job['location']) }}
                                            @endif
                                        </p>
                                    </div>

                                    @if (! empty($job['period']))
                                        <span class="inline-flex w-fit items-center gap-2 rounded-lg border border-violet-100 dark:border-violet-900/50 bg-violet-50 dark:bg-violet-950/50 px-3 py-1.5 text-xs font-semibold text-violet-700 dark:text-violet-300">
                                            <x-heroicon-o-calendar-days class="h-3.5 w-3.5" aria-hidden="true" />
                                            {{ __($job['period']) }}
                                        </span>
                                    @endif
                                </div>

                                @if (! empty($job['highlights']))
                                    <ul class="mt-5 grid gap-2 text-sm text-gray-600 dark:text-gray-300 leading-relaxed sm:grid-cols-2">
                                        @foreach ($job['highlights'] as $highlight)
                                            <li class="flex gap-2.5">
                                                <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-violet-500" aria-hidden="true"></span>
                                                <span>{{ __($highlight) }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        {{-- Developer Journey --}}
        <section id="journey" class="scroll-mt-36 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <div class="space-y-3 border-b border-gray-200 dark:border-gray-800 pb-5">
                <p class="flex items-center gap-2 text-[11px] font-bold uppercase tracking-[0.25em] text-violet-600 dark:text-violet-400">
                    <span class="h-1.5 w-1.5 rounded-full bg-violet-500" aria-hidden="true"></span>
                    02 / {{ __('Journey') }}
                </p>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-gray-900 dark:text-white tracking-tight">
                    {{ __('Developer Journey') }}
                </h2>
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    {{ __('A timeline of my growth and development as a developer.') }}
                </p>
            </div>

            <div class="relative border-l-2 border-violet-200 dark:border-violet-900/60 ml-4 sm:ml-6 space-y-6 py-2">
                @foreach ($journey as $step)
                    <div class="relative pl-6 sm:pl-8 group">
                        <div class="absolute -left-2.5 top-5 w-5 h-5 rounded-full border-4 border-gray-50 dark:border-gray-900 bg-violet-600 dark:bg-violet-500 shadow group-hover:scale-125 transition"></div>

                        <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 p-5 sm:p-6 shadow-sm space-y-2">
                            <span class="inline-block text-xs font-semibold uppercase tracking-wider text-violet-700 dark:text-violet-300 bg-violet-50 dark:bg-violet-950/50 px-2.5 py-0.5 rounded-full">
                                {{ ! empty($step['period']) ? __($step['period']) : '' }}
                            </span>
                            <h3 class="text-lg font-bold text-gray-900 dark:text-white">
                                {{ ! empty($step['title']) ? __($step['title']) : '' }}
                            </h3>
                            <p class="text-sm sm:text-base text-gray-600 dark:text-gray-300 leading-relaxed font-normal">
                                {{ ! empty($step['description']) ? __($step['description']) : '' }}
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- Technical Skills --}}
        <section id="skills" class="scroll-mt-36 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <div class="space-y-3 border-b border-gray-200 dark:border-gray-800 pb-5">
                <p class="flex items-center gap-2 text-[11px] font-bold uppercase tracking-[0.25em] text-violet-600 dark:text-violet-400">
                    <span class="h-1.5 w-1.5 rounded-full bg-violet-500" aria-hidden="true"></span>
                    03 / {{ __('Skills') }}
                </p>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-gray-900 dark:text-white tracking-tight">
                    {{ __('Technical Competencies') }}
                </h2>
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    {{ __('Core languages, frameworks, and tools used to build maintainable software systems.') }}
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                @foreach ($skills as $categoryTitle => $skillItems)
                    <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 p-6 shadow-sm space-y-4">
                        <h3 class="text-base font-bold text-gray-900 dark:text-white border-b border-gray-100 dark:border-gray-700 pb-2">
                            {{ __($categoryTitle) }}
                        </h3>
                        <div class="flex flex-wrap gap-2">
                            @foreach ($skillItems as $skillItem)
                                <span class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-semibold bg-gray-100 dark:bg-gray-700/60 text-gray-800 dark:text-gray-200 border border-gray-200 dark:border-gray-600">
                                    {{ __($skillItem) }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- Education & Languages --}}
        <section id="education" class="scroll-mt-36 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <div class="space-y-3 border-b border-gray-200 dark:border-gray-800 pb-5">
                <p class="flex items-center gap-2 text-[11px] font-bold uppercase tracking-[0.25em] text-violet-600 dark:text-violet-400">
                    <span class="h-1.5 w-1.5 rounded-full bg-violet-500" aria-hidden="true"></span>
                    04 / {{ __('Education') }}
                </p>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-gray-900 dark:text-white tracking-tight">
                    {{ __('Education & Languages') }}
                </h2>
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    {{ __('Formal education and the languages I work and communicate in.') }}
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-start">
                <div class="space-y-4">
                    @foreach ($educationHistory as $education)
                        <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 p-6 shadow-sm space-y-2">
                            <h3 class="text-base font-bold text-gray-900 dark:text-white">
                                {{ __($education['degree']) }}
                            </h3>
                            <p class="text-sm text-gray-600 dark:text-gray-300">
                                {{ __($education['school']) }}
                                @if (! empty($education['location']))
                                    <span class="text-gray-400 dark:text-gray-500" aria-hidden="true">·</span>
                                    {{ __($education['location']) }}
                                @endif
                            </p>
                            <div class="flex flex-wrap items-center gap-2 pt-1 text-xs">
                                @if (! empty($education['period']))
                                    <span class="inline-flex items-center rounded-full bg-gray-100 dark:bg-gray-700/60 px-2.5 py-1 font-semibold text-gray-700 dark:text-gray-300">
                                        {{ __($education['period']) }}
                                    </span>
                                @endif
                                @if (! empty($education['detail']))
                                    <span class="inline-flex items-center rounded-full bg-emerald-50 dark:bg-emerald-950/50 px-2.5 py-1 font-semibold text-emerald-700 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800/60">
                                        {{ __($education['detail']) }}
                                    </span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

                @if (! empty($languages))
                    <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 p-6 shadow-sm space-y-3">
                        <h3 class="text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                            {{ __('Languages') }}
                        </h3>
                        <div class="flex flex-wrap gap-2">
                            @foreach ($languages as $language)
                                <span class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-semibold bg-gray-100 dark:bg-gray-700/60 text-gray-800 dark:text-gray-200 border border-gray-200 dark:border-gray-600">
                                    {{ __($language) }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </section>

        {{-- Certifications & Achievements Preview --}}
        <section id="certifications" class="scroll-mt-36 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4 border-b border-gray-200 dark:border-gray-800 pb-5">
                <div class="space-y-3">
                    <p class="flex items-center gap-2 text-[11px] font-bold uppercase tracking-[0.25em] text-violet-600 dark:text-violet-400">
                        <span class="h-1.5 w-1.5 rounded-full bg-violet-500" aria-hidden="true"></span>
                        05 / {{ __('Credentials') }}
                    </p>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-gray-900 dark:text-white tracking-tight">
                        {{ __('Certifications & Achievements') }}
                    </h2>
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        {{ __('Professional certifications, courses, trainings, and achievements I have earned.') }}
                    </p>
                </div>

                <a href="{{ route('certificates.index') }}"
                   class="inline-flex shrink-0 items-center gap-2 rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 px-4 py-2.5 text-sm font-semibold text-gray-700 dark:text-gray-200 hover:border-violet-400 hover:text-violet-600 dark:hover:border-violet-500 dark:hover:text-violet-300 transition">
                    <span>{{ __('View All Certificates') }}</span>
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </a>
            </div>

            @if ($featuredCertificates->isNotEmpty())
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    @foreach ($featuredCertificates as $certificate)
                        <a href="{{ route('certificates.show', $certificate) }}"
                           class="group flex gap-4 rounded-2xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-4 shadow-sm hover:shadow-md hover:border-violet-300 dark:hover:border-violet-700 transition">
                            <img src="{{ $certificate->imageUrl() }}"
                                 alt="{{ __('Certificate: :title', ['title' => $certificate->title]) }}"
                                 loading="lazy"
                                 class="h-24 w-32 shrink-0 rounded-xl border border-gray-200 dark:border-gray-700 bg-gray-100 object-cover object-top">
                            <div class="min-w-0 flex flex-col">
                                <p class="text-[10px] font-semibold uppercase tracking-[0.16em] text-violet-600 dark:text-violet-400">
                                    {{ __($certificate->typeLabel()) }}
                                </p>
                                <h3 class="mt-1 text-sm font-bold text-gray-900 dark:text-white line-clamp-2 group-hover:text-violet-600 dark:group-hover:text-violet-400 transition">
                                    {{ $certificate->title }}
                                </h3>
                                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">{{ $certificate->issuer }}</p>
                                @if ($certificate->issued_at)
                                    <p class="text-xs text-gray-400 dark:text-gray-500">{{ $certificate->issued_at->format('M Y') }}</p>
                                @endif
                                <span class="mt-auto pt-2 text-xs font-semibold text-violet-600 dark:text-violet-400">{{ __('View Details') }} &rarr;</span>
                            </div>
                        </a>
                    @endforeach
                </div>
            @elseif (! empty($certifications))
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    @foreach ($certifications as $certification)
                        <div class="rounded-2xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-5 shadow-sm space-y-1.5">
                            <p class="text-[10px] font-semibold uppercase tracking-[0.16em] text-violet-600 dark:text-violet-400">
                                {{ __($certification['type'] ?? 'Certification') }}
                            </p>
                            <h3 class="text-sm font-bold text-gray-900 dark:text-white">{{ __($certification['name']) }}</h3>
                            <p class="text-xs text-gray-500 dark:text-gray-400">{{ __($certification['issuer']) }}</p>
                            @if (! empty($certification['period']))
                                <p class="text-xs text-gray-400 dark:text-gray-500">{{ __($certification['period']) }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        </section>

        {{-- Closing CTA --}}
        <section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-violet-600 via-indigo-600 to-indigo-700 px-6 py-10 sm:px-10 sm:py-12 text-white shadow-lg">
                <div class="absolute -right-16 -top-16 h-48 w-48 rounded-full bg-white/10 blur-2xl" aria-hidden="true"></div>
                <div class="relative space-y-5">
                    <p class="text-xs font-bold uppercase tracking-[0.25em] text-violet-100">{{ __('Open to Opportunities') }}</p>
                    <h2 class="max-w-2xl text-2xl sm:text-3xl font-extrabold tracking-tight">
                        {{ __('Looking for a Laravel or full-stack developer to join your team?') }}
                    </h2>
                    <p class="max-w-2xl text-sm sm:text-base text-violet-100">
                        {{ __('I am available for full-time and freelance opportunities. Download my CV or reach out to discuss how I can help build your next application.') }}
                    </p>
                    <div class="flex flex-col sm:flex-row gap-3 pt-1">
                        <a href="{{ route('contact') }}"
                           class="inline-flex items-center justify-center gap-2 rounded-xl bg-white px-5 py-3 text-sm font-semibold text-violet-700 shadow-sm hover:bg-violet-50 transition">
                            <x-heroicon-o-paper-airplane class="h-4 w-4" aria-hidden="true" />
                            <span>{{ __('Contact Me') }}</span>
                        </a>
                        @if ($hasValidCvUrl)
                            <a href="{{ $cvUrl }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="inline-flex items-center justify-center gap-2 rounded-xl border border-white/30 bg-white/10 px-5 py-3 text-sm font-semibold text-white hover:bg-white/20 transition">
                                <x-heroicon-o-arrow-down-tray class="h-4 w-4" aria-hidden="true" />
                                <span>{{ __('Download CV') }}</span>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </section>
    </div>
</x-public-layout>
