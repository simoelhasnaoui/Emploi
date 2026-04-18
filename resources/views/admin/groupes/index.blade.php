@extends('layouts.app')
@section('title', 'Groupes')
@section('content')
<div class="topbar">
    <h1 class="page-title"><i class="bi bi-people me-2 text-primary"></i>Groupes</h1>
    <a href="{{ route('admin.groupes.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-circle me-1"></i>Nouveau Groupe
    </a>
</div>
<div class="table-card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr><th>Code</th><th>Filière</th><th>Option</th><th>Année</th><th>Séances</th><th>Stagiaires</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @forelse($groupes as $g)
                <tr>
                    <td><span class="badge bg-primary bg-opacity-10 text-primary fw-600">{{ $g->code }}</span></td>
                    <td>{{ $g->filiere->nom }}</td>
                    <td class="text-muted">{{ $g->filiere->option_name ?? '—' }}</td>
                    <td><span class="badge {{ $g->annee==1 ? 'bg-info' : 'bg-warning text-dark' }}">{{ $g->annee }}ère année</span></td>
                    <td><span class="badge bg-secondary">{{ $g->seances_count }}</span></td>
                    <td><span class="badge bg-secondary">{{ $g->stagiaires_count }}</span></td>
                    <td>
                        <a href="{{ route('admin.groupes.edit', $g) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('admin.groupes.destroy', $g) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Supprimer ce groupe ?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">Aucun groupe</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
