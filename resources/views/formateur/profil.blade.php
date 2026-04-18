@extends('layouts.app')
@section('title', 'Mon Profil')
@section('content')
<div class="topbar">
    <h1 class="page-title"><i class="bi bi-person-circle me-2 text-primary"></i>Mon Profil</h1>
</div>

<div class="row"><div class="col-lg-6">
<div class="form-card">
    <form method="POST" action="{{ route('formateur.profil.update') }}">
        @csrf @method('PUT')
        
        <div class="mb-4 text-center">
            <div style="width:80px;height:80px;border-radius:50%;background:#e2e8f0;display:flex;align-items:center;justify-content:center;font-size:2.5rem;color:#64748b;margin:0 auto 1rem;">
                <i class="bi bi-person"></i>
            </div>
            <h5 class="fw-600 mb-0">{{ $formateur->prenom }} {{ $formateur->nom }}</h5>
            <div class="text-muted small">Administrateur système de gestion</div>
        </div>

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label text-muted small mb-1">Matricule</label>
                <input type="text" class="form-control" value="{{ $formateur->matricule }}" readonly disabled>
            </div>
            <div class="col-md-6">
                <label class="form-label text-muted small mb-1">Email <span class="badge bg-success bg-opacity-10 text-success rounded-pill ms-1 border border-success border-opacity-25" style="font-size: 0.6rem">Vérifié</span></label>
                <input type="email" class="form-control" value="{{ $formateur->email }}" readonly disabled>
            </div>
            
            <div class="col-md-12 border-top pt-3 mt-4">
                <h6 class="fw-600 mb-3">Informations Modifiables</h6>
            </div>

            <div class="col-md-6">
                <label class="form-label">Téléphone</label>
                <input type="text" name="telephone" class="form-control @error('telephone') is-invalid @enderror" 
                    value="{{ old('telephone', $formateur->telephone) }}">
                @error('telephone')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Spécialité</label>
                <input type="text" name="specialite" class="form-control @error('specialite') is-invalid @enderror" 
                    value="{{ old('specialite', $formateur->specialite) }}">
                @error('specialite')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            
            <div class="col-12 mt-4">
                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-save me-1"></i>Enregistrer les modifications</button>
            </div>
        </div>
    </form>
</div>
</div></div>
@endsection
