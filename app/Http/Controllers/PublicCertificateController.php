<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PublicCertificateController extends Controller
{
    /**
     * Display a searchable gallery of published certificates and achievements.
     */
    public function index(Request $request): View
    {
        $certificates = Certificate::query()
            ->published()
            ->orderByDesc('featured')
            ->orderBy('sort_order')
            ->orderByDesc('issued_at')
            ->orderByDesc('published_at')
            ->get();

        $types = $certificates->pluck('type')->unique()->values()->all();

        $galleryItems = $certificates->map(fn (Certificate $certificate): array => [
            'id' => $certificate->id,
            'type' => $certificate->type,
            'search' => Str::lower(implode(' ', array_filter([
                $certificate->title,
                $certificate->issuer,
                $certificate->credential_id,
                $certificate->typeLabel(),
            ]))),
        ])->values()->all();

        $requestedType = (string) $request->query('type', 'all');
        $initialType = in_array($requestedType, $types, true) ? $requestedType : 'all';

        $initialQuery = trim((string) $request->query('q', ''));

        return view('certificates.index', compact('certificates', 'types', 'galleryItems', 'initialQuery', 'initialType'));
    }

    /**
     * Display the specified published certificate.
     */
    public function show(string $slug): View
    {
        $certificate = Certificate::query()
            ->published()
            ->where('slug', $slug)
            ->firstOrFail();

        $relatedCertificates = Certificate::query()
            ->published()
            ->where('id', '!=', $certificate->id)
            ->where('type', $certificate->type)
            ->orderByDesc('featured')
            ->orderBy('sort_order')
            ->orderByDesc('issued_at')
            ->limit(4)
            ->get();

        if ($relatedCertificates->isEmpty()) {
            $relatedCertificates = Certificate::query()
                ->published()
                ->where('id', '!=', $certificate->id)
                ->orderByDesc('featured')
                ->orderBy('sort_order')
                ->orderByDesc('issued_at')
                ->limit(4)
                ->get();
        }

        $typeCounts = Certificate::query()
            ->published()
            ->selectRaw('type, count(*) as total')
            ->groupBy('type')
            ->pluck('total', 'type');

        $certificationTypes = collect(Certificate::TYPES)
            ->mapWithKeys(fn (string $type): array => [$type => (int) ($typeCounts[$type] ?? 0)])
            ->filter(fn (int $count): bool => $count > 0)
            ->all();

        return view('certificates.show', compact('certificate', 'relatedCertificates', 'certificationTypes'));
    }
}
