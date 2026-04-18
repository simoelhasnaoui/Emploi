@extends('layouts.app')
@section('title', 'Tableau de bord Admin')

@section('content')
<div class="topbar">
    <h1 class="page-title"><i class="bi bi-speedometer2 me-2 text-primary"></i>Tableau de bord</h1>
    <span class="text-muted" style="font-size:.8rem;"><i class="bi bi-clock me-1"></i>{{ now()->format('d/m/Y H:i') }}</span>
</div>

{{-- Stats --}}
<div class="row g-3 mb-4">
    @php
    $items = [
        ['label'=>'Filières',   'value'=>$stats['filieres'],   'icon'=>'bi-collection',    'color'=>'#349fba', 'bg'=>'#e5f6fa'],
        ['label'=>'Groupes',    'value'=>$stats['groupes'],    'icon'=>'bi-people',         'color'=>'#0891b2', 'bg'=>'#ecfeff'],
        ['label'=>'Formateurs', 'value'=>$stats['formateurs'], 'icon'=>'bi-person-badge',   'color'=>'#7c3aed', 'bg'=>'#f5f3ff'],
        ['label'=>'Salles',     'value'=>$stats['salles'],     'icon'=>'bi-building',       'color'=>'#059669', 'bg'=>'#ecfdf5'],
        ['label'=>'Séances',    'value'=>$stats['seances'],    'icon'=>'bi-calendar-check', 'color'=>'#d97706', 'bg'=>'#fffbeb'],
    ];
    @endphp
    @foreach($items as $item)
    <div class="col-6 col-md-4 col-xl">
        <div class="stat-card d-flex align-items-center gap-3">
            <div class="stat-icon" style="background:{{ $item['bg'] }};color:{{ $item['color'] }};">
                <i class="bi {{ $item['icon'] }}"></i>
            </div>
            <div>
                <div class="stat-value" style="color:{{ $item['color'] }};">{{ $item['value'] }}</div>
                <div class="stat-label">{{ $item['label'] }}</div>
            </div>
        </div>
    </div>
    @endforeach
</div>

{{-- Séances récentes --}}
<div class="table-card">
    <div class="table-card-header">
        <h5><i class="bi bi-clock-history me-2 text-primary"></i>Séances récemment planifiées</h5>
        <a href="{{ route('admin.seances.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-circle me-1"></i>Planifier
        </a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Matière</th><th>Groupe</th><th>Formateur</th><th>Salle</th><th>Jour</th><th>Créneau</th><th>Type</th>
                </tr>
            </thead>
            <tbody>
                @forelse($seancesRecentes as $s)
                <tr>
                    <td class="fw-500">{{ $s->matiere }}</td>
                    <td><span class="badge bg-primary bg-opacity-10 text-primary">{{ $s->groupe->code }}</span></td>
                    <td>{{ $s->formateur->prenom }} {{ $s->formateur->nom }}</td>
                    <td><span class="badge {{ $s->salle->type === 'SC' ? 'badge-sc' : 'badge-sm' }}">{{ $s->salle->code }}</span></td>
                    <td>{{ $s->jour }}</td>
                    <td>Créneau {{ $s->creneau }}</td>
                    <td>
                        @php $colors=['Cours'=>'primary','TP'=>'success','TD'=>'warning']; @endphp
                        <span class="badge bg-{{ $colors[$s->type_seance] ?? 'secondary' }}">{{ $s->type_seance }}</span>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">Aucune séance planifiée</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
