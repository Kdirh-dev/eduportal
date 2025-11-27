<!-- resources/views/admin/dashboard.blade.php -->
@extends('layouts.app')

@section('title', 'Tableau de Bord Admin - ÉduConnect Togo')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-primary-custom">
            <i class="bi bi-speedometer2 me-2"></i>Tableau de Bord Administrateur
        </h2>
        <div class="dropdown">
            <button class="btn btn-outline-primary-custom dropdown-toggle" type="button" data-bs-toggle="dropdown">
                <i class="bi bi-person-gear me-2"></i>Administration
            </button>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="{{ route('admin.enrollments') }}">Gérer les inscriptions</a></li>
            </ul>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-5">
        <div class="col-md-3">
            <div class="card stat-card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="bg-primary-custom rounded p-3 me-3">
                            <i class="bi bi-file-text text-white" style="font-size: 1.5rem;"></i>
                        </div>
                        <div>
                            <h4 class="fw-bold mb-0">{{ $stats['total_enrollments'] }}</h4>
                            <p class="text-muted mb-0">Total inscriptions</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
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

        <div class="col-md-3">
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

        <div class="col-md-3">
            <div class="card stat-card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="bg-info rounded p-3 me-3">
                            <i class="bi bi-people text-white" style="font-size: 1.5rem;"></i>
                        </div>
                        <div>
                            <h4 class="fw-bold mb-0">{{ $stats['total_students'] }}</h4>
                            <p class="text-muted mb-0">Élèves inscrits</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Recent Enrollments -->
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0">Dernières Inscriptions</h5>
                    <a href="{{ route('admin.enrollments') }}" class="btn btn-sm btn-outline-primary-custom">
                        Voir toutes
                    </a>
                </div>
                <div class="card-body">
                    @if($recentEnrollments->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="border-0">Élève</th>
                                    <th class="border-0">Parent</th>
                                    <th class="border-0">Niveau</th>
                                    <th class="border-0">Statut</th>
                                    <th class="border-0 text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentEnrollments as $enrollment)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-light rounded-circle d-flex align-items-center justify-content-center me-3"
                                                 style="width: 35px; height: 35px;">
                                                <i class="bi bi-person text-primary-custom"></i>
                                            </div>
                                            <div>
                                                <h6 class="fw-bold mb-0 small">{{ $enrollment->student->full_name }}</h6>
                                                <small class="text-muted">{{ $enrollment->student->age }} ans</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <small class="text-muted">{{ $enrollment->student->parent->user->name }}</small>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark">{{ $enrollment->schoolLevel->name }}</span>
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
                                        <a href="{{ route('admin.enrollments.show', $enrollment) }}"
                                           class="btn btn-sm btn-outline-primary-custom">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <div class="text-center py-4">
                        <i class="bi bi-file-text display-1 text-muted"></i>
                        <p class="text-muted mt-3">Aucune inscription récente</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0">
                    <h5 class="fw-bold mb-0">Actions Rapides</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('admin.enrollments') }}?status=pending"
                           class="btn btn-warning text-white text-start">
                            <i class="bi bi-clock me-2"></i>
                            <div>
                                <strong>Inscriptions en attente</strong>
                                <br>
                                <small>{{ $stats['pending_enrollments'] }} demande(s) à traiter</small>
                            </div>
                        </a>

                        <a href="{{ route('admin.enrollments') }}"
                           class="btn btn-outline-primary-custom text-start">
                            <i class="bi bi-list-ul me-2"></i>
                            <div>
                                <strong>Toutes les inscriptions</strong>
                                <br>
                                <small>Voir l'ensemble des demandes</small>
                            </div>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Stats Summary -->
            <div class="card border-0 shadow-sm mt-4">
                <div class="card-header bg-white border-0">
                    <h5 class="fw-bold mb-0">Aperçu Statistique</h5>
                </div>
                <div class="card-body">
                    <div class="stats-summary">
                        <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                            <span class="text-muted">Parents inscrits:</span>
                            <span class="fw-bold">{{ $stats['total_parents'] }}</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                            <span class="text-muted">Élèves enregistrés:</span>
                            <span class="fw-bold">{{ $stats['total_students'] }}</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                            <span class="text-muted">Taux d'approbation:</span>
                            <span class="fw-bold text-success">
                                @if($stats['total_enrollments'] > 0)
                                    {{ round(($stats['approved_enrollments'] / $stats['total_enrollments']) * 100, 1) }}%
                                @else
                                    0%
                                @endif
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
