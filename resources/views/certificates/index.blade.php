<x-public-layout>
    <x-slot:title>{{ __('Certifications & Achievements') }}</x-slot:title>
    <x-slot:metaDescription>{{ __('Browse professional certifications, courses, training, and achievements earned by Randi Mulyana.') }}</x-slot:metaDescription>
    <x-slot:canonicalUrl>{{ route('certificates.index') }}</x-slot:canonicalUrl>

    <div class="py-12 sm:py-16 space-y-10">
        {{-- Header --}}
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-4">
            <nav aria-label="{{ __('Breadcrumb') }}" class="text-xs font-medium text-gray-500 dark:text-gray-400">
                <a href="{{ route('home') }}" class="hover:text-violet-600 dark:hover:text-violet-400 transition">{{ __('Home') }}</a>
                <span class="mx-2" aria-hidden="true">/</span>
                <span class="text-gray-700 dark:text-gray-300">{{ __('Certifications & Achievements') }}</span>
            </nav>

            <h1 class="text-3xl sm:text-4xl font-extrabold text-gray-900 dark:text-white tracking-tight">
                {{ __('Certifications & Achievements') }}
            </h1>
            <p class="max-w-2xl mx-auto text-base text-gray-600 dark:text-gray-300">
                {{ __('A collection of professional certifications, courses, trainings, and achievements that I have earned.') }}
            </p>
            <div class="flex flex-wrap items-center justify-center gap-2 pt-1 text-xs font-semibold">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-violet-50 dark:bg-violet-950/60 px-3 py-1 text-violet-700 dark:text-violet-300 border border-violet-100 dark:border-violet-900/60">
                    {{ trans_choice(':count credential|:count credentials', $certificates->count(), ['count' => $certificates->count()]) }}
                </span>
                <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 dark:bg-emerald-950/50 px-3 py-1 text-emerald-700 dark:text-emerald-300 border border-emerald-100 dark:border-emerald-900/60">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500" aria-hidden="true"></span>
                    {{ __('Verified & documented') }}
                </span>
            </div>
        </section>

        {{-- Gallery --}}
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8"
                 x-data="{
                     query: @js($initialQuery ?? ''),
                     type: @js($initialType ?? 'all'),
                     limit: 12,
                     items: @js($galleryItems),
                     matches(item) {
                         const q = this.query.trim().toLowerCase();
                         return (this.type === 'all' || item.type === this.type)
                             && (q === '' || item.search.includes(q));
                     },
                     get filtered() {
                         return this.items.filter((item) => this.matches(item));
                     },
                     isVisible(id) {
                         return this.filtered.slice(0, this.limit).some((item) => item.id === id);
                     },
                     get hasMore() {
                         return this.filtered.length > this.limit;
                     },
                     resetLimit() {
                         this.limit = 12;
                     },
                 }">
            @if ($certificates->isEmpty())
                <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 p-10 text-center space-y-2">
                    <p class="text-base font-semibold text-gray-900 dark:text-white">{{ __('No certificates published yet.') }}</p>
                    <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('Check back soon for newly added credentials.') }}</p>
                </div>
            @else
                {{-- Search & Filters --}}
                <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 shadow-sm p-4 sm:p-5 space-y-4">
                    <div class="flex flex-col sm:flex-row gap-3">
                        <div class="relative flex-1">
                            <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                            <input type="search"
                                   x-model.debounce.200ms="query"
                                   @input="resetLimit()"
                                   placeholder="{{ __('Search certificates, issuers, or credential IDs...') }}"
                                   aria-label="{{ __('Search certificates') }}"
                                   class="block w-full rounded-xl border border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-900 pl-10 pr-4 py-2.5 text-sm text-gray-900 dark:text-gray-100 placeholder-gray-400 focus:border-violet-500 focus:ring-violet-500">
                        </div>
                        <div class="flex items-center gap-2 text-xs text-gray-500 dark:text-gray-400 sm:px-2">
                            <span x-text="filtered.length"></span>
                            <span>{{ __('of') }}</span>
                            <span>{{ $certificates->count() }}</span>
                            <span>{{ __('shown') }}</span>
                        </div>
                    </div>

                    @if (count($types) > 1)
                        <div class="flex flex-wrap items-center gap-2" role="group" aria-label="{{ __('Filter certificates by type') }}">
                            <button type="button"
                                    @click="type = 'all'; resetLimit()"
                                    :class="type === 'all' ? 'bg-violet-600 text-white border-violet-600 shadow-sm' : 'bg-white dark:bg-gray-900 text-gray-700 dark:text-gray-300 border-gray-200 dark:border-gray-700 hover:border-violet-300 dark:hover:border-violet-700'"
                                    class="inline-flex items-center gap-1.5 rounded-full border px-3.5 py-1.5 text-xs font-semibold transition">
                                {{ __('All') }}
                            </button>
                            @foreach ($types as $certificateType)
                                <button type="button"
                                        @click="type = '{{ $certificateType }}'; resetLimit()"
                                        :class="type === '{{ $certificateType }}' ? 'bg-violet-600 text-white border-violet-600 shadow-sm' : 'bg-white dark:bg-gray-900 text-gray-700 dark:text-gray-300 border-gray-200 dark:border-gray-700 hover:border-violet-300 dark:hover:border-violet-700'"
                                        class="inline-flex items-center gap-1.5 rounded-full border px-3.5 py-1.5 text-xs font-semibold transition">
                                    {{ __(ucfirst($certificateType)) }}
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>

                {{-- Grid --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 pt-8">
                    @foreach ($certificates as $certificate)
                        <article x-show="isVisible({{ $certificate->id }})"
                                 class="group flex flex-col overflow-hidden rounded-2xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-sm hover:shadow-md transition">
                            <a href="{{ route('certificates.show', $certificate) }}" class="block relative aspect-[4/3] overflow-hidden bg-gray-100 dark:bg-gray-900">
                                <img src="{{ $certificate->imageUrl() }}"
                                     alt="{{ __('Certificate: :title', ['title' => $certificate->title]) }}"
                                     loading="lazy"
                                     class="h-full w-full object-cover object-top transition duration-300 group-hover:scale-105">
                                @if ($certificate->featured)
                                    <span class="absolute left-3 top-3 inline-flex items-center rounded-full bg-amber-500 px-2.5 py-0.5 text-[11px] font-semibold text-white shadow">
                                        {{ __('Featured') }}
                                    </span>
                                @endif
                            </a>

                            <div class="flex flex-1 flex-col p-5 text-center">
                                <p class="text-[11px] font-semibold uppercase tracking-[0.18em] text-gray-500 dark:text-gray-400">
                                    &mdash; {{ __($certificate->typeLabel()) }} &mdash;
                                </p>
                                <h2 class="mt-2 text-base font-bold text-gray-900 dark:text-white line-clamp-2 min-h-[2.75rem]">
                                    <a href="{{ route('certificates.show', $certificate) }}" class="hover:text-violet-600 dark:hover:text-violet-400 transition">
                                        {{ $certificate->title }}
                                    </a>
                                </h2>
                                <p class="mt-1.5 text-sm text-gray-600 dark:text-gray-400">
                                    {{ $certificate->issuer }}
                                </p>
                                @if ($certificate->issued_at)
                                    <p class="mt-1 text-xs font-medium text-gray-400 dark:text-gray-500">
                                        {{ $certificate->issued_at->format('M Y') }}
                                    </p>
                                @endif

                                <div class="mt-auto pt-4">
                                    <a href="{{ route('certificates.show', $certificate) }}"
                                       class="inline-flex items-center justify-center gap-1.5 text-sm font-semibold text-violet-600 dark:text-violet-400 hover:text-violet-700 dark:hover:text-violet-300 group-hover:gap-2.5 transition-all">
                                        <span>{{ __('View Details') }}</span>
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                {{-- Empty state --}}
                <div x-show="filtered.length === 0" x-cloak class="mt-8 rounded-2xl border border-dashed border-gray-300 dark:border-gray-700 bg-white/70 dark:bg-gray-800/60 p-10 text-center">
                    <p class="text-base font-semibold text-gray-900 dark:text-white">{{ __('No matching certificates found.') }}</p>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ __('Try a different keyword or reset the type filter.') }}</p>
                    <button type="button"
                            @click="query = ''; type = 'all'; resetLimit()"
                            class="mt-4 inline-flex items-center rounded-lg border border-gray-300 dark:border-gray-600 px-4 py-2 text-xs font-semibold text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                        {{ __('Reset filters') }}
                    </button>
                </div>

                {{-- Load More --}}
                <div class="pt-10 text-center" x-show="hasMore" x-cloak>
                    <button type="button"
                            @click="limit += 12"
                            class="inline-flex items-center gap-2 rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 px-6 py-2.5 text-sm font-semibold text-gray-700 dark:text-gray-200 shadow-sm hover:border-violet-400 hover:text-violet-600 dark:hover:border-violet-500 dark:hover:text-violet-300 transition">
                        <span>{{ __('Load More') }}</span>
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
                        </svg>
                    </button>
                </div>
            @endif
        </section>
    </div>
</x-public-layout>
