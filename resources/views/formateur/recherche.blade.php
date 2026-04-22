@extends('layouts.app')
@section('title', 'Recherche Emploi du Temps')
@section('content')
<div class="topbar">
    <h1 class="echo-title" data-text="Recherche">
        <span>Recherche</span>
    </h1>
    <a href="{{ route('formateur.recherche') }}" class="btn btn-outline-primary js-week-nav">
        <i class="bi bi-arrow-clockwise me-2"></i>Réinitialiser
    </a>
</div>

<div class="form-card mb-5">
    <form method="GET" action="{{ route('formateur.recherche') }}" class="row g-4 align-items-end" id="formateurSearchForm">
        <div class="col-md-5">
            <div class="field-group">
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
        </div>
        <div class="col-md-5">
            <div class="field-group">
                <label class="form-label">Groupe</label>
                <select name="groupe_id" class="form-select" onchange="this.form.submit()">
                    <option value="">— Sélectionner un groupe —</option>
                    @foreach($groupes as $g)
                    <option value="{{ $g->id }}" {{ request('groupe_id')==$g->id ? 'selected':'' }}>{{ $g->code }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </form>
</div>

@if(request()->filled('groupe_id'))
<div class="table-card p-4">
    <div class="mb-4 d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center gap-3">
            <span class="text-uppercase fw-700" style="font-size: 11px; opacity: 0.5;">Groupe</span>
            <span class="badge" style="background: var(--primary); color: #fff; border-radius: 0; font-size: 11px; font-weight: 700;">{{ $groupes->firstWhere('id', request('groupe_id'))->code ?? '' }}</span>
        </div>
        <a href="{{ route('admin.seances.export', request()->query()) }}" id="pdfExportLink" class="btn btn-outline-primary">
            <i class="bi bi-file-earmark-pdf me-2"></i>PDF
        </a>
    </div>
    @include('partials.grille')
</div>
@else
<div class="text-center py-5" style="border: 1px dashed rgba(52, 159, 186, 0.2); background: #fff;">
    <div style="font-size: 3rem; color: var(--primary); opacity: 0.1; margin-bottom: 1.5rem;">
        <i class="bi bi-search"></i>
    </div>
    <p class="text-uppercase fw-700 text-muted" style="font-size: 11px; letter-spacing: 0.15em;">Veuillez sélectionner un groupe pour afficher son planning.</p>
</div>
@endif
@push('scripts')
<script>
    document.getElementById('filiere_sel')?.addEventListener('change', function () {
        const filiereId = this.value;
        const form = this.form;
        fetch(`/groupes?filiere_id=${filiereId}`)
            .then(r => r.json())
            .then(data => {
                const groupeSelect = form.querySelector('select[name="groupe_id"]');
                groupeSelect.innerHTML = '<option value="">— Sélectionner un groupe —</option>';
                data.forEach(g => groupeSelect.innerHTML += `<option value="${g.id}">${g.code}</option>`);
                
                // Re-init SwissSelect if exists
                if (window.initSwissSelects) window.initSwissSelects();
            });
    });

    const searchForm = document.getElementById('formateurSearchForm');
    if (searchForm) {
        searchForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            const params = new URLSearchParams(formData);
            const url = `${this.action}?${params.toString()}`;
            
            if (window.updateGrille) {
                window.updateGrille(url);
                // Update PDF link
                const pdfLink = document.getElementById('pdfExportLink');
                if (pdfLink) {
                    const exportUrl = new URL('{{ route("admin.seances.export") }}', window.location.origin);
                    params.forEach((v, k) => exportUrl.searchParams.set(k, v));
                    pdfLink.setAttribute('href', exportUrl.toString());
                }
            }
        });

        // Trigger submit on select change (as before but prevent reload)
        searchForm.querySelectorAll('select').forEach(sel => {
            sel.removeAttribute('onchange');
            sel.addEventListener('change', () => {
                searchForm.requestSubmit();
            });
        });
    }
</script>
@endpush
@endsection
