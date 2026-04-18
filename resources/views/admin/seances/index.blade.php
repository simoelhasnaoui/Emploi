@extends('layouts.app')
@section('title', 'Emploi du Temps')

@section('content')
<div class="topbar">
    <h1 class="page-title"><i class="bi bi-calendar3 me-2 text-primary"></i>Emploi du Temps</h1>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.seances.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-circle me-1"></i>Planifier
        </a>
        <a href="{{ route('admin.seances.export', request()->query()) }}" class="btn btn-danger btn-sm">
            <i class="bi bi-file-earmark-pdf me-1"></i>Export PDF
        </a>
    </div>
</div>

{{-- Filtres --}}
<div class="form-card mb-4">
    <form method="GET" class="row g-3 align-items-end">
        <div class="col-md-4">
            <label class="form-label">Filière</label>
            <select name="filiere_id" id="filiere_filter" class="form-select">
                <option value="">— Toutes les filières —</option>
                @foreach($filieres as $f)
                <option value="{{ $f->id }}" {{ request('filiere_id')==$f->id ? 'selected' : '' }}>
                    {{ $f->nom }} @if($f->option_name)({{ $f->option_name }})@endif
                </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">Groupe</label>
            <select name="groupe_id" id="groupe_filter" class="form-select">
                <option value="">— Tous les groupes —</option>
                @foreach($groupes as $g)
                <option value="{{ $g->id }}" {{ request('groupe_id')==$g->id ? 'selected' : '' }}>{{ $g->code }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">Formateur</label>
            <select name="formateur_id" class="form-select">
                <option value="">— Tous les formateurs —</option>
                @foreach($formateurs as $f)
                <option value="{{ $f->id }}" {{ request('formateur_id')==$f->id ? 'selected' : '' }}>
                    {{ $f->prenom }} {{ $f->nom }}
                </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-primary flex-fill"><i class="bi bi-funnel"></i></button>
            <a href="{{ route('admin.seances.index') }}" class="btn btn-outline-secondary flex-fill"><i class="bi bi-x"></i></a>
        </div>
    </form>
</div>

{{-- Grille --}}
<div class="table-card p-3">
    @if($groupeSelectionne)
        <div class="mb-3 d-flex align-items-center gap-2">
            <span class="fs-6 fw-600">Groupe :</span>
            <span class="badge bg-primary">{{ $groupeSelectionne->code }}</span>
            <span class="text-muted small">{{ $groupeSelectionne->filiere->nom }}</span>
        </div>
    @endif
    @if($formateurSelectionne)
        <div class="mb-3">
            <span class="fs-6 fw-600">Formateur :</span>
            <span class="badge bg-purple ms-1">{{ $formateurSelectionne->prenom }} {{ $formateurSelectionne->nom }}</span>
        </div>
    @endif

    @include('partials.grille')
</div>
@endsection

@push('scripts')
<script>
document.getElementById('filiere_filter')?.addEventListener('change', function() {
    const filiereId = this.value;
    const groupeSelect = document.getElementById('groupe_filter');
    groupeSelect.innerHTML = '<option value="">— Chargement... —</option>';
    if (!filiereId) { groupeSelect.innerHTML = '<option value="">— Tous les groupes —</option>'; return; }
    fetch(`/groupes?filiere_id=${filiereId}`)
        .then(r => r.json())
        .then(data => {
            groupeSelect.innerHTML = '<option value="">— Tous les groupes —</option>';
            data.forEach(g => groupeSelect.innerHTML += `<option value="${g.id}">${g.code}</option>`);
        });
});
</script>
@endpush
