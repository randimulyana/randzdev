<?php

namespace App\Models;

use Database\Factories\CertificateFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Certificate extends Model
{
    /** @use HasFactory<CertificateFactory> */
    use HasFactory, SoftDeletes;

    /**
     * Supported credential categories.
     *
     * @var list<string>
     */
    public const TYPES = [
        'certification',
        'course',
        'training',
        'competition',
        'seminar',
        'publication',
        'achievement',
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'title',
        'slug',
        'type',
        'issuer',
        'issued_at',
        'expired_at',
        'credential_id',
        'credential_url',
        'image',
        'document_url',
        'description',
        'featured',
        'sort_order',
        'published_at',
    ];

    /**
     * Get the route key for the model.
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'issued_at' => 'date',
            'expired_at' => 'date',
            'featured' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    /**
     * Resolve the certificate image path with a public placeholder fallback.
     */
    public function imageUrl(): string
    {
        $image = is_string($this->image) ? trim($this->image) : '';

        if ($image !== '') {
            return $image;
        }

        $safeSlug = basename((string) $this->slug);

        if ($safeSlug !== '') {
            foreach (['webp', 'png', 'jpg', 'jpeg'] as $extension) {
                $relative = "images/certificates/{$safeSlug}.{$extension}";

                if (file_exists(public_path($relative))) {
                    return '/'.$relative;
                }
            }
        }

        return '/images/certificates/placeholder.svg';
    }

    /**
     * Get the human-readable label for the certificate type.
     */
    public function typeLabel(): string
    {
        return ucfirst(str_replace('_', ' ', (string) $this->type));
    }

    /**
     * Scope a query to only include published certificates.
     *
     * @param  Builder<Certificate>  $query
     * @return Builder<Certificate>
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }
}
