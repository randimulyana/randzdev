<x-public-layout>
    <x-slot:title>{{ $certificate->title }}</x-slot:title>
    <x-slot:metaDescription>{{ $certificate->description ?: __('View the :title credential issued by :issuer.', ['title' => $certificate->title, 'issuer' => $certificate->issuer]) }}</x-slot:metaDescription>
    <x-slot:canonicalUrl>{{ route('certificates.show', $certificate) }}</x-slot:canonicalUrl>
    <x-slot:metaType>article</x-slot:metaType>
    <x-slot:metaImage>{{ $certificate->imageUrl() }}</x-slot:metaImage>

    @push('head-scripts')
        <script type="application/ld+json">
            {!! json_encode([
                '@'.'context' => 'https://schema.org',
                '@type' => 'EducationalOccupationalCredential',
                'name' => $certificate->title,
                'description' => $certificate->description ?: null,
                'credentialCategory' => $certificate->typeLabel(),
                'url' => route('certificates.show', $certificate),
                'image' => url($certificate->imageUrl()),
                'dateCreated' => $certificate->issued_at?->toDateString(),
                'expires' => $certificate->expired_at?->toDateString(),
                'recognizedBy' => [
                    '@type' => 'Organization',
                    'name' => $certificate->issuer,
                ],
                'identifier' => $certificate->credential_id,
            ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}
        </script>
    @endpush

    @php
        $certificateUrl = route('certificates.show', $certificate);
        $shareText = $certificate->title.' — '.$certificate->issuer;

        $shareLinks = [
            [
                'label' => 'Facebook',
                'url' => 'https://www.facebook.com/sharer/sharer.php?u='.urlencode($certificateUrl),
                'class' => 'bg-[#1877F2] hover:bg-[#0f63cf]',
                'path' => 'M22 12.06C22 6.5 17.52 2 12 2S2 6.5 2 12.06c0 5 3.66 9.14 8.44 9.94v-7.03H7.9v-2.9h2.54V9.85c0-2.5 1.49-3.89 3.77-3.89 1.09 0 2.24.2 2.24.2v2.46h-1.26c-1.24 0-1.63.77-1.63 1.56v1.88h2.78l-.45 2.9h-2.33V22c4.78-.8 8.44-4.94 8.44-9.94Z',
            ],
            [
                'label' => 'X',
                'url' => 'https://twitter.com/intent/tweet?url='.urlencode($certificateUrl).'&text='.urlencode($shareText),
                'class' => 'bg-gray-900 hover:bg-black dark:bg-gray-700 dark:hover:bg-gray-600',
                'path' => 'M17.53 3h3.02l-6.6 7.55L21.75 21h-6.09l-4.77-6.23L5.44 21H2.42l7.06-8.07L2.25 3h6.24l4.31 5.7L17.53 3Zm-1.06 16.17h1.67L7.62 4.74H5.83l10.64 14.43Z',
            ],
            [
                'label' => 'WhatsApp',
                'url' => 'https://wa.me/?text='.urlencode($shareText.' '.$certificateUrl),
                'class' => 'bg-[#25D366] hover:bg-[#1cae53]',
                'path' => 'M12.04 2C6.6 2 2.2 6.4 2.2 11.84c0 1.86.5 3.6 1.4 5.1L2 22l5.2-1.55a9.83 9.83 0 0 0 4.84 1.26c5.44 0 9.84-4.4 9.84-9.84S17.48 2 12.04 2Zm0 17.9c-1.6 0-3.1-.44-4.38-1.2l-.31-.19-3.09.92.93-3.02-.2-.32a8.05 8.05 0 0 1-1.24-4.3c0-4.45 3.62-8.07 8.08-8.07 4.45 0 8.07 3.62 8.07 8.07s-3.62 8.11-8.06 8.11Zm4.43-6.04c-.24-.12-1.44-.71-1.66-.79-.22-.08-.39-.12-.55.12-.16.24-.63.79-.77.95-.14.16-.28.18-.52.06-.24-.12-1.03-.38-1.96-1.21-.72-.65-1.21-1.44-1.35-1.68-.14-.24-.02-.37.1-.49.11-.11.24-.28.36-.42.12-.14.16-.24.24-.4.08-.16.04-.3-.02-.42-.06-.12-.55-1.32-.75-1.81-.2-.47-.4-.41-.55-.41h-.47c-.16 0-.42.06-.64.3-.22.24-.84.82-.84 2 0 1.18.86 2.32.98 2.48.12.16 1.69 2.7 4.1 3.68 2.4.98 2.4.65 2.83.61.43-.04 1.4-.57 1.6-1.12.2-.55.2-1.02.14-1.12-.06-.1-.22-.16-.46-.28Z',
            ],
            [
                'label' => 'Telegram',
                'url' => 'https://t.me/share/url?url='.urlencode($certificateUrl).'&text='.urlencode($shareText),
                'class' => 'bg-[#229ED9] hover:bg-[#1b7fb0]',
                'path' => 'M21.94 4.3 18.9 19.1c-.23 1.02-.84 1.27-1.7.79l-4.7-3.47-2.27 2.19c-.25.25-.46.46-.95.46l.34-4.83 8.8-7.95c.38-.34-.08-.53-.59-.19L6.96 12.98l-4.67-1.46c-1.02-.32-1.04-1.02.21-1.5l18.24-7.03c.85-.31 1.59.2 1.2 1.31Z',
            ],
        ];
    @endphp

    {{-- Hero Banner --}}
    <section class="relative overflow-hidden border-b border-gray-200 dark:border-gray-800 bg-gradient-to-br from-violet-50 via-white to-amber-50 dark:from-gray-950 dark:via-gray-900 dark:to-violet-950/40">
        <div class="pointer-events-none absolute -right-16 -top-20 h-56 w-56 rounded-full bg-amber-200/50 blur-3xl dark:bg-amber-500/10" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -left-24 bottom-0 h-56 w-56 rounded-full bg-violet-300/50 blur-3xl dark:bg-violet-600/20" aria-hidden="true"></div>

        <div class="relative max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14 text-center space-y-4">
            <nav aria-label="{{ __('Breadcrumb') }}" class="flex flex-wrap items-center justify-center gap-x-2 gap-y-1 text-xs sm:text-sm font-medium text-gray-500 dark:text-gray-400">
                <a href="{{ route('home') }}" class="hover:text-violet-600 dark:hover:text-violet-300 transition">{{ __('Home') }}</a>
                <span aria-hidden="true">/</span>
                <a href="{{ route('certificates.index') }}" class="hover:text-violet-600 dark:hover:text-violet-300 transition">{{ __('Certifications & Achievements') }}</a>
                <span aria-hidden="true">/</span>
                <span class="text-violet-600 dark:text-violet-300">{{ __($certificate->typeLabel()) }}</span>
            </nav>

            <h1 class="mx-auto max-w-3xl text-2xl sm:text-3xl lg:text-4xl font-extrabold tracking-tight text-gray-900 dark:text-white">
                {{ $certificate->title }}
            </h1>

            <p class="text-sm sm:text-base font-semibold text-gray-600 dark:text-gray-300">
                {{ $certificate->issuer }}
            </p>

            <div class="flex flex-wrap items-center justify-center gap-2 pt-1 text-xs font-semibold">
                <span class="inline-flex items-center gap-1.5 rounded-full border border-violet-100 dark:border-violet-900/60 bg-violet-50 dark:bg-violet-950/60 px-3 py-1 text-violet-700 dark:text-violet-300">
                    {{ __($certificate->typeLabel()) }}
                </span>
                @if ($certificate->issued_at)
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-gray-200 dark:border-gray-700 bg-white/80 dark:bg-gray-800/80 px-3 py-1 text-gray-600 dark:text-gray-300">
                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        {{ $certificate->issued_at->format('M j, Y') }}
                    </span>
                @endif
                @if ($certificate->featured)
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-amber-200 dark:border-amber-900/60 bg-amber-100 dark:bg-amber-900/40 px-3 py-1 text-amber-800 dark:text-amber-300">
                        {{ __('Featured Credential') }}
                    </span>
                @endif
            </div>
        </div>
    </section>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 lg:py-14">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10">
            {{-- Main Column --}}
            <div class="lg:col-span-8 space-y-6">
                {{-- Summary --}}
                <p class="text-base sm:text-lg leading-relaxed text-gray-700 dark:text-gray-300">
                    @if ($certificate->description)
                        {{ $certificate->description }}
                    @else
                        {{ __('This credential was issued by :issuer and is listed as part of my professional development record.', ['issuer' => $certificate->issuer]) }}
                    @endif
                </p>

                {{-- Certificate Preview --}}
                <section aria-labelledby="certificate-preview-heading"
                         class="overflow-hidden rounded-2xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-sm">
                    <div class="border-b border-gray-100 dark:border-gray-700 px-5 py-4">
                        <h2 id="certificate-preview-heading" class="text-sm font-bold text-gray-900 dark:text-white">
                            {{ __('Certificate Preview') }}
                        </h2>
                        <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">{{ __('A visual preview of the issued certificate') }}</p>
                    </div>
                    <div class="p-4 sm:p-6">
                        <img src="{{ $certificate->imageUrl() }}"
                             alt="{{ __('Certificate: :title', ['title' => $certificate->title]) }}"
                             class="mx-auto w-full max-h-[32rem] rounded-xl border border-gray-200 dark:border-gray-700 bg-white object-contain">
                    </div>

                    @if ($certificate->document_url)
                        <div class="border-t border-gray-100 dark:border-gray-700 px-5 py-4">
                            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                                <div class="flex items-start gap-3">
                                    <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-violet-50 dark:bg-violet-950/60 text-violet-600 dark:text-violet-300">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                        </svg>
                                    </span>
                                    <div class="min-w-0">
                                        <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ $certificate->title }}</p>
                                        <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">{{ __('PDF Document') }}</p>
                                    </div>
                                </div>
                                <a href="{{ $certificate->document_url }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="inline-flex items-center justify-center gap-2 rounded-lg border border-gray-300 dark:border-gray-600 px-4 py-2 text-sm font-semibold text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                    <span>{{ __('View Original Certificate') }}</span>
                                </a>
                            </div>
                        </div>
                    @endif
                </section>

                {{-- Details --}}
                <section aria-labelledby="certificate-details-heading"
                         class="rounded-2xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-5 sm:p-6 shadow-sm">
                    <div class="flex items-start gap-3 border-b border-gray-100 dark:border-gray-700 pb-4">
                        <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-violet-50 dark:bg-violet-950/60 text-violet-600 dark:text-violet-300">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </span>
                        <div>
                            <h2 id="certificate-details-heading" class="text-sm font-bold text-gray-900 dark:text-white">
                                {{ __('Certification / Achievement Details') }}
                            </h2>
                            <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">{{ __('Key information about this achievement') }}</p>
                        </div>
                    </div>

                    <dl class="divide-y divide-gray-100 dark:divide-gray-700 text-sm">
                        <div class="py-3">
                            <dt class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">{{ __('Title') }}</dt>
                            <dd class="mt-1 font-semibold text-gray-900 dark:text-white">{{ $certificate->title }}</dd>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 py-3">
                            <div>
                                <dt class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">{{ __('Type') }}</dt>
                                <dd class="mt-1 flex items-center gap-2 font-semibold text-gray-900 dark:text-white">
                                    <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5a1.99 1.99 0 011.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.99 1.99 0 013 12V7a4 4 0 014-4z" />
                                    </svg>
                                    {{ __($certificate->typeLabel()) }}
                                </dd>
                            </div>
                            <div>
                                <dt class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">{{ __('Issue Date') }}</dt>
                                <dd class="mt-1 flex items-center gap-2 font-semibold text-gray-900 dark:text-white">
                                    <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    {{ $certificate->issued_at?->format('M j, Y') ?? __('Not specified') }}
                                </dd>
                            </div>
                        </div>

                        <div class="py-3">
                            <dt class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">{{ __('Issued By') }}</dt>
                            <dd class="mt-1 font-semibold text-gray-900 dark:text-white">{{ $certificate->issuer }}</dd>
                        </div>

                        @if ($certificate->expired_at)
                            <div class="py-3">
                                <dt class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">{{ __('Valid Until') }}</dt>
                                <dd class="mt-1 font-semibold text-gray-900 dark:text-white">{{ $certificate->expired_at->format('M j, Y') }}</dd>
                            </div>
                        @endif

                        @if ($certificate->credential_id)
                            <div class="py-3">
                                <dt class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">{{ __('Credential ID') }}</dt>
                                <dd class="mt-1 break-all font-mono text-xs font-semibold text-gray-900 dark:text-white">{{ $certificate->credential_id }}</dd>
                            </div>
                        @endif

                        @if ($certificate->description)
                            <div class="py-3">
                                <dt class="text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">{{ __('Description') }}</dt>
                                <dd class="mt-1 leading-relaxed text-gray-700 dark:text-gray-300">{{ $certificate->description }}</dd>
                            </div>
                        @endif
                    </dl>
                </section>

                {{-- Credential Verification --}}
                @if ($certificate->credential_url)
                    <section aria-labelledby="certificate-verification-heading"
                             class="rounded-2xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-5 sm:p-6 shadow-sm space-y-4">
                        <div>
                            <h2 id="certificate-verification-heading" class="text-sm font-bold text-gray-900 dark:text-white">
                                {{ __('Credential Verification') }}
                            </h2>
                            <p class="mt-0.5 text-xs uppercase tracking-wider text-gray-500 dark:text-gray-400">{{ __('Verification URL') }}</p>
                        </div>

                        <a href="{{ $certificate->credential_url }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="group flex items-center justify-between gap-3 rounded-xl border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900 px-4 py-3 transition hover:border-violet-300 dark:hover:border-violet-700 hover:bg-violet-50/60 dark:hover:bg-violet-950/40">
                            <span class="flex min-w-0 items-center gap-3">
                                <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-white dark:bg-gray-800 text-violet-600 dark:text-violet-300 shadow-xs">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 010 5.656l-3 3a4 4 0 01-5.656-5.656l1.5-1.5m6.156-1.5a4 4 0 00-5.656 0l-1.5 1.5" />
                                    </svg>
                                </span>
                                <span class="min-w-0">
                                    <span class="block truncate text-sm font-semibold text-gray-900 dark:text-white">{{ $certificate->credential_url }}</span>
                                    <span class="block text-xs text-gray-500 dark:text-gray-400">{{ __('Verify Credential') }}</span>
                                </span>
                            </span>
                            <svg class="h-4 w-4 shrink-0 text-gray-400 transition group-hover:text-violet-600 dark:group-hover:text-violet-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                            </svg>
                        </a>
                    </section>
                @endif

                {{-- Share --}}
                <section aria-labelledby="certificate-share-heading" class="space-y-3">
                    <h2 id="certificate-share-heading" class="text-sm font-bold text-gray-900 dark:text-white">{{ __('Share') }}</h2>
                    <div class="flex flex-wrap gap-2.5">
                        @foreach ($shareLinks as $share)
                            <a href="{{ $share['url'] }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               aria-label="{{ __('Share on :network', ['network' => $share['label']]) }}"
                               class="{{ $share['class'] }} inline-flex items-center gap-2 rounded-lg px-4 py-2 text-xs font-semibold text-white shadow-sm transition">
                                <svg class="h-4 w-4 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="{{ $share['path'] }}" />
                                </svg>
                                <span>{{ $share['label'] }}</span>
                            </a>
                        @endforeach
                    </div>
                </section>

                <div class="pt-2">
                    <a href="{{ route('certificates.index') }}"
                       class="inline-flex items-center gap-2 text-sm font-semibold text-gray-600 dark:text-gray-400 hover:text-violet-600 dark:hover:text-violet-300 transition">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                        <span>{{ __('Back to all certificates') }}</span>
                    </a>
                </div>
            </div>

            {{-- Sidebar --}}
            <aside class="lg:col-span-4 space-y-6" aria-label="{{ __('Certificates Sidebar') }}">
                {{-- Search --}}
                <form method="GET" action="{{ route('certificates.index') }}" role="search"
                      class="overflow-hidden rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 shadow-sm">
                    <div class="flex">
                        <label for="certificate-sidebar-search" class="sr-only">{{ __('Search certificates') }}</label>
                        <input type="search"
                               id="certificate-sidebar-search"
                               name="q"
                               value="{{ request('q') }}"
                               placeholder="{{ __('Search...') }}"
                               class="min-w-0 flex-1 border-0 bg-transparent px-4 py-3 text-sm text-gray-900 dark:text-gray-100 placeholder-gray-400 focus:ring-0">
                        <button type="submit"
                                class="inline-flex items-center justify-center bg-violet-600 px-4 text-white transition hover:bg-violet-500"
                                aria-label="{{ __('Search certificates') }}">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </button>
                    </div>
                </form>

                {{-- Other Certifications --}}
                @if ($relatedCertificates->isNotEmpty())
                    <section class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-5 shadow-sm space-y-4">
                        <div class="flex items-center justify-between gap-3">
                            <h2 class="text-sm font-bold text-gray-900 dark:text-white">{{ __('Other Certifications') }}</h2>
                            <a href="{{ route('certificates.index') }}" class="text-xs font-semibold text-violet-600 dark:text-violet-400 hover:text-violet-700 dark:hover:text-violet-300 transition">
                                {{ __('View All') }}
                            </a>
                        </div>

                        <ul class="space-y-3">
                            @foreach ($relatedCertificates as $related)
                                <li>
                                    <a href="{{ route('certificates.show', $related) }}"
                                       class="group flex items-start gap-3 rounded-lg p-1.5 -m-1.5 transition hover:bg-gray-50 dark:hover:bg-gray-700/50">
                                        <img src="{{ $related->imageUrl() }}"
                                             alt="{{ __('Certificate: :title', ['title' => $related->title]) }}"
                                             loading="lazy"
                                             class="h-14 w-20 shrink-0 rounded-md border border-gray-200 dark:border-gray-700 bg-gray-100 dark:bg-gray-900 object-cover object-top">
                                        <span class="min-w-0">
                                            <span class="block text-[10px] font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">{{ __($related->typeLabel()) }}</span>
                                            <span class="mt-0.5 block text-sm font-semibold leading-snug text-gray-900 dark:text-white line-clamp-2 group-hover:text-violet-600 dark:group-hover:text-violet-300 transition">{{ $related->title }}</span>
                                        </span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @endif

                {{-- Certification Types --}}
                @if (count($certificationTypes) > 1)
                    <section class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-5 shadow-sm space-y-3">
                        <h2 class="text-sm font-bold text-gray-900 dark:text-white">{{ __('Certification Types') }}</h2>

                        <ul class="flex flex-wrap gap-2">
                            @foreach ($certificationTypes as $typeName => $typeCount)
                                <li>
                                    <a href="{{ route('certificates.index', ['type' => $typeName]) }}"
                                       class="inline-flex items-center gap-2 rounded-md border px-2.5 py-1.5 text-xs font-semibold transition {{ $typeName === $certificate->type
                                           ? 'border-violet-300 dark:border-violet-700 bg-violet-50 dark:bg-violet-950/60 text-violet-700 dark:text-violet-300'
                                           : 'border-gray-200 dark:border-gray-700 text-gray-700 dark:text-gray-300 hover:border-violet-300 dark:hover:border-violet-700 hover:text-violet-600 dark:hover:text-violet-300' }}">
                                        <span>{{ __(ucfirst($typeName)) }}</span>
                                        <span class="inline-flex h-4 min-w-4 items-center justify-center rounded bg-gray-100 dark:bg-gray-700 px-1 text-[10px] font-bold text-gray-600 dark:text-gray-300">{{ $typeCount }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @endif

                {{-- Get in Touch --}}
                @php
                    $sidebarProfile = config('portfolio.profile', []);
                    $sidebarRawCvUrl = $sidebarProfile['cv_url'] ?? null;
                    $sidebarCvUrl = is_string($sidebarRawCvUrl) ? trim($sidebarRawCvUrl) : '';
                    $hasSidebarCvUrl = $sidebarCvUrl !== '' && \Illuminate\Support\Str::startsWith($sidebarCvUrl, ['http://', 'https://', '/']);
                @endphp

                <section class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-5 shadow-sm space-y-4">
                    <h2 class="text-sm font-bold text-gray-900 dark:text-white">{{ __('Get in Touch') }}</h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                        <a href="{{ route('contact') }}"
                           class="inline-flex items-center justify-center gap-2 rounded-lg bg-violet-600 px-3 py-2 text-xs font-semibold text-white hover:bg-violet-500 transition">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.86 9.86 0 01-4-.83L3 20l1.34-3.35A7.87 7.87 0 013 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                            </svg>
                            <span>{{ __('Contact Me') }}</span>
                        </a>

                        @if (! empty(config('portfolio.social.email')))
                            <a href="mailto:{{ config('portfolio.social.email') }}"
                               class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#1877F2] px-3 py-2 text-xs font-semibold text-white hover:bg-[#0f63cf] transition">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                                <span>{{ __('Email') }}</span>
                            </a>
                        @endif

                        <a href="{{ route('projects.index') }}"
                           class="inline-flex items-center justify-center gap-2 rounded-lg bg-gray-900 px-3 py-2 text-xs font-semibold text-white hover:bg-black dark:bg-gray-700 dark:hover:bg-gray-600 transition">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
                            </svg>
                            <span>{{ __('Projects') }}</span>
                        </a>

                        @if ($hasSidebarCvUrl)
                            <a href="{{ $sidebarCvUrl }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="inline-flex items-center justify-center gap-2 rounded-lg bg-emerald-600 px-3 py-2 text-xs font-semibold text-white hover:bg-emerald-500 transition">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                </svg>
                                <span>{{ __('Resume / CV') }}</span>
                            </a>
                        @endif
                    </div>

                    @if (config('portfolio.profile.open_to_work'))
                        <p class="flex items-center gap-2 text-xs font-medium text-emerald-700 dark:text-emerald-300">
                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500" aria-hidden="true"></span>
                            {{ __('Available for work') }}
                        </p>
                    @endif
                </section>
            </aside>
        </div>
    </div>
</x-public-layout>
