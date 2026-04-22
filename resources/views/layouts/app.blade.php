<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Emploi du Temps') — Pôle Digital & IA</title>

    <!-- Typography: Satoshi & Clash Display -->
    <link href="https://api.fontshare.com/v2/css?f[]=satoshi@500,700,900&f[]=clash-display@700&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" href="{{ asset('images/Logo-CMC.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --primary: #06b6d4;
            --primary-dark: #0891b2;
            --bg-color: #f8fafc;
            --text-color: #0f172a;
            --sidebar-w: 260px;
            --echo-1: rgba(6, 182, 212, 0.6);
            --echo-2: rgba(6, 182, 212, 0.4);
            --echo-3: rgba(6, 182, 212, 0.2);
            --echo-4: rgba(6, 182, 212, 0.1);
        }

        /* Override Bootstrap Primary */
        .btn-primary { background-color: var(--primary) !important; border-color: var(--primary) !important; color: #fff !important; }
        .btn-primary:hover { background-color: var(--primary-dark) !important; border-color: var(--primary-dark) !important; }
        .btn-outline-primary { color: var(--primary) !important; border-color: var(--primary) !important; }
        .btn-outline-primary:hover { background-color: var(--primary) !important; border-color: var(--primary) !important; color: #fff !important; }
        .text-primary { color: var(--primary) !important; }
        .bg-primary { background-color: var(--primary) !important; }
        .border-primary { border-color: var(--primary) !important; }

        * {
            box-sizing: border-box;
            -webkit-font-smoothing: antialiased;
        }

        body {
            background-color: var(--bg-color);
            color: var(--text-color);
            font-family: 'Satoshi', sans-serif;
            font-weight: 500;
            margin: 0;
            min-height: 100vh;
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        .brand-name {
            font-family: 'Clash Display', sans-serif;
            text-transform: uppercase;
            letter-spacing: -0.04em;
        }

        /* ── Sidebar (Swiss Minimal) ── */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: var(--sidebar-w);
            background: #fff;
            border-right: 1px solid rgba(52, 159, 186, 0.15);
            padding: 0;
            z-index: 1000;
            display: flex;
            flex-direction: column;
        }

        .sidebar-brand {
            padding: 2.5rem 1.5rem 1.5rem;
            border-bottom: 1px solid rgba(52, 159, 186, 0.1);
            text-align: center;
        }

        .brand-name {
            font-size: 1.1rem;
            color: var(--primary);
            margin-top: 0.5rem;
        }

        .brand-sub {
            font-size: 10px;
            color: var(--primary);
            opacity: 0.5;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-top: 4px;
        }

        .sidebar-nav {
            padding: 1.5rem 0;
            flex: 1;
            overflow-y: auto;
        }

        .sidebar-section-label {
            font-size: 10px;
            font-weight: 700;
            color: var(--primary);
            opacity: 0.4;
            text-transform: uppercase;
            letter-spacing: 0.15em;
            padding: 1.5rem 1.5rem 0.5rem;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 0.75rem 1.5rem;
            color: var(--text-color);
            text-decoration: none;
            font-size: 0.8rem;
            text-transform: uppercase;
            font-weight: 700;
            letter-spacing: 0.05em;
            transition: all 0.2s;
            border-left: 0 solid var(--primary);
        }

        .sidebar-link:hover,
        .sidebar-link.active {
            color: var(--primary);
            background: rgba(52, 159, 186, 0.05);
            border-left-width: 4px;
        }

        .sidebar-link i {
            font-size: 1.1rem;
        }

        .sidebar-footer {
            padding: 1.5rem;
            border-top: 1px solid rgba(52, 159, 186, 0.1);
        }

        .user-name {
            font-family: 'Clash Display', sans-serif;
            font-weight: 700;
            font-size: 0.9rem;
            color: var(--primary);
        }

        .user-role {
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--text-color);
            opacity: 0.5;
        }

        /* ── Main Content ── */
        .main-content {
            margin-left: var(--sidebar-w);
            padding: 2.5rem;
            min-height: 100vh;
        }

        /* ── Topbar / Header ── */
        .topbar {
            background: transparent;
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 3rem;
            padding-bottom: 1.5rem;
            border-bottom: 1px solid var(--primary);
        }

        /* ── Typographic Echo Stack (Global Class) ── */
        .echo-title {
            position: relative;
            font-family: 'Clash Display', sans-serif;
            font-size: 2.5rem;
            line-height: 0.9;
            text-transform: uppercase;
            letter-spacing: -0.05em;
            color: var(--primary);
            user-select: none;
            display: inline-block;
        }

        .echo-title .echo-layer {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            white-space: nowrap;
        }

        .echo-title .echo-layer-1 {
            color: var(--echo-4);
            transform: translate(-0.08em, -0.08em);
            z-index: 1;
        }

        .echo-title .echo-layer-2 {
            color: var(--echo-2);
            transform: translate(-0.04em, -0.04em);
            z-index: 5;
        }

        .echo-title .echo-main {
            position: relative;
            z-index: 10;
            display: block;
        }

        /* ── Stat Cards ── */
        .stat-card {
            background: #fff;
            border: 1px solid rgba(52, 159, 186, 0.15);
            padding: 1.5rem;
            transition: transform 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            border-color: var(--primary);
        }

        .stat-icon {
            font-size: 1.5rem;
            color: var(--primary);
            margin-bottom: 1rem;
        }

        .stat-value {
            font-family: 'Clash Display', sans-serif;
            font-size: 2.5rem;
            color: var(--primary);
            line-height: 0.9;
        }

        .stat-label {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: var(--text-color);
            opacity: 0.5;
            margin-top: 0.5rem;
        }

        /* ── Tables ── */
        .table-card {
            background: #fff;
            border: 1px solid rgba(52, 159, 186, 0.15);
            overflow: hidden;
        }

        .table-card-header {
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid rgba(52, 159, 186, 0.15);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .table-card-header h5 {
            font-size: 1.1rem;
            color: var(--primary);
            margin: 0;
        }

        .table thead th {
            background: var(--bg-color);
            color: var(--primary);
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            padding: 1rem 1.5rem;
            border-bottom: 1px solid var(--primary);
            font-weight: 700;
        }

        .table tbody td {
            padding: 1rem 1.5rem;
            vertical-align: middle;
            border-bottom: 1px solid rgba(52, 159, 186, 0.05);
        }

        /* ── Buttons ── */
        .btn {
            border-radius: 0;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            font-size: 12px;
            padding: 10px 20px;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background: var(--primary);
            border: 1px solid var(--primary);
            color: #fff;
        }

        .btn-primary:hover {
            background: var(--primary-dark);
            border-color: var(--primary-dark);
        }

        .btn-outline-primary {
            border-color: var(--primary);
            color: var(--primary);
        }

        .btn-outline-primary:hover {
            background: var(--primary);
            color: #fff;
        }

        /* ── Forms ── */
        .form-card {
            background: #fff;
            border: 1px solid rgba(52, 159, 186, 0.15);
            padding: 2rem;
        }

        .form-label {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: var(--primary);
            margin-bottom: 0.5rem;
        }

        .form-control,
        .form-select,
        select {
            border-radius: 0;
            border: 1px solid rgba(52, 159, 186, 0.2);
            font-size: 14px;
            padding: 0.75rem 1.25rem;
            height: 50px;
            transition: all 0.3s cubic-bezier(0.165, 0.84, 0.44, 1);
            background-color: #fff;
            cursor: pointer;
        }

        .form-control:hover,
        .form-select:hover,
        select:hover {
            border-color: var(--primary);
            background-color: rgba(52, 159, 186, 0.02);
        }

        .form-control:focus,
        .form-select:focus,
        select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(52, 159, 186, 0.1);
            background-color: #fff;
            outline: none;
        }

        /* ── Alerts ── */
        .alert {
            border-radius: 0;
            border: none;
            border-left: 4px solid;
            padding: 1rem 1.5rem;
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .alert-success {
            background: #f0fdf4;
            border-color: #10b981;
            color: #065f46;
        }

        .alert-danger {
            background: #fef2f2;
            border-color: #ef4444;
            color: #991b1b;
        }

        .alert-warning {
            background: #fffbeb;
            border-color: #f59e0b;
            color: #92400e;
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .main-content {
                margin-left: 0;
                padding: 1.5rem;
            }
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
            content: '\f282';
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

        /* ── Toast Notifications ── */
        .toast-container {
            position: fixed;
            top: 2rem;
            right: 2rem;
            z-index: 9999;
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
            pointer-events: none;
        }

        .toast-custom {
            pointer-events: auto;
            min-width: 320px;
            background: #fff;
            border-left: 4px solid var(--primary);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            padding: 1.25rem 1.5rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            animation: toast-in 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards;
            border-radius: 4px;
        }

        .toast-custom--error { border-left-color: #ef4444; }
        .toast-custom--warning { border-left-color: #f59e0b; }
        .toast-custom--info { border-left-color: #3b82f6; }

        .toast-custom i {
            font-size: 1.25rem;
            color: var(--primary);
        }
        .toast-custom--error i { color: #ef4444; }

        .toast-custom span {
            font-size: 13px;
            font-weight: 600;
            color: var(--text-color);
        }

        @keyframes toast-in {
            from { transform: translateX(120%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }

        .toast-custom.out {
            animation: toast-out 0.3s ease-in forwards;
        }

        @keyframes toast-out {
            from { transform: translateX(0); opacity: 1; }
            to { transform: translateX(120%); opacity: 0; }
        }

        /* ── Drag & Drop Utilities ── */
        .sortable-ghost {
            opacity: 0.2 !important;
            border: 2px dashed rgba(52, 159, 186, 0.3) !important;
            background: rgba(52, 159, 186, 0.03) !important;
            border-radius: 10px;
            transform: scale(0.96);
        }
        .sortable-drag {
            opacity: 1 !important;
            transform: rotate(1.5deg) scale(1.04);
            box-shadow:
                0 20px 40px rgba(15, 23, 42, 0.12),
                0 8px 16px rgba(52, 159, 186, 0.08) !important;
            cursor: grabbing !important;
            border-radius: 10px;
            z-index: 9999;
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .main-content {
                margin-left: 0;
                padding: 1.5rem;
            }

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
    </style>
    @stack('styles')
</head>

<body>

    @auth
        @include('layouts.sidebar')
    @endauth

    <div class="{{ auth()->check() ? 'main-content' : '' }}">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-x-circle-fill me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('generated_password'))
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <i class="bi bi-key-fill me-2"></i>
                <span class="d-block mb-2">Mot de passe temporaire pour
                    <strong>{{ session('generated_password_email') }}</strong> :</span>
                <code class="user-select-all d-inline-block px-2 py-1 bg-white border"
                    style="font-size: 1rem; letter-spacing: 0.05em;">{{ session('generated_password') }}</code>
                <span class="d-block mt-2 small text-uppercase" style="opacity: 0.85;">Copiez-le maintenant — il ne sera
                    plus affiché après avoir quitté cette page.</span>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>

    <link href="https://fonts.cdnfonts.com/css/clash-display" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.2/Sortable.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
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

                // Watch for changes and dynamic content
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

        /* ── SwissSelect Initialization ── */
        document.addEventListener('DOMContentLoaded', () => {
            function initSwissSelects() {
                // Ensure SwissSelect doesn't double-init
                document.querySelectorAll('select:not(.swiss-select-original)').forEach(s => {
                    new SwissSelect(s);
                });
            }
            initSwissSelects();
            setInterval(initSwissSelects, 2000);
        });

        /* ── Toast System ── */
        window.showToast = function(message, type = 'success') {
            const container = document.getElementById('toast-container');
            if (!container) return;
            const icons = { 
                success: 'bi-check-circle-fill', 
                error: 'bi-exclamation-octagon-fill', 
                warning: 'bi-exclamation-triangle-fill', 
                info: 'bi-info-circle-fill' 
            };
            const toast = document.createElement('div');
            toast.className = `toast-custom toast-custom--${type}`;
            toast.innerHTML = `<i class="bi ${icons[type] || icons.info}"></i><span>${message}</span>`;
            container.appendChild(toast);
            setTimeout(() => { 
                toast.classList.add('out'); 
                setTimeout(() => toast.remove(), 300); 
            }, 4000);
        };

        /* ── AJAX Helper ── */
        window.fetchAjax = async function(url, options = {}) {
            const token = document.querySelector('meta[name="csrf-token"]').content;
            const merged = {
                ...options,
                headers: { 
                    'Content-Type': 'application/json', 
                    'X-Requested-With': 'XMLHttpRequest', 
                    'X-CSRF-TOKEN': token, 
                    ...(options.headers || {}) 
                }
            };
            const res = await fetch(url, merged);
            const data = await res.json();
            
            if (!res.ok && !data.require_confirmation) {
                let errStr = data.message || 'Erreur serveur';
                if (data.errors) {
                    if (Array.isArray(data.errors)) {
                        errStr = data.errors.join(', ');
                    } else if (typeof data.errors === 'object') {
                        errStr = Object.values(data.errors).flat().join(', ');
                    }
                }
                throw new Error(errStr);
            }
            return data;
        };

        /* ── Global Confirmation Utility ── */
        window.confirmSwiss = function({ title, message }) {
            return new Promise((resolve) => {
                const modalEl = document.getElementById('confirmSwissModal');
                if (!modalEl) return resolve(false);
                
                if (title) document.getElementById('confirmSwissTitle').textContent = title;
                if (message) document.getElementById('confirmSwissMessage').textContent = message;
                
                const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
                const confirmBtn = document.getElementById('confirmSwissBtn');
                
                // Manage focus layer transition
                document.body.classList.add('confirm-focus-active');

                const onConfirm = () => {
                    modal.hide();
                    resolve(true);
                    confirmBtn.removeEventListener('click', onConfirm);
                };
                
                confirmBtn.onclick = onConfirm; 
                
                modalEl.addEventListener('hidden.bs.modal', () => {
                    document.body.classList.remove('confirm-focus-active');
                    resolve(false);
                }, { once: true });
                
                modal.show();
            });
        };
    </script>

    {{-- Toast Container --}}
    <div class="toast-container" id="toast-container"></div>
    
    @include('partials.common-modals')
    @stack('modals')
    @stack('scripts')
</body>
</html>