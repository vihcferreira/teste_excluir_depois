<?php

namespace App\Policies;

use App\Enums\Role;
use App\Models\Reminder;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ReminderPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool // referente ao metodo index do controller
    {
        return true; // autenticado lista; controller filtra owner
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Reminder $reminder): bool // referente ao metodo show do controller
    {
        return $user->hasRole(Role::Admin) || $reminder->user_id === $user->id;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool // referente aos metodos create e store do controller
    {
        return true;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Reminder $reminder): bool // referente aos metodos edit e update do controller
    {
        return $user->hasRole(Role::Admin) || $reminder->user_id === $user->id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Reminder $reminder): bool
    {
        return $user->hasRole(Role::Admin) || $reminder->user_id === $user->id;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Reminder $reminder): bool
    {
        return $user->hasRole(Role::Admin);
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Reminder $reminder): bool
    {
        return $user->hasRole(Role::Admin);
    }
}
