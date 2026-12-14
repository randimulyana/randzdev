<?php

namespace App\Policies;

use App\Models\LearningPath;
use App\Models\Module;
use App\Models\User;

class ModulePolicy
{
    /**
     * Determine whether the user can view any modules in admin CMS.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'author']) && $user->can('modules.view');
    }

    /**
     * Determine whether the user can view the module in admin CMS.
     */
    public function view(User $user, Module $module): bool
    {
        if ($user->hasRole('admin')) {
            return true;
        }

        return $user->hasRole('author')
            && $user->can('modules.view')
            && $module->learningPath->created_by === $user->id;
    }

    /**
     * Determine whether the user can create modules within the learning path.
     */
    public function create(User $user, ?LearningPath $learningPath = null): bool
    {
        if (! $user->can('modules.create')) {
            return false;
        }

        if ($user->hasRole('admin')) {
            return true;
        }

        return $learningPath !== null && $learningPath->created_by === $user->id;
    }

    /**
     * Determine whether the user can update the module.
     */
    public function update(User $user, Module $module): bool
    {
        if ($user->hasRole('admin')) {
            return true;
        }

        return $user->can('modules.update')
            && $module->learningPath->created_by === $user->id;
    }

    /**
     * Determine whether the user can delete the module.
     */
    public function delete(User $user, Module $module): bool
    {
        if ($user->hasRole('admin')) {
            return true;
        }

        return $user->can('modules.delete')
            && $module->learningPath->created_by === $user->id;
    }

    /**
     * Determine whether the user can publish the module.
     */
    public function publish(User $user, Module $module): bool
    {
        return $this->update($user, $module);
    }

    /**
     * Determine whether the user can unpublish the module.
     */
    public function unpublish(User $user, Module $module): bool
    {
        return $this->update($user, $module);
    }
}
