{{-- Partial réutilisable : grille hebdomadaire — premium Swiss timetable --}}
    @once('weekly-grid-styles-inline')
        <style>
            /* ══════════════════════════════════════════════════════
               WEEKLY GRID — Premium Swiss Timetable
               ══════════════════════════════════════════════════════ */

            .weekly-grid-wrap {
                overflow-x: auto;
                border-radius: 14px;
                background: #fff;
                box-shadow:
                    0 1px 3px rgba(15, 23, 42, 0.04),
                    0 8px 32px rgba(52, 159, 186, 0.06);
                border: 1px solid rgba(52, 159, 186, 0.10);
            }

            /* Subtle inner shadow for depth */
            .weekly-grid-wrap::-webkit-scrollbar {
                height: 6px;
            }
            .weekly-grid-wrap::-webkit-scrollbar-track {
                background: rgba(52, 159, 186, 0.04);
                border-radius: 0 0 14px 14px;
            }
            .weekly-grid-wrap::-webkit-scrollbar-thumb {
                background: rgba(52, 159, 186, 0.2);
                border-radius: 3px;
            }
            .weekly-grid-wrap::-webkit-scrollbar-thumb:hover {
                background: rgba(52, 159, 186, 0.35);
            }

            table.weekly-grid {
                display: table !important;
                width: 100%;
                border-collapse: separate;
                border-spacing: 0;
                table-layout: fixed;
                min-width: 960px;
            }

            .weekly-grid thead,
            .weekly-grid tbody,
            .weekly-grid tr {
                display: revert !important;
            }

            .weekly-grid th,
            .weekly-grid td {
                display: table-cell !important;
            }

            /* ── Header Row ── */
            .weekly-grid thead th {
                background: linear-gradient(180deg, rgba(52, 159, 186, 0.06) 0%, rgba(52, 159, 186, 0.02) 100%);
                color: var(--primary);
                font-family: 'Satoshi', sans-serif;
                font-size: 10.5px;
                font-weight: 700;
                letter-spacing: 0.12em;
                text-transform: uppercase;
                text-align: center;
                vertical-align: middle;
                padding: 16px 12px;
                border-bottom: 2px solid rgba(52, 159, 186, 0.18);
                border-right: 1px solid rgba(52, 159, 186, 0.06);
                position: relative;
            }

            .weekly-grid thead th:first-child {
                width: 130px;
                color: rgba(15, 23, 42, 0.55);
                background: linear-gradient(180deg, rgba(15, 23, 42, 0.03) 0%, rgba(15, 23, 42, 0.01) 100%);
                border-right: 2px solid rgba(52, 159, 186, 0.12);
                font-size: 9.5px;
                letter-spacing: 0.15em;
            }

            .weekly-grid thead th:last-child {
                border-right: none;
            }

            /* Active day highlight */
            .weekly-grid thead th.today-col {
                color: #fff;
                background: linear-gradient(180deg, var(--primary) 0%, var(--primary-dark) 100%);
                border-bottom-color: var(--primary-dark);
            }

            /* ── Body Cells ── */
            .weekly-grid tbody td {
                border-right: 1px solid rgba(52, 159, 186, 0.06);
                border-bottom: 1px solid rgba(52, 159, 186, 0.06);
                vertical-align: top;
                padding: 8px;
                min-height: 130px;
                background: #fff;
                transition: background 0.2s ease;
            }

            .weekly-grid tbody tr:nth-child(even) td:not(.weekly-grid__creneau) {
                background: rgba(248, 250, 252, 0.7);
            }

            .weekly-grid tbody td:last-child {
                border-right: none;
            }

            /* Today column highlight */
            .weekly-grid tbody td.today-col {
                background: rgba(52, 159, 186, 0.025);
            }
            .weekly-grid tbody tr:nth-child(even) td.today-col:not(.weekly-grid__creneau) {
                background: rgba(52, 159, 186, 0.04);
            }

            /* ── Row entrance animation ── */
            @keyframes gridRowIn {
                from {
                    opacity: 0;
                    transform: translateY(12px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }
            .weekly-grid tbody tr {
                animation: gridRowIn 0.45s cubic-bezier(0.16, 1, 0.3, 1) both;
            }
            .weekly-grid tbody tr:nth-child(1) { animation-delay: 0.04s; }
            .weekly-grid tbody tr:nth-child(2) { animation-delay: 0.08s; }
            .weekly-grid tbody tr:nth-child(3) { animation-delay: 0.12s; }
            .weekly-grid tbody tr:nth-child(4) { animation-delay: 0.16s; }

            /* ── Créneau Column (left sidebar) ── */
            .weekly-grid__creneau {
                width: 130px;
                text-align: center;
                vertical-align: middle !important;
                background: linear-gradient(
                    160deg,
                    rgba(52, 159, 186, 0.08) 0%,
                    rgba(52, 159, 186, 0.02) 100%
                ) !important;
                border-right: 2px solid rgba(52, 159, 186, 0.12) !important;
                padding: 14px 12px !important;
                position: relative;
            }

            .weekly-grid__slot-num {
                display: block;
                font-family: 'Clash Display', sans-serif;
                font-weight: 700;
                font-size: 1.15rem;
                color: var(--primary);
                line-height: 1;
                letter-spacing: -0.02em;
            }

            .weekly-grid__slot-time {
                display: inline-block;
                margin-top: 6px;
                font-size: 9.5px;
                font-weight: 700;
                letter-spacing: 0.08em;
                color: rgba(15, 23, 42, 0.4);
                text-transform: uppercase;
                background: rgba(52, 159, 186, 0.06);
                padding: 3px 8px;
                border-radius: 4px;
            }

            /* ── Session Card ── */
            .weekly-grid .seance-card-inner {
                display: flex;
                flex-direction: column;
                gap: 6px;
                min-height: 100%;
                padding: 12px 12px 10px;
                margin: 0 auto;
                max-width: 100%;
                border-radius: 10px;
                border: 1px solid rgba(52, 159, 186, 0.10);
                background: linear-gradient(168deg, #fff 0%, rgba(248, 250, 252, 0.95) 100%);
                box-shadow:
                    0 1px 2px rgba(15, 23, 42, 0.04),
                    0 4px 12px rgba(15, 23, 42, 0.03);
                text-align: center;
                align-items: center;
                transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
                position: relative;
                overflow: hidden;
                cursor: grab;
            }

            /* Colored top accent bar */
            .weekly-grid .seance-card-inner::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                height: 3px;
                border-radius: 10px 10px 0 0;
                background: var(--card-accent, var(--primary));
                opacity: 0.85;
                transition: opacity 0.25s ease;
            }

            .weekly-grid .seance-card-inner:hover {
                transform: translateY(-3px);
                box-shadow:
                    0 8px 24px rgba(15, 23, 42, 0.06),
                    0 2px 8px rgba(52, 159, 186, 0.08);
                border-color: rgba(52, 159, 186, 0.20);
            }
            .weekly-grid .seance-card-inner:hover::before {
                opacity: 1;
            }

            .weekly-grid .seance-card-inner:active {
                cursor: grabbing;
            }

            /* ── Card Content ── */
            .weekly-grid .matiere {
                font-family: 'Clash Display', sans-serif;
                font-weight: 700;
                font-size: 0.78rem;
                line-height: 1.2;
                color: var(--text-color);
                max-width: 100%;
                margin-top: 2px;
            }

            .weekly-grid .details {
                font-size: 10px;
                color: rgba(15, 23, 42, 0.55);
                line-height: 1.4;
                display: flex;
                align-items: center;
                gap: 4px;
            }

            .weekly-grid .details i {
                color: var(--primary);
                opacity: 0.65;
                font-size: 10px;
                flex-shrink: 0;
            }

            /* ── Type Badges ── */
            .weekly-grid .badge-type {
                display: inline-flex;
                align-items: center;
                margin-top: auto;
                padding: 3px 10px;
                border-radius: 6px;
                font-size: 9px;
                font-weight: 700;
                letter-spacing: 0.08em;
                text-transform: uppercase;
                transition: all 0.2s ease;
            }

            .weekly-grid .badge-type--cours {
                background: rgba(52, 159, 186, 0.08);
                color: var(--primary);
                border: 1px solid rgba(52, 159, 186, 0.18);
            }

            .weekly-grid .badge-type--tp {
                background: rgba(16, 185, 129, 0.08);
                color: #059669;
                border: 1px solid rgba(16, 185, 129, 0.18);
            }

            .weekly-grid .badge-type--td {
                background: rgba(245, 158, 11, 0.08);
                color: #b45309;
                border: 1px solid rgba(245, 158, 11, 0.18);
            }

            .weekly-grid .seance-card-inner:hover .badge-type--cours {
                background: rgba(52, 159, 186, 0.14);
            }
            .weekly-grid .seance-card-inner:hover .badge-type--tp {
                background: rgba(16, 185, 129, 0.14);
            }
            .weekly-grid .seance-card-inner:hover .badge-type--td {
                background: rgba(245, 158, 11, 0.14);
            }

            .weekly-grid .seance-card-inner.is-unlocked {
                border-color: var(--primary) !important;
                box-shadow: 0 0 0 3px rgba(52, 159, 186, 0.2), 0 8px 24px rgba(15, 23, 42, 0.08) !important;
                transform: translateY(-5px) !important;
                cursor: grabbing !important;
                animation: pulse-unlocked 2s infinite;
            }
            @keyframes pulse-unlocked {
                0% { box-shadow: 0 0 0 0px rgba(52, 159, 186, 0.4); }
                70% { box-shadow: 0 0 0 10px rgba(52, 159, 186, 0); }
                100% { box-shadow: 0 0 0 0px rgba(52, 159, 186, 0); }
            }

            /* ── Empty Cells ── */
            .weekly-grid .empty-cell {
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 1.1rem;
                color: rgba(52, 159, 186, 0.15);
                text-align: center;
                min-height: 110px;
                cursor: pointer;
                transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
                border-radius: 10px;
                border: 1.5px dashed rgba(52, 159, 186, 0.10);
                background: rgba(52, 159, 186, 0.01);
                position: relative;
            }

            .weekly-grid .empty-cell:hover {
                color: var(--primary);
                background: rgba(52, 159, 186, 0.04);
                border-color: rgba(52, 159, 186, 0.25);
                transform: scale(1.02);
            }

            .weekly-grid .empty-cell:hover i {
                animation: emptyPulse 1.2s ease infinite;
            }

            @keyframes emptyPulse {
                0%, 100% { transform: scale(1); opacity: 1; }
                50% { transform: scale(1.2); opacity: 0.7; }
            }

            /* ── Drop-Zone Highlighting ── */
            .weekly-grid .td-slot:has(.sortable-ghost) {
                background: rgba(52, 159, 186, 0.04) !important;
            }
            .weekly-grid .td-slot:has(.sortable-ghost) .empty-cell {
                display: none;
            }

            /* ── Enhanced Drag States ── */
            .weekly-grid .sortable-ghost {
                opacity: 0.25 !important;
                border: 2px dashed rgba(52, 159, 186, 0.3) !important;
                background: rgba(52, 159, 186, 0.03) !important;
                border-radius: 10px;
                transform: scale(0.96);
            }
            .weekly-grid .sortable-drag {
                opacity: 1 !important;
                transform: rotate(1.5deg) scale(1.04);
                box-shadow:
                    0 20px 40px rgba(15, 23, 42, 0.12),
                    0 8px 16px rgba(52, 159, 186, 0.08) !important;
                cursor: grabbing !important;
                border-radius: 10px;
                z-index: 9999;
            }

            /* ── Responsive helpers ── */
            @media (max-width: 1200px) {
                table.weekly-grid {
                    min-width: 880px;
                }
            }
        </style>
    @endonce
<div id="grille-ajax-container">
    {{-- Navigation de la semaine --}}
    <div class="d-flex align-items-center justify-content-between mb-3 px-1">
        <div class="d-flex gap-2">
            <a href="{{ request()->fullUrlWithQuery(['week' => $startOfWeek->copy()->subWeek()->toDateString()]) }}" class="btn btn-outline-primary btn-sm shadow-sm px-3 js-week-nav">
                <i class="bi bi-chevron-left me-1"></i>PRECÉDENT
            </a>
            <a href="{{ request()->fullUrlWithQuery(['week' => Carbon\Carbon::now()->toDateString()]) }}" class="btn btn-outline-secondary btn-sm shadow-sm px-3 js-week-nav">
                AUJOURD'HUI
            </a>
            <a href="{{ request()->fullUrlWithQuery(['week' => $startOfWeek->copy()->addWeek()->toDateString()]) }}" class="btn btn-outline-primary btn-sm shadow-sm px-3 js-week-nav">
                SUIVANT<i class="bi bi-chevron-right ms-1"></i>
            </a>
        </div>
        <div class="text-center">
            <div class="fw-700 text-uppercase text-primary small mb-0" style="letter-spacing: 2px; font-family: 'Clash Display';"> Semaine du </div>
            <div class="fw-800 h5 mb-0" style="font-family: 'Clash Display';">
                {{ $startOfWeek->translatedFormat('d F') }} — {{ $endOfWeek->translatedFormat('d F Y') }}
            </div>
        </div>
        <div class="d-none d-md-block">
            <span class="badge bg-light text-primary border border-primary border-opacity-10 py-2 px-3 fw-700" style="letter-spacing: 1px;">
                <i class="bi bi-calendar3 me-2"></i>S{{ $startOfWeek->weekOfYear }}
            </span>
        </div>
    </div>

    <div class="weekly-grid-wrap">
        <table class="weekly-grid">
            <thead>
                <tr>
                    <th style="width: 130px;">Jour / Date</th>
                    @foreach($jours as $jour)
                        @php 
                            $dateStr = $weekDates[$jour] ?? null;
                            $isToday = $dateStr === Carbon\Carbon::now()->toDateString();
                        @endphp
                        <th class="{{ $isToday ? 'today-col' : '' }}">
                            <div class="d-flex flex-column align-items-center">
                                <span class="mb-1">{{ $jour }}</span>
                                @if($dateStr)
                                    <span class="small opacity-50 fw-600" style="font-size: 9px; letter-spacing: 0.5px;">
                                        {{ Carbon\Carbon::parse($dateStr)->translatedFormat('d M') }}
                                    </span>
                                @endif
                            </div>
                        </th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach($creneaux as $num => $horaire)
                    <tr>
                        <td class="weekly-grid__creneau">
                            <span class="weekly-grid__slot-num">C{{ $num }}</span>
                            <span class="weekly-grid__slot-time">{{ $horaire['debut'] }} — {{ $horaire['fin'] }}</span>
                        </td>
                        @foreach($jours as $jour)
                            @php 
                                $dateStr = $weekDates[$jour] ?? null;
                                $isToday = $dateStr === Carbon\Carbon::now()->toDateString();
                            @endphp
                            <td class="td-slot {{ $isToday ? 'today-col' : '' }}" 
                                data-jour="{{ $jour }}" 
                                data-date="{{ $dateStr }}"
                                data-creneau="{{ $num }}">
                                @if(isset($seances[$jour][$num]) && count($seances[$jour][$num]) > 0)
                                    @foreach($seances[$jour][$num] as $s)
                                        @php
                                            $accentColor = $s->type_seance === 'Cours' ? 'var(--primary)' : ($s->type_seance === 'TP' ? '#10b981' : '#f59e0b');
                                            $badgeClass = $s->type_seance === 'Cours' ? 'badge-type--cours' : ($s->type_seance === 'TP' ? 'badge-type--tp' : 'badge-type--td');
                                        @endphp
                                        <div class="seance-card-inner draggable-card"
                                             data-seance-id="{{ $s->id }}"
                                             style="--card-accent: {{ $accentColor }};">
                                            <div class="matiere">{{ $s->matiere }}</div>

                                            <div class="d-flex flex-column gap-1 align-items-center w-100">
                                                @isset($s->groupe)
                                                    <div class="details"><i class="bi bi-people-fill"></i>{{ $s->groupe->code }}</div>
                                                @endisset
                                                @isset($s->formateur)
                                                    <div class="details"><i class="bi bi-person-fill"></i>{{ $s->formateur->prenom }} {{ $s->formateur->nom }}</div>
                                                @endisset
                                                <div class="details"><i class="bi bi-building-fill"></i>{{ $s->salle->code }}</div>
                                            </div>

                                            <div class="card-footer-row d-flex justify-content-center"><span class="badge-type {{ $badgeClass }}">{{ $s->type_seance }}</span></div>
                                        </div>
                                    @endforeach
                                @else
                                    {{-- Lien pour ajouter une séance si vide (Admin only via showModal) --}}
                                    @if(auth()->user()->isAdmin())
                                        <div class="empty-cell" onclick="showQuickAddModal('{{ $dateStr }}', '{{ $num }}')">
                                            <div class="empty-cell-icon"><i class="bi bi-plus-lg"></i></div>
                                            <div class="empty-cell-text">Libre</div>
                                        </div>
                                    @endif
                                @endif
                            </td>
                        @endforeach
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

@auth
@if(auth()->user()->isAdmin())
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    try {
        console.log('[Timetable] Initializing interactive layers...');

        window.__initTimetableLayers = function() {
            console.log('[Timetable] (Re)initializing layers...');
            initSortable();
            // Re-bind any select change listeners if they were inside (though they are not here)
        };

        window.showQuickAddModal = function(date, creneau) {
            const dateInput = document.getElementById('qa_date'); // I will add this ID to modals.blade.php
            const creneauInput = document.getElementById('qa_creneau');
            if (dateInput) dateInput.value = date;
            if (creneauInput) creneauInput.value = creneau;
            
            const modalEl = document.getElementById('quickAddModal');
            if (modalEl) {
                const modal = new bootstrap.Modal(modalEl);
                modal.show();
            }
        };
        window.__openQuickAdd = window.showQuickAddModal;

        const qaGroupeSelect = document.getElementById('qa_groupe');
        const qaMatiereSelect = document.getElementById('qa_matiere');
        
        if (qaGroupeSelect) {
            qaGroupeSelect.addEventListener('change', function() {
                const selected = this.options[this.selectedIndex];
                const filiereId = selected ? selected.dataset.filiere : null;
                
                if (filiereId) {
                    fetch(`/modules?filiere_id=${filiereId}`, { headers: { 'Accept': 'application/json' } })
                        .then(r => r.json())
                        .then(modules => {
                            qaMatiereSelect.innerHTML = '<option value="">— Sélectionner un module —</option>';
                            modules.forEach(m => {
                                const opt = document.createElement('option');
                                opt.value = m.nom;
                                opt.textContent = m.code ? `${m.code} — ${m.nom}` : m.nom;
                                qaMatiereSelect.appendChild(opt);
                            });
                        })
                        .catch(err => console.error('[Modules API Error]', err));
                } else {
                    qaMatiereSelect.innerHTML = '<option value="">— Choisir un groupe d\'abord —</option>';
                }
            });
        }

        // Initialize Sortable with enhanced UX
        function initSortable() {
            if(typeof Sortable === 'undefined') return;
            document.querySelectorAll('.td-slot').forEach(cell => {
                if (cell._sortable) cell._sortable.destroy();
                cell._sortable = new Sortable(cell, {
                    group: 'shared',
                    animation: 250,
                    easing: 'cubic-bezier(0.16, 1, 0.3, 1)',
                    ghostClass: 'sortable-ghost',
                    dragClass: 'sortable-drag',
                    forceFallback: false,
                    disabled: true, // Locked by default
                    onStart: function(evt) {
                        document.body.style.cursor = 'grabbing';
                    },
                    onMove: function (evt) {
                        const targetHasCard = evt.to.querySelector('.draggable-card:not(.sortable-chosen):not(.sortable-ghost)');
                        if (targetHasCard && evt.from !== evt.to) {
                            return false; 
                        }
                    },
                    onEnd: function (evt) {
                        document.body.style.cursor = '';

                        const itemEl = evt.item;
                        const toContainer = evt.to;
                        const fromContainer = evt.from;
                        
                        // AUTO-LOCK after move
                        this.option('disabled', true);
                        itemEl.classList.remove('is-unlocked');

                        if (toContainer === fromContainer) return;

                        // Immediately hide the empty-cell in destination to prevent flash
                        const destEmpty = toContainer.querySelector('.empty-cell');
                        if (destEmpty) destEmpty.remove();

                        const seanceId = itemEl.dataset.seanceId;
                        const toDate = toContainer.dataset.date;
                        const toCreneau = toContainer.dataset.creneau;
                        if (seanceId && toDate && toCreneau) {
                            handleMove(seanceId, toDate, toCreneau, itemEl, fromContainer, false);
                        }
                    }
                });
            });
        }
        initSortable();

        // ── Robust Form Submission (Click-based) ──
        const qaSubmitBtn = document.getElementById('qaSubmitBtn');
        const qaForm = document.getElementById('quickAddForm');
        
        if (qaSubmitBtn && qaForm) {
            qaSubmitBtn.addEventListener('click', async function(e) {
                e.preventDefault();
                console.log('[QuickAdd] Click initiated');

                const btn = this;
                const originalHtml = btn.innerHTML;
                
                // Basic Validation Check
                if (!qaForm.checkValidity()) {
                    qaForm.reportValidity();
                    return;
                }

                btn.disabled = true;
                btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>EN COURS...';

                try {
                    const formData = new FormData(qaForm);
                    const payload = Object.fromEntries(formData.entries());
                    delete payload._token;

                    console.log('[QuickAdd] Sending payload:', payload);

                    const data = await window.fetchAjax('/admin/seances', {
                        method: 'POST',
                        body: JSON.stringify(payload)
                    });

                    if (data.success) {
                        window.showToast(data.message || 'Séance créée !');
                        const modal = bootstrap.Modal.getInstance(document.getElementById('quickAddModal'));
                        if (modal) modal.hide();
                        setTimeout(() => location.reload(), 800);
                    }
                } catch (err) {
                    console.error('[QuickAdd AJAX Error]', err);
                    window.showToast(err.message || 'Erreur lors de la création.', 'error');
                } finally {
                    btn.disabled = false;
                    btn.innerHTML = originalHtml;
                }
            });
        }
    } catch (globalErr) {
        console.error('[Timetable Critical Init Error]', globalErr);
    }
});

