{{-- Sidebar dynamique selon le rôle --}}
<aside class="sidebar">
    <div class="sidebar-brand">
        <div class="d-flex align-items-center gap-2 mb-1">
            <div style="width:32px;height:32px;border-radius:8px;background:linear-gradient(135deg,#349fba,#06b6d4);display:flex;align-items:center;justify-content:center;">
                <i class="bi bi-calendar3 text-white" style="font-size:.9rem;"></i>
            </div>
            <div>
                <div class="brand-name">Emploi du Temps</div>
                <div class="brand-sub">Pôle Digital & IA</div>
            </div>
        </div>
    </div>

    <nav class="sidebar-nav">
        @if(auth()->user()->isAdmin())
            <div class="sidebar-section-label">Principal</div>
            <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> Tableau de bord
            </a>

            <div class="sidebar-section-label">Gestion</div>
            <a href="{{ route('admin.filieres.index') }}" class="sidebar-link {{ request()->routeIs('admin.filieres*') ? 'active' : '' }}">
                <i class="bi bi-collection"></i> Filières
            </a>
            <a href="{{ route('admin.groupes.index') }}" class="sidebar-link {{ request()->routeIs('admin.groupes*') ? 'active' : '' }}">
                <i class="bi bi-people"></i> Groupes
            </a>
            <a href="{{ route('admin.formateurs.index') }}" class="sidebar-link {{ request()->routeIs('admin.formateurs*') ? 'active' : '' }}">
                <i class="bi bi-person-badge"></i> Formateurs
            </a>
            <a href="{{ route('admin.salles.index') }}" class="sidebar-link {{ request()->routeIs('admin.salles*') ? 'active' : '' }}">
                <i class="bi bi-building"></i> Salles
            </a>

            <div class="sidebar-section-label">Planification</div>
            <a href="{{ route('admin.seances.index') }}" class="sidebar-link {{ request()->routeIs('admin.seances.index') ? 'active' : '' }}">
                <i class="bi bi-calendar3"></i> Emploi du Temps
            </a>
            <a href="{{ route('admin.seances.create') }}" class="sidebar-link {{ request()->routeIs('admin.seances.create') ? 'active' : '' }}">
                <i class="bi bi-plus-circle"></i> Planifier Séance
            </a>

        @elseif(auth()->user()->isFormateur())
            <div class="sidebar-section-label">Mon espace</div>
            <a href="{{ route('formateur.dashboard') }}" class="sidebar-link {{ request()->routeIs('formateur.dashboard') ? 'active' : '' }}">
                <i class="bi bi-calendar3"></i> Mon Emploi du Temps
            </a>
            <a href="{{ route('formateur.recherche') }}" class="sidebar-link {{ request()->routeIs('formateur.recherche') ? 'active' : '' }}">
                <i class="bi bi-search"></i> Rechercher
            </a>
            <a href="{{ route('formateur.profil') }}" class="sidebar-link {{ request()->routeIs('formateur.profil') ? 'active' : '' }}">
                <i class="bi bi-person-circle"></i> Mon Profil
            </a>
        @endif
    </nav>

    <div class="sidebar-footer">
        <div class="user-name">{{ auth()->user()->name }}</div>
        <div class="user-info">
            <span class="badge bg-primary bg-opacity-25 text-primary" style="font-size:.65rem;">
                {{ ucfirst(auth()->user()->role) }}
            </span>
        </div>
        <form method="POST" action="{{ route('logout') }}" class="mt-2">
            @csrf
            <button type="submit" class="btn btn-sm w-100 text-white" style="background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.15);font-size:.75rem;">
                <i class="bi bi-box-arrow-right"></i> Déconnexion
            </button>
        </form>
    </div>
</aside>
