<!-- resources/views/parents/dashboard.blade.php -->
@extends('layouts.app')

@section('title', 'Tableau de Bord - ÉduConnect Togo')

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
                    <a class="nav-link active" href="{{ route('dashboard') }}">
                        <i class="bi bi-speedometer2 me-2"></i>Tableau de Bord
                    </a>
                    <a class="nav-link" href="{{ route('students.index') }}">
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
                <h2 class="fw-bold text-primary-custom">Tableau de Bord</h2>
                <a href="{{ route('students.create') }}" class="btn btn-primary-custom">
                    <i class="bi bi-plus-circle me-2"></i>Ajouter un Enfant
                </a>
            </div>

            <!-- Statistics Cards -->
            <div class="row mb-5">
                <div class="col-md-4">
                    <div class="card stat-card border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="bg-primary-custom rounded p-3 me-3">
                                    <i class="bi bi-people text-white" style="font-size: 1.5rem;"></i>
                                </div>
                                <div>
                                    <h4 class="fw-bold mb-0">{{ $stats['total_students'] }}</h4>
                                    <p class="text-muted mb-0">Enfants inscrits</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card stat-card border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="bg-warning rounded p-3 me-3">
                                    <i class="bi bi-clock text-white" style="font-size: 1.5rem;"></i>
                                </div>
                                <div>
                                    <h4 class="fw-bold mb-0">{{ $stats['pending_enrollments'] }}</h4>
                                    <p class="text-muted mb-0">En attente</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card stat-card border-0 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="bg-success rounded p-3 me-3">
                                    <i class="bi bi-check-circle text-white" style="font-size: 1.5rem;"></i>
                                </div>
                                <div>
                                    <h4 class="fw-bold mb-0">{{ $stats['approved_enrollments'] }}</h4>
                                    <p class="text-muted mb-0">Approuvées</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Students -->
            <div class="row">
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white border-0">
                            <h5 class="fw-bold mb-0">Mes Enfants</h5>
                        </div>
                        <div class="card-body">
                            @if($students->count() > 0)
                                @foreach($students->take(3) as $student)
                                <div class="d-flex align-items-center mb-3 p-3 border rounded">
                                    <div class="bg-light rounded-circle d-flex align-items-center justify-content-center me-3"
                                         style="width: 50px; height: 50px;">
                                        <i class="bi bi-person text-primary-custom"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="fw-bold mb-1">{{ $student->full_name }}</h6>
                                        <small class="text-muted">
                                            {{ $student->age }} ans • {{ $student->gender == 'male' ? 'Garçon' : 'Fille' }}
                                        </small>
                                    </div>
                                    <a href="{{ route('students.show', $student) }}" class="btn btn-sm btn-outline-primary-custom">
                                        Voir
                                    </a>
                                </div>
                                @endforeach

                                @if($students->count() > 3)
                                <div class="text-center mt-3">
                                    <a href="{{ route('students.index') }}" class="btn btn-sm btn-primary-custom">
                                        Voir tous mes enfants
                                    </a>
                                </div>
                                @endif
                            @else
                                <div class="text-center py-4">
                                    <i class="bi bi-people display-1 text-muted"></i>
                                    <p class="text-muted mt-3">Aucun enfant enregistré</p>
                                    <a href="{{ route('students.create') }}" class="btn btn-primary-custom">
                                        Ajouter un enfant
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Recent Enrollments -->
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white border-0">
                            <h5 class="fw-bold mb-0">Dernières Inscriptions</h5>
                        </div>
                        <div class="card-body">
                            @if($enrollments->count() > 0)
                                @foreach($enrollments->take(3) as $enrollment)
                                <div class="mb-3 p-3 border rounded">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <h6 class="fw-bold mb-0">{{ $enrollment->student->full_name }}</h6>
                                        <span class="badge
                                            @if($enrollment->status == 'pending') bg-warning
                                            @elseif($enrollment->status == 'approved') bg-success
                                            @else bg-danger
                                            @endif">
                                            {{ $enrollment->status == 'pending' ? 'En attente' :
                                               ($enrollment->status == 'approved' ? 'Approuvée' : 'Rejetée') }}
                                        </span>
                                    </div>
                                    <p class="text-muted mb-2 small">
                                        {{ $enrollment->schoolLevel->name }} • {{ $enrollment->academic_year }}
                                    </p>
                                    <small class="text-muted">
                                        {{ $enrollment->created_at->format('d/m/Y') }}
                                    </small>
                                </div>
                                @endforeach

                                @if($enrollments->count() > 3)
                                <div class="text-center mt-3">
                                    <a href="{{ route('enrollments.index') }}" class="btn btn-sm btn-primary-custom">
                                        Voir toutes les inscriptions
                                    </a>
                                </div>
                                @endif
                            @else
                                <div class="text-center py-4">
                                    <i class="bi bi-file-text display-1 text-muted"></i>
                                    <p class="text-muted mt-3">Aucune inscription</p>
                                    @if($students->count() > 0)
                                    <a href="{{ route('students.index') }}" class="btn btn-primary-custom">
                                        Créer une inscription
                                    </a>
                                    @endif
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
