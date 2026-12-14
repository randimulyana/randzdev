@php
    $moduleTypes = [
        'tutorial_set' => __('Tutorial Set'),
        'ebook' => __('Ebook'),
        'workshop' => __('Workshop'),
    ];
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div>
        <x-input-label for="title" :value="__('Module Title')" />
        <x-text-input id="title" name="title" type="text" class="mt-1 block w-full" :value="old('title', $module->title ?? '')" required autofocus />
        <x-input-error class="mt-2" :messages="$errors->get('title')" />
    </div>

    <div>
        <x-input-label for="slug" :value="__('Slug')" />
        <x-text-input id="slug" name="slug" type="text" class="mt-1 block w-full" :value="old('slug', $module->slug ?? '')" placeholder="{{ __('Leave blank to generate automatically from title') }}" />
        <x-input-error class="mt-2" :messages="$errors->get('slug')" />
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-4 gap-6">
    <div>
        <x-input-label for="type" :value="__('Content Type')" />
        <select id="type" name="type" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
            @foreach ($moduleTypes as $value => $label)
                <option value="{{ $value }}" @selected(old('type', $module->type ?? 'tutorial_set') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        <x-input-error class="mt-2" :messages="$errors->get('type')" />
    </div>

    <div>
        <x-input-label for="order" :value="__('Sequence Order (#)')" />
        <x-text-input id="order" name="order" type="number" min="1" class="mt-1 block w-full font-mono" :value="old('order', $module->order ?? $defaultOrder)" required />
        <x-input-error class="mt-2" :messages="$errors->get('order')" />
    </div>

    <div>
        <x-input-label for="status" :value="__('Status')" />
        <select id="status" name="status" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
            <option value="draft" @selected(old('status', $module->status ?? 'draft') === 'draft')>{{ __('Draft') }}</option>
            <option value="published" @selected(old('status', $module->status ?? '') === 'published')>{{ __('Published') }}</option>
            <option value="archived" @selected(old('status', $module->status ?? '') === 'archived')>{{ __('Archived') }}</option>
        </select>
        <x-input-error class="mt-2" :messages="$errors->get('status')" />
    </div>

    <div>
        <x-input-label for="published_at" :value="__('Published At')" />
        <x-text-input id="published_at" name="published_at" type="datetime-local" class="mt-1 block w-full" :value="old('published_at', isset($module) ? $module->published_at?->format('Y-m-d\TH:i') : '')" />
        <x-input-error class="mt-2" :messages="$errors->get('published_at')" />
    </div>
</div>

<div>
    <x-input-label for="description" :value="__('Description')" />
    <textarea id="description" name="description" rows="3" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">{{ old('description', $module->description ?? '') }}</textarea>
    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">{{ __('Shown on the public learning path page under the module title.') }}</p>
    <x-input-error class="mt-2" :messages="$errors->get('description')" />
</div>
