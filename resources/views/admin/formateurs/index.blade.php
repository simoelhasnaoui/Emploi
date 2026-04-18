@extends('layouts.app')
@section('title', 'Formateurs')
@section('content')
<div class="topbar">
    <h1 class="page-title"><i class="bi bi-person-badge me-2 text-primary"></i>Formateurs</h1>
    <a href="{{ route('admin.formateurs.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-circle me-1"></i>Nouveau Formateur
    </a>
</div>
<div class="table-card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr><th>Matricule</th><th>Nom Complet</th><th>Email</th><th>Spécialité</th><th>Téléphone</th><th>Séances</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @forelse($formateurs as $f)
                <tr>
                    <td><span class="badge bg-dark bg-opacity-10 text-dark fw-600">{{ $f->matricule }}</span></td>
                    <td class="fw-500">{{ $f->prenom }} {{ $f->nom }}</td>
                    <td class="text-muted">{{ $f->email }}</td>
                    <td>{{ $f->specialite ?? '—' }}</td>
                    <td>{{ $f->telephone ?? '—' }}</td>
                    <td><span class="badge bg-secondary">{{ $f->seances_count }}</span></td>
                    <td>
                        <a href="{{ route('admin.formateurs.edit', $f) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('admin.formateurs.destroy', $f) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Supprimer ce formateur ?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">Aucun formateur</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
