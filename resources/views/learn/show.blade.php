<x-public-layout>
    <x-slot:title>
        {{ $learningPath->title }}
    </x-slot:title>

    <x-slot:metaDescription>
        {{ \Illuminate\Support\Str::limit(strip_tags($learningPath->description ?? ''), 160) }}
    </x-slot:metaDescription>

    <x-slot:canonicalUrl>
        {{ route('learn.show', $learningPath) }}
    </x-slot:canonicalUrl>

    <x-slot:metaType>website</x-slot:metaType>

    @if ($learningPath->thumbnail)
        <x-slot:metaImage>{{ $learningPath->thumbnail }}</x-slot:metaImage>
    @endif

    @push('head-scripts')
        <script type="application/ld+json">
            {!! json_encode([
                '@'.'context' => 'https://schema.org',
                '@type' => 'Course',
                'name' => $learningPath->title,
                'description' => $learningPath->description,
                'url' => route('learn.show', $learningPath),
                'image' => $learningPath->thumbnail ? url($learningPath->thumbnail) : null,
                'educationalLevel' => $learningPath->difficulty,
                'inLanguage' => app()->getLocale(),
                'isAccessibleForFree' => true,
                'provider' => [
                    '@type' => 'Organization',
                    'name' => config('app.name', 'Randz.dev'),
                    'url' => route('home'),
                ],
                'hasPart' => $learningPath->lessons->map(fn ($lesson) => [
                    '@type' => 'LearningResource',
                    'name' => $lesson->title,
                    'url' => route('learn.lesson', [$learningPath, $lesson]),
                ])->values()->all(),
            ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}
        </script>
    @endpush

    @php
        $lessonCount = $learningPath->lessons->count();
    @endphp

    <div class="py-10 sm:py-12 space-y-10">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <a href="{{ route('learn.index') }}"
               class="inline-flex items-center text-sm font-semibold text-gray-600 dark:text-gray-400 hover:text-violet-600 dark:hover:text-violet-300 transition group">
                <svg class="mr-2 h-4 w-4 transform group-hover:-translate-x-1 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
                <span>{{ __('Back to Learning Paths') }}</span>
            </a>

            {{-- Path Header --}}
            <header class="overflow-hidden rounded-3xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-sm">
                @if ($learningPath->thumbnail)
                    <div class="aspect-[21/9] w-full overflow-hidden bg-gray-100 dark:bg-gray-900">
                        <img src="{{ $learningPath->thumbnail }}" alt="{{ $learningPath->title }}" class="h-full w-full object-cover">
                    </div>
                @endif

                <div class="p-6 sm:p-10 space-y-6">
                    <div class="space-y-3">
                        <p class="text-[11px] font-bold uppercase tracking-[0.25em] text-violet-600 dark:text-violet-300">
                            {{ __('Learning Path') }}
                        </p>

                        <h1 class="text-3xl sm:text-4xl font-extrabold text-gray-900 dark:text-white tracking-tight leading-tight">
                            {{ $learningPath->title }}
                        </h1>

                        @if ($learningPath->description)
                            <p class="text-base sm:text-lg text-gray-600 dark:text-gray-300 leading-relaxed">
                                {{ $learningPath->description }}
                            </p>
                        @endif
                    </div>

                    {{-- Stats --}}
                    <div class="grid grid-cols-3 gap-2 sm:gap-3">
                        <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900/60 px-2 py-3 text-center sm:px-3">
                            <p class="text-xl sm:text-2xl font-extrabold text-gray-900 dark:text-white">{{ $lessonCount }}</p>
                            <p class="mt-0.5 text-[10px] sm:text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">{{ __('Lessons') }}</p>
                        </div>
                        <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900/60 px-2 py-3 text-center sm:px-3">
                            <p class="text-xl sm:text-2xl font-extrabold text-gray-900 dark:text-white">{{ $totalReadingMinutes }}<span class="text-sm font-bold"> {{ __('min') }}</span></p>
                            <p class="mt-0.5 text-[10px] sm:text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">{{ __('Reading time') }}</p>
                        </div>
                        <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900/60 px-2 py-3 text-center sm:px-3">
                            <p class="text-base sm:text-2xl font-extrabold leading-tight text-gray-900 dark:text-white">{{ __(ucfirst($learningPath->difficulty)) }}</p>
                            <p class="mt-0.5 text-[10px] sm:text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">{{ __('Level') }}</p>
                        </div>
                    </div>

                    {{-- Call to Action --}}
                    <div class="flex flex-wrap items-center gap-3 pt-1">
                        @if ($firstLesson)
                            <a href="{{ route('learn.lesson', [$learningPath, $firstLesson]) }}"
                               class="inline-flex items-center gap-2 rounded-xl bg-violet-600 px-6 py-3 text-sm font-semibold text-white shadow-sm hover:bg-violet-500 transition">
                                <span>{{ __('Start Learning') }}</span>
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                                </svg>
                            </a>
                        @else
                            <span class="inline-flex items-center rounded-lg bg-gray-100 dark:bg-gray-700 px-4 py-2 text-sm font-medium text-gray-500 dark:text-gray-400">
                                {{ __('Curriculum in preparation — check back soon') }}
                            </span>
                        @endif

                        <span class="inline-flex items-center gap-1.5 text-xs font-medium text-gray-500 dark:text-gray-400">
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            {{ $learningPath->estimated_duration ?: __('Self-paced') }}
                        </span>
                    </div>
                </div>
            </header>

            {{-- Curriculum --}}
            <section class="space-y-6">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900 dark:text-white tracking-tight">
                        {{ __('Curriculum') }}
                    </h2>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        {{ __('Lessons are organized sequentially. Follow along in order for the best learning experience.') }}
                    </p>
                </div>

                @if ($moduleGroups->isEmpty() && $ungroupedLessons->isEmpty())
                    <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-8 text-center space-y-3">
                        <svg class="mx-auto h-10 w-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                  d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                        <h3 class="text-base font-semibold text-gray-900 dark:text-white">{{ __('No lessons published yet') }}</h3>
                        <p class="text-sm text-gray-500 dark:text-gray-400">
                            {{ __('There are no published lessons in this learning path yet. Please check back later.') }}
                        </p>
                    </div>
                @else
                    @if ($moduleGroups->isNotEmpty())
                        <ol class="relative space-y-6 border-l border-gray-200 dark:border-gray-700 pl-6 sm:pl-8">
                            @foreach ($moduleGroups as $group)
                                @php($module = $group['module'])
                                <li class="relative" id="module-{{ $module->slug }}">
                                    <span class="absolute -left-[2.35rem] sm:-left-[2.85rem] top-5 inline-flex h-8 w-8 items-center justify-center rounded-full border-4 border-gray-50 dark:border-gray-900 bg-violet-600 text-xs font-bold text-white shadow-sm">
                                        {{ $loop->iteration }}
                                    </span>

                                    <article class="overflow-hidden rounded-2xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-sm transition hover:border-violet-300 dark:hover:border-violet-700">
                                        <header class="border-b border-gray-200 dark:border-gray-700 p-5 sm:p-6">
                                            <div class="flex flex-wrap items-center gap-2">
                                                <span class="inline-flex items-center rounded-full bg-violet-50 dark:bg-violet-950/60 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-[0.18em] text-violet-700 dark:text-violet-300">
                                                    {{ __($module->typeLabel()) }}
                                                </span>
                                                <span class="text-[11px] font-semibold text-gray-500 dark:text-gray-400">
                                                    {{ trans_choice(':count lesson|:count lessons', $group['lessons']->count(), ['count' => $group['lessons']->count()]) }}
                                                    <span aria-hidden="true">·</span>
                                                    {{ $group['readingMinutes'] }} {{ __('min read') }}
                                                </span>
                                            </div>

                                            <h3 class="mt-2 text-lg sm:text-xl font-bold text-gray-900 dark:text-white">
                                                {{ $module->title }}
                                            </h3>

                                            @if ($module->description)
                                                <p class="mt-1.5 text-sm leading-relaxed text-gray-600 dark:text-gray-300">
                                                    {{ $module->description }}
                                                </p>
                                            @endif
                                        </header>

                                        <ol class="divide-y divide-gray-200 dark:divide-gray-700">
                                            @foreach ($group['lessons'] as $lessonItem)
                                                <li>
                                                    <a href="{{ route('learn.lesson', [$learningPath, $lessonItem]) }}"
                                                       class="group flex items-start gap-3 p-4 sm:px-6 sm:py-4 transition hover:bg-gray-50 dark:hover:bg-gray-700/40">
                                                        <span class="mt-0.5 inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-md bg-gray-100 dark:bg-gray-700 text-[11px] font-bold text-gray-600 dark:text-gray-300">
                                                            {{ sprintf('%02d', $lessonPositions[$lessonItem->id] ?? $loop->iteration) }}
                                                        </span>

                                                        <div class="min-w-0 flex-1">
                                                            <p class="text-sm sm:text-base font-semibold leading-snug text-gray-900 dark:text-white group-hover:text-violet-600 dark:group-hover:text-violet-300 transition">
                                                                {{ $lessonItem->title }}
                                                            </p>

                                                            @if ($lessonItem->excerpt)
                                                                <p class="mt-0.5 text-xs sm:text-sm leading-relaxed text-gray-500 dark:text-gray-400 line-clamp-2">
                                                                    {{ $lessonItem->excerpt }}
                                                                </p>
                                                            @endif
                                                        </div>

                                                        <span class="mt-0.5 hidden shrink-0 text-[11px] font-medium text-gray-400 dark:text-gray-500 sm:block">
                                                            {{ $lessonItem->published_at?->format('M j, Y') }}
                                                        </span>

                                                        <svg class="mt-1 h-4 w-4 shrink-0 text-gray-300 transition group-hover:translate-x-0.5 group-hover:text-violet-500 dark:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                                        </svg>
                                                    </a>
                                                </li>
                                            @endforeach
                                        </ol>
                                    </article>
                                </li>
                            @endforeach
                        </ol>
                    @endif

                    @if ($ungroupedLessons->isNotEmpty())
                        <section @if ($moduleGroups->isNotEmpty()) class="space-y-3 pt-2" aria-labelledby="additional-lessons-heading" @endif>
                            @if ($moduleGroups->isNotEmpty())
                                <h3 id="additional-lessons-heading" class="text-[11px] font-bold uppercase tracking-[0.18em] text-gray-500 dark:text-gray-400">
                                    {{ __('Additional Lessons') }}
                                </h3>
                            @endif

                            <ol class="space-y-3">
                                @foreach ($ungroupedLessons as $lessonItem)
                                    <li>
                                        <article class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-5 shadow-sm transition hover:border-violet-300 dark:hover:border-violet-700">
                                            <div class="flex flex-wrap items-center justify-between gap-2">
                                                <span class="text-[10px] font-bold uppercase tracking-[0.18em] text-gray-500 dark:text-gray-400">
                                                    {{ __('Lesson') }} {{ sprintf('%02d', $lessonPositions[$lessonItem->id] ?? $loop->iteration) }}
                                                </span>
                                                @if ($lessonItem->published_at)
                                                    <span class="text-[11px] font-medium text-gray-400 dark:text-gray-500">
                                                        {{ $lessonItem->published_at->format('M j, Y') }}
                                                    </span>
                                                @endif
                                            </div>

                                            <h3 class="mt-1.5 text-base sm:text-lg font-bold text-gray-900 dark:text-white">
                                                <a href="{{ route('learn.lesson', [$learningPath, $lessonItem]) }}" class="hover:text-violet-600 dark:hover:text-violet-300 transition">
                                                    {{ $lessonItem->title }}
                                                </a>
                                            </h3>

                                            @if ($lessonItem->excerpt)
                                                <p class="mt-1.5 text-sm leading-relaxed text-gray-600 dark:text-gray-300 line-clamp-3">
                                                    {{ $lessonItem->excerpt }}
                                                </p>
                                            @endif

                                            <div class="mt-4">
                                                <a href="{{ route('learn.lesson', [$learningPath, $lessonItem]) }}"
                                                   class="inline-flex items-center gap-1.5 text-xs font-semibold text-violet-600 dark:text-violet-400 hover:text-violet-700 dark:hover:text-violet-300 group">
                                                    <span>{{ __('Read Lesson') }}</span>
                                                    <svg class="h-3.5 w-3.5 transition group-hover:translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                                    </svg>
                                                </a>
                                            </div>
                                        </article>
                                    </li>
                                @endforeach
                            </ol>
                        </section>
                    @endif
                @endif
            </section>
        </div>
    </div>
</x-public-layout>
