<!-- resources/views/enrollments/show.blade.php -->
@extends('layouts.app')

@section('title', 'Détails de l\'Inscription - ÉduConnect Togo')

@section('content')
<div class="container py-4">
    <div class="row">
        <div class="col-md-8 mx-auto">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-primary-custom text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">
                            <i class="bi bi-card-checklist me-2"></i>Détails de l'Inscription
                        </h4>
                        <span class="badge bg-{{ $enrollment->status === 'approved' ? 'success' : ($enrollment->status === 'rejected' ? 'danger' : 'warning') }}">
                            {{ $enrollment->status === 'pending' ? 'En attente' : ($enrollment->status === 'approved' ? 'Approuvée' : 'Rejetée') }}
                        </span>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Informations de l'élève -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h5 class="text-primary-custom mb-3">
                                <i class="bi bi-person-circle me-2"></i>Informations de l'Élève
                            </h5>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Nom complet:</strong><br>
                            {{ $enrollment->student->first_name }} {{ $enrollment->student->last_name }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Date de naissance:</strong><br>
                            {{ \Carbon\Carbon::parse($enrollment->student->birth_date)->format('d/m/Y') }}</p>
                        </div>
                    </div>

                    <!-- Informations de l'inscription -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h5 class="text-primary-custom mb-3">
                                <i class="bi bi-building me-2"></i>Informations Scolaires
                            </h5>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Niveau demandé:</strong><br>
                            {{ $enrollment->schoolLevel->name }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Année académique:</strong><br>
                            {{ $enrollment->academic_year }}</p>
                        </div>
                    </div>

                    <!-- Documents -->
                    @if(!empty($enrollment->documents))
                    <div class="row mb-4">
                        <div class="col-12">
                            <h5 class="text-primary-custom mb-3">
                                <i class="bi bi-files me-2"></i>Documents Soumis
                            </h5>
                            <div class="list-group">
                                @foreach($enrollment->documents as $index => $document)
                                <div class="list-group-item d-flex justify-content-between align-items-center">
                                    <span>Document {{ $index + 1 }}</span>
                                    <a href="{{ asset('storage/' . $document) }}"
                                       target="_blank"
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-download me-1"></i>Télécharger
                                    </a>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Notes de l'administration -->
                    @if($enrollment->notes)
                    <div class="row">
                        <div class="col-12">
                            <h5 class="text-primary-custom mb-3">
                                <i class="bi bi-chat-left-text me-2"></i>Commentaires de l'Administration
                            </h5>
                            <div class="alert alert-info">
                                {{ $enrollment->notes }}
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Actions -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="d-flex gap-2">
                                <a href="{{ route('enrollments.index') }}" class="btn btn-outline-secondary">
                                    <i class="bi bi-arrow-left me-1"></i>Retour à la liste
                                </a>
                                @if($enrollment->isPending())
                                <button class="btn btn-outline-warning" disabled>
                                    <i class="bi bi-clock me-1"></i>En attente de validation
                                </button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
