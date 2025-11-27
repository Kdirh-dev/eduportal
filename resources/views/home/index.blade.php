<!-- resources/views/home/index.blade.php -->
@extends('layouts.app')

@section('title', 'Accueil - ÉduConnect Togo')

@section('content')
<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold mb-4">Bienvenue sur ÉduConnect Togo</h1>
                <p class="lead mb-4">Simplifiez l'inscription scolaire de vos enfants à Lomé. Une plateforme intuitive pour gérer toutes les démarches en ligne.</p>
                @guest
                <div class="d-flex gap-3">
                    <a href="{{ route('register.parent') }}" class="btn btn-light btn-lg">
                        <i class="bi bi-person-plus me-2"></i>Commencer
                    </a>
                    <a href="{{ route('about') }}" class="btn btn-outline-light btn-lg">
                        En savoir plus
                    </a>
                </div>
                @endguest
                @auth
                <div class="d-flex gap-3">
                    <a href="{{ route('dashboard') }}" class="btn btn-light btn-lg">
                        <i class="bi bi-speedometer2 me-2"></i>Tableau de Bord
                    </a>
                </div>
                @endauth
            </div>
            <div class="col-lg-6 text-center">
                <i class="bi bi-mortarboard" style="font-size: 12rem; opacity: 0.8;"></i>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold text-primary-custom">Pourquoi choisir ÉduConnect ?</h2>
            <p class="text-muted">Une solution complète pour l'éducation de vos enfants</p>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card card-hover h-100 border-0 shadow-sm">
                    <div class="card-body text-center p-4">
                        <div class="bg-primary-custom rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                            <i class="bi bi-clock text-white" style="font-size: 2rem;"></i>
                        </div>
                        <h5 class="fw-bold">Gain de Temps</h5>
                        <p class="text-muted">Inscrivez vos enfants en quelques clics, sans déplacement ni attente.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card card-hover h-100 border-0 shadow-sm">
                    <div class="card-body text-center p-4">
                        <div class="bg-education-green rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                            <i class="bi bi-check-circle text-white" style="font-size: 2rem;"></i>
                        </div>
                        <h5 class="fw-bold">Suivi en Temps Réel</h5>
                        <p class="text-muted">Suivez l'état de vos inscriptions et recevez des notifications.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card card-hover h-100 border-0 shadow-sm">
                    <div class="card-body text-center p-4">
                        <div class="bg-energy-orange rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px; background-color: #e6ea0c !important;">
                            <i class="bi bi-shield-check text-white" style="font-size: 2rem;"></i>
                        </div>
                        <h5 class="fw-bold">Sécurisé et Fiable</h5>
                        <p class="text-muted">Vos données sont protégées et sécurisées.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Levels Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold text-primary-custom">Niveaux Scolaires Disponibles</h2>
            <p class="text-muted">De la maternelle au lycée</p>
        </div>

        <div class="row g-4">
            <div class="col-md-3 col-6">
                <div class="text-center">
                    <div class="bg-warning rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 100px; height: 100px;">
                        <i class="bi bi-emoji-smile text-white" style="font-size: 2.5rem;"></i>
                    </div>
                    <h5>Maternelle</h5>
                </div>
            </div>

            <div class="col-md-3 col-6">
                <div class="text-center">
                    <div class="bg-success rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 100px; height: 100px;">
                        <i class="bi bi-book text-white" style="font-size: 2.5rem;"></i>
                    </div>
                    <h5>Primaire</h5>
                </div>
            </div>

            <div class="col-md-3 col-6">
                <div class="text-center">
                    <div class="bg-info rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 100px; height: 100px;">
                        <i class="bi bi-pencil text-white" style="font-size: 2.5rem;"></i>
                    </div>
                    <h5>Collège</h5>
                </div>
            </div>

            <div class="col-md-3 col-6">
                <div class="text-center">
                    <div class="bg-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 100px; height: 100px;">
                        <i class="bi bi-award text-white" style="font-size: 2.5rem;"></i>
                    </div>
                    <h5>Lycée</h5>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
