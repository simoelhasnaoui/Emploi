@extends('layouts.app')
@section('title', 'Salles')
@section('content')
<div class="topbar">
    <h1 class="echo-title" data-text="Salles">
        <span>Salles</span>
    </h1>
    <a href="{{ route('admin.salles.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-square me-2"></i>Nouvelle Salle
    </a>
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="table-card">
            <div class="table-card-header">
                <h5 class="text-uppercase" style="letter-spacing: 1px; font-weight: 700;">
                    <i class="bi bi-easel me-2"></i>Salles de Cours (SC)
                </h5>
            </div>
            <div class="p-4">
                @foreach($salles->where('type','SC') as $s)
                <div class="d-flex align-items-center justify-content-between py-3 {{ !$loop->last ? 'border-bottom' : '' }}">
                    <div class="d-flex align-items-center gap-3">
                        <span class="badge" style="background: var(--text-color); color: #fff; border-radius: 0; font-size: 11px; font-weight: 700; width: 60px; text-align: center;">{{ $s->code }}</span>
                        <div>
                            <div class="text-uppercase fw-700" style="font-size: 10px; letter-spacing: 1px; color: var(--primary);">{{ $s->capacite }} Places</div>
                            <div class="text-muted" style="font-size: 11px;">{{ $s->seances_count }} sessions planifiées</div>
                        </div>
                    </div>
                    <div class="d-flex gap-1">
                        <a href="{{ route('admin.salles.edit', $s) }}" class="btn btn-sm btn-outline-primary" style="padding: 4px 8px;"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('admin.salles.destroy', $s) }}" method="POST" class="d-inline confirm-delete-form">
                            @csrf @method('DELETE')
                            <button type="button" class="btn btn-sm btn-outline-danger btn-delete-trigger" style="padding: 4px 8px; border-radius: 0;">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="table-card">
            <div class="table-card-header">
                <h5 class="text-uppercase" style="letter-spacing: 1px; font-weight: 700;">
                    <i class="bi bi-pc-display me-2"></i>Salles Multimédia (SM)
                </h5>
            </div>
            <div class="p-4">
                @foreach($salles->where('type','SM') as $s)
                <div class="d-flex align-items-center justify-content-between py-3 {{ !$loop->last ? 'border-bottom' : '' }}">
                    <div class="d-flex align-items-center gap-3">
                        <span class="badge" style="background: var(--primary); color: #fff; border-radius: 0; font-size: 11px; font-weight: 700; width: 60px; text-align: center;">{{ $s->code }}</span>
                        <div>
                            <div class="text-uppercase fw-700" style="font-size: 10px; letter-spacing: 1px; color: var(--text-color);">{{ $s->capacite }} Places</div>
                            <div class="text-muted" style="font-size: 11px;">{{ $s->seances_count }} sessions planifiées</div>
                        </div>
                    </div>
                    <div class="d-flex gap-1">
                        <a href="{{ route('admin.salles.edit', $s) }}" class="btn btn-sm btn-outline-primary" style="padding: 4px 8px;"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('admin.salles.destroy', $s) }}" method="POST" class="d-inline confirm-delete-form">
                            @csrf @method('DELETE')
                            <button type="button" class="btn btn-sm btn-outline-danger btn-delete-trigger" style="padding: 4px 8px; border-radius: 0;">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.btn-delete-trigger').forEach(btn => {
        btn.addEventListener('click', async function(e) {
            const form = this.closest('form');
            const confirmed = await window.confirmSwiss({
                title: 'SUPPRIMER LA SALLE',
                message: 'Voulez-vous vraiment supprimer cette salle ? Cette action est irréversible.'
            });
            if (confirmed) form.submit();
        });
    });
});
</script>
@endpush
@endsection
