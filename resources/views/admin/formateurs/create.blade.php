@extends('layouts.app')
@section('title', 'Nouveau Formateur')
@section('content')
<div class="topbar">
    <h1 class="echo-title" data-text="Ajouter">
        <span>Ajouter</span>
    </h1>
    <a href="{{ route('admin.formateurs.index') }}" class="btn btn-outline-primary">
        <i class="bi bi-arrow-left me-2"></i>Retour
    </a>
</div>

<div class="row justify-content-center">
<div class="col-lg-10">
<div class="form-card">
    <div class="mb-5 pb-3 border-bottom">
        <h3 class="text-uppercase" style="font-size: 1.2rem; color: var(--primary); letter-spacing: 1px; font-weight: 700;">Nouveau Formateur</h3>
        <p class="text-muted" style="font-size: 11px; letter-spacing: 0.1em; text-transform: uppercase;">Enregistrement d'un nouveau membre du corps pédagogique</p>
        <p class="small mt-2 mb-0" style="color: var(--primary); letter-spacing: 0.03em;">Un mot de passe aléatoire sera généré ; vous le verrez une fois après l’enregistrement pour le communiquer au formateur.</p>
    </div>

    <form method="POST" action="{{ route('admin.formateurs.store') }}">
        @csrf
        <div class="row g-4">
            <div class="col-md-6">
                <div class="field-group">
                    <label class="form-label">Prénom <span class="text-danger">*</span></label>
                    <input type="text" name="prenom" class="form-control @error('prenom') is-invalid @enderror"
                        value="{{ old('prenom') }}" required>
                    @error('prenom')<div class="invalid-feedback" style="font-size: 10px; font-weight: 700;">{{ strtoupper($message) }}</div>@enderror
                </div>
            </div>
            <div class="col-md-6">
                <div class="field-group">
                    <label class="form-label">Nom <span class="text-danger">*</span></label>
                    <input type="text" name="nom" class="form-control @error('nom') is-invalid @enderror"
                        value="{{ old('nom') }}" required>
                    @error('nom')<div class="invalid-feedback" style="font-size: 10px; font-weight: 700;">{{ strtoupper($message) }}</div>@enderror
                </div>
            </div>
            <div class="col-md-4">
                <div class="field-group">
                    <label class="form-label">Matricule <span class="text-danger">*</span></label>
                    <input type="text" name="matricule" class="form-control @error('matricule') is-invalid @enderror"
                        value="{{ old('matricule') }}" placeholder="F011" required>
                    @error('matricule')<div class="invalid-feedback" style="font-size: 10px; font-weight: 700;">{{ strtoupper($message) }}</div>@enderror
                </div>
            </div>
            <div class="col-md-8">
                <div class="field-group">
                    <label class="form-label">Email Professionnel <span class="text-danger">*</span></label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                        value="{{ old('email') }}" required>
                    @error('email')<div class="invalid-feedback" style="font-size: 10px; font-weight: 700;">{{ strtoupper($message) }}</div>@enderror
                </div>
            </div>
            <div class="col-md-6">
                <div class="field-group">
                    <label class="form-label">Téléphone</label>
                    <input type="text" name="telephone" class="form-control" value="{{ old('telephone') }}" placeholder="06 ...">
                </div>
            </div>
            <div class="col-md-6">
                <div class="field-group">
                    <label class="form-label">Spécialité <span class="text-danger">*</span></label>
                    <select name="specialite" class="form-select @error('specialite') is-invalid @enderror" required>
                        <option value="">— Sélectionner une spécialité —</option>
                        @php
                            $specialites = [
                                'Développement Digital', 
                                'Digital Design', 
                                'Infrastructure Digitale', 
                                'Intelligence Artificielle',
                                'Langue Française',
                                'Langue Anglaise',
                                'Langue Arabe',
                                'PIE',
                                'Soft Skills'
                            ];
                        @endphp
                        @foreach($specialites as $spec)
                            <option value="{{ $spec }}" {{ old('specialite') == $spec ? 'selected' : '' }}>{{ $spec }}</option>
                        @endforeach
                    </select>
                    @error('specialite')<div class="invalid-feedback" style="font-size: 10px; font-weight: 700;">{{ strtoupper($message) }}</div>@enderror
                </div>
            </div>
            
            <div class="col-12 mt-3">
                <div class="alert alert-info" style="background: rgba(52, 159, 186, 0.05); border: 1px solid rgba(52, 159, 186, 0.2); border-radius: 0; color: var(--primary); font-size: 11px; letter-spacing: 0.05em; text-transform: uppercase; font-weight: 700;">
                    <i class="bi bi-info-circle me-2"></i>Un compte utilisateur sera créé automatiquement. (MDP par défaut: password)
                </div>
            </div>

            <div class="col-12 d-flex justify-content-end gap-3 mt-4 pt-4 border-top">
                <a href="{{ route('admin.formateurs.index') }}" class="btn btn-outline-primary px-4">Annuler</a>
                <button type="submit" class="btn btn-primary px-5">
                    <i class="bi bi-check-square me-2"></i>Créer le Formateur
                </button>
            </div>
        </div>
    </form>
</div>
</div>
</div>
@endsection
