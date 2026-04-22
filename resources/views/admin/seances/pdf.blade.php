<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>{{ $titre }}</title>
    <style>
        @page { size: A4 landscape; margin: 8mm; }
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 9px; color: #000; margin: 0; padding: 0; }

        .page { position: relative; width: 100%; }

        /* Header Table */
        .header-table { width: 100%; border-collapse: collapse; margin-bottom: 5px; }
        .header-table td { border: 1.5pt solid #000; vertical-align: middle; padding: 4px; }
        .logo { max-width: 80px; max-height: 50px; }
        .header-center { text-align: center; }
        .header-center .ar {
            font-size: 16px;
            font-weight: bold;
            direction: ltr;
            unicode-bidi: embed;
            margin-bottom: 2px;
        }
        .header-center .fr { font-size: 11px; font-weight: bold; line-height: 1.1; }

        .big-title { 
            text-align: center; 
            font-size: 18px; 
            font-weight: bold; 
            color: #2b78bc; 
            margin: 5px 0; 
            text-decoration: none;
        }

        /* Info Block */
        .info-table { width: 100%; border-collapse: collapse; margin-bottom: 8px; }
        .info-table td { vertical-align: top; font-size: 10px; padding: 2px 0; }
        .label { font-weight: bold; }
        .box { border: 1px solid #000; padding: 2px 6px; display: inline-block; font-weight: bold; min-width: 120px; text-align: center; }
        
        .year-card { border: 1.5pt solid #000; width: 140px; }
        .year-card .head { background: #d9d9d9; border-bottom: 1.5pt solid #000; font-weight: bold; text-align: center; padding: 3px; font-size: 9px; }
        .year-card .body { padding: 4px; text-align: center; font-weight: bold; font-size: 11px; }

        /* The Grid */
        .edt { width: 100%; border-collapse: collapse; table-layout: fixed; border: 2pt solid #000; }
        .edt th, .edt td { border: 1pt solid #000; }
        
        /* Diagonal Corner Cell */
        .corner {
            position: relative;
            background: #d9d9d9 linear-gradient(to top right, transparent calc(50% - 0.5pt), #000 50%, transparent calc(50% + 0.5pt)) no-repeat;
            width: 90px;
            height: 40px;
        }
        .corner .top-text { position: absolute; top: 5px; right: 8px; font-weight: bold; font-size: 9px; }
        .corner .bot-text { position: absolute; bottom: 5px; left: 8px; font-weight: bold; font-size: 9px; }

        .edt thead th { background: #d9d9d9; font-weight: bold; text-align: center; height: 35px; }
        .edt .slot-header { font-size: 10px; }
        
        /* Thick Dividers */
        .thick-sep { border-right: 3.5pt double #000 !important; }
        
        .edt .day-col { background: #d9d9d9; font-weight: bold; text-align: center; width: 90px; text-transform: uppercase; }
        .edt td { height: 50px; vertical-align: middle; text-align: center; padding: 3px; }

        .cell-content { font-size: 8.5px; line-height: 1.3; }
        .cell-content .bold { font-weight: bold; }
        .cell-content .blue { color: #2b78bc; }

        /* Footer */
        .footer-note { font-size: 10px; font-weight: bold; margin-top: 5px; }
        
        .footer-table { width: 100%; margin-top: 15px; }
        .footer-table td { vertical-align: top; }
        .signature { font-weight: bold; font-size: 11px; line-height: 1.5; }
        
        .seal-container { text-align: right; }
        .seal {
            display: inline-block;
            width: 90px;
            height: 90px;
            border: 2pt solid #2b78bc;
            border-radius: 50%;
            position: relative;
        }
        .seal-content {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            color: #2b78bc;
            text-align: center;
            font-size: 10px;
            font-weight: bold;
            line-height: 1.2;
        }
        .seal::before {
            content: "★";
            position: absolute;
            bottom: 5px;
            left: 50%;
            transform: translateX(-50%);
            color: #2b78bc;
            font-size: 12px;
        }
    </style>
</head>
<body>
<div class="page">
@php
    use ArPHP\I18N\Arabic;

    $groupCode = null;
    if (preg_match('/Groupe\\s+(.+)$/u', $titre, $m)) $groupCode = trim($m[1]);
    if (!$groupCode && isset($request->groupe_id)) {
        $g = \App\Models\Groupe::find($request->groupe_id);
        $groupCode = $g ? $g->code : '';
    }

    $isFormateur = (isset($type) && $type === 'formateur') || isset($formateur);
    $displayName = $isFormateur && isset($formateur) ? ($formateur->prenom . ' ' . $formateur->nom) : '';

    $year = now()->format('Y') . '/' . now()->addYear()->format('Y');
    
    // Attempt to use PNGs if they exist, otherwise JPGs
    $cmcLogo = is_file(public_path('images/Logo-CMC.png')) ? public_path('images/Logo-CMC.png') : public_path('images/Logo-CMC.jpg');
    $ofpptLogo = is_file(public_path('images/ofppt.png')) ? public_path('images/ofppt.png') : public_path('images/ofppt.jpg');
    
    $ar = new Arabic();
    $arOfficeTitle = $ar->utf8Glyphs('مكتب التكوين المهني و إنعاش الشغل', 200, true, true);
    $dateRed = $startOfWeek ? $startOfWeek->format('d/m/Y') : now()->format('d/m/Y');
@endphp

    <table class="header-table">
        <tr>
            <td style="width: 20%; text-align:center;">
                <img class="logo" src="{{ $cmcLogo }}" alt="CMC">
            </td>
            <td style="width: 60%;" class="header-center">
                <div class="ar">{{ $arOfficeTitle }}</div>
                <div class="fr">Office de la formation professionnelle et<br>de la promotion du travail</div>
            </td>
            <td style="width: 20%; text-align:center;">
                <img class="logo" src="{{ $ofpptLogo }}" alt="OFPPT">
            </td>
        </tr>
    </table>

    <div class="big-title">Emplois du Temps du {{ $isFormateur ? 'Formateur' : 'Groupe' }}</div>

    <table class="info-table">
        <tr>
            <td style="width: 33%;">
                <div class="label">DRRSK / CMC RABAT</div>
                <div class="label">PÔLE : DIGITAL & IA</div>
                <div style="margin-top: 4px;">
                    @if($isFormateur && isset($formateur))
                        <span class="label">FORMATEUR : </span>
                        <span class="box">{{ mb_strtoupper($formateur->prenom . ' ' . $formateur->nom, 'UTF-8') }}</span>
                    @else
                        <span class="label">GROUPE : </span>
                        <span class="box">{{ mb_strtoupper($groupCode, 'UTF-8') }}</span>
                    @endif
                </div>
            </td>
            <td style="width: 34%; text-align: center;">
                <div style="color: #d11; font-weight: bold; font-size: 12px; margin-bottom: 8px;">{{ $dateRed }}</div>
                <div style="border-bottom: 1.5pt solid #000; display: inline-block; padding: 0 20px;">
                    @php
                        $sessionCount = 0;
                        foreach($seances as $daySlots) {
                            $sessionCount += count($daySlots);
                        }
                        $totalHours = $sessionCount * 2.5;
                    @endphp
                    <span class="label">Masse Horaire Hebdomadaire : </span>
                    <span class="label" style="font-size: 11px;">{{ $totalHours }} Heures</span>
                </div>
            </td>
            <td style="width: 33%; text-align: right;">
                <table align="right" class="year-card">
                    <tr><td class="head">ANNEE DE FORMATION</td></tr>
                    <tr><td class="body">{{ $year }}</td></tr>
                </table>
            </td>
        </tr>
    </table>

    <table class="edt">
        <thead>
            <tr>
                <th class="corner">
                    <span class="top-text">Séance</span>
                    <span class="bot-text">Jours</span>
                </th>
                @foreach($creneaux as $index => $h)
                    <th class="slot-header {{ $loop->index < count($creneaux) - 1 ? 'thick-sep' : '' }}">
                        {{ $h['debut'] }} ------> {{ $h['fin'] }}
                    </th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach($jours as $jour)
                <tr>
                    <td class="day-col">{{ mb_strtoupper($jour, 'UTF-8') }}</td>
                    @foreach($creneaux as $index => $h)
                        <td class="{{ $loop->index < count($creneaux) - 1 ? 'thick-sep' : '' }}">
                            @if(isset($seances[$jour][$index]) && count($seances[$jour][$index]))
                                @php $s = $seances[$jour][$index]->first(); @endphp
                                <div class="cell-content">
                                    <div class="bold" style="font-size: 10px; margin-bottom: 2px;">{{ mb_strtoupper($s->matiere ?? '', 'UTF-8') }}</div>
                                    @if($isFormateur)
                                        <div><span class="bold">GROUPE :</span> {{ mb_strtoupper($s->groupe->code ?? '', 'UTF-8') }}</div>
                                    @else
                                        <div><span class="bold">FORMATEUR :</span> {{ mb_strtoupper($s->formateur->prenom ?? '', 'UTF-8') }} {{ mb_strtoupper($s->formateur->nom ?? '', 'UTF-8') }}</div>
                                    @endif
                                    <div><span class="bold">SALLE :</span> {{ mb_strtoupper($s->salle->code ?? '', 'UTF-8') }}</div>
                                </div>
                            @endif
                        </td>
                    @endforeach
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer-note">N.B/ Le présent emploi du temps peut subir un changement, si nécessaire par la direction de l'établissement.</div>

    <table class="footer-table">
        <tr>
            <td style="width: 50%;"></td>
            <td style="width: 35%;" class="signature">
                <div style="text-decoration: underline;">La Direction:</div>
                <div>Fait à Tamesna</div>
                <div>Le : {{ now()->format('d/m/Y') }}</div>
            </td>
            <td style="width: 15%;" class="seal-container">
                <div class="seal">
                    <div class="seal-content">
                        Direction<br>Pédagogique<br><span style="font-size: 8px;">Cité des Métiers</span>
                    </div>
                </div>
            </td>
        </tr>
    </table>
</div>
</body>
</html>
