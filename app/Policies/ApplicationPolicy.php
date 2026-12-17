<?php

namespace App\Policies;

use App\Models\Application;
use App\Models\User;

class ApplicationPolicy
{
    /**
     * Determine whether the user can view any applications.
     */
    public function viewAny(User $user): bool
    {
        return $user->is_active;
    }

    /**
     * Determine whether the user can view the application details.
     */
    public function view(User $user, Application $application): bool
    {
        return $user->is_active;
    }

    /**
     * Determine whether the user can inspect/check application and documents.
     */
    public function inspect(User $user, Application $application): bool
    {
        if (! $user->is_active) {
            return false;
        }

        return $user->isAdmin();
    }

    /**
     * Determine whether the user can mark application as verified.
     */
    public function verify(User $user, Application $application): bool
    {
        if (! $user->is_active) {
            return false;
        }

        return $user->isAdmin();
    }

    /**
     * Determine whether the user can conduct/manage field surveys.
     */
    public function survey(User $user, Application $application): bool
    {
        if (! $user->is_active) {
            return false;
        }

        return $user->isAdmin();
    }

    /**
     * Determine whether the user can approve the application.
     * STRICT: Manager is the ONLY role allowed to approve. Admin is FORBIDDEN.
     * Segregation of duties: Cannot be the user who examined/verified the application.
     */
    public function approve(User $user, Application $application): bool
    {
        if (! $user->is_active) {
            return false;
        }

        // Admin is strictly forbidden
        if ($user->isAdmin()) {
            return false;
        }

        if (! $user->isManajer()) {
            return false;
        }

        // Segregation of duties: same user cannot verify and approve
        if ($application->diperiksa_oleh && $application->diperiksa_oleh === $user->id) {
            return false;
        }

        // If program requires survey and status is disurvei, survey must be completed first
        if ($application->status === 'disurvei' && $application->program && $application->program->survei_wajib) {
            $hasCompletedSurvey = $application->surveys()->where('status', 'selesai')->exists();
            if (! $hasCompletedSurvey) {
                return false;
            }
        }

        return in_array($application->status, ['menunggu_keputusan', 'terverifikasi', 'disurvei'], true);
    }

    /**
     * Determine whether the user can reject the application.
     * STRICT: Manager is the ONLY role allowed to reject.
     */
    public function reject(User $user, Application $application): bool
    {
        if (! $user->is_active) {
            return false;
        }

        if ($user->isAdmin()) {
            return false;
        }

        if (! $user->isManajer()) {
            return false;
        }

        if ($application->diperiksa_oleh && $application->diperiksa_oleh === $user->id) {
            return false;
        }

        return in_array($application->status, ['menunggu_keputusan', 'terverifikasi', 'disurvei'], true);
    }

    /**
     * Determine whether the user can manage implementation and reports.
     */
    public function implement(User $user, Application $application): bool
    {
        if (! $user->is_active) {
            return false;
        }

        return $user->isAdmin();
    }

    /**
     * Determine whether the user can submit follow-up evaluation.
     */
    public function followUp(User $user, Application $application): bool
    {
        if (! $user->is_active) {
            return false;
        }

        return $user->isAdmin();
    }

    /**
     * Determine whether the user can cancel the application.
     */
    public function cancel(User $user, Application $application): bool
    {
        if (! $user->is_active) {
            return false;
        }

        if (in_array($application->status, ['selesai', 'dibatalkan'], true)) {
            return false;
        }

        return $user->isAdmin() || $user->isManajer();
    }
}
