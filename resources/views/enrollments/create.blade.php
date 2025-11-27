<!-- resources/views/enrollments/create.blade.php -->
@extends('layouts.app')

@section('title', 'Nouvelle Inscription - ÉduConnect Togo')

@section('content')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3">
                    <div class="d-flex align-items-center">
                        <a href="{{ route('students.show', $student) }}" class="btn btn-outline-secondary btn-sm me-3">
                            <i class="bi bi-arrow-left"></i>
                        </a>
                        <div>
                            <h4 class="fw-bold text-primary-custom mb-0">Nouvelle Inscription</h4>
                            <p class="text-muted mb-0">Pour {{ $student->full_name }}</p>
                        </div>
                    </div>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('enrollments.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="student_id" value="{{ $student->id }}">

                        <!-- Student Information -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h5 class="fw-bold text-primary-custom mb-3">
                                    <i class="bi bi-person me-2"></i>Informations de l'Élève
                                </h5>
                                <div class="bg-light rounded p-4">
                                    <div class="row">
                                        <div class="col-md-3 text-center">
                                            @if($student->photo)
                                                <img src="{{ asset('storage/' . $student->photo) }}"
                                                     class="rounded-circle mb-3"
                                                     style="width: 100px; height: 100px; object-fit: cover;">
                                            @else
                                                <div class="bg-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                                                     style="width: 100px; height: 100px;">
                                                    <i class="bi bi-person text-primary-custom" style="font-size: 2rem;"></i>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="col-md-9">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <strong>Nom complet:</strong>
                                                    <p>{{ $student->full_name }}</p>
                                                </div>
                                                <div class="col-md-6">
                                                    <strong>Date de naissance:</strong>
                                                    <p>{{ $student->birth_date->format('d/m/Y') }} ({{ $student->age }} ans)</p>
                                                </div>
                                                <div class="col-md-6">
                                                    <strong>Lieu de naissance:</strong>
                                                    <p>{{ $student->birth_place }}</p>
                                                </div>
                                                <div class="col-md-6">
                                                    <strong>Sexe:</strong>
                                                    <p>{{ $student->gender == 'male' ? 'Garçon' : 'Fille' }}</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Enrollment Information -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h5 class="fw-bold text-primary-custom mb-3">
                                    <i class="bi bi-book me-2"></i>Informations Scolaires
                                </h5>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="school_level_id" class="form-label">Niveau Scolaire <span class="text-danger">*</span></label>
                                        <select class="form-control @error('school_level_id') is-invalid @enderror"
                                                id="school_level_id" name="school_level_id" required>
                                            <option value="">Sélectionnez un niveau...</option>
                                            @foreach($schoolLevels as $level)
                                                <option value="{{ $level->id }}" {{ old('school_level_id') == $level->id ? 'selected' : '' }}>
                                                    {{ $level->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('school_level_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="academic_year" class="form-label">Année Scolaire <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('academic_year') is-invalid @enderror"
                                               id="academic_year" name="academic_year" value="{{ old('academic_year', $academicYear) }}" required readonly>
                                        @error('academic_year')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Documents -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <h5 class="fw-bold text-primary-custom mb-3">
                                    <i class="bi bi-files me-2"></i>Documents Requis
                                </h5>
                                <div class="alert alert-info">
                                    <h6 class="fw-bold"><i class="bi bi-info-circle me-2"></i>Documents à fournir:</h6>
                                    <ul class="mb-0">
                                        <li>Acte de naissance de l'enfant</li>
                                        <li>Certificat de vaccination</li>
                                        <li>Bulletins de l'année précédente (si applicable)</li>
                                        <li>Photo d'identité de l'enfant</li>
                                    </ul>
                                </div>

                                <div class="mb-3">
                                    <label for="documents" class="form-label">Téléverser les documents</label>
                                    <input type="file" class="form-control @error('documents.*') is-invalid @enderror"
                                           id="documents" name="documents[]" multiple accept=".pdf,.jpg,.jpeg,.png">
                                    @error('documents.*')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted">
                                        Formats acceptés: PDF, JPG, PNG (max 5MB par fichier). Vous pouvez sélectionner plusieurs fichiers.
                                    </small>
                                </div>

                                <!-- Document Preview -->
                                <div id="documentPreview" class="mt-3"></div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between mt-4">
                            <a href="{{ route('students.show', $student) }}" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left me-2"></i>Retour
                            </a>
                            <button type="submit" class="btn btn-primary-custom">
                                <i class="bi bi-send-check me-2"></i>Soumettre l'Inscription
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Document preview functionality
document.getElementById('documents').addEventListener('change', function(e) {
    const preview = document.getElementById('documentPreview');
    preview.innerHTML = '';

    if (this.files && this.files.length > 0) {
        const fileList = document.createElement('div');
        fileList.className = 'list-group';

        Array.from(this.files).forEach((file, index) => {
            const fileItem = document.createElement('div');
            fileItem.className = 'list-group-item d-flex justify-content-between align-items-center';
            fileItem.innerHTML = `
                <div>
                    <i class="bi bi-file-earmark me-2"></i>
                    ${file.name}
                    <small class="text-muted ms-2">(${(file.size / 1024 / 1024).toFixed(2)} MB)</small>
                </div>
                <span class="badge bg-primary rounded-pill">${index + 1}</span>
            `;
            fileList.appendChild(fileItem);
        });

        preview.appendChild(fileList);
    }
});
</script>
@endsection
