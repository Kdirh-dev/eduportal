<!-- resources/views/admin/enrollments.blade.php -->
@extends('layouts.app')

@section('title', 'Gestion des Inscriptions - ÉduConnect Togo')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-primary-custom">
            <i class="bi bi-file-text me-2"></i>Gestion des Inscriptions
        </h2>
        <div class="dropdown">
            <button class="btn btn-outline-primary-custom dropdown-toggle" type="button" data-bs-toggle="dropdown">
                <i class="bi bi-filter me-2"></i>
                @if($status == 'pending') En attente
                @elseif($status == 'approved') Approuvées
                @elseif($status == 'rejected') Rejetées
                @else Toutes les inscriptions
                @endif
            </button>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="{{ route('admin.enrollments') }}">Toutes les inscriptions</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item" href="{{ route('admin.enrollments') }}?status=pending">En attente</a></li>
                <li><a class="dropdown-item" href="{{ route('admin.enrollments') }}?status=approved">Approuvées</a></li>
                <li><a class="dropdown-item" href="{{ route('admin.enrollments') }}?status=rejected">Rejetées</a></li>
            </ul>
        </div>
    </div>

    @if($enrollments->count() > 0)
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="border-0">Élève</th>
                            <th class="border-0">Parent</th>
                            <th class="border-0">Niveau</th>
                            <th class="border-0">Année Scolaire</th>
                            <th class="border-0">Date Soumission</th>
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
                                <small class="text-muted">{{ $enrollment->student->parent->user->name }}</small>
                                <br>
                                <small class="text-muted">{{ $enrollment->student->parent->phone }}</small>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark">{{ $enrollment->schoolLevel->name }}</span>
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
    <div class="d-flex justify-content-end gap-1">
        <!-- Voir -->
        <a href="{{ route('admin.enrollments.show', $enrollment) }}"
           class="btn btn-sm btn-outline-primary" title="Voir">
            <i class="bi bi-eye"></i>
        </a>

        <!-- Éditer -->
        <a href="{{ route('admin.enrollments.edit', $enrollment) }}"
           class="btn btn-sm btn-outline-warning" title="Éditer">
            <i class="bi bi-pencil"></i>
        </a>

        @if($enrollment->status == 'pending')
        <!-- Statut rapide -->
        <div class="dropdown">
            <button class="btn btn-sm btn-outline-success dropdown-toggle"
                    type="button" data-bs-toggle="dropdown" title="Statut">
                <i class="bi bi-gear"></i>
            </button>
            <ul class="dropdown-menu">
                <li>
                    <a class="dropdown-item" href="#"
                       onclick="updateStatus({{ $enrollment->id }}, 'approved')">
                        <i class="bi bi-check-circle text-success me-2"></i>Approuver
                    </a>
                </li>
                <li>
                    <a class="dropdown-item" href="#"
                       onclick="updateStatus({{ $enrollment->id }}, 'rejected')">
                        <i class="bi bi-x-circle text-danger me-2"></i>Rejeter
                    </a>
                </li>
            </ul>
        </div>
        @endif
    </div>
</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Status Summary -->
    <div class="row mt-4">
        <div class="col-md-3">
            <div class="card border-0 bg-primary bg-opacity-10">
                <div class="card-body text-center">
                    <h3 class="fw-bold text-primary">{{ $enrollments->count() }}</h3>
                    <p class="text-muted mb-0">Total</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 bg-warning bg-opacity-10">
                <div class="card-body text-center">
                    <h3 class="fw-bold text-warning">{{ $enrollments->where('status', 'pending')->count() }}</h3>
                    <p class="text-muted mb-0">En attente</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 bg-success bg-opacity-10">
                <div class="card-body text-center">
                    <h3 class="fw-bold text-success">{{ $enrollments->where('status', 'approved')->count() }}</h3>
                    <p class="text-muted mb-0">Approuvées</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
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
        <h4 class="text-muted mb-3">
            @if($status == 'pending')
                Aucune inscription en attente
            @elseif($status == 'approved')
                Aucune inscription approuvée
            @elseif($status == 'rejected')
                Aucune inscription rejetée
            @else
                Aucune inscription
            @endif
        </h4>
        <p class="text-muted mb-4">
            @if($status != 'all')
                <a href="{{ route('admin.enrollments') }}" class="btn btn-outline-primary-custom">
                    Voir toutes les inscriptions
                </a>
            @endif
        </p>
    </div>
    @endif
</div>

<!-- Status Update Modal -->
<div class="modal fade" id="statusModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Mettre à jour le statut</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="statusForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <input type="hidden" name="status" id="modalStatus">
                    <div class="mb-3">
                        <label for="notes" class="form-label">Notes (optionnel)</label>
                        <textarea class="form-control" id="notes" name="notes" rows="3"
                                  placeholder="Ajoutez des notes pour le parent..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary-custom">Confirmer</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function updateStatus(enrollmentId, status) {
    const form = document.getElementById('statusForm');
    form.action = `/admin/enrollments/${enrollmentId}/status`;
    document.getElementById('modalStatus').value = status;

    const modal = new bootstrap.Modal(document.getElementById('statusModal'));
    modal.show();
}
</script>
@endsection
