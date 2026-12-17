<?php

namespace App\Policies;

use App\Models\Survey;
use App\Models\User;

class SurveyPolicy
{
    /**
     * Determine whether the user can view any surveys.
     */
    public function viewAny(User $user): bool
    {
        return $user->is_active && ($user->isAdmin() || $user->isManajer());
    }

    /**
     * Determine whether the user can view the survey.
     */
    public function view(User $user, Survey $survey): bool
    {
        if (! $user->is_active) {
            return false;
        }

        if ($user->isManajer()) {
            return true;
        }

        if ($user->isAdmin()) {
            return $survey->petugas_id === $user->id;
        }

        return false;
    }

    /**
     * Determine whether the user can submit the survey result.
     */
    public function submit(User $user, Survey $survey): bool
    {
        if (! $user->is_active) {
            return false;
        }

        if ($survey->status !== 'dijadwalkan') {
            return false;
        }

        if ($user->isAdmin()) {
            return $survey->petugas_id === $user->id;
        }

        return false;
    }
}
