<?php
// app/Http/Controllers/ParentController.php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ParentController extends Controller
{
    /**
     * Tableau de bord du parent
     */
    public function dashboard()
    {
        $parent = Auth::user()->parent;
        $students = $parent->students()->with('enrollments')->get();
        $enrollments = $parent->enrollments()->with('student', 'schoolLevel')->latest()->get();

        $stats = [
            'total_students' => $students->count(),
            'pending_enrollments' => $enrollments->where('status', 'pending')->count(),
            'approved_enrollments' => $enrollments->where('status', 'approved')->count(),
        ];

        return view('parents.dashboard', compact('students', 'enrollments', 'stats'));
    }

    /**
     * Profil du parent
     */
    public function profile()
    {
        $parent = Auth::user()->parent;
        return view('parents.profile', compact('parent'));
    }

    /**
     * Mise à jour du profil
     */
    public function updateProfile(Request $request)
    {
        $parent = Auth::user()->parent;

        $validated = $request->validate([
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:255',
            'relationship' => 'required|string|max:50'
        ]);

        $parent->update($validated);

        return redirect()->route('parent.profile')
            ->with('success', 'Profil mis à jour avec succès!');
    }
}