/**
 * Update the grid content via AJAX
 */
async function updateGrille(url, updateUrl = true) {
    const container = document.getElementById('grille-ajax-container');
    if (!container) return;

    // Add loading state
    container.style.opacity = '0.5';
    container.style.pointerEvents = 'none';

    try {
        const response = await fetch(url, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        });
        
        if (!response.ok) throw new Error('Erreur lors du chargement de la grille.');
        
        const html = await response.text();
        
        // Update DOM
        const temp = document.createElement('div');
        temp.innerHTML = html;
        const newContent = temp.querySelector('#grille-ajax-container');
        
        if (newContent) {
            container.innerHTML = newContent.innerHTML;
            
            // Re-initialize Sortable and other layers
            if (window.__initTimetableLayers) window.__initTimetableLayers();
            
            // Update URL if requested
            if (updateUrl) {
                history.pushState(null, '', url);
            }

            // Scroll to top of grid
            container.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    } catch (err) {
        console.error('[AJAX Grille Error]', err);
        if (window.showToast) window.showToast(err.message || 'Erreur de chargement', 'error');
    } finally {
        container.style.opacity = '1';
        container.style.pointerEvents = 'auto';
    }
}

// Global click listeners for navigation & Interactivity (Delegated)
document.addEventListener('click', async function(e) {
    // 1. Week Navigation
    const navLink = e.target.closest('.js-week-nav');
    if (navLink) {
        e.preventDefault();
        updateGrille(navLink.getAttribute('href'));
        return;
    }

    // 2. Single Click -> EDIT MODAL
    const card = e.target.closest('.seance-card-inner');
    // Important: check if it was not a drag or double-click initiation
    if (card && !e.target.closest('.js-delete-seance')) {
        // Prevent edit modal if it's currently being dragged (unlocked)
        if (card.classList.contains('is-unlocked')) return;

        // Use a small delay to distinguish from dblclick
        if (card._clickTimer) {
            clearTimeout(card._clickTimer);
            card._clickTimer = null;
            return; // It's a dblclick, handled separately
        }

        card._clickTimer = setTimeout(() => {
            showEditModal(card.dataset.seanceId);
            card._clickTimer = null;
        }, 200);
    }
});

