<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Company Model
 *
 * Represents a tenant company in the multi-tenant HR system.
 * Each company has its own employees, positions, vacancies, and other related data.
 *
 * @property int $id
 * @property string $name
 * @property string|null $subdomain
 * @property string|null $logo
 * @property \Carbon\Carbon|null $created_at
 * @property \Carbon\Carbon|null $updated_at
 * @property \Carbon\Carbon|null $deleted_at
 */
class Company extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'subdomain',
        'logo',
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
            'deleted_at' => 'datetime',
        ];
    }

    /**
     * Get all users (employees) that belong to the company.
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /**
     * Get all active users that belong to the company.
     */
    public function activeUsers(): HasMany
    {
        return $this->hasMany(User::class)->where('is_active', true);
    }

    /**
     * Get all employees (non-admin roles) that belong to the company.
     */
    public function employees(): HasMany
    {
        return $this->hasMany(User::class)->where('role', User::ROLE_EMPLOYEE);
    }

    /**
     * Get all positions that belong to the company.
     */
    public function positions(): HasMany
    {
        return $this->hasMany(Position::class);
    }

    /**
     * Get all vacancies that belong to the company.
     */
    public function vacancies(): HasMany
    {
        return $this->hasMany(Vacancy::class);
    }

    /**
     * Get all leave requests for the company.
     */
    public function leaveRequests(): HasMany
    {
        return $this->hasMany(LeaveRequest::class);
    }

    /**
     * Get all attendance records for the company.
     */
    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    /**
     * Get the company's logo URL.
     * Returns a default logo if none is set.
     */
    public function getLogoUrl(): string
    {
        if ($this->logo) {
            return asset('storage/'.$this->logo);
        }

        return asset('images/default-company-logo.png');
    }

    /**
     * Get the total number of employees in the company.
     */
    public function getEmployeeCount(): int
    {
        return $this->employees()->count();
    }

    /**
     * Get the total number of active employees in the company.
     */
    public function getActiveEmployeeCount(): int
    {
        return $this->activeUsers()->where('role', User::ROLE_EMPLOYEE)->count();
    }

    /**
     * Get all published vacancies for the company.
     */
    public function publishedVacancies(): HasMany
    {
        return $this->vacancies()->where('status', Vacancy::STATUS_PUBLISHED);
    }

    /**
     * Scope a query to only include companies with a specific subdomain.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeBySubdomain($query, string $subdomain)
    {
        return $query->where('subdomain', $subdomain);
    }

    /**
     * Scope a query to search companies by name.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeSearch($query, string $search)
    {
        return $query->where('name', 'like', "%{$search}%");
    }
}
