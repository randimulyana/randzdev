<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCertificateRequest;
use App\Http\Requests\UpdateCertificateRequest;
use App\Models\Certificate;
use App\Support\PublicUpload;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CertificateController extends Controller
{
    /**
     * Display a listing of the certificates.
     */
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Certificate::class);

        $query = trim((string) $request->input('q'));
        $type = trim((string) $request->input('type'));

        $certificates = Certificate::query()
            ->when($query !== '', function ($builder) use ($query) {
                $builder->where(function ($inner) use ($query) {
                    $inner->where('title', 'like', "%{$query}%")
                        ->orWhere('issuer', 'like', "%{$query}%")
                        ->orWhere('credential_id', 'like', "%{$query}%");
                });
            })
            ->when(in_array($type, Certificate::TYPES, true), fn ($builder) => $builder->where('type', $type))
            ->orderBy('sort_order')
            ->orderByDesc('issued_at')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.certificates.index', compact('certificates', 'query', 'type'));
    }

    /**
     * Show the form for creating a new certificate.
     */
    public function create(): View
    {
        Gate::authorize('create', Certificate::class);

        $types = Certificate::TYPES;

        return view('admin.certificates.create', compact('types'));
    }

    /**
     * Store a newly created certificate in storage.
     */
    public function store(StoreCertificateRequest $request): RedirectResponse
    {
        $data = $request->safe()->except(['image_file', 'document_file']);

        $data['slug'] = empty($data['slug'])
            ? $this->generateUniqueSlug($data['title'])
            : Str::slug($data['slug']);

        $data['image'] = PublicUpload::resolveImage($request, 'image_file', 'image', 'certificates');
        $data['document_url'] = PublicUpload::resolveImage($request, 'document_file', 'document_url', 'certificates/documents');

        Certificate::create($data);

        return redirect()
            ->route('admin.certificates.index')
            ->with('success', 'Certificate created successfully.');
    }

    /**
     * Show the form for editing the specified certificate.
     */
    public function edit(Certificate $certificate): View
    {
        Gate::authorize('update', $certificate);

        $types = Certificate::TYPES;

        return view('admin.certificates.edit', compact('certificate', 'types'));
    }

    /**
     * Update the specified certificate in storage.
     */
    public function update(UpdateCertificateRequest $request, Certificate $certificate): RedirectResponse
    {
        $data = $request->safe()->except(['image_file', 'document_file']);

        $data['slug'] = empty($data['slug'])
            ? $certificate->slug
            : Str::slug($data['slug']);

        $data['image'] = PublicUpload::resolveImage($request, 'image_file', 'image', 'certificates', $certificate->image);
        $data['document_url'] = PublicUpload::resolveImage($request, 'document_file', 'document_url', 'certificates/documents', $certificate->document_url);

        $certificate->update($data);

        return redirect()
            ->route('admin.certificates.index')
            ->with('success', 'Certificate updated successfully.');
    }

    /**
     * Remove the specified certificate from storage.
     */
    public function destroy(Certificate $certificate): RedirectResponse
    {
        Gate::authorize('delete', $certificate);

        $certificate->delete();

        return redirect()
            ->route('admin.certificates.index')
            ->with('success', 'Certificate deleted successfully.');
    }

    /**
     * Publish the specified certificate.
     */
    public function publish(Certificate $certificate): RedirectResponse
    {
        Gate::authorize('publish', $certificate);

        $certificate->update([
            'published_at' => $certificate->published_at ?? now(),
        ]);

        return redirect()
            ->back(fallback: route('admin.certificates.index'))
            ->with('success', 'Certificate published successfully.');
    }

    /**
     * Unpublish the specified certificate.
     */
    public function unpublish(Certificate $certificate): RedirectResponse
    {
        Gate::authorize('unpublish', $certificate);

        $certificate->update([
            'published_at' => null,
        ]);

        return redirect()
            ->back(fallback: route('admin.certificates.index'))
            ->with('success', 'Certificate unpublished successfully.');
    }

    /**
     * Generate a unique slug from a title.
     */
    protected function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($title);
        $slug = $baseSlug;
        $counter = 1;

        while (Certificate::where('slug', $slug)->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))->exists()) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
