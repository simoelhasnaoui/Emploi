@extends('layouts.app')
@section('title', 'Salles')
@section('content')
<div class="topbar">
    <h1 class="page-title"><i class="bi bi-building me-2 text-primary"></i>Salles</h1>
    <a href="{{ route('admin.salles.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-circle me-1"></i>Nouvelle Salle
    </a>
</div>
<div class="row g-3 mb-3">
    <div class="col-md-6">
        <div class="table-card p-3">
            <h6 class="fw-600 mb-3"><i class="bi bi-easel me-2 text-primary"></i>Salles de Cours (SC)</h6>
            @foreach($salles->where('type','SC') as $s)
            <div class="d-flex align-items-center justify-content-between py-2 border-bottom">
                <div>
                    <span class="badge badge-sc fw-600">{{ $s->code }}</span>
                    <span class="text-muted ms-2" style="font-size:.8rem;">{{ $s->capacite }} places</span>
                    <span class="badge bg-secondary ms-1" style="font-size:.65rem;">{{ $s->seances_count }} séances</span>
                </div>
                <div class="d-flex gap-1">
                    <a href="{{ route('admin.salles.edit', $s) }}" class="btn btn-xs btn-outline-primary" style="padding:.2rem .5rem;font-size:.75rem;"><i class="bi bi-pencil"></i></a>
                    <form action="{{ route('admin.salles.destroy', $s) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer ?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-xs btn-outline-danger" style="padding:.2rem .5rem;font-size:.75rem;"><i class="bi bi-trash"></i></button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    <div class="col-md-6">
        <div class="table-card p-3">
            <h6 class="fw-600 mb-3"><i class="bi bi-pc-display me-2 text-success"></i>Salles Multimédia (SM)</h6>
            @foreach($salles->where('type','SM') as $s)
            <div class="d-flex align-items-center justify-content-between py-2 border-bottom">
                <div>
                    <span class="badge badge-sm fw-600">{{ $s->code }}</span>
                    <span class="text-muted ms-2" style="font-size:.8rem;">{{ $s->capacite }} places</span>
                    <span class="badge bg-secondary ms-1" style="font-size:.65rem;">{{ $s->seances_count }} séances</span>
                </div>
                <div class="d-flex gap-1">
                    <a href="{{ route('admin.salles.edit', $s) }}" class="btn btn-xs btn-outline-primary" style="padding:.2rem .5rem;font-size:.75rem;"><i class="bi bi-pencil"></i></a>
                    <form action="{{ route('admin.salles.destroy', $s) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer ?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-xs btn-outline-danger" style="padding:.2rem .5rem;font-size:.75rem;"><i class="bi bi-trash"></i></button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
