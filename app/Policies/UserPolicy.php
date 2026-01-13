<?php

namespace App\Policies;

use App\Models\User;

/**
 * Class UserPolicy
 *
 * Governs authorization for User model operations.
 * ensures tenant isolation and role-based access control (RBAC) 
 * for Admins, HR, and Company Admins.
 */
class UserPolicy
{
    /**
     * Admin gets access to everything automatically.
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
     * View List
     * Who can see users list?
     *
     * Allows Global Admins, HR, and Company Admins to access the index.
     *
     * @param  \App\Models\User  $user
     * @return bool
     */
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isHr() || $user->isCompanyAdmin();
    }

    /**
     * View Single Profile
     *
     * Grants access if the user is viewing themselves, has global access,
     * is the manager, or is the Company Admin/HR for that specific company.
     *
     * @param  \App\Models\User  $currentUser
     * @param  \App\Models\User  $targetUser
     * @return bool
     */
    public function view(User $currentUser, User $targetUser): bool
    {
        if ($currentUser->id === $targetUser->id) {
            return true;
        }

        if ($currentUser->hasGlobalAccess()) {
            return true;
        }

        if (($currentUser->isCompanyAdmin() || $currentUser->isHr())
            && $currentUser->company_id === $targetUser->company_id) {
            return true;
        }

        if ($currentUser->id === $targetUser->manager_id) {
            return true;
        }

        return false;
    }

    /**
     * Create Employee
     *
     * @param  \App\Models\User  $user
     * @return bool
     */
    public function create(User $user): bool
    {
        return $user->isHr() || $user->isCompanyAdmin();
    }

    /**
     * Update Employee (General Info)
     *
     * @param  \App\Models\User  $currentUser
     * @param  \App\Models\User  $targetUser
     * @return bool
     */
    public function update(User $currentUser, User $targetUser): bool
    {
        if ($targetUser->isAdmin()) {
            return false;
        }

        if (($currentUser->isCompanyAdmin() || $currentUser->isHr())
            && $currentUser->company_id === $targetUser->company_id) {
            return true;
        }

        return false;
    }

    /**
     * Delete Employee
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\User  $model
     * @return bool
     */
    public function delete(User $user, User $model): bool
    {
        if ($model->isAdmin()) {
            return false;
        }

        if ($user->id === $model->id) {
            return false;
        }

        return ($user->isHr() || $user->isCompanyAdmin())
            && $user->company_id === $model->company_id;
    }
}