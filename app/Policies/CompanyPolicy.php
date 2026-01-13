<?php

namespace App\Policies;

use App\Models\Company;
use App\Models\User;

/**
 * Class CompanyPolicy
 *
 * Determines the authorization logic for operations performed on the Company model,
 * enforcing strict boundaries between global administrators and company-level users.
 */
class CompanyPolicy
{
    /**
     * Perform pre-authorization checks.
     *
     * Grants full access to Global Admins before any other methods are checked.
     *
     * @param  \App\Models\User  $user
     * @return bool|null
     */
    public function before(User $user)
    {
        if ($user->isAdmin()) {
            return true;
        }
    }

    /**
     * Determine whether the user can view any models.
     *
     * @param  \App\Models\User  $user
     * @return bool
     */
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isHr() || $user->isCompanyAdmin();
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Company  $company
     * @return bool
     */
    public function view(User $user, Company $company): bool
    {
        return $user->hasGlobalAccess() || $user->company_id === $company->id;
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\Models\User  $user
     * @return bool
     */
    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Company  $company
     * @return bool
     */
    public function update(User $user, Company $company): bool
    {
        return $user->isAdmin() || ($user->isCompanyAdmin() && $user->company_id === $company->id);
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Company  $company
     * @return bool
     */
    public function delete(User $user, Company $company): bool
    {
        return $user->isAdmin();
    }
}