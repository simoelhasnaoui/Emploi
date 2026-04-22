@extends('layouts.app')
@section('title', 'Modifier Salle')
@section('content')
<div class="topbar">
    <h1 class="echo-title" data-text="Modifier">
        <span>Modifier</span>
    </h1>
    <a href="{{ route('admin.salles.index') }}" class="btn btn-outline-primary">
        <i class="bi bi-arrow-left me-2"></i>Retour
    </a>
</div>

<div class="row justify-content-center">
<div class="col-lg-10">
<div class="form-card">
    <div class="mb-5 pb-3 border-bottom">
        <h3 class="text-uppercase" style="font-size: 1.2rem; color: var(--primary); letter-spacing: 1px; font-weight: 700;">Salle : {{ $salle->code }}</h3>
        <p class="text-muted" style="font-size: 11px; letter-spacing: 0.1em; text-transform: uppercase;">Mise à jour des paramètres de l'espace</p>
    </div>

    <form method="POST" action="{{ route('admin.salles.update', $salle) }}">
        @csrf @method('PUT')
        <div class="row g-4">
            <div class="col-md-6">
                <div class="field-group">
                    <label class="form-label">Code de la Salle <span class="text-danger">*</span></label>
                    <input type="text" name="code" class="form-control @error('code') is-invalid @enderror"
                        value="{{ old('code', $salle->code) }}" required>
                    @error('code')<div class="invalid-feedback" style="font-size: 10px; font-weight: 700;">{{ strtoupper($message) }}</div>@enderror
                </div>
            </div>
            <div class="col-md-6">
                <div class="field-group">
                    <label class="form-label">Type d'Espace <span class="text-danger">*</span></label>
                    <select name="type" class="form-select @error('type') is-invalid @enderror" required>
                        <option value="SC" {{ old('type', $salle->type)=='SC'?'selected':'' }}>SC — Salle de Cours</option>
                        <option value="SM" {{ old('type', $salle->type)=='SM'?'selected':'' }}>SM — Salle Multimédia</option>
                    </select>
                </div>
            </div>
            <div class="col-12">
                <div class="field-group">
                    <label class="form-label">Capacité (Places) <span class="text-danger">*</span></label>
                    <input type="number" name="capacite" class="form-control @error('capacite') is-invalid @enderror"
                        value="{{ old('capacite', $salle->capacite) }}" min="1" max="200" required>
                </div>
            </div>

            <div class="col-12 d-flex justify-content-end gap-3 mt-4 pt-4 border-top">
                <a href="{{ route('admin.salles.index') }}" class="btn btn-outline-primary px-4">Annuler</a>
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
