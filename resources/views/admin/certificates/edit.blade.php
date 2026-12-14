<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Edit Certificate') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm border border-transparent dark:border-gray-700 sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    @include('admin.certificates._form', [
                        'action' => route('admin.certificates.update', $certificate),
                        'method' => 'PUT',
                        'submitLabel' => __('Update Certificate'),
                    ])
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
