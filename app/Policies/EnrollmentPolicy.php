<?php
// app/Policies/EnrollmentPolicy.php
namespace App\Policies;

use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class EnrollmentPolicy
{
    /**
     * Déterminer si l'utilisateur peut voir l'inscription.
     */
    public function view(User $user, Enrollment $enrollment): bool
    {
        return $user->isParent() && $enrollment->student->parent_id === $user->parent->id;
    }

    /**
     * Déterminer si l'utilisateur peut créer une inscription.
     */
    public function create(User $user): bool
    {
        return $user->isParent();
    }

    /**
     * Déterminer si l'utilisateur peut mettre à jour l'inscription.
     */
    public function update(User $user, Enrollment $enrollment): bool
    {
        return $user->isParent() && $enrollment->student->parent_id === $user->parent->id;
    }
}
