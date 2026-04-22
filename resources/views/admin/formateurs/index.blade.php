@extends('layouts.app')
@section('title', 'Formateurs')
@section('content')
<div class="topbar">
    <h1 class="echo-title" data-text="Formateurs">
        <span>Formateurs</span>
    </h1>
    <a href="{{ route('admin.formateurs.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-square me-2"></i>Nouveau Formateur
    </a>
</div>

<div class="table-card">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr><th>Matricule</th><th>Nom Complet</th><th>Email</th><th>Spécialité</th><th>Téléphone</th><th>Séances</th><th class="text-end pe-4">Actions</th></tr>
            </thead>
            <tbody>
                @forelse($formateurs as $f)
                <tr>
                    <td><span class="badge" style="background: var(--text-color); color: #fff; border-radius: 0; font-size: 10px; font-weight: 700;">{{ $f->matricule }}</span></td>
                    <td class="fw-700" style="font-family: 'Clash Display', sans-serif; font-size: 0.95rem;">{{ $f->prenom }} {{ $f->nom }}</td>
                    <td class="text-muted" style="font-size: 13px;">{{ $f->email }}</td>
                    <td style="font-size: 13px;">{{ $f->specialite ?? '—' }}</td>
                    <td style="font-size: 13px;">{{ $f->telephone ?? '—' }}</td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-calendar-check text-muted" style="font-size: 12px;"></i>
                            <span class="fw-700" style="color: var(--primary);">{{ $f->seances_count }}</span>
                        </div>
                    </td>
                    <td class="text-end pe-4">
                        <div class="d-flex gap-1 justify-content-end">
                            <a href="{{ route('admin.formateurs.edit', $f) }}" class="btn btn-sm btn-outline-primary" style="padding: 4px 8px;"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('admin.formateurs.destroy', $f) }}" method="POST" class="d-inline confirm-delete-form">
                                @csrf @method('DELETE')
                                <button type="button" class="btn btn-sm btn-outline-danger btn-delete-trigger" style="padding: 4px 8px; border-radius: 0;">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-5" style="letter-spacing: 1px;">Aucun formateur</td></tr>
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
                title: 'SUPPRIMER LE FORMATEUR',
                message: 'Voulez-vous vraiment supprimer ce formateur ? Cette action est irréversible.'
            });
            if (confirmed) form.submit();
        });
    });
});
</script>
@endpush
@endsection
