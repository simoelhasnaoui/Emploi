@extends('layouts.app')
@section('title', 'Nouveau Formateur')
@section('content')
<div class="topbar">
    <h1 class="page-title"><i class="bi bi-plus-circle me-2 text-primary"></i>Nouveau Formateur</h1>
    <a href="{{ route('admin.formateurs.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Retour</a>
</div>
<div class="row justify-content-center"><div class="col-lg-7">
<div class="form-card">
    <form method="POST" action="{{ route('admin.formateurs.store') }}">
        @csrf
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Prénom <span class="text-danger">*</span></label>
                <input type="text" name="prenom" class="form-control @error('prenom') is-invalid @enderror"
                    value="{{ old('prenom') }}" required>
                @error('prenom')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Nom <span class="text-danger">*</span></label>
                <input type="text" name="nom" class="form-control @error('nom') is-invalid @enderror"
                    value="{{ old('nom') }}" required>
                @error('nom')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label class="form-label">Matricule <span class="text-danger">*</span></label>
                <input type="text" name="matricule" class="form-control @error('matricule') is-invalid @enderror"
                    value="{{ old('matricule') }}" placeholder="F011" required>
                @error('matricule')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-8">
                <label class="form-label">Email <span class="text-danger">*</span></label>
                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                    value="{{ old('email') }}" required>
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Téléphone</label>
                <input type="text" name="telephone" class="form-control" value="{{ old('telephone') }}">
            </div>
            <div class="col-md-6">
                <label class="form-label">Spécialité</label>
                <input type="text" name="specialite" class="form-control" value="{{ old('specialite') }}"
                    placeholder="Ex: Développement Web">
            </div>
            <div class="col-12 text-muted" style="font-size:.8rem;">
                <i class="bi bi-info-circle me-1"></i>Un compte utilisateur sera automatiquement créé avec le mot de passe <strong>password</strong>.
            </div>
            <div class="col-12 d-flex justify-content-end gap-2">
                <a href="{{ route('admin.formateurs.index') }}" class="btn btn-outline-secondary">Annuler</a>
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-circle me-1"></i>Créer</button>
            </div>
        </div>
    </form>
</div>
</div></div>
@endsection
