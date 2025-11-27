<!-- resources/views/home/contact.blade.php -->
@extends('layouts.app')

@section('title', 'Contact - ÉduConnect Togo')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="text-center mb-5">
                <h1 class="fw-bold text-primary-custom">Contactez-Nous</h1>
                <p class="lead text-muted">Nous sommes là pour vous aider</p>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-body p-5">
                    <form action="{{ route('contact.submit') }}" method="POST">
                        @csrf

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label">Nom complet</label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror"
                                       id="name" name="name" value="{{ old('name') }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror"
                                       id="email" name="email" value="{{ old('email') }}" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="subject" class="form-label">Sujet</label>
                            <input type="text" class="form-control @error('subject') is-invalid @enderror"
                                   id="subject" name="subject" value="{{ old('subject') }}" required>
                            @error('subject')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="message" class="form-label">Message</label>
                            <textarea class="form-control @error('message') is-invalid @enderror"
                                      id="message" name="message" rows="5" required>{{ old('message') }}</textarea>
                            @error('message')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="text-center">
                            <button type="submit" class="btn btn-primary-custom btn-lg">
                                <i class="bi bi-send me-2"></i>Envoyer le message
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="row mt-5">
                <div class="col-md-4 text-center">
                    <div class="bg-primary-custom rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                        <i class="bi bi-geo-alt text-white"></i>
                    </div>
                    <h5>Adresse</h5>
                    <p class="text-muted">Lomé, Togo</p>
                </div>
                <div class="col-md-4 text-center">
                    <div class="bg-education-green rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                        <i class="bi bi-envelope text-white"></i>
                    </div>
                    <h5>Email</h5>
                    <p class="text-muted">contact@educonnect-togo.tg</p>
                </div>
                <div class="col-md-4 text-center">
                    <div class="bg-energy-orange rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                        style="width: 60px; height: 60px; background-color: #EA580C !important;">
                        <i class="bi bi-telephone text-white fs-5"></i>
                    </div>
                    <h5 class="fw-semibold">Téléphone</h5>
                    <p class="text-muted mb-0">+228 XX XX XX XX</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
