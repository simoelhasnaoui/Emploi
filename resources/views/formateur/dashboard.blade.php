@extends('layouts.app')
@section('title', 'Mon Emploi du Temps')
@section('content')
<div class="topbar">
    <h1 class="page-title"><i class="bi bi-calendar3 me-2 text-primary"></i>Mon Emploi du Temps</h1>
    <a href="{{ route('admin.seances.export', ['formateur_id' => $formateur->id]) }}" class="btn btn-danger btn-sm">
        <i class="bi bi-file-earmark-pdf me-1"></i>Export PDF
    </a>
</div>

<div class="form-card mb-4 d-flex align-items-center gap-3">
    <div style="width:50px;height:50px;border-radius:50%;background:#e2e8f0;display:flex;align-items:center;justify-content:center;font-size:1.5rem;color:#64748b;">
        <i class="bi bi-person"></i>
    </div>
    <div>
        <h5 class="mb-0 fw-600">{{ $formateur->prenom }} {{ $formateur->nom }}</h5>
        <div class="text-muted" style="font-size:.85rem;">
            Matricule: <span class="badge bg-secondary">{{ $formateur->matricule }}</span>
            @if($formateur->specialite) | Spécialité: {{ $formateur->specialite }} @endif
        </div>
    </div>
</div>

<div class="table-card p-3">
    <h6 class="fw-600 mb-3 text-primary"><i class="bi bi-grid me-2"></i>Grille Hebdomadaire</h6>
    @include('partials.grille')
</div>
@endsection
