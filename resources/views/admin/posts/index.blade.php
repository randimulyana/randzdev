<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Posts') }}
            </h2>
            @can('create', App\Models\Post::class)
                <a href="{{ route('admin.posts.create') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 dark:bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-white dark:text-gray-800 uppercase tracking-widest hover:bg-gray-700 dark:hover:bg-white focus:bg-gray-700 dark:focus:bg-white active:bg-gray-900 dark:active:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                    {{ __('Create Post') }}
                </a>
            @endcan
        </div>
    </x-slot>

    @php
        $hasActiveFilters = request()->filled('search') || request()->filled('status') || request()->filled('category_id') || request()->filled('author_id');
    @endphp

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('success'))
                <div class="p-4 bg-green-50 dark:bg-green-950/40 border border-green-200 dark:border-green-800 text-green-800 dark:text-green-300 rounded-md text-sm">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Search and Filter Bar -->
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm border border-transparent dark:border-gray-700 sm:rounded-lg p-6">
                <form method="GET" action="{{ route('admin.posts.index') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 items-end">
                    <!-- Title Search -->
                    <div>
                        <x-input-label for="search" :value="__('Search Title')" />
                        <x-text-input id="search" name="search" type="text" class="mt-1 block w-full text-sm" :value="request('search')" placeholder="{{ __('e.g. Laravel, Docker...') }}" />
                    </div>

                    <!-- Status Filter -->
                    <div>
                        <x-input-label for="status" :value="__('Status')" />
                        <select id="status" name="status" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm text-sm">
                            <option value="">{{ __('All Statuses') }}</option>
                            <option value="draft" @selected(request('status') === 'draft')>{{ __('Draft') }}</option>
                            <option value="published" @selected(request('status') === 'published')>{{ __('Published') }}</option>
                            <option value="archived" @selected(request('status') === 'archived')>{{ __('Archived') }}</option>
                        </select>
                    </div>

                    <!-- Category Filter -->
                    <div>
                        <x-input-label for="category_id" :value="__('Category')" />
                        <select id="category_id" name="category_id" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm text-sm">
                            <option value="">{{ __('All Categories') }}</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Author Filter -->
                    <div>
                        <x-input-label for="author_id" :value="__('Author')" />
                        <select id="author_id" name="author_id" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm text-sm">
                            <option value="">{{ __('All Authors') }}</option>
                            @foreach ($authors as $author)
                                <option value="{{ $author->id }}" @selected(request('author_id') == $author->id)>
                                    {{ $author->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex items-center gap-2">
                        <x-primary-button class="w-full justify-center">
                            {{ __('Filter') }}
                        </x-primary-button>
                        @if ($hasActiveFilters)
                            <a href="{{ route('admin.posts.index') }}" class="inline-flex items-center px-4 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-md font-semibold text-xs text-gray-700 dark:text-gray-200 uppercase tracking-widest shadow-sm hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                                {{ __('Reset') }}
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm border border-transparent dark:border-gray-700 sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700 text-left text-sm">
                            <thead class="bg-gray-50 dark:bg-gray-700/50 text-gray-500 dark:text-gray-400 uppercase tracking-wider font-medium text-xs">
                                <tr>
                                    <th scope="col" class="px-6 py-3">{{ __('Title') }}</th>
                                    <th scope="col" class="px-6 py-3">{{ __('Author') }}</th>
                                    <th scope="col" class="px-6 py-3">{{ __('Category') }}</th>
                                    <th scope="col" class="px-6 py-3">{{ __('Tags') }}</th>
                                    <th scope="col" class="px-6 py-3">{{ __('Type') }}</th>
                                    <th scope="col" class="px-6 py-3">{{ __('Status') }}</th>
                                    <th scope="col" class="px-6 py-3">{{ __('Published At') }}</th>
                                    <th scope="col" class="px-6 py-3 text-right">{{ __('Actions') }}</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 dark:divide-gray-700 bg-white dark:bg-gray-800">
                                @forelse ($posts as $post)
                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/40">
                                        <td class="px-6 py-4 font-medium text-gray-900 dark:text-gray-100 whitespace-nowrap">
                                            <div class="font-medium text-gray-900 dark:text-gray-100">{{ $post->title }}</div>
                                            <div class="text-xs text-gray-500 dark:text-gray-400 font-mono">{{ $post->slug }}</div>
                                        </td>
                                        <td class="px-6 py-4 text-gray-600 dark:text-gray-400 whitespace-nowrap text-xs">
                                            {{ $post->author?->name ?? '-' }}
                                        </td>
                                        <td class="px-6 py-4 text-gray-600 dark:text-gray-400 whitespace-nowrap">
                                            {{ $post->category?->name ?? '-' }}
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="flex flex-wrap gap-1">
                                                @forelse ($post->tags as $tag)
                                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200">
                                                        {{ $tag->name }}
                                                    </span>
                                                @empty
                                                    <span class="text-gray-400 dark:text-gray-500 text-xs">-</span>
                                                @endforelse
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 dark:bg-purple-900/40 text-purple-800 dark:text-purple-300">
                                                {{ ucfirst(str_replace('_', ' ', $post->type)) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @php
                                                $statusClasses = match ($post->status) {
                                                    'published' => 'bg-green-100 dark:bg-green-900/40 text-green-800 dark:text-green-300',
                                                    'draft' => 'bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200',
                                                    'archived' => 'bg-red-100 dark:bg-red-900/40 text-red-800 dark:text-red-300',
                                                    default => 'bg-blue-100 dark:bg-blue-900/40 text-blue-800 dark:text-blue-300',
                                                };
                                            @endphp
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $statusClasses }}">
                                                {{ ucfirst($post->status) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-gray-500 dark:text-gray-400 whitespace-nowrap text-xs">
                                            {{ $post->published_at?->format('Y-m-d H:i') ?? __('Draft') }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right space-x-2">
                                            @can('update', $post)
                                                <a href="{{ route('admin.posts.edit', $post) }}" class="text-indigo-600 dark:text-indigo-400 hover:text-indigo-900 dark:hover:text-indigo-300 font-medium">
                                                    {{ __('Edit') }}
                                                </a>

                                                @if ($post->status === 'published')
                                                    @can('unpublish', $post)
                                                        <form action="{{ route('admin.posts.unpublish', $post) }}" method="POST" class="inline-block">
                                                            @csrf
                                                            @method('PATCH')
                                                            <button type="submit" class="text-amber-600 dark:text-amber-400 hover:text-amber-900 dark:hover:text-amber-300 font-medium">
                                                                {{ __('Unpublish') }}
                                                            </button>
                                                        </form>
                                                    @endcan
                                                @else
                                                    @can('publish', $post)
                                                        <form action="{{ route('admin.posts.publish', $post) }}" method="POST" class="inline-block">
                                                            @csrf
                                                            @method('PATCH')
                                                            <button type="submit" class="text-emerald-600 dark:text-emerald-400 hover:text-emerald-900 dark:hover:text-emerald-300 font-medium">
                                                                {{ __('Publish') }}
                                                            </button>
                                                        </form>
                                                    @endcan
                                                @endif
                                            @endcan
                                            @can('delete', $post)
                                                <form action="{{ route('admin.posts.destroy', $post) }}" method="POST" class="inline-block" onsubmit="return confirm('{{ __('Are you sure you want to delete this post?') }}');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-600 dark:text-red-400 hover:text-red-900 dark:hover:text-red-300 font-medium">
                                                        {{ __('Delete') }}
                                                    </button>
                                                </form>
                                            @endcan
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400">
                                            @if ($hasActiveFilters)
                                                <div class="space-y-2">
                                                    <p class="text-base font-medium text-gray-800 dark:text-gray-200">{{ __('No posts found matching your search or filters.') }}</p>
                                                    <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('Try adjusting or clearing the filters to view all posts.') }}</p>
                                                    <div class="pt-2">
                                                        <a href="{{ route('admin.posts.index') }}" class="inline-flex items-center text-sm font-semibold text-indigo-600 dark:text-indigo-400 hover:text-indigo-800 dark:hover:text-indigo-300">
                                                            &larr; {{ __('Reset all filters') }}
                                                        </a>
                                                    </div>
                                                </div>
                                            @else
                                                <div class="space-y-2">
                                                    <p class="text-base font-medium text-gray-800 dark:text-gray-200">{{ __('No posts found.') }}</p>
                                                    @can('create', App\Models\Post::class)
                                                        <div class="pt-2">
                                                            <a href="{{ route('admin.posts.create') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 dark:bg-gray-200 text-white dark:text-gray-800 rounded-md text-xs font-semibold uppercase tracking-widest hover:bg-gray-700 dark:hover:bg-white">
                                                                {{ __('Create Post') }}
                                                            </a>
                                                        </div>
                                                    @endcan
                                                </div>
                                            @endif
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if ($posts->hasPages())
                        <div class="mt-4">
                            {{ $posts->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
