@extends('layouts.app')
@section('title', 'Filières')
@section('content')
<div class="topbar">
    <h1 class="page-title"><i class="bi bi-collection me-2 text-primary"></i>Filières</h1>
    <a href="{{ route('admin.filieres.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-circle me-1"></i>Nouvelle Filière
    </a>
</div>
<div class="table-card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr><th>#</th><th>Code</th><th>Nom</th><th>Option</th><th>Niveau</th><th>Groupes</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @forelse($filieres as $f)
                <tr>
                    <td class="text-muted">{{ $f->id }}</td>
                    <td><span class="badge bg-primary bg-opacity-10 text-primary fw-600">{{ $f->code }}</span></td>
                    <td class="fw-500">{{ $f->nom }}</td>
                    <td>{{ $f->option_name ?? '—' }}</td>
                    <td><span class="badge {{ $f->niveau==1 ? 'bg-info' : 'bg-warning text-dark' }}">{{ $f->niveau }}ère année</span></td>
                    <td><span class="badge bg-secondary">{{ $f->groupes_count }}</span></td>
                    <td>
                        <a href="{{ route('admin.filieres.edit', $f) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('admin.filieres.destroy', $f) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Supprimer cette filière ?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">Aucune filière</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