// Double Click -> UNLOCK FOR DRAG
document.addEventListener('dblclick', function(e) {
    const card = e.target.closest('.seance-card-inner');
    if (card) {
        const slot = card.closest('.td-slot');
        if (slot && slot._sortable) {
            slot._sortable.option('disabled', false);
            card.classList.add('is-unlocked');
            window.showToast('Session déverrouillée ! Vous pouvez maintenant la déplacer.', 'info');
            
            // Auto re-lock if user doesn't drag within 5 seconds?
            // setTimeout(() => {
            //    if (!card.classList.contains('sortable-chosen')) {
            //        slot._sortable.option('disabled', true);
            //        card.classList.remove('is-unlocked');
            //    }
            // }, 5000);
        }
    }
});

/**
 * Edit Modal Logic
 */
window.showEditModal = async function(id) {
    try {
        const data = await window.fetchAjax(`/admin/seances/${id}`);
        
        // Populate fields
        document.getElementById('edit_id').value = data.id;
        document.getElementById('edit_groupe').value = data.groupe_id;
        document.getElementById('edit_formateur').value = data.formateur_id;
        document.getElementById('edit_salle').value = data.salle_id;
        
        // Trigger matiere load
        const ev = new Event('change');
        document.getElementById('edit_groupe').dispatchEvent(ev);
        
        // Set matiere after a small delay (to let the fetch finish)
        setTimeout(() => {
            document.getElementById('edit_matiere').value = data.matiere;
        }, 300);

        // Set type
        const typeId = `edit_type_${data.type_seance.toLowerCase()}`;
        const typeEl = document.getElementById(typeId);
        if (typeEl) typeEl.checked = true;

        const modal = new bootstrap.Modal(document.getElementById('editSeanceModal'));
        modal.show();
    } catch (err) {
        window.showToast('Erreur lors du chargement des détails.', 'error');
    }
};

