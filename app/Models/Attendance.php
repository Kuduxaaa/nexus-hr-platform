<?php

namespace App\Models;

use App\Traits\BelongsToCompany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Attendance Model
 *
 * Represents daily attendance records for employees.
 * Employees can check-in and check-out once per day.
 * Duration is automatically calculated when checking out.
 *
 * @property int $id
 * @property int $user_id
 * @property int $company_id
 * @property \Carbon\Carbon $date
 * @property \Carbon\Carbon|null $check_in
 * @property \Carbon\Carbon|null $check_out
 * @property int|null $duration_minutes
 * @property \Carbon\Carbon|null $created_at
 * @property \Carbon\Carbon|null $updated_at
 */
class Attendance extends Model
{
    use BelongsToCompany, HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'company_id',
        'date',
        'check_in',
        'check_out',
        'duration_minutes',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'date' => 'date',
            'check_in' => 'datetime',
            'check_out' => 'datetime',
            'duration_minutes' => 'integer',
        ];
    }

    /**
     * Get the user who owns this attendance record.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Check if the employee has checked in.
     */
    public function hasCheckedIn(): bool
    {
        return ! is_null($this->check_in);
    }

    /**
     * Check if the employee has checked out.
     */
    public function hasCheckedOut(): bool
    {
        return ! is_null($this->check_out);
    }

    /**
     * Check if the attendance record is complete (has both check-in and check-out).
     */
    public function isComplete(): bool
    {
        return $this->hasCheckedIn() && $this->hasCheckedOut();
    }

    /**
     * Calculate and set the duration in minutes between check-in and check-out.
     */
    public function calculateDuration(): void
    {
        if ($this->check_in && $this->check_out) {
            $this->duration_minutes = $this->check_in->diffInMinutes($this->check_out);
        }
    }

    /**
     * Get the duration in a human-readable format (e.g., "8 hours 30 minutes").
     */
    public function getFormattedDuration(): ?string
    {
        if (! $this->duration_minutes) {
            return null;
        }

        $hours = floor($this->duration_minutes / 60);
        $minutes = $this->duration_minutes % 60;

        if ($hours > 0 && $minutes > 0) {
            return "{$hours} hours {$minutes} minutes";
        } elseif ($hours > 0) {
            return "{$hours} hours";
        } else {
            return "{$minutes} minutes";
        }
    }

    /**
     * Scope a query to only include attendance for a specific user.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeForUser($query, int $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Scope a query to only include attendance for a specific date.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @param  string|\Carbon\Carbon  $date
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeForDate($query, $date)
    {
        return $query->whereDate('date', $date);
    }

    /**
     * Scope a query to only include attendance within a date range.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @param  string|\Carbon\Carbon  $startDate
     * @param  string|\Carbon\Carbon  $endDate
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeBetweenDates($query, $startDate, $endDate)
    {
        return $query->whereBetween('date', [$startDate, $endDate]);
    }

    /**
     * Scope a query to only include incomplete attendance (no check-out).
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeIncomplete($query)
    {
        return $query->whereNotNull('check_in')->whereNull('check_out');
    }

    /**
     * Scope a query to only include complete attendance (both check-in and check-out).
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeComplete($query)
    {
        return $query->whereNotNull('check_in')->whereNotNull('check_out');
    }

    /**
     * Boot method to automatically calculate duration when check_out is set.
     */
    protected static function booted(): void
    {
        static::saving(function (Attendance $attendance) {
            if ($attendance->isDirty('check_out') && $attendance->check_out) {
                $attendance->calculateDuration();
            }
        });
    }
}
