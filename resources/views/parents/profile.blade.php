<!-- resources/views/parents/profile.blade.php -->
@extends('layouts.app')

@section('title', 'Mon Profil - ÉduConnect Togo')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-lg-3 mb-4">
            <div class="sidebar p-4">
                <div class="text-center mb-4">
                    <div class="bg-primary-custom rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                         style="width: 80px; height: 80px;">
                        <i class="bi bi-person-fill text-white" style="font-size: 2rem;"></i>
                    </div>
                    <h6 class="fw-bold mb-1">{{ Auth::user()->name }}</h6>
                    <small class="text-muted">Parent</small>
                </div>

                <nav class="nav flex-column">
                    <a class="nav-link" href="{{ route('dashboard') }}">
                        <i class="bi bi-speedometer2 me-2"></i>Tableau de Bord
                    </a>
                    <a class="nav-link" href="{{ route('students.index') }}">
                        <i class="bi bi-people me-2"></i>Mes Enfants
                    </a>
                    <a class="nav-link" href="{{ route('enrollments.index') }}">
                        <i class="bi bi-file-text me-2"></i>Inscriptions
                    </a>
                    <a class="nav-link active" href="{{ route('parent.profile') }}">
                        <i class="bi bi-person me-2"></i>Mon Profil
                    </a>
                </nav>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-lg-9">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold text-primary-custom">Mon Profil</h2>
            </div>

            <div class="row">
                <div class="col-md-8">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white border-0">
                            <h5 class="fw-bold mb-0">Informations Personnelles</h5>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('parent.profile.update') }}" method="POST">
                                @csrf
                                @method('PUT')

                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label for="name" class="form-label">Nom complet</label>
                                        <input type="text" class="form-control"
                                               value="{{ Auth::user()->name }}" disabled>
                                        <small class="text-muted">Le nom ne peut pas être modifié</small>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="email" class="form-label">Email</label>
                                        <input type="email" class="form-control"
                                               value="{{ Auth::user()->email }}" disabled>
                                        <small class="text-muted">L'email ne peut pas être modifié</small>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label for="phone" class="form-label">Téléphone <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control @error('phone') is-invalid @enderror"
                                               id="phone" name="phone" value="{{ old('phone', $parent->phone) }}" required>
                                        @error('phone')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="col-md-6">
                                        <label for="relationship" class="form-label">Lien de parenté <span class="text-danger">*</span></label>
                                        <select class="form-control @error('relationship') is-invalid @enderror"
                                                id="relationship" name="relationship" required>
                                            <option value="">Sélectionnez...</option>
                                            <option value="Père" {{ old('relationship', $parent->relationship) == 'Père' ? 'selected' : '' }}>Père</option>
                                            <option value="Mère" {{ old('relationship', $parent->relationship) == 'Mère' ? 'selected' : '' }}>Mère</option>
                                            <option value="Tuteur" {{ old('relationship', $parent->relationship) == 'Tuteur' ? 'selected' : '' }}>Tuteur</option>
                                            <option value="Autre" {{ old('relationship', $parent->relationship) == 'Autre' ? 'selected' : '' }}>Autre</option>
                                        </select>
                                        @error('relationship')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label for="address" class="form-label">Adresse <span class="text-danger">*</span></label>
                                    <textarea class="form-control @error('address') is-invalid @enderror"
                                              id="address" name="address" rows="3" required>{{ old('address', $parent->address) }}</textarea>
                                    @error('address')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="city" class="form-label">Ville</label>
                                    <input type="text" class="form-control @error('city') is-invalid @enderror"
                                           id="city" name="city" value="{{ old('city', $parent->city) }}">
                                    @error('city')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="d-flex justify-content-end">
                                    <button type="submit" class="btn btn-primary-custom">
                                        <i class="bi bi-check-circle me-2"></i>Mettre à jour le profil
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <!-- Account Summary -->
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white border-0">
                            <h5 class="fw-bold mb-0">Résumé du Compte</h5>
                        </div>
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                                <span class="text-muted">Date d'inscription:</span>
                                <span class="fw-medium">{{ Auth::user()->created_at->format('d/m/Y') }}</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                                <span class="text-muted">Enfants enregistrés:</span>
                                <span class="fw-medium">{{ $parent->students->count() }}</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                                <span class="text-muted">Inscriptions totales:</span>
                                <span class="fw-medium">{{ $parent->enrollments->count() }}</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center py-2">
                                <span class="text-muted">Dernière connexion:</span>
                                <span class="fw-medium">{{ Auth::user()->updated_at->format('d/m/Y H:i') }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white border-0">
                            <h5 class="fw-bold mb-0">Actions Rapides</h5>
                        </div>
                        <div class="card-body">
                            <div class="d-grid gap-2">
                                <a href="{{ route('students.create') }}" class="btn btn-outline-primary-custom text-start">
                                    <i class="bi bi-person-plus me-2"></i>Ajouter un enfant
                                </a>
                                <a href="{{ route('students.index') }}" class="btn btn-outline-primary-custom text-start">
                                    <i class="bi bi-people me-2"></i>Voir mes enfants
                                </a>
                                <a href="{{ route('enrollments.index') }}" class="btn btn-outline-primary-custom text-start">
                                    <i class="bi bi-file-text me-2"></i>Mes inscriptions
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