// Edit Modal Type Loaders (Group -> Matiere)
const editGroupeSelect = document.getElementById('edit_groupe');
const editMatiereSelect = document.getElementById('edit_matiere');
if (editGroupeSelect) {
    editGroupeSelect.addEventListener('change', function() {
        const selected = this.options[this.selectedIndex];
        const filiereId = selected ? selected.dataset.filiere : null;
        if (filiereId) {
            fetch(`/modules?filiere_id=${filiereId}`, { headers: { 'Accept': 'application/json' } })
                .then(r => r.json())
                .then(modules => {
                    editMatiereSelect.innerHTML = '<option value="">— Sélectionner un module —</option>';
                    modules.forEach(m => {
                        const opt = document.createElement('option');
                        opt.value = m.nom;
                        opt.textContent = m.code ? `${m.code} — ${m.nom}` : m.nom;
                        editMatiereSelect.appendChild(opt);
                    });
                });
        }
    });
}

// Edit Form Submit
const editSubmitBtn = document.getElementById('editSubmitBtn');
const editForm = document.getElementById('editSeanceForm');
if (editSubmitBtn && editForm) {
    editSubmitBtn.addEventListener('click', async function(e) {
        e.preventDefault();
        const id = document.getElementById('edit_id').value;
        const formData = new FormData(editForm);
        const payload = Object.fromEntries(formData.entries());
        
        editSubmitBtn.disabled = true;
        editSubmitBtn.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';

        try {
            const data = await window.fetchAjax(`/admin/seances/${id}`, {
                method: 'PUT',
                body: JSON.stringify(payload)
            });

            if (data.success) {
                window.showToast('Séance mise à jour !');
                bootstrap.Modal.getInstance(document.getElementById('editSeanceModal')).hide();
                window.updateGrille(window.location.href, false);
            }
        } catch (err) {
            console.error(err);
            window.showToast(err.message || 'Erreur lors de la mise à jour.', 'error');
        } finally {
            editSubmitBtn.disabled = false;
            editSubmitBtn.innerHTML = 'ENREGISTRER';
        }
    });
}

