<?php

namespace App\Policies;

use App\Models\Employee;
use App\Models\User;

class EmployeePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $this->isSuperAdmin($user) || $this->hasSchoolContext($user);
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Employee $employee): bool
    {
        if ($this->isSuperAdmin($user)) {
            return true;
        }

        return $this->belongsToUserSchool($user, $employee);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $this->isSuperAdmin($user) || $this->hasSchoolContext($user);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Employee $employee): bool
    {
        if ($this->isSuperAdmin($user)) {
            return true;
        }

        return $this->belongsToUserSchool($user, $employee);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Employee $employee): bool
    {
        return $this->isSuperAdmin($user);
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Employee $employee): bool
    {
        return $this->isSuperAdmin($user);
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Employee $employee): bool
    {
        return $this->isSuperAdmin($user);
    }

    protected function isSuperAdmin(User $user): bool
    {
        return method_exists($user, 'hasRole')
            ? $user->hasRole('Super Admin')
            : false;
    }

    protected function hasSchoolContext(User $user): bool
    {
        return property_exists($user, 'school_id') && $user->school_id !== null;
    }

    protected function belongsToUserSchool(User $user, Employee $employee): bool
    {
        if (! $this->hasSchoolContext($user)) {
            return false;
        }

        return (int) $employee->school_id === (int) $user->school_id;
    }
}
