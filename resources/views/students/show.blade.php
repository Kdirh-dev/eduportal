<!-- resources/views/students/show.blade.php -->
@extends('layouts.app')

@section('title', $student->full_name . ' - ÉduConnect Togo')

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
                    <a class="nav-link active" href="{{ route('students.index') }}">
                        <i class="bi bi-people me-2"></i>Mes Enfants
                    </a>
                    <a class="nav-link" href="{{ route('enrollments.index') }}">
                        <i class="bi bi-file-text me-2"></i>Inscriptions
                    </a>
                    <a class="nav-link" href="{{ route('parent.profile') }}">
                        <i class="bi bi-person me-2"></i>Mon Profil
                    </a>
                </nav>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-lg-9">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="d-flex align-items-center">
                    <a href="{{ route('students.index') }}" class="btn btn-outline-secondary btn-sm me-3">
                        <i class="bi bi-arrow-left"></i>
                    </a>
                    <h2 class="fw-bold text-primary-custom mb-0">{{ $student->full_name }}</h2>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('students.edit', $student) }}" class="btn btn-outline-primary-custom">
                        <i class="bi bi-pencil me-2"></i>Modifier
                    </a>
                    @if($student->enrollments->where('status', 'pending')->count() == 0)
                    <a href="{{ route('enrollments.create', $student) }}" class="btn btn-education-green">
                        <i class="bi bi-file-plus me-2"></i>Nouvelle Inscription
                    </a>
                    @endif
                </div>
            </div>

            <div class="row">
                <!-- Student Information -->
                <div class="col-md-5">
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white border-0">
                            <h5 class="fw-bold mb-0">Informations Personnelles</h5>
                        </div>
                        <div class="card-body">
                            <div class="text-center mb-4">
                                @if($student->photo)
                                    <img src="{{ asset('storage/' . $student->photo) }}"
                                         class="rounded-circle border"
                                         style="width: 150px; height: 150px; object-fit: cover;">
                                @else
                                    <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center"
                                         style="width: 150px; height: 150px;">
                                        <i class="bi bi-person text-primary-custom" style="font-size: 3rem;"></i>
                                    </div>
                                @endif
                            </div>

                            <div class="student-info">
                                <div class="info-item d-flex justify-content-between border-bottom py-2">
                                    <span class="text-muted">Prénom:</span>
                                    <span class="fw-medium">{{ $student->first_name }}</span>
                                </div>
                                <div class="info-item d-flex justify-content-between border-bottom py-2">
                                    <span class="text-muted">Nom:</span>
                                    <span class="fw-medium">{{ $student->last_name }}</span>
                                </div>
                                <div class="info-item d-flex justify-content-between border-bottom py-2">
                                    <span class="text-muted">Date de naissance:</span>
                                    <span class="fw-medium">{{ $student->birth_date->format('d/m/Y') }}</span>
                                </div>
                                <div class="info-item d-flex justify-content-between border-bottom py-2">
                                    <span class="text-muted">Âge:</span>
                                    <span class="fw-medium">{{ $student->age }} ans</span>
                                </div>
                                <div class="info-item d-flex justify-content-between border-bottom py-2">
                                    <span class="text-muted">Lieu de naissance:</span>
                                    <span class="fw-medium">{{ $student->birth_place }}</span>
                                </div>
                                <div class="info-item d-flex justify-content-between border-bottom py-2">
                                    <span class="text-muted">Sexe:</span>
                                    <span class="fw-medium">{{ $student->gender == 'male' ? 'Garçon' : 'Fille' }}</span>
                                </div>
                                <div class="info-item d-flex justify-content-between border-bottom py-2">
                                    <span class="text-muted">Nationalité:</span>
                                    <span class="fw-medium">{{ $student->nationality }}</span>
                                </div>
                                @if($student->previous_school)
                                <div class="info-item d-flex justify-content-between py-2">
                                    <span class="text-muted">École précédente:</span>
                                    <span class="fw-medium">{{ $student->previous_school }}</span>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Enrollment History -->
                <div class="col-md-7">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
                            <h5 class="fw-bold mb-0">Historique des Inscriptions</h5>
                        </div>
                        <div class="card-body">
                            @if($student->enrollments->count() > 0)
                                @foreach($student->enrollments as $enrollment)
                                <div class="enrollment-item border rounded p-3 mb-3">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <div>
                                            <h6 class="fw-bold mb-1">{{ $enrollment->schoolLevel->name }}</h6>
                                            <p class="text-muted mb-0">Année scolaire: {{ $enrollment->academic_year }}</p>
                                        </div>
                                        <span class="badge
                                            @if($enrollment->status == 'pending') bg-warning
                                            @elseif($enrollment->status == 'approved') bg-success
                                            @else bg-danger
                                            @endif">
                                            {{ $enrollment->status == 'pending' ? 'En attente' :
                                               ($enrollment->status == 'approved' ? 'Approuvée' : 'Rejetée') }}
                                        </span>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <small class="text-muted">
                                            Soumis le: {{ $enrollment->created_at->format('d/m/Y à H:i') }}
                                        </small>
                                        <a href="{{ route('enrollments.show', $enrollment) }}" class="btn btn-sm btn-outline-primary-custom">
                                            Détails
                                        </a>
                                    </div>
                                    @if($enrollment->notes)
                                    <div class="mt-2 p-2 bg-light rounded">
                                        <small class="text-muted"><strong>Notes:</strong> {{ $enrollment->notes }}</small>
                                    </div>
                                    @endif
                                </div>
                                @endforeach
                            @else
                                <div class="text-center py-4">
                                    <i class="bi bi-file-text display-1 text-muted"></i>
                                    <p class="text-muted mt-3">Aucune inscription pour cet enfant</p>
                                    <a href="{{ route('enrollments.create', $student) }}" class="btn btn-primary-custom">
                                        <i class="bi bi-file-plus me-2"></i>Créer une inscription
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
