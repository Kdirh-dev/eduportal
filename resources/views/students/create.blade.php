<!-- resources/views/students/create.blade.php -->
@extends('layouts.app')

@section('title', 'Ajouter un Enfant - ÉduConnect Togo')

@section('content')
<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3">
                    <div class="d-flex align-items-center">
                        <a href="{{ route('students.index') }}" class="btn btn-outline-secondary btn-sm me-3">
                            <i class="bi bi-arrow-left"></i>
                        </a>
                        <h4 class="fw-bold text-primary-custom mb-0">Ajouter un Enfant</h4>
                    </div>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('students.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="row">
                            <div class="col-md-4 text-center mb-4">
                                <!-- Photo Preview -->
                                <div class="mb-3">
                                    <div id="photoPreview" class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                                         style="width: 150px; height: 150px; overflow: hidden;">
                                        <i class="bi bi-person text-muted" style="font-size: 3rem;"></i>
                                    </div>
                                </div>
                                <input type="file" class="form-control @error('photo') is-invalid @enderror"
                                       id="photo" name="photo" accept="image/*" onchange="previewImage(this)">
                                @error('photo')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Format: JPG, PNG (max 2MB)</small>
                            </div>

                            <div class="col-md-8">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="first_name" class="form-label">Prénom <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('first_name') is-invalid @enderror"
                                               id="first_name" name="first_name" value="{{ old('first_name') }}" required>
                                        @error('first_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="last_name" class="form-label">Nom <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('last_name') is-invalid @enderror"
                                               id="last_name" name="last_name" value="{{ old('last_name') }}" required>
                                        @error('last_name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="birth_date" class="form-label">Date de naissance <span class="text-danger">*</span></label>
                                        <input type="date" class="form-control @error('birth_date') is-invalid @enderror"
                                               id="birth_date" name="birth_date" value="{{ old('birth_date') }}" required>
                                        @error('birth_date')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="gender" class="form-label">Sexe <span class="text-danger">*</span></label>
                                        <select class="form-control @error('gender') is-invalid @enderror"
                                                id="gender" name="gender" required>
                                            <option value="">Sélectionnez...</option>
                                            <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Garçon</option>
                                            <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Fille</option>
                                        </select>
                                        @error('gender')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="birth_place" class="form-label">Lieu de naissance <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('birth_place') is-invalid @enderror"
                                               id="birth_place" name="birth_place" value="{{ old('birth_place') }}" required>
                                        @error('birth_place')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="nationality" class="form-label">Nationalité <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('nationality') is-invalid @enderror"
                                               id="nationality" name="nationality" value="{{ old('nationality', 'Togolaise') }}" required>
                                        @error('nationality')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="previous_school" class="form-label">École précédente (si applicable)</label>
                                    <input type="text" class="form-control @error('previous_school') is-invalid @enderror"
                                           id="previous_school" name="previous_school" value="{{ old('previous_school') }}">
                                    @error('previous_school')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between mt-4">
                            <a href="{{ route('students.index') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left me-2"></i>Retour
                            </a>
                            <button type="submit" class="btn btn-primary-custom">
                                <i class="bi bi-check-circle me-2"></i>Enregistrer l'Enfant
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function previewImage(input) {
    const preview = document.getElementById('photoPreview');
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.innerHTML = `<img src="${e.target.result}" class="w-100 h-100" style="object-fit: cover;">`;
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection
