@php($isCurrent = $pathLesson->id === $lesson->id)

<li class="flex items-start gap-2">
    <a href="{{ route('learn.lesson', [$learningPath, $pathLesson]) }}"
       @if ($isCurrent) aria-current="page" @endif
       class="group flex min-w-0 flex-1 items-start gap-2.5 rounded-lg p-1.5 transition {{ $isCurrent ? 'bg-violet-50 dark:bg-violet-950/50' : 'hover:bg-gray-50 dark:hover:bg-gray-700/50' }}">
        <span class="mt-0.5 inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-md text-[10px] font-bold {{ $isCurrent ? 'bg-violet-600 text-white' : 'bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300' }}">
            {{ $position }}
        </span>
        <span class="min-w-0">
            <span class="block text-[10px] font-semibold uppercase tracking-wider text-gray-400 dark:text-gray-500">{{ __('Lesson') }} {{ $position }}</span>
            <span class="block text-xs font-semibold leading-snug {{ $isCurrent ? 'text-violet-700 dark:text-violet-300' : 'text-gray-700 dark:text-gray-300 group-hover:text-violet-600 dark:group-hover:text-violet-300' }} line-clamp-2">{{ $pathLesson->title }}</span>
        </span>
    </a>

    <button type="button"
            @click="toggleCompleted(@js($pathLesson->slug))"
            :aria-pressed="isCompleted(@js($pathLesson->slug)).toString()"
            :title="isCompleted(@js($pathLesson->slug)) ? @js(__('Mark as incomplete')) : @js(__('Mark as complete'))"
            class="mt-1 shrink-0 rounded-md p-1 text-gray-400 transition hover:bg-gray-100 hover:text-emerald-600 dark:hover:bg-gray-700 dark:hover:text-emerald-400"
            aria-label="{{ __('Mark as complete') }}: {{ $pathLesson->title }}">
        <svg class="h-4 w-4" :class="isCompleted(@js($pathLesson->slug)) ? 'text-emerald-500' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
    </button>
</li>
