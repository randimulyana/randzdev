<x-public-layout>
    <x-slot:title>{{ __('About') }}</x-slot:title>
    <x-slot:metaDescription>{{ __('Learn more about :name, software engineering background, developer journey, and technical skillset.', ['name' => $profile['name'] ?? 'Randi']) }}</x-slot:metaDescription>
    <x-slot:canonicalUrl>{{ route('about') }}</x-slot:canonicalUrl>

    <div class="py-12 space-y-16">
        {{-- Profile Header Card --}}
        <section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 rounded-3xl border border-gray-200 dark:border-gray-700 p-8 sm:p-12 shadow-sm space-y-8">
                <div class="flex flex-col sm:flex-row items-center sm:items-start gap-8">
                    {{-- Avatar / Initials --}}
                    <div class="flex-shrink-0">
                        @if (! empty($profile['avatar']))
                            <img src="{{ $profile['avatar'] }}" alt="{{ $profile['name'] ?? 'Randi' }}" class="w-24 h-24 sm:w-28 sm:h-28 rounded-full object-cover border-4 border-indigo-50 dark:border-indigo-950/60 shadow-sm">
                        @else
                            <div class="w-24 h-24 sm:w-28 sm:h-28 rounded-full bg-gradient-to-tr from-indigo-600 to-purple-600 text-white font-extrabold text-3xl sm:text-4xl flex items-center justify-center shadow-md">
                                {{ strtoupper(substr($profile['name'] ?? 'R', 0, 1)) }}
                            </div>
                        @endif
                    </div>

                    {{-- Profile Info --}}
                    <div class="flex-1 space-y-4 text-center sm:text-left">
                        <div>
                            <div class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-indigo-50 dark:bg-indigo-950/50 text-indigo-700 dark:text-indigo-300 mb-2">
                                {{ __($profile['role'] ?? 'Web Developer & Software Engineer') }}
                            </div>
                            <h1 class="text-3xl sm:text-4xl font-extrabold text-gray-900 dark:text-white tracking-tight">
                                {{ $profile['name'] ?? 'Randi' }}
                            </h1>
                        </div>

                        <p class="text-base sm:text-lg text-gray-600 dark:text-gray-300 leading-relaxed font-normal">
                            {{ ! empty($profile['bio']) ? __($profile['bio']) : '' }}
                        </p>

                        {{-- Metadata Pills: Location, Education, Current Focus --}}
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

                        {{-- Social Profiles --}}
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
        </section>

        {{-- Work Experience --}}
        @if (! empty($experience))
            <section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
                <div class="space-y-3 border-b border-gray-200 dark:border-gray-800 pb-5">
                    <p class="flex items-center gap-2 text-[11px] font-bold uppercase tracking-[0.25em] text-violet-600 dark:text-violet-400">
                        <span class="h-1.5 w-1.5 rounded-full bg-violet-500" aria-hidden="true"></span>
                        01 / {{ __('Introductions') }}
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

        {{-- Developer Journey Section --}}
        <section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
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
                        {{-- Timeline Marker Dot --}}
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

        {{-- Categorized Technical Skills --}}
        <section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            <div class="border-b border-gray-200 dark:border-gray-800 pb-4">
                <h2 class="text-2xl sm:text-3xl font-extrabold text-gray-900 dark:text-white tracking-tight">
                    {{ __('Technical Competencies') }}
                </h2>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                    {{ __('Core languages, frameworks, and tools used to build maintainable software systems.') }}
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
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
        {{-- Education & Certifications --}}
        @if (! empty($educationHistory) || ! empty($certifications) || ! empty($languages))
            <section class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
                <div class="border-b border-gray-200 dark:border-gray-800 pb-4">
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-gray-900 dark:text-white tracking-tight">
                        {{ __('Education & Certifications') }}
                    </h2>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                        {{ __('Formal education, professional certifications, and languages.') }}
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-start">
                    @if (! empty($educationHistory))
                        <div class="space-y-4">
                            <h3 class="text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                {{ __('Education') }}
                            </h3>

                            @foreach ($educationHistory as $education)
                                <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 p-6 shadow-sm space-y-2">
                                    <h4 class="text-base font-bold text-gray-900 dark:text-white">
                                        {{ __($education['degree']) }}
                                    </h4>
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
                    @endif

                    @if (! empty($certifications))
                        <div class="space-y-4">
                            <h3 class="text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                {{ __('Certifications & Training') }}
                            </h3>

                            @foreach ($certifications as $certification)
                                <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 p-6 shadow-sm space-y-2">
                                    <div class="flex items-start gap-3">
                                        <svg class="mt-0.5 h-5 w-5 shrink-0 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        <div class="space-y-1">
                                            <h4 class="text-base font-bold text-gray-900 dark:text-white">
                                                {{ __($certification['name']) }}
                                            </h4>
                                            <p class="text-sm text-gray-600 dark:text-gray-300">
                                                {{ __($certification['issuer']) }}
                                            </p>
                                            <div class="flex flex-wrap items-center gap-2 pt-1 text-xs">
                                                @if (! empty($certification['type']))
                                                    <span class="inline-flex items-center rounded-full bg-indigo-50 dark:bg-indigo-950/50 px-2.5 py-1 font-semibold text-indigo-700 dark:text-indigo-300">
                                                        {{ __($certification['type']) }}
                                                    </span>
                                                @endif
                                                @if (! empty($certification['period']))
                                                    <span class="text-gray-500 dark:text-gray-400">{{ __($certification['period']) }}</span>
                                                @endif
                                                @if (! empty($certification['detail']))
                                                    <span class="text-gray-500 dark:text-gray-400">· {{ __($certification['detail']) }}</span>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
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
            </section>
        @endif
    </div>
</x-public-layout>
