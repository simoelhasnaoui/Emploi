@extends('layouts.app')
@section('title', 'Planifier une Séance')

@section('content')
<div class="topbar">
    <h1 class="echo-title" data-text="Planification">
        <span>Planification</span>
    </h1>
    <a href="{{ route('admin.seances.index') }}" class="btn btn-outline-primary">
        <i class="bi bi-arrow-left me-2"></i>Retour
    </a>
</div>

@if($errors->has('conflit'))
<div class="alert alert-danger mb-4">
    <div class="fw-700" style="font-family: 'Clash Display', sans-serif; letter-spacing: 1px;">CONFLIT DÉTECTÉ</div>
    <ul class="mb-0 mt-2" style="font-size: 12px; letter-spacing: 0.05em;">
        @foreach($errors->get('conflit') as $msg)
        <li>{{ $msg }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="row justify-content-center">
<div class="col-lg-10">
<div class="form-card">
    <div class="mb-5 pb-3 border-bottom">
        <h3 class="text-uppercase" style="font-size: 1.2rem; color: var(--primary); letter-spacing: 1px; font-weight: 700;">Configuration de la Session</h3>
        <p class="text-muted" style="font-size: 11px; letter-spacing: 0.1em; text-transform: uppercase;">Renseignez les détails pour générer le créneau</p>
    </div>

    <form method="POST" action="{{ route('admin.seances.store') }}">
        @csrf
        <div class="row g-4">
            {{-- Filière → Groupe (cascade) --}}
            <div class="col-md-6">
                <div class="field-group">
                    <label class="form-label">Filière <span class="text-danger">*</span></label>
                    <select id="filiere_sel" class="form-select">
                        <option value="">— Sélectionner —</option>
                        @foreach($groupes->groupBy('filiere_id') as $fid => $gs)
                        <option value="{{ $fid }}">{{ $gs->first()->filiere->nom }}
                            @if($gs->first()->filiere->option_name)({{ $gs->first()->filiere->option_name }})@endif
                        </option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- Module --}}
            <div class="col-md-6">
                <div class="field-group">
                    <label class="form-label">Module <span class="text-danger">*</span></label>
                    <select name="matiere" id="matiere_sel" class="form-select @error('matiere') is-invalid @enderror" data-old-matiere="{{ old('matiere') }}" required>
                        <option value="">— Choisir une filière d'abord —</option>
                    </select>
                    @error('matiere')<div class="invalid-feedback" style="font-size: 10px; font-weight: 700;">{{ strtoupper($message) }}</div>@enderror
                </div>
            </div>

            <div class="col-md-6">
                <div class="field-group">
                    <label class="form-label">Groupe <span class="text-danger">*</span></label>
                    <select name="groupe_id" id="groupe_sel" class="form-select @error('groupe_id') is-invalid @enderror" required>
                        <option value="">— Choisir une filière d'abord —</option>
                        @foreach($groupes as $g)
                        <option value="{{ $g->id }}" data-filiere="{{ $g->filiere_id }}" {{ old('groupe_id')==$g->id ? 'selected' : '' }}>
                            {{ $g->code }}
                        </option>
                        @endforeach
                    </select>
                    @error('groupe_id')<div class="invalid-feedback" style="font-size: 10px; font-weight: 700;">{{ strtoupper($message) }}</div>@enderror
                </div>
            </div>

            {{-- Formateur --}}
            <div class="col-md-6">
                <div class="field-group">
                    <label class="form-label">Formateur <span class="text-danger">*</span></label>
                    <select name="formateur_id" class="form-select @error('formateur_id') is-invalid @enderror" required>
                        <option value="">— Sélectionner —</option>
                        @foreach($formateurs as $f)
                        <option value="{{ $f->id }}" {{ old('formateur_id')==$f->id ? 'selected' : '' }}>
                            {{ $f->prenom }} {{ $f->nom }} — {{ $f->specialite }}
                        </option>
                        @endforeach
                    </select>
                    @error('formateur_id')<div class="invalid-feedback" style="font-size: 10px; font-weight: 700;">{{ strtoupper($message) }}</div>@enderror
                </div>
            </div>

            {{-- Salle --}}
            <div class="col-md-6">
                <div class="field-group">
                    <label class="form-label">Salle <span class="text-danger">*</span></label>
                    <select name="salle_id" class="form-select @error('salle_id') is-invalid @enderror" required>
                        <option value="">— Sélectionner —</option>
                        <optgroup label="Salles de Cours (SC)">
                            @foreach($salles->where('type','SC') as $s)
                            <option value="{{ $s->id }}" {{ old('salle_id')==$s->id ? 'selected' : '' }}>
                                {{ $s->code }} ({{ $s->capacite }} places)
                            </option>
                            @endforeach
                        </optgroup>
                        <optgroup label="Salles Multimédia (SM)">
                            @foreach($salles->where('type','SM') as $s)
                            <option value="{{ $s->id }}" {{ old('salle_id')==$s->id ? 'selected' : '' }}>
                                {{ $s->code }} ({{ $s->capacite }} places)
                            </option>
                            @endforeach
                        </optgroup>
                    </select>
                    @error('salle_id')<div class="invalid-feedback" style="font-size: 10px; font-weight: 700;">{{ strtoupper($message) }}</div>@enderror
                </div>
            </div>

            <div class="col-md-6">
                <div class="row g-3">
                    {{-- Jour --}}
                    <div class="col-6">
                        <label class="form-label">Jour <span class="text-danger">*</span></label>
                        <select name="jour" class="form-select @error('jour') is-invalid @enderror" required>
                            <option value="">— Jour —</option>
                            @foreach($jours as $jour)
                            <option value="{{ $jour }}" {{ old('jour')==$jour ? 'selected':'' }}>{{ $jour }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Type --}}
                    <div class="col-6">
                        <label class="form-label">Type <span class="text-danger">*</span></label>
                        <select name="type_seance" class="form-select @error('type_seance') is-invalid @enderror" required>
                            @foreach($types as $t)
                            <option value="{{ $t }}" {{ old('type_seance')==$t ? 'selected':'' }}>{{ $t }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            {{-- Créneau --}}
            <div class="col-md-6">
                <label class="form-label">Créneau <span class="text-danger">*</span></label>
                <select name="creneau" class="form-select @error('creneau') is-invalid @enderror" required>
                    <option value="">— Créneau —</option>
                    @foreach($creneaux as $num => $h)
                    <option value="{{ $num }}" {{ old('creneau')==$num ? 'selected':'' }}>
                        C{{ $num }} — {{ $h['debut'] }} à {{ $h['fin'] }}
                    </option>
                    @endforeach
                </select>
                @error('creneau')<div class="invalid-feedback" style="font-size: 10px; font-weight: 700;">{{ strtoupper($message) }}</div>@enderror
            </div>

            <div class="col-12 d-flex justify-content-end gap-3 mt-4 pt-4 border-top">
                <a href="{{ route('admin.seances.index') }}" class="btn btn-outline-primary d-flex align-items-center">Annuler</a>
                <button type="submit" class="btn btn-primary d-flex align-items-center px-5">
                    <i class="bi bi-check-square me-2"></i>Enregistrer la Séance
                </button>
            </div>
        </div>
    </form>
</div>
</div>
</div>
@endsection

@push('scripts')
<script>
const allGroupes = [...document.querySelectorAll('#groupe_sel option[data-filiere]')];
const matiereSel = document.getElementById('matiere_sel');
const oldMatiere = matiereSel.dataset.oldMatiere;
const modulesEndpoint = @json(route('modules.by.filiere'));

document.getElementById('filiere_sel').addEventListener('change', function() {
    const fId = this.value;
    const sel = document.getElementById('groupe_sel');
    sel.innerHTML = '<option value="">— Sélectionner un groupe —</option>';
    allGroupes.filter(o => !fId || o.dataset.filiere === fId)
        .forEach(o => sel.appendChild(o.cloneNode(true)));

    // Update Modules
    matiereSel.innerHTML = '<option value="">— Chargement... —</option>';
    if (fId) {
        fetch(`${modulesEndpoint}?filiere_id=${encodeURIComponent(fId)}`, {
                headers: { 'Accept': 'application/json' }
            })
            .then(res => {
                if (!res.ok) throw new Error(`HTTP ${res.status}`);
                return res.json();
            })
            .then(data => {
                matiereSel.innerHTML = '<option value="">— Sélectionner un module —</option>';
                data.forEach(m => {
                    const option = document.createElement('option');
                    option.value = m.nom;
                    option.textContent = m.code ? `${m.code} - ${m.nom}` : m.nom;
                    if (oldMatiere === m.nom) option.selected = true;
                    matiereSel.appendChild(option);
                });
            })
            .catch(() => {
                matiereSel.innerHTML = '<option value="">— Impossible de charger les modules —</option>';
            });
    } else {
        matiereSel.innerHTML = '<option value="">— Choisir une filière d\'abord —</option>';
    }
});

// Restore filiere on old() value
const oldGroupe = document.querySelector('#groupe_sel option[selected]');
if (oldGroupe) {
    document.getElementById('filiere_sel').value = oldGroupe.dataset.filiere;
    document.getElementById('filiere_sel').dispatchEvent(new Event('change'));
    setTimeout(() => document.getElementById('groupe_sel').value = oldGroupe.value, 50);
}
</script>
@endpush
