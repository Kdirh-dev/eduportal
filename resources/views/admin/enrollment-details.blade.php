<!-- resources/views/admin/enrollment-details.blade.php -->
@extends('layouts.app')

@section('title', 'Détails Inscription - ÉduConnect Togo')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="d-flex align-items-center">
            <a href="{{ route('admin.enrollments') }}" class="btn btn-outline-secondary btn-sm me-3">
                <i class="bi bi-arrow-left"></i>
            </a>
            <h2 class="fw-bold text-primary-custom mb-0">Détails de l'Inscription</h2>
        </div>
        @if($enrollment->status == 'pending')
        <div class="dropdown">
            <button class="btn btn-primary-custom dropdown-toggle" type="button" data-bs-toggle="dropdown">
                <i class="bi bi-gear me-2"></i>Actions
            </button>
            <ul class="dropdown-menu">
                <li>
                    <a class="dropdown-item" href="#" onclick="updateStatus('approved')">
                        <i class="bi bi-check-circle text-success me-2"></i>Approuver l'inscription
                    </a>
                </li>
                <li>
                    <a class="dropdown-item" href="#" onclick="updateStatus('rejected')">
                        <i class="bi bi-x-circle text-danger me-2"></i>Rejeter l'inscription
                    </a>
                </li>
            </ul>
        </div>
        @endif
    </div>

    <div class="row">
        <!-- Student Information -->
        <div class="col-md-6">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0">
                        <i class="bi bi-person me-2"></i>Informations de l'Élève
                    </h5>
                    <span class="badge
                        @if($enrollment->status == 'pending') bg-warning
                        @elseif($enrollment->status == 'approved') bg-success
                        @else bg-danger
                        @endif">
                        {{ $enrollment->status == 'pending' ? 'En attente' :
                           ($enrollment->status == 'approved' ? 'Approuvée' : 'Rejetée') }}
                    </span>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 text-center mb-3">
                            @if($enrollment->student->photo)
                                <img src="{{ asset('storage/' . $enrollment->student->photo) }}"
                                     class="rounded-circle border"
                                     style="width: 120px; height: 120px; object-fit: cover;">
                            @else
                                <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center"
                                     style="width: 120px; height: 120px;">
                                    <i class="bi bi-person text-primary-custom" style="font-size: 2.5rem;"></i>
                                </div>
                            @endif
                        </div>
                        <div class="col-md-8">
                            <h5 class="fw-bold">{{ $enrollment->student->full_name }}</h5>
                            <div class="student-info">
                                <div class="d-flex justify-content-between border-bottom py-2">
                                    <span class="text-muted">Date de naissance:</span>
                                    <span class="fw-medium">{{ $enrollment->student->birth_date->format('d/m/Y') }} ({{ $enrollment->student->age }} ans)</span>
                                </div>
                                <div class="d-flex justify-content-between border-bottom py-2">
                                    <span class="text-muted">Lieu de naissance:</span>
                                    <span class="fw-medium">{{ $enrollment->student->birth_place }}</span>
                                </div>
                                <div class="d-flex justify-content-between border-bottom py-2">
                                    <span class="text-muted">Sexe:</span>
                                    <span class="fw-medium">{{ $enrollment->student->gender == 'male' ? 'Garçon' : 'Fille' }}</span>
                                </div>
                                <div class="d-flex justify-content-between border-bottom py-2">
                                    <span class="text-muted">Nationalité:</span>
                                    <span class="fw-medium">{{ $enrollment->student->nationality }}</span>
                                </div>
                                @if($enrollment->student->previous_school)
                                <div class="d-flex justify-content-between py-2">
                                    <span class="text-muted">École précédente:</span>
                                    <span class="fw-medium">{{ $enrollment->student->previous_school }}</span>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Parent Information -->
        <div class="col-md-6">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0">
                    <h5 class="fw-bold mb-0">
                        <i class="bi bi-person-badge me-2"></i>Informations du Parent
                    </h5>
                </div>
                <div class="card-body">
                    <div class="parent-info">
                        <div class="d-flex justify-content-between border-bottom py-2">
                            <span class="text-muted">Nom complet:</span>
                            <span class="fw-medium">{{ $enrollment->student->parent->user->name }}</span>
                        </div>
                        <div class="d-flex justify-content-between border-bottom py-2">
                            <span class="text-muted">Email:</span>
                            <span class="fw-medium">{{ $enrollment->student->parent->user->email }}</span>
                        </div>
                        <div class="d-flex justify-content-between border-bottom py-2">
                            <span class="text-muted">Téléphone:</span>
                            <span class="fw-medium">{{ $enrollment->student->parent->phone }}</span>
                        </div>
                        <div class="d-flex justify-content-between border-bottom py-2">
                            <span class="text-muted">Lien de parenté:</span>
                            <span class="fw-medium">{{ $enrollment->student->parent->relationship }}</span>
                        </div>
                        <div class="d-flex justify-content-between py-2">
                            <span class="text-muted">Adresse:</span>
                            <span class="fw-medium text-end">{{ $enrollment->student->parent->address }}, {{ $enrollment->student->parent->city }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Enrollment Details -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0">
                    <h5 class="fw-bold mb-0">
                        <i class="bi bi-file-text me-2"></i>Détails de l'Inscription
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="info-card text-center p-4 border rounded">
                                <i class="bi bi-book display-6 text-primary-custom mb-3"></i>
                                <h5 class="fw-bold">{{ $enrollment->schoolLevel->name }}</h5>
                                <p class="text-muted mb-0">Niveau scolaire</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="info-card text-center p-4 border rounded">
                                <i class="bi bi-calendar display-6 text-education-green mb-3"></i>
                                <h5 class="fw-bold">{{ $enrollment->academic_year }}</h5>
                                <p class="text-muted mb-0">Année scolaire</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="info-card text-center p-4 border rounded">
                                <i class="bi bi-clock display-6 text-warning mb-3"></i>
                                <h5 class="fw-bold">{{ $enrollment->created_at->format('d/m/Y') }}</h5>
                                <p class="text-muted mb-0">Date de soumission</p>
                            </div>
                        </div>
                    </div>

                    <!-- Documents -->
                    @if($enrollment->documents && count($enrollment->documents) > 0)
                    <div class="mt-4">
                        <h6 class="fw-bold mb-3">
                            <i class="bi bi-files me-2"></i>Documents Fournis
                        </h6>
                        <div class="row">
                            @foreach($enrollment->documents as $document)
                            <div class="col-md-4 mb-3">
                                <div class="card document-card">
                                    <div class="card-body text-center">
                                        <i class="bi bi-file-earmark-pdf display-4 text-danger mb-2"></i>
                                        <h6 class="fw-bold">{{ basename($document) }}</h6>
                                        <a href="{{ asset('storage/' . $document) }}"
                                           target="_blank"
                                           class="btn btn-sm btn-outline-primary-custom">
                                            <i class="bi bi-download me-1"></i>Télécharger
                                        </a>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endif

                    <!-- Admin Notes -->
                    @if($enrollment->notes)
                    <div class="mt-4">
                        <h6 class="fw-bold mb-3">
                            <i class="bi bi-chat-left-text me-2"></i>Notes de l'Administration
                        </h6>
                        <div class="alert alert-info">
                            {{ $enrollment->notes }}
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Status Update Modal -->
<div class="modal fade" id="statusModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Mettre à jour le statut</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="statusForm" method="POST" action="{{ route('admin.enrollments.status', $enrollment) }}">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <input type="hidden" name="status" id="modalStatus">
                    <div class="mb-3">
                        <label for="notes" class="form-label">Notes (optionnel)</label>
                        <textarea class="form-control" id="notes" name="notes" rows="4"
                                  placeholder="Ajoutez des notes pour le parent...">{{ old('notes', $enrollment->notes) }}</textarea>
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
function updateStatus(status) {
    document.getElementById('modalStatus').value = status;
    const modal = new bootstrap.Modal(document.getElementById('statusModal'));
    modal.show();
}
</script>

<style>
.document-card {
    transition: transform 0.2s ease;
    border: 1px solid #e9ecef;
}
.document-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}
.info-card {
    transition: all 0.3s ease;
}
.info-card:hover {
    background-color: #f8f9fa;
    border-color: var(--primary-blue);
}
</style>
@endsection
