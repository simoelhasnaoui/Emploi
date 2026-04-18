@extends('layouts.app')
@section('title', 'Recherche Emploi du Temps')
@section('content')
<div class="topbar">
    <h1 class="page-title"><i class="bi bi-search me-2 text-primary"></i>Rechercher un Emploi du Temps</h1>
</div>

<div class="form-card mb-4">
    <form method="GET" action="{{ route('formateur.recherche') }}" class="row g-3 align-items-end">
        <div class="col-md-5">
            <label class="form-label">Filière</label>
            <select name="filiere_id" id="filiere_sel" class="form-select" onchange="this.form.submit()">
                <option value="">— Toutes les filières —</option>
                @foreach($filieres as $f)
                <option value="{{ $f->id }}" {{ request('filiere_id')==$f->id ? 'selected':'' }}>
                    {{ $f->nom }} @if($f->option_name)({{ $f->option_name }})@endif
                </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-5">
            <label class="form-label">Groupe</label>
            <select name="groupe_id" class="form-select" onchange="this.form.submit()">
                <option value="">— Sélectionner un groupe —</option>
                @foreach($groupes as $g)
                <option value="{{ $g->id }}" {{ request('groupe_id')==$g->id ? 'selected':'' }}>{{ $g->code }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2 text-end">
            <a href="{{ route('formateur.recherche') }}" class="btn btn-outline-secondary w-100">Réinitialiser</a>
        </div>
    </form>
</div>

@if(request()->filled('groupe_id'))
<div class="table-card p-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-600 mb-0"><i class="bi bi-grid me-2 text-primary"></i>Résultats pour le groupe : <span class="badge bg-primary">{{ $groupes->firstWhere('id', request('groupe_id'))->code ?? '' }}</span></h6>
        <a href="{{ route('admin.seances.export', request()->query()) }}" class="btn btn-danger btn-sm">
            <i class="bi bi-file-earmark-pdf me-1"></i>PDF
        </a>
    </div>
    @include('partials.grille')
</div>
@else
<div class="text-center py-5 text-muted">
    <i class="bi bi-search" style="font-size:3rem;opacity:.5;"></i>
    <p class="mt-2">Veuillez sélectionner un groupe pour afficher son emploi du temps.</p>
</div>
@endif
@endsection
