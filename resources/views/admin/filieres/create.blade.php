@extends('layouts.app')
@section('title', 'Nouvelle Filière')
@section('content')
<div class="topbar">
    <h1 class="page-title"><i class="bi bi-plus-circle me-2 text-primary"></i>Nouvelle Filière</h1>
    <a href="{{ route('admin.filieres.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Retour</a>
</div>
<div class="row justify-content-center"><div class="col-lg-6">
<div class="form-card">
    <form method="POST" action="{{ route('admin.filieres.store') }}">
        @csrf
        <div class="row g-3">
            <div class="col-md-8">
                <label class="form-label">Nom <span class="text-danger">*</span></label>
                <input type="text" name="nom" class="form-control @error('nom') is-invalid @enderror"
                    value="{{ old('nom') }}" placeholder="Ex: Développement Digital" required>
                @error('nom')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label class="form-label">Code <span class="text-danger">*</span></label>
                <input type="text" name="code" class="form-control @error('code') is-invalid @enderror"
                    value="{{ old('code') }}" placeholder="Ex: DD1" required>
                @error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label class="form-label">Niveau <span class="text-danger">*</span></label>
                <select name="niveau" class="form-select @error('niveau') is-invalid @enderror" required>
                    <option value="1" {{ old('niveau')=='1'?'selected':'' }}>1ère année</option>
                    <option value="2" {{ old('niveau')=='2'?'selected':'' }}>2ème année</option>
                </select>
                @error('niveau')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-8">
                <label class="form-label">Option / Spécialisation</label>
                <input type="text" name="option_name" class="form-control" value="{{ old('option_name') }}"
                    placeholder="Ex: Web Full Stack (laisser vide si aucune)">
            </div>
            <div class="col-12 d-flex justify-content-end gap-2">
                <a href="{{ route('admin.filieres.index') }}" class="btn btn-outline-secondary">Annuler</a>
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-circle me-1"></i>Créer</button>
            </div>
        </div>
    </form>
</div>
</div></div>
@endsection
