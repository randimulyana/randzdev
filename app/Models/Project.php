<?php

namespace App\Models;

use Database\Factories\ProjectFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Project extends Model
{
    /** @use HasFactory<ProjectFactory> */
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'category_id',
        'title',
        'slug',
        'short_description',
        'description',
        'thumbnail',
        'role',
        'status',
        'repository_url',
        'live_url',
        'started_at',
        'completed_at',
        'featured',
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
            'featured' => 'boolean',
            'started_at' => 'date',
            'completed_at' => 'date',
            'published_at' => 'datetime',
        ];
    }

    /**
     * Get the category that the project belongs to.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * The technologies that belong to the project.
     */
    public function technologies(): BelongsToMany
    {
        return $this->belongsToMany(Technology::class);
    }

    /**
     * Resolve the application screenshot or thumbnail path for public showcase cards.
     */
    public function screenshotUrl(): string
    {
        $thumbnail = is_string($this->thumbnail) ? trim($this->thumbnail) : '';
        $isGeneratedProjectSvg = str_starts_with($thumbnail, '/images/projects/') && str_ends_with($thumbnail, '.svg');

        if ($thumbnail !== '' && ! $isGeneratedProjectSvg) {
            return $thumbnail;
        }

        $safeSlug = basename((string) $this->slug);

        if ($safeSlug !== '') {
            foreach (['webp', 'png', 'jpg', 'jpeg'] as $extension) {
                $relative = "images/projects/{$safeSlug}.{$extension}";

                if (file_exists(public_path($relative))) {
                    return '/'.$relative;
                }
            }
        }

        if ($thumbnail !== '') {
            return $thumbnail;
        }

        if ($safeSlug !== '' && file_exists(public_path("images/projects/{$safeSlug}.svg"))) {
            return "/images/projects/{$safeSlug}.svg";
        }

        return '/images/projects/screenshot-placeholder.svg';
    }

    /**
     * Scope a query to only include published projects.
     *
     * @param  Builder<Project>  $query
     * @return Builder<Project>
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->where('status', '!=', 'draft');
    }
}
