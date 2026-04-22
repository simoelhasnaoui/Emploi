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
        <div class="col-md-3">
            <div class="field-group">
                <label class="form-label">Filière</label>
                <select name="filiere_id" id="filiere_sel" class="form-select">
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
                <select name="groupe_id" id="groupe_sel" class="form-select">
                    <option value="">— Sélectionner un groupe —</option>
                    @foreach($groupes as $g)
                    <option value="{{ $g->id }}" {{ request('groupe_id')==$g->id ? 'selected':'' }}>{{ $g->code }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary w-100" id="btn_search" style="height: 50px;">
                <i class="bi bi-search me-2"></i>RECHERCHER
            </button>
        </div>
    </form>
</div>

<div id="results-container">
    @if(request()->filled('groupe_id'))
    <div class="table-card p-4">
        <div class="mb-4 d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-3">
                <span class="text-uppercase fw-700" style="font-size: 11px; opacity: 0.5;">Groupe</span>
                <span class="badge" style="background: var(--primary); color: #fff; border-radius: 0; font-size: 11px; font-weight: 700;" id="selected_title_text">{{ $groupeSelectionne->code ?? '' }}</span>
            </div>
            <a href="{{ route('formateur.export', request()->query()) }}" id="pdfExportLink" class="btn btn-outline-primary">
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
</div>

@push('scripts')
<script>
    // Critical: Definiting updateGrille outside any condition so it's always available
    window.updateGrille = async function(url, updateUrl = true) {
        const container = document.getElementById('results-container');
        if (!container) return;
        
        container.style.opacity = '0.5';
        container.style.pointerEvents = 'none';

        try {
            const response = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
            if (!response.ok) throw new Error('Erreur réseau.');
            const html = await response.text();
            
            // Extract the result section or the whole grid depends on how controller responds
            // If it returns partials.grille, we need to wrap it correctly.
            // But DashboardController@recherche returns partials.grille directly on AJAX.
            
            // Let's handle the response
            if (html.includes('table-card') || html.includes('weekly-grid')) {
                // If it's a grid, we update the results container
                container.innerHTML = html;
                if (updateUrl) history.pushState(null, '', url);
            } else {
                // Fallback to full reload if response is weird
                window.location.href = url;
            }
        } catch (err) {
            console.error('[Search Error]', err);
            window.location.href = url;
        } finally {
            container.style.opacity = '1';
            container.style.pointerEvents = 'auto';
        }
    };

    document.addEventListener('DOMContentLoaded', function() {
        const filiereSel   = document.getElementById('filiere_sel');
        const groupeSel    = document.getElementById('groupe_sel');
        const btnSearch    = document.getElementById('btn_search');
        const searchForm   = document.getElementById('formateurSearchForm');

        // Dropdown Cascade
        filiereSel?.addEventListener('change', function () {
            const id = this.value;
            groupeSel.innerHTML = '<option value="">— Chargement... —</option>';
            if (!id) {
                groupeSel.innerHTML = '<option value="">— Sélectionner un groupe —</option>';
                return;
            }
            fetch(`/groupes?filiere_id=${id}`)
                .then(r => r.json())
                .then(data => {
                    groupeSel.innerHTML = '<option value="">— Sélectionner un groupe —</option>';
                    data.forEach(g => {
                        groupeSel.innerHTML += `<option value="${g.id}">${g.code}</option>`;
                    });
                });
        });

        // Validation logic
        const validateSearch = () => {
            if(btnSearch) btnSearch.disabled = !groupeSel.value;
        };
        validateSearch();
        groupeSel?.addEventListener('change', validateSearch);

        // Submit Logic
        if (searchForm) {
            searchForm.addEventListener('submit', function(e) {
                e.preventDefault();
                if (!groupeSel.value) return;

                const formData = new FormData(this);
                const params = new URLSearchParams(formData);
                const url = `${this.action}?${params.toString()}`;
                window.updateGrille(url);

                const pdflink = document.getElementById('pdfExportLink');
                if (pdflink) {
                    const exportUrl = new URL('{{ route("formateur.export") }}', window.location.origin);
                    params.forEach((v, k) => exportUrl.searchParams.set(k, v));
                    pdflink.setAttribute('href', exportUrl.toString());
                }

                // Update Title
                const titleText = document.getElementById('selected_title_text');
                if (titleText) {
                    titleText.textContent = groupeSel.options[groupeSel.selectedIndex]?.text;
                }
            });

            // Auto-submit
            groupeSel?.addEventListener('change', () => {
                if (groupeSel.value) {
                    searchForm.requestSubmit();
                }
            });
        }
    });

    // Handle back/forward
    window.addEventListener('popstate', () => window.location.reload());
</script>
@endpush
@endsection