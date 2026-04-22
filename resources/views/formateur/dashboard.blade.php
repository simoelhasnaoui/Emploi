@extends('layouts.app')
@section('title', 'Mon Emploi du Temps')
@section('content')
<div class="topbar">
    <h1 class="echo-title" data-text="Mon Planning">
        <span>Mon Planning</span>
    </h1>
    <a href="{{ route('admin.seances.export', ['formateur_id' => $formateur->id]) }}" class="btn btn-outline-primary">
        <i class="bi bi-file-earmark-pdf me-2"></i>Exporter en PDF
    </a>
</div>

<div class="form-card mb-5 d-flex align-items-center gap-4">
    <div style="width:64px; height:64px; background: var(--text-color); display:flex; align-items:center; justify-content:center; font-size:2rem; color:#fff;">
        <i class="bi bi-person"></i>
    </div>
    <div>
        <h2 class="mb-1 text-uppercase fw-700" style="font-family: 'Clash Display', sans-serif; font-size: 1.5rem; letter-spacing: -0.02em; color: var(--primary);">{{ $formateur->prenom }} {{ $formateur->nom }}</h2>
        <div class="d-flex align-items-center gap-3">
            <span class="badge" style="background: var(--primary); color: #fff; border-radius: 0; font-size: 10px; font-weight: 700; letter-spacing: 1px;">MATRICULE #{{ $formateur->matricule }}</span>
            @if($formateur->specialite)
                <span class="text-uppercase fw-700" style="font-size: 10px; opacity: 0.5; letter-spacing: 1px;">Spécialité: {{ $formateur->specialite }}</span>
            @endif
        </div>
    </div>
</div>

<div class="table-card p-4">
    <div class="mb-4 d-flex align-items-center justify-content-between">
        <h5 class="text-uppercase m-0" style="letter-spacing: 1px; font-weight: 700;">
            <i class="bi bi-grid me-2 text-primary"></i>Grille Hebdomadaire
        </h5>
        <div class="text-muted text-uppercase fw-700" style="font-size: 10px; letter-spacing: 1px;">
            {{ now()->translatedFormat('l d F Y') }}
        </div>
    </div>
    @include('partials.grille')
</div>
@endsection
