@extends('layouts.app')
@section('title', 'Modifier Filière')
@section('content')
<div class="topbar">
    <h1 class="page-title"><i class="bi bi-pencil me-2 text-primary"></i>Modifier Filière — {{ $filiere->code }}</h1>
    <a href="{{ route('admin.filieres.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Retour</a>
</div>
<div class="row justify-content-center"><div class="col-lg-6">
<div class="form-card">
    <form method="POST" action="{{ route('admin.filieres.update', $filiere) }}">
        @csrf @method('PUT')
        <div class="row g-3">
            <div class="col-md-8">
                <label class="form-label">Nom <span class="text-danger">*</span></label>
                <input type="text" name="nom" class="form-control @error('nom') is-invalid @enderror"
                    value="{{ old('nom', $filiere->nom) }}" required>
                @error('nom')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label class="form-label">Code <span class="text-danger">*</span></label>
                <input type="text" name="code" class="form-control @error('code') is-invalid @enderror"
                    value="{{ old('code', $filiere->code) }}" required>
                @error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label class="form-label">Niveau</label>
                <select name="niveau" class="form-select">
                    <option value="1" {{ $filiere->niveau=='1'?'selected':'' }}>1ère année</option>
                    <option value="2" {{ $filiere->niveau=='2'?'selected':'' }}>2ème année</option>
                </select>
            </div>
            <div class="col-md-8">
                <label class="form-label">Option / Spécialisation</label>
                <input type="text" name="option_name" class="form-control"
                    value="{{ old('option_name', $filiere->option_name) }}">
            </div>
            <div class="col-12 d-flex justify-content-end gap-2">
                <a href="{{ route('admin.filieres.index') }}" class="btn btn-outline-secondary">Annuler</a>
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-circle me-1"></i>Enregistrer</button>
            </div>
        </div>
    </form>
</div>
</div></div>
@endsection
