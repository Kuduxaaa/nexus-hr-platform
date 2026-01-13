<?php

namespace App\Models;

use App\Traits\BelongsToCompany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Position Model
 *
 * Represents a job position within a company.
 * Positions can have a hierarchical structure with parent-child relationships.
 * Each position belongs to a specific company.
 *
 * @property int $id
 * @property int $company_id
 * @property string $title
 * @property int|null $parent_id
 * @property \Carbon\Carbon|null $created_at
 * @property \Carbon\Carbon|null $updated_at
 */
class Position extends Model
{
    use BelongsToCompany, HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'company_id',
        'title',
        'parent_id',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    /**
     * Get the parent position (superior position in hierarchy).
     */
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Position::class, 'parent_id');
    }

    /**
     * Get all child positions (subordinate positions in hierarchy).
     */
    public function children(): HasMany
    {
        return $this->hasMany(Position::class, 'parent_id');
    }

    /**
     * Get all users assigned to this position.
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /**
     * Get all active users assigned to this position.
     */
    public function activeUsers(): HasMany
    {
        return $this->hasMany(User::class)->where('is_active', true);
    }

    /**
     * Check if this position has a parent position.
     */
    public function hasParent(): bool
    {
        return ! is_null($this->parent_id);
    }

    /**
     * Check if this position has any child positions.
     */
    public function hasChildren(): bool
    {
        return $this->children()->exists();
    }

    /**
     * Check if this position is a root position (no parent).
     */
    public function isRoot(): bool
    {
        return is_null($this->parent_id);
    }

    /**
     * Get all ancestor positions (parent, grandparent, etc.).
     *
     * @return \Illuminate\Support\Collection
     */
    public function getAncestors()
    {
        $ancestors = collect();
        $current = $this->parent;

        while ($current) {
            $ancestors->push($current);
            $current = $current->parent;
        }

        return $ancestors;
    }

    /**
     * Get all descendant positions (children, grandchildren, etc.).
     *
     * @return \Illuminate\Support\Collection
     */
    public function getDescendants()
    {
        $descendants = collect();

        foreach ($this->children as $child) {
            $descendants->push($child);
            $descendants = $descendants->merge($child->getDescendants());
        }

        return $descendants;
    }

    /**
     * Get the depth level of this position in the hierarchy (0 = root).
     */
    public function getDepthLevel(): int
    {
        return $this->getAncestors()->count();
    }

    /**
     * Get the full hierarchical path as a string (e.g., "CEO > CTO > Engineering Manager").
     */
    public function getHierarchyPath(string $separator = ' > '): string
    {
        $ancestors = $this->getAncestors()->reverse();
        $path = $ancestors->pluck('title')->push($this->title);

        return $path->implode($separator);
    }

    /**
     * Get the total number of employees in this position.
     */
    public function getEmployeeCount(): int
    {
        return $this->users()->count();
    }

    /**
     * Get the total number of active employees in this position.
     */
    public function getActiveEmployeeCount(): int
    {
        return $this->activeUsers()->count();
    }

    /**
     * Check if a given position is an ancestor of this position.
     */
    public function isDescendantOf(Position $position): bool
    {
        return $this->getAncestors()->contains('id', $position->id);
    }

    /**
     * Check if a given position is a descendant of this position.
     */
    public function isAncestorOf(Position $position): bool
    {
        return $position->isDescendantOf($this);
    }

    /**
     * Scope a query to only include root positions (no parent).
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeRoots($query)
    {
        return $query->whereNull('parent_id');
    }

    /**
     * Scope a query to only include positions with a specific parent.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeWithParent($query, int $parentId)
    {
        return $query->where('parent_id', $parentId);
    }

    /**
     * Scope a query to search positions by title.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeSearch($query, string $search)
    {
        return $query->where('title', 'like', "%{$search}%");
    }

    /**
     * Boot method to prevent circular hierarchies.
     */
    protected static function booted(): void
    {
        static::saving(function (Position $position) {
            if (! is_null($position->parent_id) && $position->parent_id === $position->id) {
                throw new \Exception('A position cannot be its own parent.');
            }

            if ($position->parent_id && $position->exists) {
                $parent = Position::find($position->parent_id);
                if ($parent && $parent->isDescendantOf($position)) {
                    throw new \Exception('Circular hierarchy detected. This would create an invalid position structure.');
                }
            }
        });
    }
}
