<?php

namespace App\Policies;

use App\Models\Certificate;
use App\Models\User;

class CertificatePolicy
{
    /**
     * Determine whether the user can view any certificates.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['admin', 'author']) && $user->can('certificates.view');
    }

    /**
     * Determine whether the user can view the certificate.
     */
    public function view(User $user, Certificate $certificate): bool
    {
        return $user->hasAnyRole(['admin', 'author']) && $user->can('certificates.view');
    }

    /**
     * Determine whether the user can create certificates.
     */
    public function create(User $user): bool
    {
        return $user->can('certificates.create');
    }

    /**
     * Determine whether the user can update the certificate.
     */
    public function update(User $user, Certificate $certificate): bool
    {
        return $user->can('certificates.update');
    }

    /**
     * Determine whether the user can delete the certificate.
     */
    public function delete(User $user, Certificate $certificate): bool
    {
        return $user->can('certificates.delete');
    }

    /**
     * Determine whether the user can publish the certificate.
     */
    public function publish(User $user, Certificate $certificate): bool
    {
        return $this->update($user, $certificate);
    }

    /**
     * Determine whether the user can unpublish the certificate.
     */
    public function unpublish(User $user, Certificate $certificate): bool
    {
        return $this->update($user, $certificate);
    }
}
