<x-app-layout>
    <x-slot name="header">
        <nav class="flex items-center text-xs font-medium text-gray-500 dark:text-gray-400 space-x-2 mb-1">
            <a href="{{ route('admin.learning-paths.index') }}" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition">
                {{ __('Learning Paths') }}
            </a>
            <span>/</span>
            <a href="{{ route('admin.learning-paths.edit', $learningPath) }}" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition truncate max-w-xs sm:max-w-md">
                {{ $learningPath->title }}
            </a>
            <span>/</span>
            <a href="{{ route('admin.learning-paths.lessons.index', $learningPath) }}" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition">
                {{ __('Lessons') }}
            </a>
            <span>/</span>
            <span class="text-gray-700 dark:text-gray-300 font-semibold">{{ __('Edit Lesson') }}</span>
        </nav>
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Edit Lesson') }}: {{ $lesson->title }} ({{ $learningPath->title }})
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm border border-transparent dark:border-gray-700 sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form method="POST" action="{{ route('admin.learning-paths.lessons.update', [$learningPath, $lesson]) }}" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <x-input-label for="title" :value="__('Lesson Title')" />
                                <x-text-input id="title" name="title" type="text" class="mt-1 block w-full" :value="old('title', $lesson->title)" required autofocus />
                                <x-input-error class="mt-2" :messages="$errors->get('title')" />
                            </div>

                            <div>
                                <x-input-label for="slug" :value="__('Slug')" />
                                <x-text-input id="slug" name="slug" type="text" class="mt-1 block w-full" :value="old('slug', $lesson->slug)" placeholder="{{ __('Leave blank to keep existing slug') }}" />
                                <x-input-error class="mt-2" :messages="$errors->get('slug')" />
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div>
                                <x-input-label for="order" :value="__('Sequence Order (#)')" />
                                <x-text-input id="order" name="order" type="number" min="1" class="mt-1 block w-full font-mono" :value="old('order', $lesson->order)" required />
                                <x-input-error class="mt-2" :messages="$errors->get('order')" />
                            </div>

                            <div>
                                <x-input-label for="status" :value="__('Status')" />
                                <select id="status" name="status" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                                    <option value="draft" @selected(old('status', $lesson->status) === 'draft')>{{ __('Draft') }}</option>
                                    <option value="published" @selected(old('status', $lesson->status) === 'published')>{{ __('Published') }}</option>
                                    <option value="archived" @selected(old('status', $lesson->status) === 'archived')>{{ __('Archived') }}</option>
                                </select>
                                <x-input-error class="mt-2" :messages="$errors->get('status')" />
                            </div>

                            <div>
                                <x-input-label for="published_at" :value="__('Published At')" />
                                <x-text-input id="published_at" name="published_at" type="datetime-local" class="mt-1 block w-full" :value="old('published_at', $lesson->published_at?->format('Y-m-d\TH:i'))" />
                                <x-input-error class="mt-2" :messages="$errors->get('published_at')" />
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <x-input-label for="module_id" :value="__('Module')" />
                                <select id="module_id" name="module_id" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                                    <option value="">{{ __('No module (ungrouped)') }}</option>
                                    @foreach ($modules as $module)
                                        <option value="{{ $module->id }}" @selected((string) old('module_id', $lesson->module_id) === (string) $module->id)>{{ $module->title }}</option>
                                    @endforeach
                                </select>
                                <x-input-error class="mt-2" :messages="$errors->get('module_id')" />
                            </div>

                            <div>
                                <x-input-label for="tags" :value="__('Tags')" />
                                <select id="tags" name="tags[]" multiple size="5" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                                    @foreach ($tags as $tag)
                                        <option value="{{ $tag->id }}" @selected(in_array($tag->id, old('tags', $selectedTags), true))>{{ $tag->name }}</option>
                                    @endforeach
                                </select>
                                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">{{ __('Hold Ctrl/Cmd to select more than one tag.') }}</p>
                                <x-input-error class="mt-2" :messages="$errors->get('tags')" />
                            </div>
                        </div>

                        <div>
                            <x-input-label for="excerpt" :value="__('Excerpt / Short Summary')" />
                            <textarea id="excerpt" name="excerpt" rows="2" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">{{ old('excerpt', $lesson->excerpt) }}</textarea>
                            <x-input-error class="mt-2" :messages="$errors->get('excerpt')" />
                        </div>

                        <div>
                            <x-input-label for="content" :value="__('Lesson Content')" />
                            <textarea id="content" name="content" rows="12" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm font-mono text-sm" required>{{ old('content', $lesson->content) }}</textarea>
                            <x-input-error class="mt-2" :messages="$errors->get('content')" />
                        </div>

                        <div class="flex items-center justify-end space-x-4">
                            <a href="{{ route('admin.learning-paths.edit', $learningPath) }}" class="inline-flex items-center px-4 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-md font-semibold text-xs text-gray-700 dark:text-gray-200 uppercase tracking-widest shadow-sm hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                                {{ __('Cancel') }}
                            </a>
                            <x-primary-button>
                                {{ __('Update Lesson') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
