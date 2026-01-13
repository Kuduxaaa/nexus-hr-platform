<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Vacancy;

/**
 * Class VacancyPolicy
 *
 * Handles the authorization logic for Vacancy management, ensuring that users
 * can only manage job postings within their own company or according to their permissions.
 */
class VacancyPolicy
{
    /**
     * Perform pre-authorization checks.
     * Super Admin gets access to everything automatically.
     *
     * @param  \App\Models\User  $user
     * @param  string  $ability
     * @return bool|null
     */
    public function before(User $user, $ability)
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
        return true;
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Vacancy  $vacancy
     * @return bool
     */
    public function view(User $user, Vacancy $vacancy): bool
    {
        return $user->company_id === $vacancy->company_id;
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\Models\User  $user
     * @return bool
     */
    public function create(User $user): bool
    {
        return $user->isHr() || $user->isCompanyAdmin();
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Vacancy  $vacancy
     * @return bool
     */
    public function update(User $user, Vacancy $vacancy): bool
    {
        if ($user->hasGlobalAccess()) {
            return true;
        }

        return ($user->isHr() || $user->isCompanyAdmin())
            && $user->company_id === $vacancy->company_id;
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Vacancy  $vacancy
     * @return bool
     */
    public function delete(User $user, Vacancy $vacancy): bool
    {
        return ($user->isHr() || $user->isCompanyAdmin())
            && $user->company_id === $vacancy->company_id;
    }
}