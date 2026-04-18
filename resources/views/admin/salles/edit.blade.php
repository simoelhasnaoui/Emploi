@extends('layouts.app')
@section('title', 'Modifier Salle')
@section('content')
<div class="topbar">
    <h1 class="page-title"><i class="bi bi-pencil me-2 text-primary"></i>Modifier Salle — {{ $salle->code }}</h1>
    <a href="{{ route('admin.salles.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Retour</a>
</div>
<div class="row justify-content-center"><div class="col-lg-5">
<div class="form-card">
    <form method="POST" action="{{ route('admin.salles.update', $salle) }}">
        @csrf @method('PUT')
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Code <span class="text-danger">*</span></label>
                <input type="text" name="code" class="form-control @error('code') is-invalid @enderror"
                    value="{{ old('code', $salle->code) }}" required>
                @error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Type</label>
                <select name="type" class="form-select">
                    <option value="SC" {{ $salle->type=='SC'?'selected':'' }}>SC — Salle de Cours</option>
                    <option value="SM" {{ $salle->type=='SM'?'selected':'' }}>SM — Salle Multimédia</option>
                </select>
            </div>
            <div class="col-12">
                <label class="form-label">Capacité</label>
                <input type="number" name="capacite" class="form-control"
                    value="{{ old('capacite', $salle->capacite) }}" min="1" max="200">
            </div>
            <div class="col-12 d-flex justify-content-end gap-2">
                <a href="{{ route('admin.salles.index') }}" class="btn btn-outline-secondary">Annuler</a>
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-circle me-1"></i>Enregistrer</button>
            </div>
        </div>
    </form>
</div>
</div></div>
@endsection
