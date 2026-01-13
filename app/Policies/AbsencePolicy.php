<?php

namespace App\Policies;

use App\Models\Absence;
use App\Models\User;

/**
 * Class AbsencePolicy
 *
 * Defines the authorization rules for managing employee absence records.
 * Enforces role-based access control (RBAC) and multi-tenant isolation
 * between different companies.
 */
class AbsencePolicy
{
    /**
     * Perform pre-authorization checks.
     * Admin (Global) gets access to everything automatically.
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
     * HR and Company Admin can view the list. Employees cannot.
     *
     * @param  \App\Models\User  $user
     * @return bool
     */
    public function viewAny(User $user): bool
    {
        return $user->isHr() || $user->isCompanyAdmin();
    }

    /**
     * Determine whether the user can view the model.
     * 1. HR/Company Admin: Can view if it belongs to their company (or if they have global access).
     * 2. Employee: Can view ONLY their own record.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Absence  $absence
     * @return bool
     */
    public function view(User $user, Absence $absence): bool
    {
        if ($user->isEmployee()) {
            return $user->id === $absence->user_id;
        }

        return $this->hasAccessToCompany($user, $absence->company_id);
    }

    /**
     * Determine whether the user can create models.
     * Only HR and Company Admin can create absences.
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
     * @param  \App\Models\Absence  $absence
     * @return bool
     */
    public function update(User $user, Absence $absence): bool
    {
        return ($user->isHr() || $user->isCompanyAdmin())
            && $this->hasAccessToCompany($user, $absence->company_id);
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Absence  $absence
     * @return bool
     */
    public function delete(User $user, Absence $absence): bool
    {
        return ($user->isHr() || $user->isCompanyAdmin())
            && $this->hasAccessToCompany($user, $absence->company_id);
    }

    /**
     * Helper to check company access.
     * Returns true if user has global access OR belongs to the same company.
     *
     * @param  \App\Models\User  $user
     * @param  int  $targetCompanyId
     * @return bool
     */
    private function hasAccessToCompany(User $user, int $targetCompanyId): bool
    {
        if ($user->hasGlobalAccess()) {
            return true;
        }

        return $user->company_id === $targetCompanyId;
    }
}