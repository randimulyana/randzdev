<x-public-layout>
    <x-slot:title>
        {{ $lesson->title . ' — ' . $learningPath->title }}
    </x-slot:title>

    <x-slot:metaDescription>
        {{ $lesson->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($lesson->content), 160) }}
    </x-slot:metaDescription>

    <x-slot:canonicalUrl>
        {{ route('learn.lesson', [$learningPath, $lesson]) }}
    </x-slot:canonicalUrl>

    <x-slot:metaType>article</x-slot:metaType>

    @if ($learningPath->thumbnail)
        <x-slot:metaImage>{{ $learningPath->thumbnail }}</x-slot:metaImage>
    @endif

    @push('head-scripts')
        <script type="application/ld+json">
            {!! json_encode([
                '@'.'context' => 'https://schema.org',
                '@type' => 'LearningResource',
                'name' => $lesson->title,
                'description' => $lesson->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($lesson->content), 160),
                'url' => route('learn.lesson', [$learningPath, $lesson]),
                'learningResourceType' => 'Lesson',
                'inLanguage' => app()->getLocale(),
                'keywords' => $lesson->tags->pluck('name')->implode(', ') ?: null,
                'datePublished' => $lesson->published_at?->toDateString(),
                'dateModified' => $lesson->updated_at?->toDateString(),
                'timeRequired' => 'PT'.$readingMinutes.'M',
                'position' => $currentLessonIndex,
                'author' => [
                    '@type' => 'Person',
                    'name' => config('portfolio.profile.name', 'Randi Mulyana'),
                    'url' => route('about'),
                ],
                'isPartOf' => [
                    '@type' => 'Course',
                    'name' => $learningPath->title,
                    'url' => route('learn.show', $learningPath),
                ],
            ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}
        </script>
    @endpush

    @php
        $lessonUrl = route('learn.lesson', [$learningPath, $lesson]);
        $shareText = $lesson->title.' — '.$learningPath->title;
        $profile = config('portfolio.profile', []);
        $rawCvUrl = $profile['cv_url'] ?? null;
        $cvUrl = is_string($rawCvUrl) ? trim($rawCvUrl) : '';
        $hasCvUrl = $cvUrl !== '' && \Illuminate\Support\Str::startsWith($cvUrl, ['http://', 'https://', '/']);
        $pathSlugs = $pathLessons->pluck('slug')->all();
        $tocIds = array_column($document['toc'], 'id');

        $shareLinks = [
            [
                'label' => 'Facebook',
                'url' => 'https://www.facebook.com/sharer/sharer.php?u='.urlencode($lessonUrl),
                'class' => 'hover:bg-[#1877F2] hover:border-[#1877F2] hover:text-white',
                'path' => 'M22 12.06C22 6.5 17.52 2 12 2S2 6.5 2 12.06c0 5 3.66 9.14 8.44 9.94v-7.03H7.9v-2.9h2.54V9.85c0-2.5 1.49-3.89 3.77-3.89 1.09 0 2.24.2 2.24.2v2.46h-1.26c-1.24 0-1.63.77-1.63 1.56v1.88h2.78l-.45 2.9h-2.33V22c4.78-.8 8.44-4.94 8.44-9.94Z',
            ],
            [
                'label' => 'X',
                'url' => 'https://twitter.com/intent/tweet?url='.urlencode($lessonUrl).'&text='.urlencode($shareText),
                'class' => 'hover:bg-gray-900 hover:border-gray-900 hover:text-white dark:hover:bg-gray-700 dark:hover:border-gray-700',
                'path' => 'M17.53 3h3.02l-6.6 7.55L21.75 21h-6.09l-4.77-6.23L5.44 21H2.42l7.06-8.07L2.25 3h6.24l4.31 5.7L17.53 3Zm-1.06 16.17h1.67L7.62 4.74H5.83l10.64 14.43Z',
            ],
            [
                'label' => 'WhatsApp',
                'url' => 'https://wa.me/?text='.urlencode($shareText.' '.$lessonUrl),
                'class' => 'hover:bg-[#25D366] hover:border-[#25D366] hover:text-white',
                'path' => 'M12.04 2C6.6 2 2.2 6.4 2.2 11.84c0 1.86.5 3.6 1.4 5.1L2 22l5.2-1.55a9.83 9.83 0 0 0 4.84 1.26c5.44 0 9.84-4.4 9.84-9.84S17.48 2 12.04 2Zm0 17.9c-1.6 0-3.1-.44-4.38-1.2l-.31-.19-3.09.92.93-3.02-.2-.32a8.05 8.05 0 0 1-1.24-4.3c0-4.45 3.62-8.07 8.08-8.07 4.45 0 8.07 3.62 8.07 8.07s-3.62 8.11-8.06 8.11Zm4.43-6.04c-.24-.12-1.44-.71-1.66-.79-.22-.08-.39-.12-.55.12-.16.24-.63.79-.77.95-.14.16-.28.18-.52.06-.24-.12-1.03-.38-1.96-1.21-.72-.65-1.21-1.44-1.35-1.68-.14-.24-.02-.37.1-.49.11-.11.24-.28.36-.42.12-.14.16-.24.24-.4.08-.16.04-.3-.02-.42-.06-.12-.55-1.32-.75-1.81-.2-.47-.4-.41-.55-.41h-.47c-.16 0-.42.06-.64.3-.22.24-.84.82-.84 2 0 1.18.86 2.32.98 2.48.12.16 1.69 2.7 4.1 3.68 2.4.98 2.4.65 2.83.61.43-.04 1.4-.57 1.6-1.12.2-.55.2-1.02.14-1.12-.06-.1-.22-.16-.46-.28Z',
            ],
            [
                'label' => 'Telegram',
                'url' => 'https://t.me/share/url?url='.urlencode($lessonUrl).'&text='.urlencode($shareText),
                'class' => 'hover:bg-[#229ED9] hover:border-[#229ED9] hover:text-white',
                'path' => 'M21.94 4.3 18.9 19.1c-.23 1.02-.84 1.27-1.7.79l-4.7-3.47-2.27 2.19c-.25.25-.46.46-.95.46l.34-4.83 8.8-7.95c.38-.34-.08-.53-.59-.19L6.96 12.98l-4.67-1.46c-1.02-.32-1.04-1.02.21-1.5l18.24-7.03c.85-.31 1.59.2 1.2 1.31Z',
            ],
        ];
    @endphp

    <div class="py-10 sm:py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            {{-- Breadcrumb --}}
            <nav aria-label="{{ __('Breadcrumb') }}" class="flex flex-wrap items-center gap-x-2 gap-y-1 text-xs sm:text-sm font-medium text-gray-500 dark:text-gray-400">
                <a href="{{ route('learn.index') }}" class="hover:text-violet-600 dark:hover:text-violet-300 transition">{{ __('Learn') }}</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('learn.show', $learningPath) }}" class="max-w-[14rem] truncate hover:text-violet-600 dark:hover:text-violet-300 transition">{{ $learningPath->title }}</a>
                <span aria-hidden="true">/</span>
                <span class="text-violet-600 dark:text-violet-300">{{ __('Lesson') }} {{ $currentLessonIndex }}</span>
            </nav>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10">
                {{-- Main Column --}}
                <div class="lg:col-span-8 space-y-6">
                    <header class="space-y-4">
                        <div class="flex flex-wrap items-center gap-2 text-xs font-semibold">
                            <span class="inline-flex items-center gap-1.5 rounded-full border border-violet-100 dark:border-violet-900/60 bg-violet-50 dark:bg-violet-950/60 px-3 py-1 text-violet-700 dark:text-violet-300">
                                {{ __('Lesson') }} {{ $currentLessonIndex }} {{ __('of') }} {{ $totalPublishedLessons }}
                            </span>
                            @if ($lesson->published_at)
                                <span class="inline-flex items-center gap-1.5 rounded-full border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 px-3 py-1 text-gray-600 dark:text-gray-300">
                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    <time datetime="{{ $lesson->published_at->toIso8601String() }}">{{ $lesson->published_at->format('M j, Y') }}</time>
                                </span>
                            @endif
                            <span class="inline-flex items-center gap-1.5 rounded-full border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 px-3 py-1 text-gray-600 dark:text-gray-300">
                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                {{ $readingMinutes }} {{ __('min read') }}
                            </span>
                        </div>

                        <h1 class="text-3xl sm:text-4xl font-extrabold text-gray-900 dark:text-white tracking-tight leading-tight">
                            {{ $lesson->title }}
                        </h1>

                        @if ($lesson->excerpt)
                            <p class="text-base sm:text-lg text-gray-600 dark:text-gray-300 leading-relaxed">
                                {{ $lesson->excerpt }}
                            </p>
                        @endif

                        @if ($lesson->tags->isNotEmpty())
                            <ul class="flex flex-wrap gap-2 pt-1">
                                @foreach ($lesson->tags as $tag)
                                    <li>
                                        <a href="{{ route('search', ['q' => $tag->name]) }}"
                                           class="inline-flex items-center rounded-full border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900/60 px-2.5 py-1 text-[11px] font-semibold text-gray-600 dark:text-gray-300 transition hover:border-violet-300 dark:hover:border-violet-700 hover:text-violet-600 dark:hover:text-violet-300">
                                            #{{ $tag->name }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </header>

                    {{-- Lesson Content --}}
                    <article class="rounded-2xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-6 sm:p-10 shadow-sm">
                        <div class="markdown-content max-w-none text-gray-800 dark:text-gray-200 leading-relaxed text-base sm:text-lg">
                            {!! $document['html'] !!}
                        </div>
                    </article>

                    {{-- Sequential Navigation --}}
                    <nav aria-label="{{ __('Lesson navigation') }}" class="print-hidden flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-4 pt-2">
                        <div>
                            @if ($previousLesson)
                                <a href="{{ route('learn.lesson', [$learningPath, $previousLesson]) }}"
                                   class="group inline-flex w-full sm:w-auto items-center justify-center gap-2 rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 px-5 py-3 text-sm font-semibold text-gray-700 dark:text-gray-300 shadow-sm hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                                    <svg class="h-4 w-4 transition group-hover:-translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                                    </svg>
                                    <span>{{ __('Previous Lesson') }}</span>
                                </a>
                            @endif
                        </div>

                        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                            <a href="{{ route('learn.show', $learningPath) }}"
                               class="inline-flex items-center justify-center gap-2 rounded-xl px-4 py-3 text-sm font-semibold text-gray-600 dark:text-gray-300 hover:text-violet-600 dark:hover:text-violet-300 transition">
                                {{ __('Back to Overview') }}
                            </a>

                            @if ($nextLesson)
                                <a href="{{ route('learn.lesson', [$learningPath, $nextLesson]) }}"
                                   class="group inline-flex items-center justify-center gap-2 rounded-xl bg-violet-600 px-6 py-3 text-sm font-semibold text-white shadow-sm hover:bg-violet-500 transition">
                                    <span>{{ __('Next Lesson') }}</span>
                                    <svg class="h-4 w-4 transition group-hover:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                    </svg>
                                </a>
                            @endif
                        </div>
                    </nav>
                </div>

                {{-- Sidebar --}}
                <aside class="print-hidden lg:col-span-4 space-y-6"
                       aria-label="{{ __('Lesson sidebar') }}"
                       x-data="{
                           activeId: @js($tocIds[0] ?? ''),
                           completed: [],
                           storageKey: @js('learn-progress:'.$learningPath->slug),
                           pathSlugs: @js($pathSlugs),
                           copied: false,
                           init() {
                               try {
                                   const stored = JSON.parse(localStorage.getItem(this.storageKey) || '[]');
                                   this.completed = Array.isArray(stored) ? stored : [];
                               } catch (_) {
                                   this.completed = [];
                               }

                               const ids = @js($tocIds);
                               const headings = ids
                                   .map((id) => document.getElementById(id))
                                   .filter((heading) => heading !== null);

                               if (! ('IntersectionObserver' in window) || headings.length === 0) {
                                   return;
                               }

                               const observer = new IntersectionObserver((entries) => {
                                   entries.forEach((entry) => {
                                       if (entry.isIntersecting) {
                                           this.activeId = entry.target.id;
                                       }
                                   });
                               }, { rootMargin: '-96px 0px -65% 0px', threshold: 0 });

                               headings.forEach((heading) => observer.observe(heading));
                           },
                           get completedCount() {
                               return this.completed.filter((slug) => this.pathSlugs.includes(slug)).length;
                           },
                           get progressPercent() {
                               return this.pathSlugs.length === 0
                                   ? 0
                                   : Math.round((this.completedCount / this.pathSlugs.length) * 100);
                           },
                           isCompleted(slug) {
                               return this.completed.includes(slug);
                           },
                           toggleCompleted(slug) {
                               this.completed = this.isCompleted(slug)
                                   ? this.completed.filter((item) => item !== slug)
                                   : [...this.completed, slug];

                               try {
                                   localStorage.setItem(this.storageKey, JSON.stringify(this.completed));
                               } catch (_) {}
                           },
                           copyLink() {
                               const markCopied = () => {
                                   this.copied = true;
                                   setTimeout(() => { this.copied = false; }, 2000);
                               };

                               if (navigator.clipboard && window.isSecureContext) {
                                   navigator.clipboard.writeText(@js($lessonUrl)).then(markCopied).catch(() => {});

                                   return;
                               }

                               const textarea = document.createElement('textarea');
                               textarea.value = @js($lessonUrl);
                               textarea.style.position = 'fixed';
                               textarea.style.left = '-9999px';
                               document.body.appendChild(textarea);
                               textarea.select();

                               try {
                                   document.execCommand('copy');
                                   markCopied();
                               } catch (_) {}

                               document.body.removeChild(textarea);
                           },
                       }">
                    {{-- Table of Contents --}}
                    @if (count($document['toc']) > 0)
                        <nav class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-5 shadow-sm"
                             aria-label="{{ __('Table of Contents') }}">
                            <h2 class="text-sm font-bold text-gray-900 dark:text-white">{{ __('Table of Contents') }}</h2>

                            <ul class="mt-3 space-y-0.5 border-l border-gray-200 dark:border-gray-700">
                                @foreach ($document['toc'] as $heading)
                                    <li>
                                        <a href="#{{ $heading['id'] }}"
                                           :class="activeId === @js($heading['id'])
                                               ? 'text-violet-700 dark:text-violet-300 font-semibold before:bg-violet-500'
                                               : 'text-gray-600 dark:text-gray-400 before:bg-transparent hover:text-violet-600 dark:hover:text-violet-300'"
                                           class="relative block -ml-px border-l-2 border-transparent py-1.5 pl-4 pr-2 text-xs leading-snug transition before:absolute before:-left-px before:top-1.5 before:h-[calc(100%-0.75rem)] before:w-0.5 before:rounded-full {{ $heading['level'] === 3 ? 'pl-7' : '' }}">
                                            {{ $heading['text'] }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </nav>
                    @endif

                    {{-- Actions --}}
                    <section class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-5 shadow-sm space-y-3" aria-labelledby="lesson-actions-heading">
                        <h2 id="lesson-actions-heading" class="text-sm font-bold text-gray-900 dark:text-white">{{ __('Share') }}</h2>

                        <div class="grid grid-cols-4 gap-2">
                            @foreach ($shareLinks as $share)
                                <a href="{{ $share['url'] }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   aria-label="{{ __('Share on :network', ['network' => $share['label']]) }}"
                                   title="{{ $share['label'] }}"
                                   class="{{ $share['class'] }} inline-flex items-center justify-center rounded-lg border border-gray-200 dark:border-gray-700 p-2.5 text-gray-500 dark:text-gray-400 transition">
                                    <svg class="h-4 w-4 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="{{ $share['path'] }}" />
                                    </svg>
                                </a>
                            @endforeach
                        </div>

                        <div class="grid grid-cols-2 gap-2 pt-1">
                            <button type="button"
                                    @click="copyLink()"
                                    class="inline-flex items-center justify-center gap-2 rounded-lg border border-gray-200 dark:border-gray-700 px-3 py-2 text-xs font-semibold text-gray-700 dark:text-gray-300 hover:border-violet-300 dark:hover:border-violet-700 hover:text-violet-600 dark:hover:text-violet-300 transition">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 010 5.656l-3 3a4 4 0 01-5.656-5.656l1.5-1.5m6.156-1.5a4 4 0 00-5.656 0l-1.5 1.5" />
                                </svg>
                                <span x-text="copied ? @js(__('Link copied')) : @js(__('Copy link'))">{{ __('Copy link') }}</span>
                            </button>

                            <button type="button"
                                    @click="window.print()"
                                    class="inline-flex items-center justify-center gap-2 rounded-lg border border-gray-200 dark:border-gray-700 px-3 py-2 text-xs font-semibold text-gray-700 dark:text-gray-300 hover:border-violet-300 dark:hover:border-violet-700 hover:text-violet-600 dark:hover:text-violet-300 transition">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                                </svg>
                                <span>{{ __('Print') }}</span>
                            </button>
                        </div>
                    </section>

                    {{-- Lessons in this path --}}
                    <section class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-5 shadow-sm"
                             aria-labelledby="path-lessons-heading">
                        <div class="flex items-center justify-between gap-3">
                            <h2 id="path-lessons-heading" class="text-sm font-bold text-gray-900 dark:text-white">{{ __('In this path') }}</h2>
                            <span class="text-[11px] font-semibold text-gray-500 dark:text-gray-400">
                                <span x-text="completedCount">{{ $currentLessonIndex - 1 }}</span> / {{ $totalPublishedLessons }}
                            </span>
                        </div>

                        <div class="mt-3 h-1.5 w-full overflow-hidden rounded-full bg-gray-100 dark:bg-gray-700" role="presentation">
                            <div class="h-full rounded-full bg-violet-500 transition-all duration-300" :style="`width: ${progressPercent}%`"></div>
                        </div>

                        @if ($sidebarGroups->isEmpty())
                            <ol class="mt-4 space-y-1">
                                @foreach ($ungroupedLessons as $pathLesson)
                                    @include('learn._sidebar-lesson', [
                                        'position' => $lessonPositions[$pathLesson->id] ?? $loop->iteration,
                                    ])
                                @endforeach
                            </ol>
                        @else
                            <div class="mt-4 space-y-4">
                                @foreach ($sidebarGroups as $group)
                                    <div>
                                        <p class="px-1.5 text-[10px] font-bold uppercase tracking-wider text-violet-600 dark:text-violet-300">
                                            {{ __($group['module']->typeLabel()) }}
                                        </p>
                                        <p class="px-1.5 text-xs font-semibold text-gray-800 dark:text-gray-200">
                                            {{ $group['module']->title }}
                                        </p>

                                        <ol class="mt-1.5 space-y-1">
                                            @foreach ($group['lessons'] as $pathLesson)
                                                @include('learn._sidebar-lesson', [
                                                    'position' => $lessonPositions[$pathLesson->id] ?? $loop->iteration,
                                                ])
                                            @endforeach
                                        </ol>
                                    </div>
                                @endforeach

                                @if ($ungroupedLessons->isNotEmpty())
                                    <div>
                                        <p class="px-1.5 text-[10px] font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                            {{ __('Additional Lessons') }}
                                        </p>

                                        <ol class="mt-1.5 space-y-1">
                                            @foreach ($ungroupedLessons as $pathLesson)
                                                @include('learn._sidebar-lesson', [
                                                    'position' => $lessonPositions[$pathLesson->id] ?? $loop->iteration,
                                                ])
                                            @endforeach
                                        </ol>
                                    </div>
                                @endif
                            </div>
                        @endif
                    </section>

                    {{-- Author --}}
                    <section class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-5 shadow-sm space-y-3">
                        <div class="flex items-center gap-3">
                            <span class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-violet-500 to-indigo-600 text-sm font-black text-white">
                                {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($profile['name'] ?? 'Randi Mulyana', 0, 1)) }}
                            </span>
                            <div class="min-w-0">
                                <p class="text-sm font-bold text-gray-900 dark:text-white">{{ $profile['name'] ?? 'Randi Mulyana' }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">{{ __($profile['role'] ?? 'Web Developer — Laravel & Tailwind') }}</p>
                            </div>
                        </div>

                        <p class="text-xs leading-relaxed text-gray-600 dark:text-gray-400">
                            {{ __($profile['bio'] ?? '') }}
                        </p>

                        <div class="flex flex-wrap gap-2">
                            <a href="{{ route('contact') }}"
                               class="inline-flex items-center gap-1.5 rounded-lg bg-violet-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-violet-500 transition">
                                {{ __('Contact Me') }}
                            </a>
                            @if ($hasCvUrl)
                                <a href="{{ $cvUrl }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="inline-flex items-center gap-1.5 rounded-lg border border-gray-300 dark:border-gray-600 px-3 py-1.5 text-xs font-semibold text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                                    {{ __('Resume / CV') }}
                                </a>
                            @endif
                        </div>
                    </section>
                </aside>
            </div>
        </div>
    </div>
</x-public-layout>
