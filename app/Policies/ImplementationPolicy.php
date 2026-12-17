<?php

namespace App\Policies;

use App\Models\Implementation;
use App\Models\User;

class ImplementationPolicy
{
    /**
     * Determine whether the user can view any implementations.
     */
    public function viewAny(User $user): bool
    {
        return $user->is_active && ($user->isAdmin() || $user->isManajer());
    }

    /**
     * Determine whether the user can view the implementation.
     */
    public function view(User $user, Implementation $implementation): bool
    {
        if (! $user->is_active) {
            return false;
        }

        if ($user->isManajer()) {
            return true;
        }

        if ($user->isAdmin()) {
            return $implementation->petugas_id === $user->id;
        }

        return false;
    }

    /**
     * Determine whether the user can manage/update implementation details.
     */
    public function update(User $user, Implementation $implementation): bool
    {
        if (! $user->is_active) {
            return false;
        }

        if ($user->isAdmin()) {
            return $implementation->petugas_id === $user->id && in_array($implementation->status, ['menunggu_jadwal', 'dilaksanakan'], true);
        }

        return false;
    }
}
