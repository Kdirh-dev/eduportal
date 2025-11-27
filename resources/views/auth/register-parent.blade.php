<!-- resources/views/auth/register-parent.blade.php -->
@extends('layouts.app')

@section('title', 'Inscription Parent - ÉduConnect Togo')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-5">
                    <div class="text-center mb-4">
                        <h2 class="fw-bold text-primary-custom">Inscription Parent</h2>
                        <p class="text-muted">Créez votre compte pour gérer les inscriptions de vos enfants</p>
                    </div>

                    <form action="{{ route('register.parent') }}" method="POST">
                        @csrf

                        <div class="row">
                            <!-- Nom complet -->
                            <div class="col-md-12 mb-3">
                                <label for="name" class="form-label">Nom complet <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror"
                                       id="name" name="name" value="{{ old('name') }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <!-- Email -->
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror"
                                       id="email" name="email" value="{{ old('email') }}" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Téléphone -->
                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label">Téléphone <span class="text-danger">*</span></label>
                                <input type="tel" class="form-control @error('phone') is-invalid @enderror"
                                       id="phone" name="phone" value="{{ old('phone') }}" required>
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <!-- Mot de passe -->
                            <div class="col-md-6 mb-3">
                                <label for="password" class="form-label">Mot de passe <span class="text-danger">*</span></label>
                                <input type="password" class="form-control @error('password') is-invalid @enderror"
                                       id="password" name="password" required>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Confirmation mot de passe -->
                            <div class="col-md-6 mb-3">
                                <label for="password_confirmation" class="form-label">Confirmer le mot de passe <span class="text-danger">*</span></label>
                                <input type="password" class="form-control"
                                       id="password_confirmation" name="password_confirmation" required>
                            </div>
                        </div>

                        <!-- Adresse -->
                        <div class="mb-3">
                            <label for="address" class="form-label">Adresse <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('address') is-invalid @enderror"
                                      id="address" name="address" rows="2" required>{{ old('address') }}</textarea>
                            @error('address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Lien de parenté -->
                        <div class="mb-4">
                            <label for="relationship" class="form-label">Lien de parenté <span class="text-danger">*</span></label>
                            <select class="form-select @error('relationship') is-invalid @enderror"
                                    id="relationship" name="relationship" required>
                                <option value="">Sélectionnez votre lien...</option>
                                <option value="father" {{ old('relationship') == 'father' ? 'selected' : '' }}>Père</option>
                                <option value="mother" {{ old('relationship') == 'mother' ? 'selected' : '' }}>Mère</option>
                                <option value="guardian" {{ old('relationship') == 'guardian' ? 'selected' : '' }}>Tuteur</option>
                                <option value="other" {{ old('relationship') == 'other' ? 'selected' : '' }}>Autre</option>
                            </select>
                            @error('relationship')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary-custom w-100 py-2 mb-3">
                            <i class="bi bi-person-plus me-2"></i>Créer mon compte
                        </button>

                        <div class="text-center">
                            <p class="text-muted mb-0">
                                Déjà un compte ?
                                <a href="{{ route('login') }}" class="text-primary-custom text-decoration-none">Connectez-vous ici</a>
                            </p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
