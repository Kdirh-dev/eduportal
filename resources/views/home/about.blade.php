<!-- resources/views/home/about.blade.php -->
@extends('layouts.app')

@section('title', 'À Propos - ÉduConnect Togo')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="text-center mb-5">
                <h1 class="fw-bold text-primary-custom">À Propos d'ÉduConnect Togo</h1>
                <p class="lead text-muted">Notre mission est de révolutionner l'éducation à Lomé</p>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-5">
                    <h3 class="fw-bold text-primary-custom mb-4">Notre Vision</h3>
                    <p class="mb-4">ÉduConnect Togo est né de la volonté de simplifier les démarches administratives pour les parents d'élèves à Lomé. Nous croyons que chaque enfant mérite une éducation de qualité, et chaque parent devrait pouvoir y accéder facilement.</p>

                    <h3 class="fw-bold text-primary-custom mb-4">Ce Que Nous Offrons</h3>
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <ul class="list-unstyled">
                                <li class="mb-2"><i class="bi bi-check-circle-fill text-education-green me-2"></i>Inscriptions en ligne</li>
                                <li class="mb-2"><i class="bi bi-check-circle-fill text-education-green me-2"></i>Gestion des dossiers</li>
                                <li class="mb-2"><i class="bi bi-check-circle-fill text-education-green me-2"></i>Suivi des demandes</li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <ul class="list-unstyled">
                                <li class="mb-2"><i class="bi bi-check-circle-fill text-education-green me-2"></i>Interface intuitive</li>
                                <li class="mb-2"><i class="bi bi-check-circle-fill text-education-green me-2"></i>Sécurité des données</li>
                                <li class="mb-2"><i class="bi bi-check-circle-fill text-education-green me-2"></i>Support dédié</li>
                            </ul>
                        </div>
                    </div>

                    <h3 class="fw-bold text-primary-custom mb-4">Notre Engagement</h3>
                    <p>Nous nous engageons à fournir une plateforme fiable, sécurisée et facile à utiliser pour tous les parents de Lomé. Notre équipe travaille constamment à améliorer nos services pour mieux vous servir.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
