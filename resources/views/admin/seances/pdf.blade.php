<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>{{ $titre }}</title>
    <style>
        @page { size: A4 landscape; margin: 8mm; }
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 9px; color: #111; }

        /* Keep everything on one page */
        .page { position: relative; height: 100%; }
        .note { position: fixed; left: 8mm; right: 8mm; bottom: 26mm; margin: 0; }
        .footer-row { position: fixed; left: 8mm; right: 8mm; bottom: 8mm; margin: 0; }
        .edt { margin-bottom: 30mm; }

        .header-table { width: 100%; border-collapse: collapse; }
        .header-table td { border: 2px solid #111; vertical-align: middle; padding: 6px; }
        .logo { width: 90px; height: 52px; }
        .header-center { text-align: center; }
        /* utf8Glyphs() outputs a left-to-right visual stream for PDF engines without Arabic shaping */
        .header-center .ar {
            font-size: 16px;
            font-weight: 700;
            direction: ltr;
            unicode-bidi: embed;
            font-family: DejaVu Sans, sans-serif;
            letter-spacing: 0;
            word-spacing: 0;
        }
        .header-center .fr { font-size: 12px; font-weight: 700; margin-top: 2px; }

        .title { margin: 6px 0 2px; text-align: center; font-size: 16px; font-weight: 700; color: #1f6fb0; }
        .subrow { width: 100%; border-collapse: collapse; margin-bottom: 6px; }
        .subrow td { padding: 2px 0; font-size: 10px; }
        .subrow .left { width: 30%; font-weight: 700; }
        .subrow .mid  { width: 45%; text-align: center; }
        .subrow .right{ width: 25%; text-align: right; }
        .badge { display: inline-block; border: 1px solid #111; padding: 2px 8px; font-weight: 700; }
        .date { color: #d11; font-weight: 700; }
        .year-box { display: inline-block; border: 1px solid #111; }
        .year-box .lbl { background: #cfe0ef; padding: 4px 10px; font-weight: 700; text-align: center; font-size: 9px; }
        .year-box .val { padding: 4px 10px; text-align: center; font-weight: 700; }

        .edt { width: 100%; border-collapse: collapse; table-layout: fixed; }
        .edt th, .edt td { border: 1px solid #111; page-break-inside: avoid; }
        .edt { page-break-inside: avoid; }
        .edt thead { page-break-inside: avoid; }
        .edt tr { page-break-inside: avoid; }
        .edt thead th { background: #d9d9d9; font-weight: 700; text-align: center; padding: 5px 3px; font-size: 9px; }
        .edt .corner { width: 70px; text-align: center; }
        .edt .jour { width: 70px; background: #d9d9d9; font-weight: 700; text-transform: uppercase; text-align: center; padding: 6px 3px; font-size: 9px; }
        .edt td { height: 46px; vertical-align: middle; text-align: center; padding: 4px 5px; overflow: hidden; }
        .slot { border-left-width: 3px !important; }

        .cell { font-size: 8px; line-height: 1.15; }
        .cell .mat { font-weight: 700; margin-bottom: 3px; }
        .cell .lab { font-weight: 700; }
        .cell .mut { font-weight: 700; }

        .note { font-size: 9px; font-weight: 700; }
        .footer-row { width: 100%; }
        .footer-row td { font-size: 9px; vertical-align: top; }
        .stamp { width: 90px; height: 90px; border: 1px solid #111; border-radius: 50%; text-align: center; line-height: 90px; font-size: 9px; color: #1f6fb0; }
    </style>
</head>
<body>
<div class="page">
@php
    use ArPHP\I18N\Arabic;

    $groupCode = null;
    if (preg_match('/Groupe\\s+(.+)$/u', $titre, $m)) $groupCode = trim($m[1]);
    $year = now()->format('Y') . '/' . now()->addYear()->format('Y');
    $cmcLogoPath = public_path('images/Logo-CMC.jpg');
    $ofpptLogoPath = public_path('images/ofppt.jpg');
    $hasLogos = is_file($cmcLogoPath) && is_file($ofpptLogoPath);

    $ar = new Arabic();
    $arOfficeTitle = $ar->utf8Glyphs('مكتب التكوين المهني و إنعاش الشغل', 200, true, true);
@endphp

    <table class="header-table">
        <tr>
            <td style="width: 20%; text-align:center;">
                @if($hasLogos)
                    <img class="logo" src="{{ $cmcLogoPath }}" alt="Logo CMC">
                @else
                    <div style="font-weight:700; font-size:12px;">CMC</div>
                @endif
            </td>
            <td style="width: 60%;" class="header-center">
                <div class="ar">{{ $arOfficeTitle }}</div>
                <div class="fr">Office de la formation professionnelle et<br>de la promotion du travail</div>
            </td>
            <td style="width: 20%; text-align:center;">
                @if($hasLogos)
                    <img class="logo" src="{{ $ofpptLogoPath }}" alt="Logo OFPPT">
                @else
                    <div style="font-weight:700; font-size:12px;">OFPPT</div>
                @endif
            </td>
        </tr>
    </table>

    <div class="title">Emplois du Temps du Groupe</div>

    <table class="subrow">
        <tr>
            <td class="left">
                DRRK / CMC RABAT<br>
                PÔLE<br>
                GROUPE
            </td>
            <td class="right">
                <div class="date">{{ now()->format('d/m/Y') }}</div>
                @if(isset($startOfWeek) && isset($endOfWeek))
                    <div style="font-weight: 700; color: #1f6fb0; margin-top: 3px;">
                        Semaine du {{ $startOfWeek->translatedFormat('d F') }} au {{ $endOfWeek->translatedFormat('d F Y') }}
                    </div>
                @endif
            </td>
        </tr>
        <tr>
            <td class="left"></td>
            <td class="mid">
                <span class="badge" style="min-width: 360px; text-align:center;">Masse&nbsp;&nbsp;Horaire&nbsp;Hebdomadaire</span>
                <span style="font-weight:700; margin-left:10px;">35 Heures</span>
            </td>
            <td class="right">
                <span class="year-box">
                    <div class="lbl">ANNEE DE FORMATION</div>
                    <div class="val">{{ $year }}</div>
                </span>
            </td>
        </tr>
    </table>

    <table class="edt">
        <thead>
            <tr>
                <th class="corner">
                    <div style="font-size:9px;">Séance</div>
                    <div style="font-size:9px;">Jours</div>
                </th>
                @foreach($creneaux as $num => $h)
                    <th class="slot">
                        {{ $h['debut'] }} -------> {{ $h['fin'] }}
                    </th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach($jours as $jour)
                <tr>
                    <td class="jour">{{ mb_strtoupper($jour, 'UTF-8') }}</td>
                    @foreach($creneaux as $num => $h)
                        <td class="slot">
                            @if(isset($seances[$jour][$num]) && count($seances[$jour][$num]))
                                @php $s = $seances[$jour][$num]->first(); @endphp
                                <div class="cell">
                                    <div class="mat">{{ $s->matiere }}</div>
                                    @isset($s->formateur)
                                        <div><span class="lab">FORMATEUR :</span> <span class="mut">{{ mb_strtoupper($s->formateur->prenom.' '.$s->formateur->nom, 'UTF-8') }}</span></div>
                                    @endisset
                                    @isset($s->salle)
                                        <div><span class="lab">SALLE :</span> <span class="mut">{{ mb_strtoupper($s->salle->code, 'UTF-8') }}</span></div>
                                    @endisset
                                </div>
                            @endif
                        </td>
                    @endforeach
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="note">N.B/ Le présent emploi du temps peut subir un changement, si nécessaire par la direction de l'établissement.</div>

    <table class="footer-row">
        <tr>
            <td style="width: 55%;"></td>
            <td style="width: 30%; font-weight:700;">
                <div>La Direction:</div>
                <div>Fait à Tamensna</div>
                <div>{{ now()->format('d/m/Y') }}</div>
            </td>
            <td style="width: 15%; text-align:right;">
                <div class="stamp">Cachet</div>
            </td>
        </tr>
    </table>
</div>
</body>
</html>
