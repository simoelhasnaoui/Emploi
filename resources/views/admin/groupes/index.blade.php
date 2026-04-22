@extends('layouts.app')
@section('title', 'Groupes')
@section('content')
<div class="topbar">
    <h1 class="echo-title" data-text="Groupes">
        <span>Groupes</span>
    </h1>
    <a href="{{ route('admin.groupes.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-square me-2"></i>Nouveau Groupe
    </a>
</div>

<div class="table-card">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr><th>Code</th><th>Filière</th><th>Option</th><th>Année</th><th>Séances</th><th>Stagiaires</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @forelse($groupes as $g)
                <tr>
                    <td><span class="badge" style="border: 1px solid var(--primary); color: var(--primary); border-radius: 0; font-size: 10px; font-weight: 700;">{{ $g->code }}</span></td>
                    <td class="fw-700" style="font-family: 'Clash Display', sans-serif; font-size: 0.9rem;">{{ $g->filiere->nom }}</td>
                    <td class="text-muted" style="font-size: 12px;">{{ $g->filiere->option_name ?? '—' }}</td>
                    <td>
                        <span class="badge" style="background: {{ $g->annee == 1 ? 'var(--primary)' : 'var(--text-color)' }}; color: #fff; border-radius: 0; font-size: 9px; text-transform: uppercase; letter-spacing: 1px;">
                            {{ $g->annee }}ÈRE ANNÉE
                        </span>
                    </td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-calendar-check text-muted" style="font-size: 12px;"></i>
                            <span class="fw-700" style="color: var(--primary);">{{ $g->seances_count }}</span>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-person-fill text-muted" style="font-size: 12px;"></i>
                            <span class="fw-700" style="color: var(--primary);">{{ $g->stagiaires_count }}</span>
                        </div>
                    </td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('admin.groupes.edit', $g) }}" class="btn btn-sm btn-outline-primary" style="padding: 4px 8px;"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('admin.groupes.destroy', $g) }}" method="POST" class="d-inline"
                                onsubmit="return confirm('Supprimer ce groupe ?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" style="padding: 4px 8px; border-radius: 0;"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-5" style="letter-spacing: 1px;">Aucun groupe</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
