@extends('layouts.app')
@section('title', 'Mon Profil')
@section('content')
<div class="topbar">
    <h1 class="echo-title" data-text="Profil">
        <span>Profil</span>
    </h1>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="form-card">
            <form method="POST" action="{{ route('formateur.profil.update') }}">
                @csrf @method('PUT')
                
                <div class="d-flex align-items-center gap-4 mb-5 pb-4 border-bottom">
                    <div style="width:80px; height:80px; background: var(--text-color); display:flex; align-items:center; justify-content:center; font-size:2.5rem; color:#fff;">
                        <i class="bi bi-person"></i>
                    </div>
                    <div>
                        <h2 class="mb-1 text-uppercase fw-700" style="font-family: 'Clash Display', sans-serif; font-size: 1.8rem; letter-spacing: -0.02em; color: var(--primary);">{{ $formateur->prenom }} {{ $formateur->nom }}</h2>
                        <div class="text-uppercase fw-700 text-muted" style="font-size: 10px; letter-spacing: 2px;">Compte Formateur Certifié</div>
                    </div>
                </div>

                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="field-group">
                            <label class="form-label">Identifiant Unique (Matricule)</label>
                            <input type="text" class="form-control" value="{{ $formateur->matricule }}" readonly disabled style="background: var(--bg-color); border-color: transparent; font-weight: 700; color: var(--primary);">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="field-group">
                            <label class="form-label">Email Professionnel</label>
                            <div class="position-relative">
                                <input type="email" class="form-control" value="{{ $formateur->email }}" readonly disabled style="background: var(--bg-color); border-color: transparent;">
                                <span class="badge position-absolute top-50 end-0 translate-middle-y me-3" style="background: rgba(16, 185, 129, 0.1); color: #10b981; border: 1px solid #10b981; border-radius: 0; font-size: 8px; text-transform: uppercase;">VÉRIFIÉ</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-12 mt-5">
                        <h3 class="text-uppercase" style="font-size: 1rem; color: var(--primary); letter-spacing: 1px; font-weight: 700; margin-bottom: 2rem;">Paramètres de Profil</h3>
                    </div>

                    <div class="col-md-6">
                        <div class="field-group">
                            <label class="form-label">Numéro de Contact</label>
                            <input type="text" name="telephone" class="form-control @error('telephone') is-invalid @enderror" 
                                value="{{ old('telephone', $formateur->telephone) }}" placeholder="+212 ...">
                            @error('telephone')<div class="invalid-feedback" style="font-size: 10px; font-weight: 700;">{{ strtoupper($message) }}</div>@enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="field-group">
                            <label class="form-label">Spécialité & Domaine</label>
                            <input type="text" name="specialite" class="form-control @error('specialite') is-invalid @enderror" 
                                value="{{ old('specialite', $formateur->specialite) }}" placeholder="Ex: Développement Digital">
                            @error('specialite')<div class="invalid-feedback" style="font-size: 10px; font-weight: 700;">{{ strtoupper($message) }}</div>@enderror
                        </div>
                    </div>
                    
                    <div class="col-12 mt-5 pt-4 border-top">
                        <button type="submit" class="btn btn-primary px-5 py-3">
                            <i class="bi bi-save me-2"></i>Mettre à jour le Profil
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
