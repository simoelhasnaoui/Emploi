@extends('layouts.app')
@section('title', 'Tableau de bord Admin')

@section('content')
    <div class="topbar">
        <h1 class="echo-title" data-text="Tableau de Bord">
            <span>Tableau de Bord</span>
        </h1>
        <div class="text-muted d-flex align-items-center gap-2"
            style="font-size:10px; font-weight:700; text-transform:uppercase; letter-spacing:1px;">
            <i class="bi bi-clock"></i>
            <span>{{ now()->format('d/m/Y H:i') }}</span>
        </div>
    </div>

    {{-- Stats --}}
    <div class="row g-3 mb-5">
        @php
            $items = [
                ['label' => 'Filières', 'value' => $stats['filieres'], 'icon' => 'bi-collection'],
                ['label' => 'Groupes', 'value' => $stats['groupes'], 'icon' => 'bi-people'],
                ['label' => 'Formateurs', 'value' => $stats['formateurs'], 'icon' => 'bi-person-badge'],
                ['label' => 'Salles', 'value' => $stats['salles'], 'icon' => 'bi-building'],
                ['label' => 'Séances', 'value' => $stats['seances'], 'icon' => 'bi-calendar-check'],
            ];
        @endphp
        @foreach($items as $item)
            <div class="col-6 col-md-4 col-xl">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="bi {{ $item['icon'] }}"></i>
                    </div>
                    <div class="stat-value">{{ $item['value'] }}</div>
                    <div class="stat-label">{{ $item['label'] }}</div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Séances récentes --}}
    <div class="table-card">
        <div class="table-card-header">
            <h5 class="text-uppercase" style="letter-spacing: 1px; font-weight: 700;">
                <i class="bi bi-clock-history me-2"></i>Sessions Récentes
            </h5>
            <a href="{{ route('admin.seances.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-square me-2"></i>Planifier
            </a>
        </div>
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>Module</th>
                        <th>Groupe</th>
                        <th>Formateur</th>
                        <th>Salle</th>
                        <th>Jour</th>
                        <th>Créneau</th>
                        <th>Type</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($seancesRecentes as $s)
                        <tr>
                            <td class="fw-bold" style="color: var(--primary);">{{ $s->matiere }}</td>
                            <td><span class="badge"
                                    style="border: 1px solid var(--primary); color: var(--primary); border-radius: 0; font-size: 10px;">{{ $s->groupe->code }}</span>
                            </td>
                            <td class="text-muted" style="font-size: 13px;">{{ $s->formateur->prenom }} {{ $s->formateur->nom }}
                            </td>
                            <td><span class="badge"
                                    style="background: var(--text-color); border-radius: 0; font-size: 10px;">{{ $s->salle->code }}</span>
                            </td>
                            <td class="text-uppercase" style="font-size: 11px;">{{ $s->jour }}</td>
                            <td style="font-size: 11px;">C{{ $s->creneau }}</td>
                            <td>
                                @php $colors = ['Cours' => '#349fba', 'TP' => '#10b981', 'TD' => '#f59e0b']; @endphp
                                <span class="badge"
                                    style="border-radius: 0; border: 1px solid {{ $colors[$s->type_seance] ?? '#64748b' }}; color: {{ $colors[$s->type_seance] ?? '#64748b' }}; font-size: 9px; font-weight: 700;">
                                    {{ strtoupper($s->type_seance) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-5" style="letter-spacing: 1px;">Aucune séance
                                planifiée</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection