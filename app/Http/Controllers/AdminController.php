<?php
// app/Http/Controllers/AdminController.php
namespace App\Http\Controllers;

use App\Models\Enrollment;
use App\Models\Student;
use App\Models\ParentModel;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Tableau de bord administrateur
     */
    public function dashboard()
    {
        $stats = [
            'total_enrollments' => Enrollment::count(),
            'pending_enrollments' => Enrollment::where('status', 'pending')->count(),
            'approved_enrollments' => Enrollment::where('status', 'approved')->count(),
            'total_students' => Student::count(),
            'total_parents' => ParentModel::count(),
        ];

        $recentEnrollments = Enrollment::with('student.parent.user', 'schoolLevel')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentEnrollments'));
    }

    /**
     * Gestion des inscriptions
     */
    public function enrollments(Request $request)
    {
        $status = $request->get('status', 'pending');

        $enrollments = Enrollment::with('student.parent.user', 'schoolLevel')
            ->when($status, function($query) use ($status) {
                return $query->where('status', $status);
            })
            ->latest()
            ->get();

        return view('admin.enrollments', compact('enrollments', 'status'));
    }

    /**
     * Mise à jour du statut d'une inscription
     */
    public function updateStatus(Request $request, Enrollment $enrollment)
    {
        $request->validate([
            'status' => 'required|in:approved,rejected',
            'notes' => 'nullable|string|max:1000'
        ]);

        $enrollment->update([
            'status' => $request->status,
            'notes' => $request->notes
        ]);

        // Ici, on pourrait ajouter l'envoi d'email de notification
        // au parent concerné

        $statusLabel = $request->status === 'approved' ? 'approuvée' : 'rejetée';

        return redirect()->route('admin.enrollments')
            ->with('success', "Inscription {$statusLabel} avec succès!");
    }

    /**
     * Détails d'une inscription
     */
    public function enrollmentDetails(Enrollment $enrollment)
    {
        $enrollment->load('student.parent.user', 'schoolLevel');

        return view('admin.enrollment-details', compact('enrollment'));
    }

    /**
 * Formulaire d'édition d'une inscription
 */
public function editEnrollment(Enrollment $enrollment)
{
    $schoolLevels = SchoolLevel::where('is_active', true)->get();

    return view('admin.enrollments.edit', compact('enrollment', 'schoolLevels'));
}

}
