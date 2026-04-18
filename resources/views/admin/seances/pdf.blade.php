<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>{{ $titre }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 10px; margin: 10mm; }
        h1 { font-size: 14px; color: #1e3a5f; border-bottom: 2px solid #349fba; padding-bottom: 4px; }
        .meta { color: #64748b; font-size: 9px; margin-bottom: 8px; }
        table { border-collapse: collapse; width: 100%; }
        th { background: #1e3a5f; color: white; padding: 5px 4px; font-size: 9px; text-align: center; }
        td { border: 1px solid #e2e8f0; padding: 4px; vertical-align: top; min-height: 30px; }
        .creneau-hdr { background: #e5f6fa; font-weight: bold; text-align: center; font-size: 8px; color: #1e3a5f; }
        .s { border-radius: 3px; padding: 2px 3px; margin-bottom: 2px; font-size: 8px; }
        .Cours { background: #e5f6fa; border-left: 2px solid #349fba; }
        .TP    { background: #f0fdf4; border-left: 2px solid #10b981; }
        .TD    { background: #fefce8; border-left: 2px solid #f59e0b; }
        .mat   { font-weight: bold; color: #0f172a; }
        .det   { color: #64748b; }
        footer { margin-top: 8mm; text-align: center; color: #94a3b8; font-size: 8px; }
    </style>
</head>
<body>
    <h1>{{ $titre }}</h1>
    <div class="meta">Pôle Digital & IA — Généré le {{ now()->format('d/m/Y à H:i') }}</div>

    <table>
        <thead>
            <tr>
                <th style="width:70px;">Créneau</th>
                @foreach($jours as $j)<th>{{ $j }}</th>@endforeach
            </tr>
        </thead>
        <tbody>
            @foreach($creneaux as $num => $h)
            <tr>
                <td class="creneau-hdr">C{{ $num }}<br>{{ $h['debut'] }}<br>{{ $h['fin'] }}</td>
                @foreach($jours as $jour)
                <td>
                    @if(isset($seances[$jour][$num]))
                        @foreach($seances[$jour][$num] as $s)
                        <div class="s {{ $s->type_seance }}">
                            <div class="mat">{{ $s->matiere }}</div>
                            @isset($s->groupe)<div class="det">{{ $s->groupe->code }}</div>@endisset
                            @isset($s->formateur)<div class="det">{{ $s->formateur->prenom }} {{ $s->formateur->nom }}</div>@endisset
                            <div class="det">{{ $s->salle->code }} · {{ $s->type_seance }}</div>
                        </div>
                        @endforeach
                    @endif
                </td>
                @endforeach
            </tr>
            @endforeach
        </tbody>
    </table>

    <footer>Emploi du Temps — Pôle Digital & IA — {{ now()->year }}</footer>
</body>
</html>
