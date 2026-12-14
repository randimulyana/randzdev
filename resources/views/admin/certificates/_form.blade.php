@php
    $certificate = $certificate ?? null;
    $currentImage = $certificate?->imageUrl();
    $currentDocument = is_string($certificate?->document_url) && $certificate->document_url !== '' ? $certificate->document_url : null;
@endphp

<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="space-y-6">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <x-input-label for="title" :value="__('Title')" />
            <x-text-input id="title" name="title" type="text" class="mt-1 block w-full" :value="old('title', $certificate?->title)" required autofocus />
            <x-input-error class="mt-2" :messages="$errors->get('title')" />
        </div>

        <div>
            <x-input-label for="slug" :value="__('Slug')" />
            <x-text-input id="slug" name="slug" type="text" class="mt-1 block w-full" :value="old('slug', $certificate?->slug)" placeholder="{{ __('Leave blank to generate automatically') }}" />
            <x-input-error class="mt-2" :messages="$errors->get('slug')" />
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <x-input-label for="type" :value="__('Type')" />
            <select id="type" name="type" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
                @foreach ($types as $certificateType)
                    <option value="{{ $certificateType }}" @selected(old('type', $certificate?->type ?? 'certification') === $certificateType)>
                        {{ __(ucfirst($certificateType)) }}
                    </option>
                @endforeach
            </select>
            <x-input-error class="mt-2" :messages="$errors->get('type')" />
        </div>

        <div>
            <x-input-label for="issuer" :value="__('Issuer')" />
            <x-text-input id="issuer" name="issuer" type="text" class="mt-1 block w-full" :value="old('issuer', $certificate?->issuer)" required placeholder="e.g. CodePolitan" />
            <x-input-error class="mt-2" :messages="$errors->get('issuer')" />
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div>
            <x-input-label for="issued_at" :value="__('Issued At')" />
            <x-text-input id="issued_at" name="issued_at" type="date" class="mt-1 block w-full" :value="old('issued_at', $certificate?->issued_at?->format('Y-m-d'))" />
            <x-input-error class="mt-2" :messages="$errors->get('issued_at')" />
        </div>

        <div>
            <x-input-label for="expired_at" :value="__('Expired At')" />
            <x-text-input id="expired_at" name="expired_at" type="date" class="mt-1 block w-full" :value="old('expired_at', $certificate?->expired_at?->format('Y-m-d'))" />
            <x-input-error class="mt-2" :messages="$errors->get('expired_at')" />
        </div>

        <div>
            <x-input-label for="credential_id" :value="__('Credential ID')" />
            <x-text-input id="credential_id" name="credential_id" type="text" class="mt-1 block w-full" :value="old('credential_id', $certificate?->credential_id)" />
            <x-input-error class="mt-2" :messages="$errors->get('credential_id')" />
        </div>
    </div>

    <div>
        <x-input-label for="credential_url" :value="__('Credential Verification URL')" />
        <x-text-input id="credential_url" name="credential_url" type="url" class="mt-1 block w-full" :value="old('credential_url', $certificate?->credential_url)" placeholder="https://..." />
        <x-input-error class="mt-2" :messages="$errors->get('credential_url')" />
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <x-input-label for="image_file" :value="__('Upload Thumbnail')" />
            <input id="image_file" name="image_file" type="file" accept="image/*" class="mt-1 block w-full text-sm text-gray-500 dark:text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 dark:file:bg-indigo-950/60 file:text-indigo-700 dark:file:text-indigo-300 hover:file:bg-indigo-100 dark:hover:file:bg-indigo-900/60" />
            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">{{ __('JPG, PNG, WEBP, or GIF up to 4MB. Takes precedence over URL.') }}</p>
            <x-input-error class="mt-2" :messages="$errors->get('image_file')" />

            <div class="mt-3">
                <x-input-label for="image" :value="__('Or Image URL / Path')" />
                <x-text-input id="image" name="image" type="text" class="mt-1 block w-full" :value="old('image', $certificate?->image)" placeholder="e.g. /images/certificates/codepolitan-laravel.png" />
                <x-input-error class="mt-2" :messages="$errors->get('image')" />
            </div>

            @if ($currentImage)
                <div class="mt-3">
                    <p class="text-xs font-medium text-gray-500 dark:text-gray-400 mb-1">{{ __('Current image') }}</p>
                    <img src="{{ $currentImage }}" alt="{{ $certificate?->title }}" class="h-28 w-44 object-cover object-top rounded-lg border border-gray-200 dark:border-gray-700 bg-gray-100 dark:bg-gray-900">
                </div>
            @endif
        </div>

        <div>
            <x-input-label for="document_file" :value="__('Upload Original Certificate (optional)')" />
            <input id="document_file" name="document_file" type="file" accept=".pdf,image/*" class="mt-1 block w-full text-sm text-gray-500 dark:text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 dark:file:bg-indigo-950/60 file:text-indigo-700 dark:file:text-indigo-300 hover:file:bg-indigo-100 dark:hover:file:bg-indigo-900/60" />
            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">{{ __('PDF or image up to 8MB.') }}</p>
            <x-input-error class="mt-2" :messages="$errors->get('document_file')" />

            <div class="mt-3">
                <x-input-label for="document_url" :value="__('Or Document URL / Path')" />
                <x-text-input id="document_url" name="document_url" type="text" class="mt-1 block w-full" :value="old('document_url', $certificate?->document_url)" placeholder="https://..." />
                <x-input-error class="mt-2" :messages="$errors->get('document_url')" />
            </div>

            @if ($currentDocument)
                <p class="mt-3 text-xs text-gray-500 dark:text-gray-400 break-all">
                    {{ __('Current document') }}: <a href="{{ $currentDocument }}" target="_blank" rel="noopener noreferrer" class="text-indigo-600 dark:text-indigo-400 underline">{{ $currentDocument }}</a>
                </p>
            @endif
        </div>
    </div>

    <div>
        <x-input-label for="description" :value="__('Description')" />
        <textarea id="description" name="description" rows="5" class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">{{ old('description', $certificate?->description) }}</textarea>
        <x-input-error class="mt-2" :messages="$errors->get('description')" />
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div>
            <x-input-label for="sort_order" :value="__('Sort Order')" />
            <x-text-input id="sort_order" name="sort_order" type="number" min="0" max="9999" class="mt-1 block w-full" :value="old('sort_order', $certificate?->sort_order ?? 0)" />
            <x-input-error class="mt-2" :messages="$errors->get('sort_order')" />
        </div>

        <div>
            <x-input-label for="published_at" :value="__('Published At')" />
            <x-text-input id="published_at" name="published_at" type="date" class="mt-1 block w-full" :value="old('published_at', $certificate?->published_at?->format('Y-m-d'))" />
            <x-input-error class="mt-2" :messages="$errors->get('published_at')" />
        </div>

        <div class="flex items-end">
            <label class="inline-flex items-center space-x-2 cursor-pointer pb-2">
                <input type="checkbox" name="featured" value="1" @checked(old('featured', $certificate?->featured)) class="rounded border-gray-300 dark:border-gray-600 dark:bg-gray-900 text-indigo-600 dark:text-indigo-400 shadow-sm focus:ring-indigo-500 dark:focus:ring-offset-gray-800">
                <span class="text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Feature on About page preview') }}</span>
            </label>
        </div>
    </div>

    <div class="flex items-center gap-4">
        <x-primary-button>{{ $submitLabel }}</x-primary-button>
        <a href="{{ route('admin.certificates.index') }}" class="inline-flex items-center px-4 py-2 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-md font-semibold text-xs text-gray-700 dark:text-gray-200 uppercase tracking-widest shadow-sm hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
            {{ __('Cancel') }}
        </a>
    </div>
</form>
