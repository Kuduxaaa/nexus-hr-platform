<?php

namespace App\Traits;

use App\Models\Company;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * BelongsToCompany Trait
 *
 * Provides automatic tenant isolation for models that belong to a company.
 * Automatically scopes queries to the authenticated user's company and
 * sets company_id when creating new records.
 */
trait BelongsToCompany
{
    /**
     * Boot the BelongsToCompany trait for a model.
     *
     * Adds a global scope to filter records by company_id for non-global users,
     * and automatically sets company_id when creating records.
     */
    protected static function bootBelongsToCompany(): void
    {
        // Apply global scope to filter by company
        static::addGlobalScope('company', function (Builder $builder) {
            $user = auth()->user();

            // Only apply scope if user is authenticated and doesn't have global access
            if ($user && ! $user->hasGlobalAccess() && $user->company_id) {
                $builder->where($builder->getModel()->getTable().'.company_id', $user->company_id);
            }
        });

        // Automatically set company_id when creating records
        static::creating(function ($model) {
            $user = auth()->user();

            // Only auto-set if user is authenticated, has a company, and model doesn't already have one
            if ($user && $user->company_id && empty($model->company_id)) {
                $model->company_id = $user->company_id;
            }
        });
    }

    /**
     * Get the company that owns the model.
     */
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    /**
     * Scope a query to include records from all companies.
     * Useful for HR/Admin when they explicitly need cross-company data.
     */
    public function scopeWithoutCompanyScope(Builder $query): Builder
    {
        return $query->withoutGlobalScope('company');
    }

    /**
     * Scope a query to a specific company.
     * Useful when you need to explicitly query a different company's data.
     */
    public function scopeForCompany(Builder $query, int $companyId): Builder
    {
        return $query->withoutGlobalScope('company')->where('company_id', $companyId);
    }
}
