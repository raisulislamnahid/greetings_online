<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Relations\MorphToMany;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

trait HasRoles
{
    // RELATIONSHIPS

    /**
     * Get all roles assigned to the model.
     */
    public function roles(): MorphToMany
    {
        return $this->morphToMany(Role::class, 'model', 'model_has_roles');
    }

    /**
     * Get all permissions assigned to the model.
     */
    public function permissions(): MorphToMany
    {
        return $this->morphToMany(Permission::class, 'model', 'model_has_permissions');
    }

    // ROLE METHODS

    /**
     * Assign a role to the model.
     */
    public function assignRole(...$roles)
    {
        $roles = collect($roles)->flatten()->map(function ($role) {
            return $this->getStoredRole($role);
        });

        $this->roles()->syncWithoutDetaching($roles->pluck('id')->toArray());

        return $this;
    }

    /**
     * Remove a role from the model.
     */
    public function removeRole($role)
    {
        $role = $this->getStoredRole($role);
        $this->roles()->detach($role);

        return $this;
    }

    /**
     * Check if the model has a specific role.
     */
    public function hasRole($role)
    {
        if (is_string($role)) {
            return $this->roles->contains('name', $role);
        }

        if ($role instanceof Role) {
            return $this->roles->contains('id', $role->id);
        }

        return false;
    }

    // PERMISSION METHODS

    /**
     * Grant a permission to the model.
     */
    public function givePermissionTo(...$permissions)
    {
        $permissions = collect($permissions)->flatten()->map(function ($permission) {
            return $this->getStoredPermission($permission);
        });

        $this->permissions()->syncWithoutDetaching($permissions->pluck('id')->toArray());

        return $this;
    }

    /**
     * Revoke a permission from the model.
     */
    public function revokePermissionTo($permission)
    {
        $permission = $this->getStoredPermission($permission);
        $this->permissions()->detach($permission);

        return $this;
    }

    /**
     * Check if the model has a specific permission.
     */
    public function hasPermissionTo($permission)
    {
        if (is_string($permission)) {
            return $this->permissions->contains('name', $permission);
        }

        if ($permission instanceof Permission) {
            return $this->permissions->contains('id', $permission->id);
        }

        return false;
    }

    // UTILITIES

    /**
     * Retrieve a stored role by name or ID.
     */
    protected function getStoredRole($role)
    {
        if (is_numeric($role)) {
            return Role::findById($role);
        }

        if (is_string($role)) {
            return Role::where('name', $role)->firstOrFail();
        }

        return $role;
    }

    /**
     * Retrieve a stored permission by name or ID.
     */
    protected function getStoredPermission($permission)
    {
        if (is_numeric($permission)) {
            return Permission::findById($permission);
        }

        if (is_string($permission)) {
            return Permission::where('name', $permission)->firstOrFail();
        }

        return $permission;
    }
}
