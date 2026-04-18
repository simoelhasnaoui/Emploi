@extends('layouts.app')
@section('title', 'Planifier une Séance')

@section('content')
<div class="topbar">
    <h1 class="page-title"><i class="bi bi-plus-circle me-2 text-primary"></i>Planifier une Séance</h1>
    <a href="{{ route('admin.seances.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Retour
    </a>
</div>

@if($errors->has('conflit'))
<div class="alert alert-danger">
    <strong><i class="bi bi-exclamation-triangle-fill me-2"></i>Conflit détecté !</strong>
    <ul class="mb-0 mt-1">
        @foreach($errors->get('conflit') as $msg)
        <li>{{ $msg }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="row justify-content-center">
<div class="col-lg-8">
<div class="form-card">
    <form method="POST" action="{{ route('admin.seances.store') }}">
        @csrf
        <div class="row g-3">
            {{-- Matière --}}
            <div class="col-12">
                <label class="form-label">Matière <span class="text-danger">*</span></label>
                <input type="text" name="matiere" class="form-control @error('matiere') is-invalid @enderror"
                    value="{{ old('matiere') }}" placeholder="Ex: Laravel Framework, Base de Données..." required>
                @error('matiere')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            {{-- Filière → Groupe (cascade) --}}
            <div class="col-md-6">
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
            <div class="col-md-6">
                <label class="form-label">Groupe <span class="text-danger">*</span></label>
                <select name="groupe_id" id="groupe_sel" class="form-select @error('groupe_id') is-invalid @enderror" required>
                    <option value="">— Choisir une filière d'abord —</option>
                    @foreach($groupes as $g)
                    <option value="{{ $g->id }}" data-filiere="{{ $g->filiere_id }}" {{ old('groupe_id')==$g->id ? 'selected' : '' }}>
                        {{ $g->code }}
                    </option>
                    @endforeach
                </select>
                @error('groupe_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            {{-- Formateur --}}
            <div class="col-md-6">
                <label class="form-label">Formateur <span class="text-danger">*</span></label>
                <select name="formateur_id" class="form-select @error('formateur_id') is-invalid @enderror" required>
                    <option value="">— Sélectionner —</option>
                    @foreach($formateurs as $f)
                    <option value="{{ $f->id }}" {{ old('formateur_id')==$f->id ? 'selected' : '' }}>
                        {{ $f->prenom }} {{ $f->nom }} — {{ $f->specialite }}
                    </option>
                    @endforeach
                </select>
                @error('formateur_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            {{-- Salle --}}
            <div class="col-md-6">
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
                @error('salle_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            {{-- Jour --}}
            <div class="col-md-4">
                <label class="form-label">Jour <span class="text-danger">*</span></label>
                <select name="jour" class="form-select @error('jour') is-invalid @enderror" required>
                    <option value="">— Jour —</option>
                    @foreach($jours as $jour)
                    <option value="{{ $jour }}" {{ old('jour')==$jour ? 'selected':'' }}>{{ $jour }}</option>
                    @endforeach
                </select>
                @error('jour')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            {{-- Créneau --}}
            <div class="col-md-4">
                <label class="form-label">Créneau <span class="text-danger">*</span></label>
                <select name="creneau" class="form-select @error('creneau') is-invalid @enderror" required>
                    <option value="">— Créneau —</option>
                    @foreach($creneaux as $num => $h)
                    <option value="{{ $num }}" {{ old('creneau')==$num ? 'selected':'' }}>
                        C{{ $num }} — {{ $h['debut'] }} à {{ $h['fin'] }}
                    </option>
                    @endforeach
                </select>
                @error('creneau')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            {{-- Type --}}
            <div class="col-md-4">
                <label class="form-label">Type <span class="text-danger">*</span></label>
                <select name="type_seance" class="form-select @error('type_seance') is-invalid @enderror" required>
                    @foreach($types as $t)
                    <option value="{{ $t }}" {{ old('type_seance')==$t ? 'selected':'' }}>{{ $t }}</option>
                    @endforeach
                </select>
                @error('type_seance')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="col-12 d-flex justify-content-end gap-2 mt-2">
                <a href="{{ route('admin.seances.index') }}" class="btn btn-outline-secondary">Annuler</a>
                <button type="submit" class="btn btn-primary px-4">
                    <i class="bi bi-check-circle me-1"></i>Planifier la Séance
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
document.getElementById('filiere_sel').addEventListener('change', function() {
    const fId = this.value;
    const sel = document.getElementById('groupe_sel');
    sel.innerHTML = '<option value="">— Sélectionner un groupe —</option>';
    allGroupes.filter(o => !fId || o.dataset.filiere === fId)
        .forEach(o => sel.appendChild(o.cloneNode(true)));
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
