<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

/**
 * User Model
 *
 * Represents a user in the multi-tenant HR system.
 * Users belong to a company (except HR/Admin roles) and can have various roles.
 *
 * @property int $id
 * @property int|null $company_id
 * @property string $name
 * @property string $email
 * @property string $password
 * @property string $role
 * @property int|null $manager_id
 * @property int|null $position_id
 * @property bool $is_active
 * @property \Illuminate\Support\Carbon|null $email_verified_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property \Illuminate\Support\Carbon|null $deleted_at
 */
class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, SoftDeletes;

    /**
     * Role constants for consistent role checking
     */
    public const ROLE_HR = 'hr';

    public const ROLE_ADMIN = 'admin';

    public const ROLE_COMPANY_ADMIN = 'company_admin';

    public const ROLE_EMPLOYEE = 'employee';

    /**
     * Available roles in the system
     */
    public const ROLES = [
        self::ROLE_HR,
        self::ROLE_ADMIN,
        self::ROLE_COMPANY_ADMIN,
        self::ROLE_EMPLOYEE,
    ];

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'company_id',
        'role',
        'manager_id',
        'position_id',
        'is_active',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Check if the user is an HR role.
     * HR users have access to all companies.
     */
    public function isHr(): bool
    {
        return $this->role === self::ROLE_HR;
    }

    /**
     * Check if the user is an Admin role.
     * Admin users have access to all companies.
     */
    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    /**
     * Check if the user is a Company Admin.
     * Company Admins can manage their own company.
     */
    public function isCompanyAdmin(): bool
    {
        return $this->role === self::ROLE_COMPANY_ADMIN;
    }

    /**
     * Check if the user is a company-scoped HR.
     * This is an HR user assigned to a specific company.
     */
    public function isCompanyHr(): bool
    {
        return $this->isHr() && ! is_null($this->company_id);
    }

    /**
     * Check if the user is a global HR.
     * This is an HR user with access to all companies.
     */
    public function isGlobalHr(): bool
    {
        return $this->isHr() && is_null($this->company_id);
    }

    /**
     * Check if the user is a regular Employee.
     */
    public function isEmployee(): bool
    {
        return $this->role === self::ROLE_EMPLOYEE;
    }

    /**
     * Check if the user has global access (HR or Admin).
     * These roles can see data across all companies.
     */
    public function hasGlobalAccess(): bool
    {
        if ($this->isAdmin()) {
            return true;
        }

        // HR has global access ONLY if not assigned to a specific company
        if ($this->isHr() && is_null($this->company_id)) {
            return true;
        }

        return false;
    }

    /**
     * Check if the user can approve leave requests.
     * HR, Admin, and Company Admin can approve leaves.
     */
    public function canApproveLeaves(): bool
    {
        return in_array($this->role, [self::ROLE_HR, self::ROLE_ADMIN, self::ROLE_COMPANY_ADMIN]);
    }

    /**
     * Get the company that the user belongs to.
     */
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    /**
     * Get the user's manager.
     */
    public function manager(): BelongsTo
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    /**
     * Get all users that report to this user (subordinates).
     */
    public function subordinates(): HasMany
    {
        return $this->hasMany(User::class, 'manager_id');
    }

    /**
     * Recursively retrieve all subordinate users in the hierarchy.
     *
     * Each subordinate may have their own children loaded via eager loading.
     */
    public function children(): HasMany
    {
        return $this->subordinates()->with('children');
    }

    /**
     * Get the position assigned to the user.
     */
    public function position(): BelongsTo
    {
        return $this->belongsTo(Position::class);
    }

    /**
     * Get all leave requests submitted by the user.
     */
    public function leaveRequests(): HasMany
    {
        return $this->hasMany(LeaveRequest::class);
    }

    /**
     * Get all leave requests approved by the user.
     */
    public function approvedLeaveRequests(): HasMany
    {
        return $this->hasMany(LeaveRequest::class, 'approved_by');
    }

    /**
     * Get all attendance records for the user.
     */
    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    /**
     * Scope a query to only include active users.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope a query to only include users from a specific company.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeForCompany($query, int $companyId)
    {
        return $query->where('company_id', $companyId);
    }

    /**
     * Scope a query to only include users with a specific role.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeWithRole($query, string $role)
    {
        return $query->where('role', $role);
    }

    /**
     * Get remaining vacation days for the current year.
     * Standard allowance: 24 days.
     */
    public function getRemainingVacationDays(): int
    {
        $totalAllowance = 24; // 1 წელიწადში რამდენი ხანი ეკუთვნის თანამშრომელს დასვენება

        $usedDays = $this->leaveRequests()
            ->where('status', LeaveRequest::STATUS_APPROVED)
            ->where('type', LeaveRequest::TYPE_VACATION)
            ->whereYear('start_date', now()->year)
            ->get()
            ->sum(function ($leave) {
                return $leave->start_date->diffInDays($leave->end_date) + 1;
            });

        return max(0, $totalAllowance - $usedDays);
    }

    /**
     * Get clean position name (handles JSON or String).
     */
    public function getPositionLabelAttribute()
    {
        $value = $this->attributes['position'] ?? '';
        $json = json_decode($value, true);

        if (json_last_error() === JSON_ERROR_NONE && is_array($json)) {
            return $json['en'] ?? $json['ka'] ?? reset($json);
        }

        return ucfirst($value);
    }
}
