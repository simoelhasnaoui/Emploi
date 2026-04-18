<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Emploi du Temps') — Pôle Digital & IA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary:   #349fba;
            --primary-d: #2a8299;
            --secondary: #0f172a;
            --accent:    #06b6d4;
            --success:   #10b981;
            --warning:   #f59e0b;
            --danger:    #ef4444;
            --light-bg:  #f8fafc;
            --sidebar-w: 260px;
        }
        * { box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: var(--light-bg); color: #1e293b; margin: 0; }

        /* ── Sidebar ── */
        .sidebar {
            position: fixed; top: 0; left: 0; height: 100vh; width: var(--sidebar-w);
            background: linear-gradient(160deg, #0f172a 0%, #1e3a5f 100%);
            padding: 0; z-index: 1000; display: flex; flex-direction: column;
            box-shadow: 4px 0 20px rgba(0,0,0,.25);
        }
        .sidebar-brand {
            padding: 1.5rem 1.25rem 1rem;
            border-bottom: 1px solid rgba(255,255,255,.1);
        }
        .sidebar-brand .brand-name {
            font-size: 1rem; font-weight: 700; color: #fff;
            letter-spacing: .3px; line-height: 1.3;
        }
        .sidebar-brand .brand-sub {
            font-size: .7rem; color: rgba(255,255,255,.5); text-transform: uppercase; letter-spacing: 1px;
        }
        .sidebar-nav { padding: 1rem 0; flex: 1; overflow-y: auto; }
        .sidebar-section-label {
            font-size: .65rem; color: rgba(255,255,255,.35); text-transform: uppercase;
            letter-spacing: 1.2px; padding: .75rem 1.25rem .25rem; font-weight: 600;
        }
        .sidebar-link {
            display: flex; align-items: center; gap: .65rem; padding: .6rem 1.25rem;
            color: rgba(255,255,255,.7); text-decoration: none; font-size: .875rem;
            transition: all .2s; border-left: 3px solid transparent; margin: .1rem 0;
        }
        .sidebar-link:hover, .sidebar-link.active {
            color: #fff; background: rgba(255,255,255,.08); border-left-color: var(--accent);
        }
        .sidebar-link i { font-size: 1rem; width: 18px; text-align: center; }
        .sidebar-footer {
            padding: 1rem 1.25rem; border-top: 1px solid rgba(255,255,255,.1);
        }
        .sidebar-footer .user-info { font-size: .8rem; color: rgba(255,255,255,.7); }
        .sidebar-footer .user-name { font-weight: 600; color: #fff; font-size: .875rem; }

        /* ── Main Content ── */
        .main-content { margin-left: var(--sidebar-w); min-height: 100vh; padding: 2rem; }

        /* ── Topbar ── */
        .topbar {
            background: #fff; border-radius: 12px;
            padding: .75rem 1.25rem; margin-bottom: 1.5rem;
            box-shadow: 0 1px 8px rgba(0,0,0,.06);
            display: flex; align-items: center; justify-content: space-between;
        }
        .topbar .page-title { font-size: 1.1rem; font-weight: 600; color: #0f172a; margin: 0; }

        /* ── Cards ── */
        .stat-card {
            background: #fff; border-radius: 14px; padding: 1.25rem;
            box-shadow: 0 2px 12px rgba(0,0,0,.06); border: none; transition: transform .2s;
        }
        .stat-card:hover { transform: translateY(-2px); }
        .stat-icon {
            width: 50px; height: 50px; border-radius: 12px;
            display: flex; align-items: center; justify-content: center; font-size: 1.4rem;
        }
        .stat-value { font-size: 2rem; font-weight: 700; line-height: 1; color: #0f172a; }
        .stat-label { font-size: .8rem; color: #64748b; margin-top: .2rem; }

        /* ── Tables ── */
        .table-card { background: #fff; border-radius: 14px; box-shadow: 0 2px 12px rgba(0,0,0,.06); overflow: hidden; }
        .table-card-header {
            padding: 1rem 1.25rem; border-bottom: 1px solid #e2e8f0;
            display: flex; align-items: center; justify-content: space-between;
        }
        .table-card-header h5 { font-size: .95rem; font-weight: 600; margin: 0; color: #0f172a; }
        .table > :not(caption) > * > * { padding: .75rem 1rem; }
        .table thead th { background: #f8fafc; font-size: .8rem; text-transform: uppercase;
            letter-spacing: .5px; color: #64748b; font-weight: 600; border-bottom: 2px solid #e2e8f0; }

        /* ── Grille emploi du temps ── */
        .timetable { border-collapse: separate; border-spacing: 4px; width: 100%; }
        .timetable th {
            background: linear-gradient(135deg, #349fba, #2a8299);
            color: #fff; text-align: center; padding: .6rem;
            font-size: .75rem; font-weight: 600; border-radius: 6px; text-transform: uppercase; letter-spacing: .5px;
        }
        .timetable td {
            background: #fff; border-radius: 8px; vertical-align: top;
            padding: .5rem; min-width: 120px; min-height: 70px;
            box-shadow: 0 1px 4px rgba(0,0,0,.06); transition: transform .15s;
        }
        .timetable td:hover { transform: scale(1.01); }
        .timetable .creneau-header {
            background: #1e3a5f; color: #fff; text-align: center;
            font-size: .7rem; border-radius: 6px; white-space: nowrap;
        }
        .seance-card {
            border-radius: 6px; padding: .4rem .6rem; font-size: .75rem; line-height: 1.3;
            border-left: 3px solid; position: relative;
        }
        .seance-card.Cours  { background: #e5f6fa; border-color: #349fba; }
        .seance-card.TP     { background: #f0fdf4; border-color: #10b981; }
        .seance-card.TD     { background: #fefce8; border-color: #f59e0b; }
        .seance-card .matiere { font-weight: 600; color: #0f172a; }
        .seance-card .details { color: #64748b; font-size: .7rem; }
        .seance-card .badge-type { font-size: .6rem; }

        /* ── Forms ── */
        .form-card { background: #fff; border-radius: 14px; padding: 1.5rem; box-shadow: 0 2px 12px rgba(0,0,0,.06); }
        .form-label { font-weight: 500; font-size: .875rem; color: #374151; }
        .form-control, .form-select { border-radius: 8px; border: 1px solid #e2e8f0; font-size: .875rem; }
        .form-control:focus, .form-select:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(52,159,186,.1); }

        /* ── Badges ── */
        .badge-sc { background: #e5f6fa; color: #2a8299; }
        .badge-sm { background: #d1fae5; color: #065f46; }

        /* ── Alerts ── */
        .alert { border-radius: 10px; border: none; }
        .alert-success { background: #d1fae5; color: #065f46; }
        .alert-danger  { background: #fee2e2; color: #991b1b; }
        .alert-warning { background: #fef3c7; color: #92400e; }

        /* ── Buttons ── */
        .btn { border-radius: 8px; font-size: .875rem; font-weight: 500; }
        .btn-primary { background: var(--primary); border-color: var(--primary); }
        .btn-primary:hover { background: var(--primary-d); border-color: var(--primary-d); }

        /* ── Empty state ── */
        .empty-cell { text-align: center; color: #cbd5e1; font-size: .7rem; padding: .5rem; }

        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .main-content { margin-left: 0; padding: 1rem; }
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

    @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
