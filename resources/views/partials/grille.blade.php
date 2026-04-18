{{-- Partial réutilisable : grille hebdomadaire --}}
@php
    $colors = ['Cours' => 'Cours', 'TP' => 'TP', 'TD' => 'TD'];
@endphp
<div class="table-responsive">
<table class="timetable">
    <thead>
        <tr>
            <th style="width:110px;">Créneau / Jour</th>
            @foreach($jours as $jour)
            <th>{{ $jour }}</th>
            @endforeach
        </tr>
    </thead>
    <tbody>
        @foreach($creneaux as $num => $horaire)
        <tr>
            <td class="creneau-header" style="background:#1e3a5f;">
                <div style="font-weight:700;font-size:.75rem;">C{{ $num }}</div>
                <div style="font-size:.65rem;opacity:.7;">{{ $horaire['debut'] }}-{{ $horaire['fin'] }}</div>
            </td>
            @foreach($jours as $jour)
            <td>
                @if(isset($seances[$jour][$num]))
                    @foreach($seances[$jour][$num] as $s)
                    <div class="seance-card {{ $s->type_seance }}">
                        <div class="matiere">{{ $s->matiere }}</div>
                        @isset($s->groupe)
                        <div class="details"><i class="bi bi-people"></i> {{ $s->groupe->code }}</div>
                        @endisset
                        @isset($s->formateur)
                        <div class="details"><i class="bi bi-person"></i> {{ $s->formateur->prenom }} {{ $s->formateur->nom }}</div>
                        @endisset
                        <div class="details"><i class="bi bi-building"></i> {{ $s->salle->code }}</div>
                        <span class="badge mt-1 badge-type
                            @if($s->type_seance==='Cours') bg-primary
                            @elseif($s->type_seance==='TP') bg-success
                            @else bg-warning text-dark
                            @endif">{{ $s->type_seance }}</span>
                        @canany(['admin'])
                        <form action="{{ route('admin.seances.destroy', $s) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Supprimer cette séance ?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-link btn-sm p-0 ms-1 text-danger" style="font-size:.65rem;" title="Supprimer">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                        @endcanany
                    </div>
                    @endforeach
                @else
                    <div class="empty-cell">—</div>
                @endif
            </td>
            @endforeach
        </tr>
        @endforeach
    </tbody>
</table>
</div>
