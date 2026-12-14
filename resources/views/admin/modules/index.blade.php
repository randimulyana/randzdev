<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between flex-wrap gap-4">
            <div>
                <nav class="flex items-center text-xs font-medium text-gray-500 dark:text-gray-400 space-x-2 mb-1">
                    <a href="{{ route('admin.learning-paths.index') }}" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition">
                        {{ __('Learning Paths') }}
                    </a>
                    <span>/</span>
                    <a href="{{ route('admin.learning-paths.edit', $learningPath) }}" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition truncate max-w-xs sm:max-w-md">
                        {{ $learningPath->title }}
                    </a>
                    <span>/</span>
                    <span class="text-gray-700 dark:text-gray-300 font-semibold">{{ __('Modules') }}</span>
                </nav>
                <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                    {{ __('Manage Modules') }}: {{ $learningPath->title }}
                </h2>
            </div>
            <div class="flex items-center space-x-3">
                <a href="{{ route('admin.learning-paths.edit', $learningPath) }}" class="inline-flex items-center px-4 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-md font-semibold text-xs text-gray-700 dark:text-gray-200 uppercase tracking-widest shadow-sm hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                    &larr; {{ __('Back to Learning Path') }}
                </a>
                @can('create', [App\Models\Module::class, $learningPath])
                    <a href="{{ route('admin.learning-paths.modules.create', $learningPath) }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                        {{ __('+ Add Module') }}
                    </a>
                @endcan
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('success'))
                <div class="p-4 bg-green-50 dark:bg-green-950/40 border border-green-200 dark:border-green-800 text-green-800 dark:text-green-300 rounded-md text-sm">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm border border-transparent dark:border-gray-700 sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100 space-y-4">
                    <div class="flex items-center justify-between border-b border-gray-200 dark:border-gray-700 pb-4">
                        <div>
                            <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100">{{ __('Modules in this Learning Path') }}</h3>
                            <p class="text-xs text-gray-500 dark:text-gray-400">{{ __('Modules group lessons into tutorial sets, ebooks, or workshops. Order is ascending.') }}</p>
                        </div>
                        <a href="{{ route('admin.learning-paths.lessons.index', $learningPath) }}" class="inline-flex items-center px-3 py-1.5 bg-white border border-gray-300 dark:border-gray-600 rounded-md font-semibold text-xs text-gray-700 dark:text-gray-300 uppercase tracking-widest hover:bg-gray-50 dark:hover:bg-gray-700/40 focus:outline-none transition">
                            {{ __('Manage Lessons') }}
                        </a>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700 text-left text-sm">
                            <thead class="bg-gray-50 dark:bg-gray-700/50 text-gray-500 dark:text-gray-400 uppercase tracking-wider font-medium text-xs">
                                <tr>
                                    <th scope="col" class="px-4 py-3">{{ __('Order') }}</th>
                                    <th scope="col" class="px-6 py-3">{{ __('Module') }}</th>
                                    <th scope="col" class="px-4 py-3">{{ __('Type') }}</th>
                                    <th scope="col" class="px-4 py-3">{{ __('Lessons') }}</th>
                                    <th scope="col" class="px-4 py-3">{{ __('Status') }}</th>
                                    <th scope="col" class="px-6 py-3 text-right">{{ __('Actions') }}</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700 bg-white dark:bg-gray-800">
                                @forelse ($modules as $index => $module)
                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/40">
                                        <td class="px-4 py-4 whitespace-nowrap">
                                            <div class="flex items-center space-x-2">
                                                <span class="text-xs font-mono font-bold text-gray-700 dark:text-gray-300 w-6">#{{ $module->order }}</span>
                                                <div class="flex flex-col space-y-0.5">
                                                    @can('update', $module)
                                                        @if ($index > 0)
                                                            <form action="{{ route('admin.learning-paths.modules.move-up', [$learningPath, $module]) }}" method="POST" class="inline">
                                                                @csrf
                                                                @method('PATCH')
                                                                <button type="submit" title="{{ __('Move Up') }}" class="text-gray-400 dark:text-gray-500 hover:text-indigo-600 dark:hover:text-indigo-400 leading-none text-xs">
                                                                    ▲
                                                                </button>
                                                            </form>
                                                        @else
                                                            <span class="text-gray-200 dark:text-gray-700 leading-none text-xs select-none">▲</span>
                                                        @endif
                                                        @if ($index < $modules->count() - 1)
                                                            <form action="{{ route('admin.learning-paths.modules.move-down', [$learningPath, $module]) }}" method="POST" class="inline">
                                                                @csrf
                                                                @method('PATCH')
                                                                <button type="submit" title="{{ __('Move Down') }}" class="text-gray-400 dark:text-gray-500 hover:text-indigo-600 dark:hover:text-indigo-400 leading-none text-xs">
                                                                    ▼
                                                                </button>
                                                            </form>
                                                        @else
                                                            <span class="text-gray-200 dark:text-gray-700 leading-none text-xs select-none">▼</span>
                                                        @endif
                                                    @endcan
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="font-medium text-gray-900 dark:text-gray-100">{{ $module->title }}</div>
                                            <div class="text-xs text-gray-500 dark:text-gray-400 font-mono">{{ $module->slug }}</div>
                                            @if ($module->description)
                                                <div class="mt-1 text-xs text-gray-500 dark:text-gray-400 line-clamp-2">{{ $module->description }}</div>
                                            @endif
                                        </td>
                                        <td class="px-4 py-4 whitespace-nowrap">
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-semibold bg-indigo-50 dark:bg-indigo-950/60 text-indigo-700 dark:text-indigo-300">
                                                {{ __($module->typeLabel()) }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-4 whitespace-nowrap text-xs text-gray-600 dark:text-gray-300">
                                            {{ $module->published_lessons_count }} / {{ $module->lessons_count }}
                                            <span class="block text-[11px] text-gray-400 dark:text-gray-500">{{ __('published / total') }}</span>
                                        </td>
                                        <td class="px-4 py-4 whitespace-nowrap">
                                            @php
                                                $moduleStatusClasses = match ($module->status) {
                                                    'published' => 'bg-green-100 dark:bg-green-900/40 text-green-800 dark:text-green-300',
                                                    'draft' => 'bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200',
                                                    'archived' => 'bg-red-100 dark:bg-red-900/40 text-red-800 dark:text-red-300',
                                                    default => 'bg-blue-100 dark:bg-blue-900/40 text-blue-800 dark:text-blue-300',
                                                };
                                            @endphp
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium {{ $moduleStatusClasses }}">
                                                {{ ucfirst($module->status) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right space-x-2">
                                            @if ($module->status === 'published')
                                                @can('unpublish', $module)
                                                    <form action="{{ route('admin.learning-paths.modules.unpublish', [$learningPath, $module]) }}" method="POST" class="inline">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit" class="text-amber-600 dark:text-amber-400 hover:text-amber-900 dark:hover:text-amber-300 font-medium text-xs">
                                                            {{ __('Unpublish') }}
                                                        </button>
                                                    </form>
                                                @endcan
                                            @else
                                                @can('publish', $module)
                                                    <form action="{{ route('admin.learning-paths.modules.publish', [$learningPath, $module]) }}" method="POST" class="inline">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit" class="text-emerald-600 dark:text-emerald-400 hover:text-emerald-900 dark:hover:text-emerald-300 font-medium text-xs">
                                                            {{ __('Publish') }}
                                                        </button>
                                                    </form>
                                                @endcan
                                            @endif

                                            @can('update', $module)
                                                <a href="{{ route('admin.learning-paths.modules.edit', [$learningPath, $module]) }}" class="text-indigo-600 dark:text-indigo-400 hover:text-indigo-900 dark:hover:text-indigo-300 font-medium text-xs">
                                                    {{ __('Edit') }}
                                                </a>
                                            @endcan

                                            @can('delete', $module)
                                                <form action="{{ route('admin.learning-paths.modules.destroy', [$learningPath, $module]) }}" method="POST" class="inline" onsubmit="return confirm('{{ __('Delete this module? Its lessons stay in the path but become ungrouped.') }}');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-600 dark:text-red-400 hover:text-red-900 dark:hover:text-red-300 font-medium text-xs">
                                                        {{ __('Delete') }}
                                                    </button>
                                                </form>
                                            @endcan
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-6 py-8 text-center text-gray-500 dark:text-gray-400">
                                            {{ __('No modules yet. Click "+ Add Module" to group lessons into a tutorial set.') }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if ($ungroupedLessonsCount > 0)
                        <p class="text-xs text-amber-700 dark:text-amber-300 bg-amber-50 dark:bg-amber-950/40 border border-amber-200 dark:border-amber-900/60 rounded-md px-3 py-2">
                            {{ trans_choice(':count lesson is not assigned to a module yet.|:count lessons are not assigned to a module yet.', $ungroupedLessonsCount, ['count' => $ungroupedLessonsCount]) }}
                            <a href="{{ route('admin.learning-paths.lessons.index', $learningPath) }}" class="font-semibold underline">{{ __('Review lessons') }}</a>
                        </p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
