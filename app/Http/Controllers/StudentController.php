<?php
namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StudentController extends Controller
{
    /**
     * Liste des élèves du parent
     */
    public function index()
    {
        $parent = Auth::user()->parent;
        $students = $parent->students()->with(['enrollments' => function($query) {
            $query->latest();
        }])->get();

        return view('students.index', compact('students'));
    }

    /**
     * Formulaire d'ajout d'un élève
     */
    public function create()
    {
        return view('students.create');
    }

    /**
     * Enregistrement d'un nouvel élève
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'birth_date' => 'required|date',
            'birth_place' => 'required|string|max:255',
            'gender' => 'required|in:male,female',
            'nationality' => 'required|string|max:100',
            'previous_school' => 'nullable|string|max:255',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $parent = Auth::user()->parent;

        // Gestion de la photo
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('students/photos', 'public');

            // Redimensionnement de l'image avec FQCN
            $image = \Intervention\Image\Facades\Image::make(storage_path('app/public/' . $photoPath));
            $image->fit(300, 300)->save();

            $validated['photo'] = $photoPath;
        }

        $student = $parent->students()->create($validated);

        return redirect()->route('students.show', $student)
            ->with('success', 'Élève ajouté avec succès!');
    }

    /**
     * Affichage des détails d'un élève
     */
    public function show(Student $student)
    {
        // Vérifier que l'élève appartient au parent connecté
        $this->authorize('view', $student);

        $student->load('enrollments.schoolLevel');

        return view('students.show', compact('student'));
    }

    /**
     * Formulaire de modification d'un élève
     */
    public function edit(Student $student)
    {
        $this->authorize('update', $student);

        return view('students.edit', compact('student'));
    }

    /**
     * Mise à jour d'un élève
     */
    public function update(Request $request, Student $student)
    {
        $this->authorize('update', $student);

        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'birth_date' => 'required|date',
            'birth_place' => 'required|string|max:255',
            'gender' => 'required|in:male,female',
            'nationality' => 'required|string|max:100',
            'previous_school' => 'nullable|string|max:255',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        // Gestion de la photo
        if ($request->hasFile('photo')) {
            // Supprimer l'ancienne photo si elle existe
            if ($student->photo) {
                \Storage::disk('public')->delete($student->photo);
            }

            $photoPath = $request->file('photo')->store('students/photos', 'public');

            // Redimensionnement de l'image avec FQCN
            $image = \Intervention\Image\Facades\Image::make(storage_path('app/public/' . $photoPath));
            $image->fit(300, 300)->save();

            $validated['photo'] = $photoPath;
        }

        $student->update($validated);

        return redirect()->route('students.show', $student)
            ->with('success', 'Élève mis à jour avec succès!');
    }
}
