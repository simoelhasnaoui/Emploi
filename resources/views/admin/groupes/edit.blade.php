@extends('layouts.app')
@section('title', 'Modifier Groupe')
@section('content')
<div class="topbar">
    <h1 class="page-title"><i class="bi bi-pencil me-2 text-primary"></i>Modifier Groupe — {{ $groupe->code }}</h1>
    <a href="{{ route('admin.groupes.index') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Retour</a>
</div>
<div class="row justify-content-center"><div class="col-lg-5">
<div class="form-card">
    <form method="POST" action="{{ route('admin.groupes.update', $groupe) }}">
        @csrf @method('PUT')
        <div class="row g-3">
            <div class="col-12">
                <label class="form-label">Code du Groupe <span class="text-danger">*</span></label>
                <input type="text" name="code" class="form-control @error('code') is-invalid @enderror"
                    value="{{ old('code', $groupe->code) }}" required>
                @error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-12">
                <label class="form-label">Filière <span class="text-danger">*</span></label>
                <select name="filiere_id" class="form-select" required>
                    @foreach($filieres as $f)
                    <option value="{{ $f->id }}" {{ $groupe->filiere_id==$f->id ? 'selected':'' }}>
                        {{ $f->code }} — {{ $f->nom }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="col-12">
                <label class="form-label">Année</label>
                <select name="annee" class="form-select">
                    <option value="1" {{ $groupe->annee=='1'?'selected':'' }}>1ère année</option>
                    <option value="2" {{ $groupe->annee=='2'?'selected':'' }}>2ème année</option>
                </select>
            </div>
            <div class="col-12 d-flex justify-content-end gap-2">
                <a href="{{ route('admin.groupes.index') }}" class="btn btn-outline-secondary">Annuler</a>
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-circle me-1"></i>Enregistrer</button>
            </div>
        </div>
    </form>
</div>
</div></div>
@endsection
