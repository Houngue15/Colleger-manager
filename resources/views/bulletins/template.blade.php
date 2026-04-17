<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Bulletin — {{ $eleve->nom_complet }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #1e293b; }

        /* ── En-tête établissement ── */
        .header { display: table; width: 100%; border-bottom: 3px solid #1d4ed8; padding-bottom: 10px; margin-bottom: 12px; }
        .header-left  { display: table-cell; width: 70%; vertical-align: middle; }
        .header-right { display: table-cell; width: 30%; text-align: right; vertical-align: middle; }
        .school-name  { font-size: 16px; font-weight: bold; color: #1d4ed8; }
        .school-sub   { font-size: 9px; color: #64748b; margin-top: 2px; }
        .bulletin-title { font-size: 13px; font-weight: bold; color: #1e293b; }
        .bulletin-sub   { font-size: 9px; color: #64748b; margin-top: 2px; }

        /* ── Info élève ── */
        .info-box { background: #f1f5f9; border: 1px solid #cbd5e1; border-radius: 4px; padding: 8px 12px; margin-bottom: 12px; }
        .info-grid { display: table; width: 100%; }
        .info-cell { display: table-cell; width: 50%; padding: 2px 0; }
        .info-label { font-weight: bold; color: #475569; }

        /* ── Tableau des notes ── */
        table { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
        thead tr { background: #1d4ed8; color: white; }
        thead th { padding: 6px 8px; text-align: center; font-size: 9px; font-weight: bold; }
        thead th:first-child { text-align: left; }
        tbody tr:nth-child(even) { background: #f8fafc; }
        tbody tr:hover { background: #eff6ff; }
        tbody td { padding: 5px 8px; border-bottom: 1px solid #e2e8f0; font-size: 9.5px; }
        tbody td.center { text-align: center; }
        tfoot tr { background: #1e3a5f; color: white; font-weight: bold; }
        tfoot td { padding: 7px 8px; font-size: 10px; }
        tfoot td.center { text-align: center; }

        /* ── Mentions colorées ── */
        .mention { padding: 2px 6px; border-radius: 3px; font-size: 8.5px; font-weight: bold; }
        .mention-tb  { background: #dcfce7; color: #166534; }
        .mention-b   { background: #d1fae5; color: #065f46; }
        .mention-ab  { background: #dbeafe; color: #1e40af; }
        .mention-p   { background: #fef9c3; color: #92400e; }
        .mention-ins { background: #fee2e2; color: #991b1b; }

        /* ── Note colorée ── */
        .note-ok  { color: #16a34a; font-weight: bold; }
        .note-bad { color: #dc2626; font-weight: bold; }

        /* ── Résumé bas de page ── */
        .resume { display: table; width: 100%; margin-bottom: 12px; }
        .resume-left  { display: table-cell; width: 65%; padding-right: 10px; vertical-align: top; }
        .resume-right { display: table-cell; width: 35%; vertical-align: top; }
        .card { border: 1px solid #cbd5e1; border-radius: 4px; padding: 8px; }
        .card-title { font-weight: bold; color: #475569; font-size: 9px; margin-bottom: 4px; border-bottom: 1px solid #e2e8f0; padding-bottom: 3px; }
        .moy-value { font-size: 22px; font-weight: bold; text-align: center; margin: 4px 0; }
        .moy-ok  { color: #16a34a; }
        .moy-bad { color: #dc2626; }
        .rang-value { font-size: 13px; font-weight: bold; text-align: center; color: #1d4ed8; }
        .appreciation { font-style: italic; color: #475569; font-size: 9px; line-height: 1.4; }

        /* ── Signatures ── */
        .signatures { display: table; width: 100%; border-top: 1px solid #e2e8f0; padding-top: 10px; margin-top: 5px; }
        .sig-cell { display: table-cell; width: 33%; text-align: center; font-size: 9px; color: #64748b; }
        .sig-line { border-top: 1px solid #94a3b8; margin: 18px 10px 3px 10px; }

        /* ── Pied de page ── */
        .footer { text-align: center; font-size: 8px; color: #94a3b8; border-top: 1px solid #e2e8f0; padding-top: 5px; margin-top: 8px; }
    </style>
</head>
<body>

    {{-- En-tête --}}
    <div class="header">
        <div class="header-left">
            <div class="school-name">🏫 {{ config('app.name', 'Collège Privé') }}</div>
            <div class="school-sub">République du Bénin — Enseignement Secondaire Privé</div>
        </div>
        <div class="header-right">
            <div class="bulletin-title">BULLETIN DE NOTES</div>
            <div class="bulletin-sub">{{ $trimestre->nom }} — {{ $annee->libelle }}</div>
        </div>
    </div>

    {{-- Informations élève --}}
    <div class="info-box">
        <div class="info-grid">
            <div class="info-cell">
                <span class="info-label">Élève :</span> {{ $eleve->nom_complet }}
            </div>
            <div class="info-cell">
                <span class="info-label">Matricule :</span> {{ $eleve->matricule }}
            </div>
        </div>
        <div class="info-grid" style="margin-top: 3px;">
            <div class="info-cell">
                <span class="info-label">Classe :</span>
                {{ $inscription?->classe->nom_classe ?? 'N/A' }} —
                Série {{ $inscription?->serie->nom_serie ?? 'N/A' }}
            </div>
            <div class="info-cell">
                <span class="info-label">Né(e) le :</span>
                {{ $eleve->date_naissance->format('d/m/Y') }}
                à {{ $eleve->lieu_naissance }}
            </div>
        </div>
    </div>

    {{-- Tableau des notes --}}
    <table>
        <thead>
            <tr>
                <th style="width:35%">Matière</th>
                <th style="width:8%">Coeff.</th>
                <th style="width:15%">Moyenne</th>
                <th style="width:12%">Moy. × Coeff.</th>
                <th style="width:30%">Mention</th>
            </tr>
        </thead>
        <tbody>
            @foreach($lignes as $ligne)
                <tr>
                    <td>{{ $ligne['matiere'] }}</td>
                    <td class="center">{{ $ligne['coefficient'] }}</td>
                    <td class="center">
                        <span class="{{ $ligne['moyenne'] >= 10 ? 'note-ok' : 'note-bad' }}">
                            {{ number_format($ligne['moyenne'], 2) }}/20
                        </span>
                    </td>
                    <td class="center">{{ number_format($ligne['moyenne'] * $ligne['coefficient'], 2) }}</td>
                    <td class="center">
                        @php
                            $cls = match($ligne['mention']) {
                                'Très Bien'  => 'mention-tb',
                                'Bien'       => 'mention-b',
                                'Assez Bien' => 'mention-ab',
                                'Passable'   => 'mention-p',
                                default      => 'mention-ins',
                            };
                        @endphp
                        <span class="mention {{ $cls }}">{{ $ligne['mention'] }}</span>
                    </td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="2">MOYENNE GÉNÉRALE</td>
                <td class="center">
                    <span class="{{ $moyenneGenerale >= 10 ? '' : '' }}">
                        {{ number_format($moyenneGenerale, 2) }}/20
                    </span>
                </td>
                <td></td>
                <td class="center">
                    @php
                        $mentionGenerale = match(true) {
                            $moyenneGenerale >= 16 => 'Très Bien',
                            $moyenneGenerale >= 14 => 'Bien',
                            $moyenneGenerale >= 12 => 'Assez Bien',
                            $moyenneGenerale >= 10 => 'Passable',
                            default                => 'Insuffisant',
                        };
                    @endphp
                    {{ $mentionGenerale }}
                </td>
            </tr>
        </tfoot>
    </table>

    {{-- Résumé --}}
    <div class="resume">
        <div class="resume-left">
            <div class="card">
                <div class="card-title">📝 Appréciation du conseil de classe</div>
                <div class="appreciation">{{ $appreciation }}</div>
            </div>
        </div>
        <div class="resume-right" style="padding-left: 8px;">
            <div class="card" style="text-align: center; margin-bottom: 6px;">
                <div class="card-title">Moyenne générale</div>
                <div class="moy-value {{ $moyenneGenerale >= 10 ? 'moy-ok' : 'moy-bad' }}">
                    {{ number_format($moyenneGenerale, 2) }}<span style="font-size:12px">/20</span>
                </div>
            </div>
            <div class="card" style="text-align: center;">
                <div class="card-title">Rang dans la classe</div>
                <div class="rang-value">{{ $rang }}</div>
            </div>
        </div>
    </div>

    {{-- Signatures --}}
    <div class="signatures">
        <div class="sig-cell">
            <div class="sig-line"></div>
            Signature du Directeur
        </div>
        <div class="sig-cell">
            <div class="sig-line"></div>
            Signature du Professeur Principal
        </div>
        <div class="sig-cell">
            <div class="sig-line"></div>
            Signature du Parent / Tuteur
        </div>
    </div>

    {{-- Pied de page --}}
    <div class="footer">
        Bulletin généré le {{ now()->format('d/m/Y à H:i') }} — {{ config('app.name') }}
        | {{ $annee->libelle }} — {{ $trimestre->nom }}
    </div>

</body>
</html>