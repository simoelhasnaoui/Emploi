@extends('layouts.app')
@section('title', 'Modifier Filière')
@section('content')
<div class="topbar">
    <h1 class="echo-title" data-text="Modifier">
        <span>Modifier</span>
    </h1>
    <a href="{{ route('admin.filieres.index') }}" class="btn btn-outline-primary">
        <i class="bi bi-arrow-left me-2"></i>Retour
    </a>
</div>

<div class="row justify-content-center">
<div class="col-lg-10">
<div class="form-card">
    <div class="mb-5 pb-3 border-bottom">
        <h3 class="text-uppercase" style="font-size: 1.2rem; color: var(--primary); letter-spacing: 1px; font-weight: 700;">Filière : {{ $filiere->nom }}</h3>
        <p class="text-muted" style="font-size: 11px; letter-spacing: 0.1em; text-transform: uppercase;">Mise à jour des paramètres du programme</p>
    </div>

    <form method="POST" action="{{ route('admin.filieres.update', $filiere) }}">
        @csrf @method('PUT')
        <div class="row g-4">
            <div class="col-md-8">
                <div class="field-group">
                    <label class="form-label">Nom de la Filière <span class="text-danger">*</span></label>
                    <input type="text" name="nom" class="form-control @error('nom') is-invalid @enderror"
                        value="{{ old('nom', $filiere->nom) }}" required>
                    @error('nom')<div class="invalid-feedback" style="font-size: 10px; font-weight: 700;">{{ strtoupper($message) }}</div>@enderror
                </div>
            </div>
            <div class="col-md-4">
                <div class="field-group">
                    <label class="form-label">Code d'Identification <span class="text-danger">*</span></label>
                    <input type="text" name="code" class="form-control @error('code') is-invalid @enderror"
                        value="{{ old('code', $filiere->code) }}" required>
                    @error('code')<div class="invalid-feedback" style="font-size: 10px; font-weight: 700;">{{ strtoupper($message) }}</div>@enderror
                </div>
            </div>
            <div class="col-md-4">
                <div class="field-group">
                    <label class="form-label">Niveau d'Étude <span class="text-danger">*</span></label>
                    <select name="niveau" class="form-select @error('niveau') is-invalid @enderror" required>
                        <option value="1" {{ old('niveau', $filiere->niveau)=='1'?'selected':'' }}>1ère année</option>
                        <option value="2" {{ old('niveau', $filiere->niveau)=='2'?'selected':'' }}>2ème année</option>
                    </select>
                </div>
            </div>
            <div class="col-md-8">
                <div class="field-group">
                    <label class="form-label">Option / Spécialisation</label>
                    <input type="text" name="option_name" class="form-control" 
                        value="{{ old('option_name', $filiere->option_name) }}">
                </div>
            </div>

            <div class="col-12 d-flex justify-content-end gap-3 mt-4 pt-4 border-top">
                <a href="{{ route('admin.filieres.index') }}" class="btn btn-outline-primary px-4">Annuler</a>
                <button type="submit" class="btn btn-primary px-5">
                    <i class="bi bi-save me-2"></i>Enregistrer les modifications
                </button>
            </div>
        </div>
    </form>
</div>
</div>
</div>
@endsection
