<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Emploi du Temps — Pôle Digital & IA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary:   #349fba;
            --secondary: #0f172a;
            --accent:    #06b6d4;
            --light-bg:  #f8fafc;
        }
        body { font-family: 'Inter', sans-serif; background: var(--light-bg); color: #1e293b; }
        
        .hero {
            background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 100%);
            color: white; padding: 4rem 0 6rem; position: relative; overflow: hidden;
        }
        .hero::after {
            content: ''; position: absolute; bottom: -50px; left: 0; right: 0; height: 100px;
            background: var(--light-bg); transform: skewY(-2deg); z-index: 1;
        }
        .hero-content { position: relative; z-index: 2; text-align: center; }
        .hero-title { font-weight: 700; font-size: 2.5rem; margin-bottom: 1rem; }
        
        .search-card {
            background: white; border-radius: 16px; padding: 2rem;
            box-shadow: 0 10px 30px rgba(0,0,0,.08);
            margin-top: -60px; position: relative; z-index: 10;
        }

        /* Styles de la grille (similaires à app.blade.php) */
        .table-card { background: #fff; border-radius: 14px; box-shadow: 0 2px 12px rgba(0,0,0,.06); overflow: hidden; }
        .timetable { border-collapse: separate; border-spacing: 4px; width: 100%; min-width: 800px; }
        .timetable th {
            background: linear-gradient(135deg, #349fba, #2a8299); color: #fff; text-align: center; 
            padding: .6rem; font-size: .8rem; border-radius: 6px; text-transform: uppercase;
        }
        .timetable td {
            background: #fff; border-radius: 8px; vertical-align: top; padding: .5rem; 
            box-shadow: 0 1px 4px rgba(0,0,0,.06);
        }
        .timetable .creneau-header { background: #1e3a5f; color: #fff; text-align: center; border-radius: 6px; }
        .seance-card { border-radius: 6px; padding: .5rem; font-size: .8rem; border-left: 3px solid; height: 100%; }
        .seance-card.Cours  { background: #e5f6fa; border-color: #349fba; }
        .seance-card.TP     { background: #f0fdf4; border-color: #10b981; }
        .seance-card.TD     { background: #fefce8; border-color: #f59e0b; }
        .empty-cell { text-align: center; color: #cbd5e1; font-size: .8rem; padding: 1rem;}
        
        .navbar-public { background: rgba(255,255,255,.05); border-bottom: 1px solid rgba(255,255,255,.1); padding: 1rem 0; }
        .brand-logo { width: 40px; height: 40px; border-radius: 10px; background: linear-gradient(135deg, #349fba, #06b6d4); display: flex; align-items: center; justify-content: center; }
    </style>
</head>
<body>

<header class="hero">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-5">
            <div class="d-flex align-items-center gap-3">
                <div class="brand-logo"><i class="bi bi-calendar3 fs-4 text-white"></i></div>
                <div class="text-white fw-bold fs-5">Pôle Digital & IA</div>
            </div>
            <div>
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-outline-light rounded-pill px-4">Mon Espace</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-light rounded-pill px-4"><i class="bi bi-box-arrow-in-right me-2"></i>Connexion</a>
                @endauth
            </div>
        </div>
        
        <div class="hero-content pb-4">
            <h1 class="hero-title">Emplois du Temps</h1>
            <p class="text-white-50 fs-5 mb-0">Consultez facilement les emplois du temps de votre groupe.</p>
        </div>
    </div>
</header>

<main class="container pb-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="search-card mb-5">
                <form method="GET" action="{{ route('home') }}" class="row g-3 align-items-end">
                    <div class="col-md-5">
                        <label class="form-label fw-600 text-muted small">Filière</label>
                        <select id="filiere_sel" class="form-select form-select-lg" style="font-size: .95rem;">
                            <option value="">— Toutes les filières —</option>
                            @foreach($filieres as $f)
                            <option value="{{ $f->id }}" {{ request('filiere_id')==$f->id ? 'selected':'' }}>
                                {{ $f->nom }} @if($f->option_name)({{ $f->option_name }})@endif
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-600 text-muted small">Groupe</label>
                        <select name="groupe_id" id="groupe_sel" class="form-select form-select-lg" style="font-size: .95rem;">
                            <option value="">— Grouple —</option>
                            @foreach($groupes as $g)
                            <option value="{{ $g->id }}" {{ request('groupe_id')==$g->id ? 'selected':'' }}>{{ $g->code }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary btn-lg w-100 fs-6" id="btn_search" disabled>
                            <i class="bi bi-search me-2"></i>Afficher
                        </button>
                    </div>
                </form>
            </div>
            
            @if(request()->filled('groupe_id'))
                <div class="d-flex justify-content-between align-items-center mb-4 px-2">
                    <h3 class="fw-bold mb-0 text-secondary">
                        <i class="bi bi-people text-primary me-2"></i>Groupe {{ $groupes->firstWhere('id', request('groupe_id'))->code ?? '' }}
                    </h3>
                    <a href="{{ route('admin.seances.export', request()->query()) }}" class="btn btn-outline-danger shadow-sm bg-white">
                        <i class="bi bi-file-earmark-pdf me-2"></i>Télécharger PDF
                    </a>
                </div>
                
                <div class="table-card p-3 p-md-4">
                    <div class="table-responsive pb-2">
                        <table class="timetable">
                            <thead>
                                <tr>
                                    <th style="width:100px;">Créneau</th>
                                    @foreach($jours as $jour)<th>{{ $jour }}</th>@endforeach
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($creneaux as $num => $horaire)
                                <tr>
                                    <td class="creneau-header">
                                        <div class="fw-bold">C{{ $num }}</div>
                                        <div class="small text-white-50">{{ $horaire['debut'] }} - {{ $horaire['fin'] }}</div>
                                    </td>
                                    @foreach($jours as $jour)
                                    <td>
                                        @if(isset($seances[$jour][$num]))
                                            @foreach($seances[$jour][$num] as $s)
                                            <div class="seance-card {{ $s->type_seance }}">
                                                <div class="fw-bold text-dark mb-1">{{ $s->matiere }}</div>
                                                <div class="text-muted small"><i class="bi bi-person me-1"></i>{{ $s->formateur->prenom }} {{ $s->formateur->nom }}</div>
                                                <div class="text-muted small"><i class="bi bi-building me-1"></i>{{ $s->salle->code }}</div>
                                                <div class="mt-2 text-end">
                                                    <span class="badge 
                                                        @if($s->type_seance==='Cours') bg-primary
                                                        @elseif($s->type_seance==='TP') bg-success
                                                        @else bg-warning text-dark
                                                        @endif">{{ $s->type_seance }}</span>
                                                </div>
                                            </div>
                                            @endforeach
                                        @else
                                            <div class="empty-cell">—</div>
                                        @endif
                                    </td>
                                    @endforeach
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </div>
    </div>
</main>

<script>
    const filiereSel = document.getElementById('filiere_sel');
    const groupeSel  = document.getElementById('groupe_sel');
    const btnSearch  = document.getElementById('btn_search');
    
    // Manage initial state
    if(groupeSel.value) btnSearch.disabled = false;
    
    filiereSel.addEventListener('change', function() {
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
    
    groupeSel.addEventListener('change', function() {
        btnSearch.disabled = !this.value;
    });
</script>
</body>
</html>
