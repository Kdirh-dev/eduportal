<!-- resources/views/students/index.blade.php -->
@extends('layouts.app')

@section('title', 'Mes Enfants - ÉduConnect Togo')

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
                <h2 class="fw-bold text-primary-custom">Mes Enfants</h2>
                <a href="{{ route('students.create') }}" class="btn btn-primary-custom">
                    <i class="bi bi-plus-circle me-2"></i>Ajouter un Enfant
                </a>
            </div>

            @if($students->count() > 0)
            <div class="row">
                @foreach($students as $student)
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card card-hover border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="text-center mb-3">
                                @if($student->photo)
                                    <img src="{{ asset('storage/' . $student->photo) }}"
                                         class="rounded-circle"
                                         style="width: 100px; height: 100px; object-fit: cover;">
                                @else
                                    <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center"
                                         style="width: 100px; height: 100px;">
                                        <i class="bi bi-person text-primary-custom" style="font-size: 2.5rem;"></i>
                                    </div>
                                @endif
                            </div>

                            <h5 class="fw-bold text-center mb-2">{{ $student->full_name }}</h5>
                            <div class="text-center text-muted mb-3">
                                <small>
                                    <i class="bi bi-calendar me-1"></i>{{ $student->age }} ans •
                                    <i class="bi bi-gender-{{ $student->gender }} me-1"></i>{{ $student->gender == 'male' ? 'Garçon' : 'Fille' }}
                                </small>
                            </div>

                            <div class="student-info mb-3">
                                <div class="d-flex justify-content-between mb-1">
                                    <small class="text-muted">Lieu de naissance:</small>
                                    <small class="fw-medium">{{ $student->birth_place }}</small>
                                </div>
                                <div class="d-flex justify-content-between mb-1">
                                    <small class="text-muted">Nationalité:</small>
                                    <small class="fw-medium">{{ $student->nationality }}</small>
                                </div>
                                @if($student->previous_school)
                                <div class="d-flex justify-content-between">
                                    <small class="text-muted">École précédente:</small>
                                    <small class="fw-medium">{{ Str::limit($student->previous_school, 20) }}</small>
                                </div>
                                @endif
                            </div>

                            <!-- Enrollment Status -->
                            @if($student->enrollments->count() > 0)
                                @php $latestEnrollment = $student->enrollments->first(); @endphp
                                <div class="enrollment-status mb-3">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <small class="text-muted">Dernière inscription:</small>
                                        <span class="badge
                                            @if($latestEnrollment->status == 'pending') bg-warning
                                            @elseif($latestEnrollment->status == 'approved') bg-success
                                            @else bg-danger
                                            @endif">
                                            {{ $latestEnrollment->status == 'pending' ? 'En attente' :
                                               ($latestEnrollment->status == 'approved' ? 'Approuvée' : 'Rejetée') }}
                                        </span>
                                    </div>
                                    <small class="text-muted">
                                        {{ $latestEnrollment->schoolLevel->name }} - {{ $latestEnrollment->academic_year }}
                                    </small>
                                </div>
                            @endif
                        </div>
                        <div class="card-footer bg-white border-0">
                            <div class="d-flex gap-2">
                                <a href="{{ route('students.show', $student) }}"
                                   class="btn btn-outline-primary-custom btn-sm flex-fill">
                                    <i class="bi bi-eye me-1"></i>Voir
                                </a>
                                <a href="{{ route('students.edit', $student) }}"
                                   class="btn btn-outline-secondary btn-sm">
                                    <i class="bi bi-pencil"></i>
                                </a>
                            </div>

                            @if($student->enrollments->where('status', 'pending')->count() == 0)
                            <div class="mt-2">
                                <a href="{{ route('enrollments.create', $student) }}"
                                   class="btn btn-education-green btn-sm w-100">
                                    <i class="bi bi-file-plus me-1"></i>Nouvelle Inscription
                                </a>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <div class="text-center py-5">
                <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-4"
                     style="width: 120px; height: 120px;">
                    <i class="bi bi-people text-muted" style="font-size: 3rem;"></i>
                </div>
                <h4 class="text-muted mb-3">Aucun enfant enregistré</h4>
                <p class="text-muted mb-4">Commencez par ajouter vos enfants pour gérer leurs inscriptions scolaires.</p>
                <a href="{{ route('students.create') }}" class="btn btn-primary-custom btn-lg">
                    <i class="bi bi-plus-circle me-2"></i>Ajouter mon premier enfant
                </a>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
