<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Emploi du Temps — Pôle Digital & IA</title>

    <!-- Typography: Clash Display & Satoshi from Fontshare -->
    <link href="https://api.fontshare.com/v2/css?f[]=clash-display@700&f[]=satoshi@500,700&display=swap"
        rel="stylesheet">
    <link rel="icon" type="image/png" href="{{ asset('images/Logo-CMC.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --primary: #06b6d4;
            --primary-dark: #0891b2;
            --bg-color: #f8fafc;
            --text-color: #0f172a;
            --muted-cyan: #a5d8e5;
            --echo-1: rgba(6, 182, 212, 0.6);
            --echo-2: rgba(6, 182, 212, 0.4);
            --echo-3: rgba(6, 182, 212, 0.2);
            --echo-4: rgba(6, 182, 212, 0.1);
            --transition: 700ms cubic-bezier(0.77, 0, 0.175, 1);
        }

        /* Override Bootstrap Primary */
        .btn-primary {
            background-color: var(--primary) !important;
            border-color: var(--primary) !important;
            color: #fff !important;
        }

        .btn-primary:hover {
            background-color: var(--primary-dark) !important;
            border-color: var(--primary-dark) !important;
        }

        .btn-outline-primary {
            color: var(--primary) !important;
            border-color: var(--primary) !important;
        }

        .btn-outline-primary:hover {
            background-color: var(--primary) !important;
            border-color: var(--primary) !important;
            color: #fff !important;
        }

        .text-primary {
            color: var(--primary) !important;
        }

        .bg-primary {
            background-color: var(--primary) !important;
        }

        .border-primary {
            border-color: var(--primary) !important;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            -webkit-font-smoothing: antialiased;
        }

        body {
            background-color: var(--bg-color);
            color: var(--text-color);
            font-family: 'Satoshi', sans-serif;
            font-weight: 500;
        }

        h1,
        h2,
        h3 {
            font-family: 'Clash Display', sans-serif;
            text-transform: uppercase;
            letter-spacing: -0.05em;
            line-height: 0.9;
        }

        /* ── Sticky Header ── */
        header {
            position: sticky;
            top: 0;
            width: 100%;
            height: 80px;
            background: rgba(248, 250, 252, 0.9);
            backdrop-filter: blur(12px);
            z-index: 1000;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 5%;
            border-bottom: 1px solid rgba(52, 159, 186, 0.1);
        }

        .logo-section {
            display: flex;
            align-items: center;
            gap: 1rem;
            text-decoration: none;
            color: inherit;
        }

        .logo-text {
            font-family: 'Clash Display', sans-serif;
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--primary);
        }

        .auth-pill {
            padding: 10px 24px;
            border: 1px solid var(--primary);
            border-radius: 9999px;
            font-size: 14px;
            font-weight: 700;
            text-transform: uppercase;
            text-decoration: none;
            color: var(--primary);
            transition: all 0.3s ease;
        }

        .auth-pill:hover {
            background: var(--primary);
            color: #fff;
        }

        /* ── Hero Section (Echo Stack) ── */
        .hero {
            padding: 6rem 5% 4rem;
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            position: relative;
        }

        .echo-container {
            position: relative;
            font-size: 8vw;
            margin-bottom: 2rem;
            user-select: none;
        }

        .echo-layer {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            white-space: nowrap;
            pointer-events: none;
        }

        .echo-layer-1 {
            color: var(--echo-4);
            transform: translate(-0.16em, -0.16em);
        }

        .echo-layer-2 {
            color: var(--echo-3);
            transform: translate(-0.12em, -0.12em);
        }

        .echo-layer-3 {
            color: var(--echo-2);
            transform: translate(-0.08em, -0.08em);
        }

        .echo-layer-4 {
            color: var(--echo-1);
            transform: translate(-0.04em, -0.04em);
        }

        .echo-main {
            position: relative;
            z-index: 10;
            color: var(--primary);
        }

        .hero p {
            font-size: 1.2rem;
            color: var(--primary);
            opacity: 0.7;
            max-width: 600px;
            line-height: 1.4;
            letter-spacing: 0.05em;
        }

        /* ── Search Form ── */
        .search-container {
            max-width: 1000px;
            margin: 0 auto 4rem;
            padding: 0 5%;
        }

        .search-form {
            background: #fff;
            padding: 2.5rem;
            border: 1px solid rgba(52, 159, 186, 0.15);
            display: grid;
            grid-template-columns: 2fr 1fr auto;
            gap: 24px;
            align-items: end;
        }

        .field-group {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }

        .field-label {
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: var(--primary);
        }

        /* ── SwissSelect Component ── */
        .swiss-select-container {
            position: relative;
            width: 100%;
            user-select: none;
        }

        .swiss-select-original {
            position: absolute;
            opacity: 0;
            pointer-events: none;
            width: 0;
            height: 0;
        }

        .swiss-select-display {
            background: #fff;
            border: 1px solid rgba(52, 159, 186, 0.2);
            padding: 0 1.25rem;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 14px;
            color: var(--text-color);
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.165, 0.84, 0.44, 1);
        }

        .swiss-select-container:hover .swiss-select-display {
            border-color: var(--primary);
            background: rgba(52, 159, 186, 0.02);
        }

        .swiss-select-container.open .swiss-select-display {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(52, 159, 186, 0.1);
        }

        .swiss-select-display::after {
            content: '';
            font-family: 'bootstrap-icons';
            font-size: 10px;
            color: var(--primary);
            transition: transform 0.3s ease;
        }

        .swiss-select-container.open .swiss-select-display::after {
            transform: rotate(180deg);
        }

        .swiss-select-dropdown {
            position: absolute;
            top: calc(100% + 5px);
            left: 0;
            width: 100%;
            background: #fff;
            border: 1px solid var(--primary);
            z-index: 2000;
            display: none;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .swiss-select-container.open .swiss-select-dropdown {
            display: block;
        }

        .swiss-select-search {
            padding: 10px;
            border-bottom: 1px solid rgba(52, 159, 186, 0.1);
            background: rgba(52, 159, 186, 0.03);
        }

        .swiss-select-search input {
            width: 100%;
            border: 1px solid rgba(52, 159, 186, 0.2);
            background: #fff;
            padding: 8px 12px;
            font-size: 12px;
            font-family: 'Satoshi', sans-serif;
            outline: none;
        }

        .swiss-select-search input:focus {
            border-color: var(--primary);
        }

        .swiss-select-options {
            max-height: 250px;
            overflow-y: auto;
            text-align: left;
        }

        .swiss-select-option {
            padding: 12px 1.25rem;
            font-size: 13px;
            color: var(--text-color);
            cursor: pointer;
            transition: all 0.2s;
            border-left: 0 solid var(--primary);
        }

        .swiss-select-option:hover {
            background: rgba(52, 159, 186, 0.05);
            color: var(--primary);
            border-left-width: 4px;
        }

        .swiss-select-option.selected {
            background: var(--primary);
            color: #fff;
            font-weight: 700;
        }

        .swiss-select-option.hidden {
            display: none;
        }

        .swiss-select-no-results {
            padding: 15px;
            font-size: 12px;
            color: var(--primary);
            text-align: center;
            opacity: 0.6;
            display: none;
        }

        @media (max-width: 768px) {
            .swiss-select-dropdown {
                position: fixed;
                top: auto;
                bottom: 0;
                left: 0;
                border: none;
                border-top: 1px solid var(--primary);
            }

            .swiss-select-container.open::before {
                content: '';
                position: fixed;
                top: 0;
                left: 0;
                width: 100vw;
                height: 100vh;
                background: rgba(0, 0, 0, 0.3);
                z-index: 1999;
                backdrop-filter: blur(2px);
            }
        }

        .btn-search {
            height: 50px;
            padding: 0 2rem;
            background: var(--primary);
            color: #fff;
            border: none;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        .btn-search:disabled {
            background: var(--muted-cyan);
            cursor: not-allowed;
        }

        .btn-search:hover:not(:disabled) {
            background: var(--primary-dark);
        }

        /* ── Timetable Grid ── */
        .content-section {
            max-width: 1200px;
            margin: 0 auto 6rem;
            padding: 0 5%;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid var(--primary);
        }

        .section-title {
            font-size: 2rem;
            color: var(--primary);
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        /* ── Footer ── */
        footer {
            padding: 4rem 5% 2rem;
            background: #fff;
            border-top: 1px solid rgba(52, 159, 186, 0.1);
            text-align: center;
        }

        .footer-logo {
            font-family: 'Clash Display', sans-serif;
            font-size: 1.2rem;
            color: var(--primary);
            margin-bottom: 1rem;
        }

        .footer-copy {
            font-size: 12px;
            color: var(--muted-cyan);
            letter-spacing: 0.1em;
            text-transform: uppercase;
        }

        @media (max-width: 768px) {
            .search-form {
                grid-template-columns: 1fr;
                padding: 1.5rem;
            }

            .section-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }

            .echo-container {
                font-size: 12vw;
            }
        }
    </style>
</head>

<body>

    <header>
        <a href="/" class="logo-section">
            <x-application-logo style="height: 40px; width: auto;" />
            <span class="logo-text">DIGITAL & IA.</span>
        </a>
        <nav class="d-flex align-items-center gap-3">
            @auth
                @if(auth()->user()->role !== 'stagiaire')
                    <a href="{{ route('dashboard') }}" class="auth-pill">Mon Espace</a>
                @endif
                <form method="POST" action="{{ route('logout') }}" class="m-0">
                    @csrf
                    <button type="submit" class="auth-pill" style="background: none; cursor: pointer;">
                        Déconnexion
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="auth-pill">Connexion</a>
            @endauth
        </nav>
    </header>

    <main>
        <!-- Hero: Echo Stack -->
        <section class="hero">
            <div class="echo-container">
                <div class="echo-layer echo-layer-1">EMPLOIS DU TEMPS</div>
                <div class="echo-layer echo-layer-2">EMPLOIS DU TEMPS</div>
                <div class="echo-layer echo-layer-3">EMPLOIS DU TEMPS</div>
                <div class="echo-layer echo-layer-4">EMPLOIS DU TEMPS</div>
                <div class="echo-main">EMPLOIS DU TEMPS</div>
            </div>
            <p>Accédez à votre planning avec précision et clarté.</p>
        </section>

        <!-- Search Section -->
        <div class="search-container">
            <form method="GET" action="{{ route('home') }}" class="search-form" id="publicSearchForm">
                <div class="field-group">
                    <span class="field-label">Filière</span>
                    <select id="filiere_sel">
                        <option value="">— Sélectionner une filière —</option>
                        @foreach($filieres as $f)
                            <option value="{{ $f->id }}" {{ request('filiere_id') == $f->id ? 'selected' : '' }}>
                                {{ $f->nom }} @if($f->option_name)({{ $f->option_name }})@endif
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="field-group">
                    <span class="field-label">Groupe</span>
                    <select name="groupe_id" id="groupe_sel">
                        <option value="">— Groupe —</option>
                        @foreach($groupes as $g)
                            <option value="{{ $g->id }}" {{ request('groupe_id') == $g->id ? 'selected' : '' }}>{{ $g->code }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn-search" id="btn_search" disabled>
                    <i class="bi bi-search me-2"></i>RECHERCHER
                </button>
            </form>
        </div>

        <!-- Timetable Section -->
        @if(request()->filled('groupe_id'))
            <section class="content-section">
                <div class="section-header">
                    <h2 class="section-title">
                        <span style="opacity: 0.3">GROUPE</span> <span
                            id="selected_groupe_code">{{ $groupes->firstWhere('id', request('groupe_id'))->code ?? '' }}</span>
                    </h2>
                    <a href="{{ route('public.export.pdf', request()->query()) }}" class="auth-pill" id="publicPdfLink"
                        style="border-width: 1px;">
                        <i class="bi bi-file-earmark-pdf me-2"></i>PDF
                    </a>
                </div>

                @include('partials.grille')
            </section>
        @endif
    </main>

    <footer>
        <div class="footer-logo">DIGITAL & IA.</div>
        <div class="footer-copy">&copy; {{ now()->year }} Pôle Digital & IA — Système de Gestion des Emplois du Temps
        </div>
    </footer>

    <script>
        class SwissSelect {
            constructor(select) {
                this.select = select;
                this.container = null;
                this.display = null;
                this.dropdown = null;
                this.searchInput = null;
                this.optionsList = null;
                this.init();
            }

            init() {
                if (this.select.parentElement.classList.contains('swiss-select-container')) return;

                this.container = document.createElement('div');
                this.container.className = 'swiss-select-container';
                this.select.classList.add('swiss-select-original');
                this.select.parentElement.insertBefore(this.container, this.select);
                this.container.appendChild(this.select);

                this.display = document.createElement('div');
                this.display.className = 'swiss-select-display';
                this.container.appendChild(this.display);

                this.dropdown = document.createElement('div');
                this.dropdown.className = 'swiss-select-dropdown';
                this.container.appendChild(this.dropdown);

                this.searchContainer = document.createElement('div');
                this.searchContainer.className = 'swiss-select-search';
                this.searchInput = document.createElement('input');
                this.searchInput.placeholder = 'Rechercher...';
                this.searchContainer.appendChild(this.searchInput);
                this.dropdown.appendChild(this.searchContainer);

                this.optionsList = document.createElement('div');
                this.optionsList.className = 'swiss-select-options';
                this.dropdown.appendChild(this.optionsList);

                this.noResults = document.createElement('div');
                this.noResults.className = 'swiss-select-no-results';
                this.noResults.textContent = 'Aucun résultat trouvé';
                this.dropdown.appendChild(this.noResults);

                this.render();
                this.bindEvents();

                this.observer = new MutationObserver(() => this.render());
                this.observer.observe(this.select, { childList: true });
            }

            render() {
                this.optionsList.innerHTML = '';
                const options = Array.from(this.select.options);

                if (options.length > 0) {
                    const selectedOpt = options.find(o => o.selected) || options[0];
                    this.display.textContent = selectedOpt.textContent;
                } else {
                    this.display.textContent = '—';
                }

                options.forEach((opt, idx) => {
                    const div = document.createElement('div');
                    div.className = 'swiss-select-option' + (opt.selected ? ' selected' : '');
                    div.textContent = opt.textContent;
                    div.dataset.value = opt.value;
                    div.addEventListener('click', (e) => {
                        e.stopPropagation();
                        this.select.value = opt.value;
                        this.select.dispatchEvent(new Event('change', { bubbles: true }));
                        this.close();
                    });
                    this.optionsList.appendChild(div);
                });
            }

            bindEvents() {
                this.display.addEventListener('click', (e) => {
                    e.stopPropagation();
                    document.querySelectorAll('.swiss-select-container').forEach(c => {
                        if (c !== this.container) c.classList.remove('open');
                    });
                    this.container.classList.toggle('open');
                    if (this.container.classList.contains('open')) {
                        this.searchInput.value = '';
                        this.filter('');
                        setTimeout(() => this.searchInput.focus(), 100);
                    }
                });

                this.searchInput.addEventListener('input', (e) => this.filter(e.target.value));
                this.searchInput.addEventListener('click', (e) => e.stopPropagation());

                this.select.addEventListener('change', () => {
                    this.render();
                });

                window.addEventListener('click', () => this.close());
            }

            filter(query) {
                query = query.toLowerCase();
                const options = this.optionsList.querySelectorAll('.swiss-select-option');
                let found = false;
                options.forEach(opt => {
                    const match = opt.textContent.toLowerCase().includes(query);
                    opt.classList.toggle('hidden', !match);
                    if (match) found = true;
                });
                this.noResults.style.display = found ? 'none' : 'block';
            }

            close() {
                this.container.classList.remove('open');
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            function initSwissSelects() {
                document.querySelectorAll('select:not(.swiss-select-original)').forEach(s => {
                    new SwissSelect(s);
                });
            }
            initSwissSelects();
            setInterval(initSwissSelects, 1000);

            // Filtre AJAX Logic
            const filiereSel = document.getElementById('filiere_sel');
            const groupeSel = document.getElementById('groupe_sel');
            const btnSearch = document.getElementById('btn_search');

            if (groupeSel.value) btnSearch.disabled = false;

            filiereSel.addEventListener('change', function () {
                const id = this.value;
                groupeSel.innerHTML = '<option value="">— Chargement... —</option>';
                btnSearch.disabled = true;

                if (!id) {
                    groupeSel.innerHTML = '<option value="">— Groupe —</option>';
                    return;
                }

                fetch(`/groupes?filiere_id=${id}`)
                    .then(r => r.json())
                    .then(data => {
                        groupeSel.innerHTML = '<option value="">— Sélectionner un groupe —</option>';
                        data.forEach(g => {
                            groupeSel.innerHTML += `<option value="${g.id}">${g.code}</option>`;
                        });
                    });
            });

            groupeSel.addEventListener('change', function () {
                btnSearch.disabled = !this.value;
            });

            // Intercept Search Form
            const searchForm = document.getElementById('publicSearchForm');
            if (searchForm) {
                searchForm.addEventListener('submit', function (e) {
                    e.preventDefault();
                    if (!groupeSel.value) return;

                    const formData = new FormData(this);
                    // Add the selected groupe_id to params
                    const params = new URLSearchParams(formData);
                    params.set('groupe_id', groupeSel.value);
                    const url = `${this.action}?${params.toString()}`;

                    if (window.updateGrille) {
                        window.updateGrille(url);

                        // Update PDF link
                        const pdfLink = document.getElementById('publicPdfLink');
                        if (pdfLink) {
                            const exportUrl = new URL('{{ route("public.export.pdf") }}', window.location.origin);
                            params.forEach((v, k) => exportUrl.searchParams.set(k, v));
                            pdfLink.setAttribute('href', exportUrl.toString());
                        }

                        // Update Title
                        const selectedCode = groupeSel.options[groupeSel.selectedIndex]?.text;
                        const titleSpan = document.getElementById('selected_groupe_code');
                        if (titleSpan) titleSpan.textContent = selectedCode;
                    } else {
                        // Fallback
                        window.location.href = url;
                    }
                });
            }
        });
    </script>

    @stack('scripts')
</body>

</html>