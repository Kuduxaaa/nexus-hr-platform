<?php

namespace App\Models;

use App\Traits\BelongsToCompany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Vacancy Model
 *
 * Represents a job vacancy/opening posted by a company.
 * Vacancies can be in draft or published status.
 * Published vacancies are accessible via public API.
 *
 * @property int $id
 * @property int $company_id
 * @property string $title
 * @property string $description
 * @property string $location
 * @property string $employment_type
 * @property string $status
 * @property \Carbon\Carbon|null $published_at
 * @property \Carbon\Carbon|null $expiration_date
 * @property \Carbon\Carbon|null $created_at
 * @property \Carbon\Carbon|null $updated_at
 */
class Vacancy extends Model
{
    use BelongsToCompany, HasFactory;

    /**
     * Vacancy status constants
     */
    public const STATUS_DRAFT = 'draft';
    public const STATUS_PUBLISHED = 'published';

    /**
     * Available vacancy statuses
     */
    public const STATUSES = [
        self::STATUS_DRAFT,
        self::STATUS_PUBLISHED,
    ];

    /**
     * Employment type constants
     */
    public const TYPE_FULL_TIME = 'full-time';
    public const TYPE_PART_TIME = 'part-time';
    public const TYPE_CONTRACT = 'contract';
    public const TYPE_TEMPORARY = 'temporary';
    public const TYPE_INTERNSHIP = 'internship';
    public const TYPE_FREELANCE = 'freelance';

    /**
     * Available employment types
     */
    public const EMPLOYMENT_TYPES = [
        self::TYPE_FULL_TIME,
        self::TYPE_PART_TIME,
        self::TYPE_CONTRACT,
        self::TYPE_TEMPORARY,
        self::TYPE_INTERNSHIP,
        self::TYPE_FREELANCE,
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'company_id',
        'title',
        'description',
        'location',
        'employment_type',
        'status',
        'published_at',
        'expiration_date',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
            'expiration_date' => 'date',
        ];
    }

    /**
     * Check if the vacancy is published.
     */
    public function isPublished(): bool
    {
        return $this->status === self::STATUS_PUBLISHED;
    }

    /**
     * Check if the vacancy is a draft.
     */
    public function isDraft(): bool
    {
        return $this->status === self::STATUS_DRAFT;
    }

    /**
     * Check if the vacancy has expired.
     */
    public function isExpired(): bool
    {
        return $this->expiration_date && $this->expiration_date->isPast();
    }

    /**
     * Check if the vacancy is currently active (published and not expired).
     */
    public function isActive(): bool
    {
        return $this->isPublished() && ! $this->isExpired();
    }

    /**
     * Publish the vacancy.
     */
    public function publish(): bool
    {
        $this->status = self::STATUS_PUBLISHED;

        if (! $this->published_at) {
            $this->published_at = now();
        }

        return $this->save();
    }

    /**
     * Unpublish the vacancy (set to draft).
     */
    public function unpublish(): bool
    {
        $this->status = self::STATUS_DRAFT;

        return $this->save();
    }

    /**
     * Get the number of days until expiration.
     * Returns null if no expiration date is set.
     */
    public function getDaysUntilExpiration(): ?int
    {
        if (! $this->expiration_date) {
            return null;
        }

        $days = now()->diffInDays($this->expiration_date, false);

        return $days > 0 ? (int) $days : 0;
    }

    /**
     * Get the number of days since publication.
     * Returns null if not published.
     */
    public function getDaysSincePublished(): ?int
    {
        if (! $this->published_at) {
            return null;
        }

        return (int) $this->published_at->diffInDays(now());
    }

    /**
     * Get a formatted employment type label.
     */
    public function getEmploymentTypeLabel(): string
    {
        return ucwords(str_replace('-', ' ', $this->employment_type));
    }

    /**
     * Get a short excerpt of the description.
     */
    public function getExcerpt(int $length = 150): string
    {
        return strlen($this->description) > $length
            ? substr($this->description, 0, $length).'...'
            : $this->description;
    }

    /**
     * Scope a query to only include published vacancies.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopePublished($query)
    {
        return $query->where('status', self::STATUS_PUBLISHED);
    }

    /**
     * Scope a query to only include draft vacancies.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeDraft($query)
    {
        return $query->where('status', self::STATUS_DRAFT);
    }

    /**
     * Scope a query to only include active vacancies (published and not expired).
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeActive($query)
    {
        return $query->where('status', self::STATUS_PUBLISHED)
            ->where(function ($q) {
                $q->whereNull('expiration_date')
                    ->orWhere('expiration_date', '>=', now());
            });
    }

    /**
     * Scope a query to only include expired vacancies.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeExpired($query)
    {
        return $query->whereNotNull('expiration_date')
            ->where('expiration_date', '<', now());
    }

    /**
     * Scope a query to filter by employment type.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeByEmploymentType($query, string $type)
    {
        return $query->where('employment_type', $type);
    }

    /**
     * Scope a query to search vacancies by title, description, or location.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeSearch($query, string $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('title', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%")
                ->orWhere('location', 'like', "%{$search}%");
        });
    }

    /**
     * Scope a query to order by most recent published date.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeLatest($query)
    {
        return $query->orderBy('published_at', 'desc');
    }

    /**
     * Scope a query to filter by location.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeByLocation($query, string $location)
    {
        return $query->where('location', 'like', "%{$location}%");
    }

    /**
     * Boot method to automatically set published_at when status changes to published.
     */
    protected static function booted(): void
    {
        static::saving(function (Vacancy $vacancy) {
            if ($vacancy->isDirty('status') &&
                $vacancy->status === self::STATUS_PUBLISHED &&
                ! $vacancy->published_at) {
                $vacancy->published_at = now();
            }
        });
    }
}
