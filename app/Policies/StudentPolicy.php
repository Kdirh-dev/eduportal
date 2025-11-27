<?php
// app/Policies/StudentPolicy.php
namespace App\Policies;

use App\Models\Student;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class StudentPolicy
{
    /**
     * Déterminer si l'utilisateur peut voir l'élève.
     */
    public function view(User $user, Student $student): bool
    {
        return $user->isParent() && $student->parent_id === $user->parent->id;
    }

    /**
     * Déterminer si l'utilisateur peut mettre à jour l'élève.
     */
    public function update(User $user, Student $student): bool
    {
        return $user->isParent() && $student->parent_id === $user->parent->id;
    }

    /**
     * Déterminer si l'utilisateur peut supprimer l'élève.
     */
    public function delete(User $user, Student $student): bool
    {
        return $user->isParent() && $student->parent_id === $user->parent->id;
    }
}
