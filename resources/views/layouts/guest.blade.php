<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Connexion — Pôle Digital & IA</title>

    <!-- Typography: Clash Display & Satoshi -->
    <link href="https://api.fontshare.com/v2/css?f[]=clash-display@700&f[]=satoshi@500,700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        :root {
            --primary: #349fba;
            --primary-dark: #2a8299;
            --bg-color: #f8fafc;
            --text-color: #0f172a;
            --echo-text: rgba(255, 255, 255, 0.05);
        }

        body {
            font-family: 'Satoshi', sans-serif;
            background: radial-gradient(circle at 10% 20%, rgba(52, 159, 186, 1) 0%, rgba(30, 100, 120, 1) 90%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            overflow: hidden;
            position: relative;
        }

        /* ── Decorative Background ── */
        .bg-decor {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-15deg);
            font-family: 'Clash Display', sans-serif;
            font-size: 25vw;
            font-weight: 700;
            color: var(--echo-text);
            white-space: nowrap;
            pointer-events: none;
            z-index: 0;
            user-select: none;
        }

        .login-card {
            background: #fff;
            border: 1px solid rgba(255, 255, 255, 0.2);
            width: 100%;
            max-width: 480px;
            padding: 4rem 3.5rem;
            box-shadow: 0 50px 100px rgba(0,0,0,0.15);
            position: relative;
            z-index: 10;
        }

        .brand-name {
            font-family: 'Clash Display', sans-serif;
            font-size: 1.8rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: -0.04em;
            color: var(--primary);
            margin-bottom: 2.5rem;
        }

        .form-label {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: var(--primary);
            margin-bottom: 0.6rem;
            display: block;
            text-align: left;
        }

        .form-control {
            border-radius: 0;
            border: 1px solid rgba(52, 159, 186, 0.15);
            padding: 0.75rem 1.25rem;
            height: 52px;
            font-size: 14px;
            transition: all 0.3s cubic-bezier(0.165, 0.84, 0.44, 1);
            background-color: #fff;
        }

        .form-control:hover { border-color: var(--primary); background-color: rgba(52, 159, 186, 0.02); }
        .form-control:focus { border-color: var(--primary); box-shadow: 0 0 0 4px rgba(52, 159, 186, 0.1); background-color: #fff; }

        .btn-primary {
            background: var(--primary);
            border: none;
            border-radius: 0;
            padding: 1.1rem;
            font-weight: 700;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.15em;
            width: 100%;
            transition: all 0.3s ease;
            margin-top: 1rem;
        }
        .btn-primary:hover { background: var(--primary-dark); transform: translateY(-2px); box-shadow: 0 10px 20px rgba(52, 159, 186, 0.2); }

        .login-back-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--primary);
            font-weight: 700;
            font-size: 12px;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            text-decoration: none;
            border: 1px solid rgba(52, 159, 186, 0.35);
            padding: 0.65rem 1rem;
            transition: background 0.2s ease, border-color 0.2s ease, opacity 0.2s;
        }
        .login-back-btn:hover {
            background: rgba(52, 159, 186, 0.06);
            border-color: var(--primary);
            text-decoration: none;
            opacity: 1;
        }
        .text-muted { font-size: 12px; letter-spacing: 0.05em; color: #64748b !important; }
        a { color: var(--primary); text-decoration: none; font-weight: 700; transition: opacity 0.2s; }
        a:hover { opacity: 0.8; text-decoration: underline; }

        /* ── SwissSelect Component ── */
        .swiss-select-container { position: relative; width: 100%; user-select: none; }
        .swiss-select-original { position: absolute; opacity: 0; pointer-events: none; width: 0; height: 0; }
        
        .swiss-select-display {
            background: #fff; border: 1px solid rgba(52, 159, 186, 0.2);
            padding: 0 1.25rem; height: 50px; display: flex; align-items: center; justify-content: space-between;
            font-size: 14px; color: var(--text-color); cursor: pointer;
            transition: all 0.3s cubic-bezier(0.165, 0.84, 0.44, 1);
            text-align: left;
        }
        .swiss-select-container:hover .swiss-select-display { border-color: var(--primary); background: rgba(52, 159, 186, 0.02); }
        .swiss-select-container.open .swiss-select-display { border-color: var(--primary); box-shadow: 0 0 0 4px rgba(52, 159, 186, 0.1); }
        .swiss-select-display::after {
            content: '\F32D'; font-family: 'bootstrap-icons'; font-size: 10px; color: var(--primary);
            transition: transform 0.3s ease;
        }
        .swiss-select-container.open .swiss-select-display::after { transform: rotate(180deg); }

        .swiss-select-dropdown {
            position: absolute; top: calc(100% + 5px); left: 0; width: 100%;
            background: #fff; border: 1px solid var(--primary); z-index: 2000;
            display: none; box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            text-align: left;
        }
        .swiss-select-container.open .swiss-select-dropdown { display: block; }

        .swiss-select-search {
            padding: 10px; border-bottom: 1px solid rgba(52, 159, 186, 0.1);
            background: rgba(52, 159, 186, 0.03);
        }
        .swiss-select-search input {
            width: 100%; border: 1px solid rgba(52, 159, 186, 0.2); background: #fff;
            padding: 8px 12px; font-size: 12px; font-family: 'Satoshi', sans-serif; outline: none;
        }
        .swiss-select-search input:focus { border-color: var(--primary); }

        .swiss-select-options { max-height: 200px; overflow-y: auto; }
        .swiss-select-option {
            padding: 12px 1.25rem; font-size: 13px; color: var(--text-color); cursor: pointer;
            transition: all 0.2s; border-left: 0 solid var(--primary);
        }
        .swiss-select-option:hover { background: rgba(52, 159, 186, 0.05); color: var(--primary); border-left-width: 4px; }
        .swiss-select-option.selected { background: var(--primary); color: #fff; font-weight: 700; }
        .swiss-select-option.hidden { display: none; }
        .swiss-select-no-results { padding: 15px; font-size: 12px; color: var(--primary); text-align: center; opacity: 0.6; display: none; }

        @media (max-width: 768px) {
            .swiss-select-dropdown { position: fixed; top: auto; bottom: 0; left: 0; border: none; border-top: 1px solid var(--primary); }
            .swiss-select-container.open::before {
                content: ''; position: fixed; top: 0; left: 0; width: 100vw; height: 100vh;
                background: rgba(0,0,0,0.3); z-index: 1999; backdrop-filter: blur(2px);
            }
        }
    </style>
    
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
            setInterval(initSwissSelects, 2000);
        });
    </script>
</head>
<body>
    <div class="bg-decor">DIGITAL & IA.</div>
    
    <div class="login-card text-center">
        <div class="brand-name">Digital & IA.</div>

        {{ $slot }}
    </div>
</body>
</html>
