<?php
// app/Http/Controllers/EnrollmentController.php
namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Enrollment;
use App\Models\SchoolLevel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnrollmentController extends Controller
{
    /**
     * Liste des inscriptions du parent
     */
    public function index()
    {
        $parent = Auth::user()->parent;
        $enrollments = $parent->enrollments()
            ->with('student', 'schoolLevel')
            ->latest()
            ->get();

        return view('enrollments.index', compact('enrollments'));
    }

    /**
     * Formulaire de création d'inscription
     */
    public function create(Student $student)
    {
        // Vérifier que l'élève appartient au parent connecté
        $this->authorize('view', $student);

        $schoolLevels = SchoolLevel::where('is_active', true)->get();
        $currentYear = now()->year;
        $academicYear = "{$currentYear}-" . ($currentYear + 1);

        return view('enrollments.create', compact('student', 'schoolLevels', 'academicYear'));
    }

    /**
     * Enregistrement d'une nouvelle inscription
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'school_level_id' => 'required|exists:school_levels,id',
            'academic_year' => 'required|string|max:9',
            'documents' => 'nullable|array',
            'documents.*' => 'file|mimes:pdf,jpeg,png,jpg|max:5120'
        ]);

        // Vérifier que l'élève appartient au parent connecté
        $student = Student::findOrFail($validated['student_id']);
        $this->authorize('view', $student);

        // Vérifier s'il n'y a pas déjà une inscription en attente pour cet élève
        $existingEnrollment = Enrollment::where('student_id', $validated['student_id'])
            ->where('status', 'pending')
            ->first();

        if ($existingEnrollment) {
            return back()->withErrors([
                'student_id' => 'Cet élève a déjà une inscription en attente de validation.'
            ])->withInput();
        }

        // Gestion des documents
        $documents = [];
        if ($request->hasFile('documents')) {
            foreach ($request->file('documents') as $document) {
                $documents[] = $document->store('enrollments/documents', 'public');
            }
        }

        $enrollment = Enrollment::create([
            'student_id' => $validated['student_id'],
            'school_level_id' => $validated['school_level_id'],
            'academic_year' => $validated['academic_year'],
            'documents' => $documents,
            'status' => 'pending'
        ]);

        return redirect()->route('enrollments.index')
            ->with('success', 'Inscription soumise avec succès! Elle sera traitée par notre administration.');
    }

    /**
     * Affichage des détails d'une inscription
     */
    public function show(Enrollment $enrollment)
    {
        // Vérifier que l'inscription appartient au parent connecté
        $this->authorize('view', $enrollment);

        $enrollment->load('student', 'schoolLevel');

        return view('enrollments.show', compact('enrollment'));
    }
}
