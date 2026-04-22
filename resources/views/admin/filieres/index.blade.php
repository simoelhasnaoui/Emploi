@extends('layouts.app')
@section('title', 'Filières')
@section('content')
<div class="topbar">
    <h1 class="echo-title" data-text="Filières">
        <span>Filières</span>
    </h1>
    <a href="{{ route('admin.filieres.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-square me-2"></i>Nouvelle Filière
    </a>
</div>

<div class="table-card">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr><th>#</th><th>Code</th><th>Nom</th><th>Option</th><th>Niveau</th><th>Groupes</th><th class="text-end pe-4">Actions</th></tr>
            </thead>
            <tbody>
                @forelse($filieres as $f)
                <tr>
                    <td class="text-muted" style="font-size: 11px;">#{{ $f->id }}</td>
                    <td><span class="badge" style="border: 1px solid var(--primary); color: var(--primary); border-radius: 0; font-size: 10px; font-weight: 700;">{{ $f->code }}</span></td>
                    <td class="fw-700" style="font-family: 'Clash Display', sans-serif; font-size: 0.95rem;">{{ $f->nom }}</td>
                    <td class="text-muted" style="font-size: 13px;">{{ $f->option_name ?? '—' }}</td>
                    <td>
                        <span class="badge" style="background: {{ $f->niveau == 1 ? 'var(--primary)' : 'var(--text-color)' }}; color: #fff; border-radius: 0; font-size: 9px; text-transform: uppercase; letter-spacing: 1px;">
                            {{ $f->niveau }}ÈRE ANNÉE
                        </span>
                    </td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-people-fill text-muted" style="font-size: 12px;"></i>
                            <span class="fw-700" style="color: var(--primary);">{{ $f->groupes_count }}</span>
                        </div>
                    </td>
                    <td class="text-end pe-4">
                        <div class="d-flex gap-1 justify-content-end">
                            <a href="{{ route('admin.filieres.edit', $f) }}" class="btn btn-sm btn-outline-primary" style="padding: 4px 8px;"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('admin.filieres.destroy', $f) }}" method="POST" class="d-inline confirm-delete-form">
                                @csrf @method('DELETE')
                                <button type="button" class="btn btn-sm btn-outline-danger btn-delete-trigger" style="padding: 4px 8px; border-radius: 0;">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-5" style="letter-spacing: 1px;">Aucune filière</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.btn-delete-trigger').forEach(btn => {
        btn.addEventListener('click', async function(e) {
            const form = this.closest('form');
            const confirmed = await window.confirmSwiss({
                title: 'SUPPRIMER LA FILIÈRE',
                message: 'Voulez-vous vraiment supprimer cette filière ? Cette action est irréversible.'
            });
            if (confirmed) form.submit();
        });
    });
});
</script>
@endpush
@endsection