// Edit Delete Action
const editDeleteBtn = document.getElementById('editDeleteBtn');
if (editDeleteBtn) {
    editDeleteBtn.addEventListener('click', async function() {
        if (!confirm('Supprimer cette séance ?')) return;
        const id = document.getElementById('edit_id').value;
        
        try {
            const data = await window.fetchAjax(`/admin/seances/${id}`, { method: 'DELETE' });
            if (data.success) {
                window.showToast('Séance supprimée.');
                bootstrap.Modal.getInstance(document.getElementById('editSeanceModal')).hide();
                window.updateGrille(window.location.href, false);
            }
        } catch (err) {
            window.showToast('Erreur lors de la suppression.', 'error');
        }
    });
}

// Handle Back/Forward buttons
window.addEventListener('popstate', function() {
    updateGrille(window.location.href, false);
});

// Expose updateGrille globally
window.updateGrille = updateGrille;

async function handleMove(id, date, creneau, element, fromSlot) {
    try {
        const data = await window.fetchAjax(`/admin/seances/${id}/move`, {
            method: 'PATCH',
            body: JSON.stringify({ date, creneau: parseInt(creneau) })
        });

        if (data.success) {
            window.showToast(data.message || 'Séance déplacée.');
            const destEmpty = element.closest('.td-slot')?.querySelector('.empty-cell');
            if (destEmpty) destEmpty.remove();
            
            // If fromSlot is now empty, add the empty-cell back
            if (!fromSlot.querySelector('.draggable-card')) {
                const em = document.createElement('div');
                em.className = 'empty-cell';
                em.innerHTML = '<div class="empty-cell-icon"><i class="bi bi-plus-lg"></i></div><div class="empty-cell-text">Libre</div>';
                em.onclick = () => window.showQuickAddModal(fromSlot.dataset.date, fromSlot.dataset.creneau);
                fromSlot.appendChild(em);
            }
        }
    } catch (err) {
        window.showToast(err.message || 'Conflit détecté.', 'error');
        fromSlot.appendChild(element);
    }
}

function showConflictModal(id, jour, creneau, element, fromSlot, errors) {
    const modalEl = document.getElementById('conflictModal');
    const list    = document.getElementById('conflictList');
    if (!modalEl || !list) return;
    
    list.innerHTML = (errors || []).map(e => `<li class="mb-2"><i class="bi bi-exclamation-triangle-fill me-2"></i>${e}</li>`).join('');
    const modal = new bootstrap.Modal(modalEl);
    modal.show();

    // Only cancel option remains
    document.getElementById('cancelConflictBtn').onclick = () => {
        if (modal) modal.hide();
        fromSlot.appendChild(element);
    };
}
</script>
@endpush
@endif
@endauth
</div> {{-- End #grille-ajax-container --}}
