{{-- Sidebar Suisse Minimaliste --}}
<aside class="sidebar">
    <div class="sidebar-brand">
        <a href="{{ route('dashboard') }}" class="text-decoration-none">
            <x-application-logo style="height: 40px; width: auto; max-width: 120px; object-fit: contain;" />
            <div class="brand-name">DIGITAL & IA.</div>

        </a>
    </div>

    <nav class="sidebar-nav">
        @if(auth()->user()->isAdmin())
            <div class="sidebar-section-label">Principal</div>
            <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> Tableau de Bord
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

            <div class="sidebar-section-label">Calendrier</div>
            <a href="{{ route('admin.seances.index') }}" class="sidebar-link {{ request()->routeIs('admin.seances.index') ? 'active' : '' }}">
                <i class="bi bi-calendar3"></i> Emploi du Temps
            </a>
            <a href="{{ route('admin.seances.create') }}" class="sidebar-link {{ request()->routeIs('admin.seances.create') ? 'active' : '' }}">
                <i class="bi bi-plus-square"></i> Planifier
            </a>

        @elseif(auth()->user()->isFormateur())
            <div class="sidebar-section-label">Espace Formateur</div>
            <a href="{{ route('formateur.dashboard') }}" class="sidebar-link {{ request()->routeIs('formateur.dashboard') ? 'active' : '' }}">
                <i class="bi bi-calendar-event"></i> Mon Planning
            </a>
            <a href="{{ route('formateur.recherche') }}" class="sidebar-link {{ request()->routeIs('formateur.recherche') ? 'active' : '' }}">
                <i class="bi bi-search"></i> Recherche
            </a>
            <a href="{{ route('formateur.profil') }}" class="sidebar-link {{ request()->routeIs('formateur.profil') ? 'active' : '' }}">
                <i class="bi bi-shield-lock"></i> Mon Profil
            </a>
        @endif
    </nav>

    <div class="sidebar-footer">
        <div class="user-name">{{ auth()->user()->name }}</div>
        <div class="user-role">{{ auth()->user()->role == 'admin' ? 'Administrateur' : 'Formateur' }}</div>
        
        <form method="POST" action="{{ route('logout') }}" class="mt-3">
            @csrf
            <button type="submit" class="btn btn-outline-primary btn-sm w-100 text-uppercase" style="font-size: 10px; letter-spacing: 1px;">
                <i class="bi bi-box-arrow-right me-1"></i> Déconnexion
            </button>
        </form>
    </div>
</aside>
