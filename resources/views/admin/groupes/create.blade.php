@extends('layouts.app')
@section('title', 'Nouveau Groupe')
@section('content')
<div class="topbar">
    <h1 class="page-title"><i class="bi bi-plus-circle me-2 text-primary"></i>Nouveau Groupe</h1>
    <a href="{{ route('admin.groupes.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Retour</a>
</div>
<div class="row justify-content-center"><div class="col-lg-5">
<div class="form-card">
    <form method="POST" action="{{ route('admin.groupes.store') }}">
        @csrf
        <div class="row g-3">
            <div class="col-12">
                <label class="form-label">Code du Groupe <span class="text-danger">*</span></label>
                <input type="text" name="code" class="form-control @error('code') is-invalid @enderror"
                    value="{{ old('code') }}" placeholder="Ex: WFS2-G1" required>
                @error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-12">
                <label class="form-label">Filière <span class="text-danger">*</span></label>
                <select name="filiere_id" class="form-select @error('filiere_id') is-invalid @enderror" required>
                    <option value="">— Sélectionner —</option>
                    @foreach($filieres as $f)
                    <option value="{{ $f->id }}" {{ old('filiere_id')==$f->id ? 'selected':'' }}>
                        {{ $f->code }} — {{ $f->nom }} @if($f->option_name)({{ $f->option_name }})@endif
                    </option>
                    @endforeach
                </select>
                @error('filiere_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-12">
                <label class="form-label">Année <span class="text-danger">*</span></label>
                <select name="annee" class="form-select">
                    <option value="1" {{ old('annee')=='1'?'selected':'' }}>1ère année</option>
                    <option value="2" {{ old('annee')=='2'?'selected':'' }}>2ème année</option>
                </select>
            </div>
            <div class="col-12 d-flex justify-content-end gap-2">
                <a href="{{ route('admin.groupes.index') }}" class="btn btn-outline-secondary">Annuler</a>
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-circle me-1"></i>Créer</button>
            </div>
        </div>
    </form>
</div>
</div></div>
@endsection
