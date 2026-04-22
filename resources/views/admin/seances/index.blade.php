@extends('layouts.app')
@section('title', 'Emploi du Temps')

@section('content')
    <div class="topbar">
        <h1 class="echo-title">
            <span class="echo-layer echo-layer-1">EMPLOI &nbsp; DU &nbsp; TEMPS</span>
            <span class="echo-layer echo-layer-2">EMPLOI &nbsp; DU &nbsp; TEMPS</span>
            <span class="echo-main">EMPLOI &nbsp; DU &nbsp; TEMPS</span>
        </h1>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.seances.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-square me-2"></i>Planifier
            </a>
            <a href="{{ route('admin.seances.export', request()->query()) }}" id="pdfExportLink" class="btn btn-outline-primary">
                <i class="bi bi-file-earmark-pdf me-2"></i>PDF
            </a>
        </div>
    </div>

    {{-- Filtres --}}
    <div class="form-card mb-5">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label">Filière</label>
                <select name="filiere_id" id="filiere_filter" class="form-select">
                    <option value="">— Toutes les filières —</option>
                    @foreach($filieres as $f)
                        <option value="{{ $f->id }}" {{ request('filiere_id') == $f->id ? 'selected' : '' }}>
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
                        <option value="{{ $g->id }}" {{ request('groupe_id') == $g->id ? 'selected' : '' }}>{{ $g->code }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Formateur</label>
                <select name="formateur_id" class="form-select">
                    <option value="">— Tous les formateurs —</option>
                    @foreach($formateurs as $f)
                        <option value="{{ $f->id }}" {{ request('formateur_id') == $f->id ? 'selected' : '' }}>
                            {{ $f->prenom }} {{ $f->nom }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-fill d-flex align-items-center justify-content-center"
                    style="height: 50px;" title="Rechercher">
                    <i class="bi bi-search"></i>
                </button>
                <a href="{{ route('admin.seances.index') }}" id="resetFilters"
                    class="btn btn-outline-primary flex-fill d-flex align-items-center justify-content-center js-week-nav"
                    style="height: 50px;" title="Réinitialiser">
                    <i class="bi bi-arrow-clockwise"></i>
                </a>
            </div>
        </form>
    </div>

    {{-- Grille Container --}}
    <div class="table-card p-4">
        <div class="mb-4 d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-3">
                @if($groupeSelectionne)
                    <div class="d-flex align-items-center gap-2">
                        <span class="text-uppercase fw-700" style="font-size: 11px; opacity: 0.5;">Groupe</span>
                        <span class="badge"
                            style="background: var(--primary); color: #fff; border-radius: 0; font-size: 11px; font-weight: 700;">{{ $groupeSelectionne->code }}</span>
                    </div>
                @endif
                @if($formateurSelectionne)
                    <div class="d-flex align-items-center gap-2">
                        <span class="text-uppercase fw-700" style="font-size: 11px; opacity: 0.5;">Formateur</span>
                        <span class="badge"
                            style="background: var(--text-color); color: #fff; border-radius: 0; font-size: 11px; font-weight: 700;">{{ $formateurSelectionne->prenom }}
                            {{ $formateurSelectionne->nom }}</span>
                    </div>
                @endif
            </div>
            <div class="text-muted text-uppercase fw-700" style="font-size: 10px; letter-spacing: 1px;">
                Semaine de {{ $startOfWeek->translatedFormat('d F') }} au {{ $endOfWeek->translatedFormat('d F Y') }}
            </div>
        </div>

        @include('partials.grille')
    </div>

    @push('modals')
        @include('admin.seances.modals')
    @endpush
@endsection

@push('scripts')
    <script>
        document.getElementById('filiere_filter')?.addEventListener('change', function () {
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

        // Intercept Filter Form
        const filterForm = document.querySelector('.form-card form');
        if (filterForm) {
            filterForm.addEventListener('submit', function(e) {
                e.preventDefault();
                const formData = new FormData(this);
                const params = new URLSearchParams(formData);
                const url = `${this.action}?${params.toString()}`;
                
                if (window.updateGrille) {
                    window.updateGrille(url);
                    // Update PDF export link too
                    const pdfLink = document.getElementById('pdfExportLink');
                    if (pdfLink) {
                        const exportUrl = new URL('{{ route("admin.seances.export") }}', window.location.origin);
                        params.forEach((v, k) => exportUrl.searchParams.set(k, v));
                        pdfLink.setAttribute('href', exportUrl.toString());
                    }
                }
            });
        }
    </script>
@endpush