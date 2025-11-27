<!-- resources/views/enrollments/index.blade.php -->
@extends('layouts.app')

@section('title', 'Mes Inscriptions - ÉduConnect Togo')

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
                    <a class="nav-link active" href="{{ route('enrollments.index') }}">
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
                <h2 class="fw-bold text-primary-custom">Mes Inscriptions</h2>
                @if($enrollments->count() > 0)
                <div class="dropdown">
                    <button class="btn btn-outline-primary-custom dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="bi bi-filter me-2"></i>Filtrer
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ route('enrollments.index') }}">Toutes</a></li>
                        <li><a class="dropdown-item" href="?status=pending">En attente</a></li>
                        <li><a class="dropdown-item" href="?status=approved">Approuvées</a></li>
                        <li><a class="dropdown-item" href="?status=rejected">Rejetées</a></li>
                    </ul>
                </div>
                @endif
            </div>

            @if($enrollments->count() > 0)
            <div class="card border-0 shadow-sm">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="border-0">Élève</th>
                                    <th class="border-0">Niveau Scolaire</th>
                                    <th class="border-0">Année Scolaire</th>
                                    <th class="border-0">Date de Soumission</th>
                                    <th class="border-0">Statut</th>
                                    <th class="border-0 text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($enrollments as $enrollment)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-light rounded-circle d-flex align-items-center justify-content-center me-3"
                                                 style="width: 40px; height: 40px;">
                                                <i class="bi bi-person text-primary-custom"></i>
                                            </div>
                                            <div>
                                                <h6 class="fw-bold mb-0">{{ $enrollment->student->full_name }}</h6>
                                                <small class="text-muted">{{ $enrollment->student->age }} ans</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="fw-medium">{{ $enrollment->schoolLevel->name }}</span>
                                    </td>
                                    <td>
                                        <span class="text-muted">{{ $enrollment->academic_year }}</span>
                                    </td>
                                    <td>
                                        <small class="text-muted">{{ $enrollment->created_at->format('d/m/Y') }}</small>
                                    </td>
                                    <td>
                                        <span class="badge
                                            @if($enrollment->status == 'pending') bg-warning
                                            @elseif($enrollment->status == 'approved') bg-success
                                            @else bg-danger
                                            @endif">
                                            {{ $enrollment->status == 'pending' ? 'En attente' :
                                               ($enrollment->status == 'approved' ? 'Approuvée' : 'Rejetée') }}
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <div class="d-flex justify-content-end gap-2">
                                            <a href="{{ route('enrollments.show', $enrollment) }}"
                                               class="btn btn-sm btn-outline-primary-custom">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Stats Summary -->
            <div class="row mt-4">
                <div class="col-md-4">
                    <div class="card border-0 bg-warning bg-opacity-10">
                        <div class="card-body text-center">
                            <h3 class="fw-bold text-warning">{{ $enrollments->where('status', 'pending')->count() }}</h3>
                            <p class="text-muted mb-0">En attente</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 bg-success bg-opacity-10">
                        <div class="card-body text-center">
                            <h3 class="fw-bold text-success">{{ $enrollments->where('status', 'approved')->count() }}</h3>
                            <p class="text-muted mb-0">Approuvées</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card border-0 bg-danger bg-opacity-10">
                        <div class="card-body text-center">
                            <h3 class="fw-bold text-danger">{{ $enrollments->where('status', 'rejected')->count() }}</h3>
                            <p class="text-muted mb-0">Rejetées</p>
                        </div>
                    </div>
                </div>
            </div>
            @else
            <div class="text-center py-5">
                <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center mb-4"
                     style="width: 120px; height: 120px;">
                    <i class="bi bi-file-text text-muted" style="font-size: 3rem;"></i>
                </div>
                <h4 class="text-muted mb-3">Aucune inscription</h4>
                <p class="text-muted mb-4">Vous n'avez encore créé aucune inscription scolaire.</p>
                <a href="{{ route('students.index') }}" class="btn btn-primary-custom btn-lg">
                    <i class="bi bi-file-plus me-2"></i>Créer une inscription
                </a>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
