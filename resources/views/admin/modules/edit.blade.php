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
            <a href="{{ route('admin.learning-paths.modules.index', $learningPath) }}" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition">
                {{ __('Modules') }}
            </a>
            <span>/</span>
            <span class="text-gray-700 dark:text-gray-300 font-semibold">{{ __('Edit Module') }}</span>
        </nav>
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Edit Module') }}: {{ $module->title }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm border border-transparent dark:border-gray-700 sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form method="POST" action="{{ route('admin.learning-paths.modules.update', [$learningPath, $module]) }}" class="space-y-6">
                        @csrf
                        @method('PUT')

                        @include('admin.modules._form', ['module' => $module])

                        <div class="flex items-center justify-end space-x-4">
                            <a href="{{ route('admin.learning-paths.modules.index', $learningPath) }}" class="inline-flex items-center px-4 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-md font-semibold text-xs text-gray-700 dark:text-gray-200 uppercase tracking-widest shadow-sm hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                                {{ __('Cancel') }}
                            </a>
                            <x-primary-button>
                                {{ __('Update Module') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
