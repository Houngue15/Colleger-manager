{{-- resources/views/salaires/fiche-paie.blade.php --}}
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<style>
* { margin:0; padding:0; box-sizing:border-box; }
body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #1e293b; padding: 20px; }

.fiche { border: 2px solid #16a34a; border-radius: 6px; padding: 16px; }

.header { display: table; width: 100%; border-bottom: 2px solid #16a34a; padding-bottom: 10px; margin-bottom: 12px; }
.header-left  { display: table-cell; vertical-align: middle; }
.header-right { display: table-cell; text-align: right; vertical-align: middle; }
.school-name { font-size: 14px; font-weight: bold; color: #16a34a; }
.school-sub  { font-size: 8px; color: #64748b; margin-top: 2px; }
.fiche-title { font-size: 13px; font-weight: bold; }
.fiche-ref   { font-size: 9px; color: #64748b; font-family: monospace; margin-top: 2px; }

.mois-badge { display: inline-block; background: #dcfce7; color: #166534; padding: 3px 12px;
              border-radius: 20px; font-size: 11px; font-weight: bold; margin: 8px 0; }

.body { display: table; width: 100%; margin: 10px 0; }
.body-left  { display: table-cell; width: 50%; padding-right: 12px; vertical-align: top; }
.body-right { display: table-cell; width: 50%; padding-left: 12px; vertical-align: top; }

.section-title { font-weight: bold; color: #475569; font-size: 8px; text-transform: uppercase;
                  letter-spacing: 0.5px; margin-bottom: 5px; border-bottom: 1px solid #e2e8f0; padding-bottom: 3px; }
.row { display: table; width: 100%; margin-bottom: 3px; }
.row-label { display: table-cell; color: #64748b; }
.row-value { display: table-cell; text-align: right; font-weight: bold; }
.row-value.green  { color: #16a34a; }
.row-value.red    { color: #dc2626; }
.row-value.orange { color: #f59e0b; }
.row-value.blue   { color: #2563eb; }

.net-box { background: #f0fdf4; border: 2px solid #16a34a; border-radius: 5px;
           padding: 10px; text-align: center; margin: 10px 0; }
.net-label { font-size: 8px; color: #64748b; text-transform: uppercase; letter-spacing: 0.5px; }
.net-value { font-size: 22px; font-weight: bold; color: #16a34a; margin: 3px 0; }

.footer { display: table; width: 100%; border-top: 1px dashed #cbd5e1; margin-top: 12px; padding-top: 8px; }
.footer-left  { display: table-cell; width: 60%; vertical-align: middle; }
.footer-right { display: table-cell; text-align: right; vertical-align: middle; }
.sig-line { border-top: 1px solid #94a3b8; width: 130px; margin: 20px 0 3px auto; }
</style>
</head>
<body>
<div class="fiche">
    {{-- En-tête --}}
    <div class="header">
        <div class="header-left">
            <div class="school-name">🏫 {{ config('app.name', 'Collège Privé') }}</div>
            <div class="school-sub">République du Bénin — Enseignement Secondaire Privé</div>
        </div>
        <div class="header-right">
            <div class="fiche-title">FICHE DE PAIE</div>
            <div class="fiche-ref">N° {{ $versement->reference }}</div>
        </div>
    </div>

    <div class="mois-badge">{{ $versement->mois_libelle }}</div>

    <div class="body">
        {{-- Infos professeur --}}
        <div class="body-left">
            <div class="section-title">Professeur</div>
            <div class="row"><span class="row-label">Nom complet</span><span class="row-value">{{ $versement->grille->professeur->nom_complet }}</span></div>
            <div class="row"><span class="row-label">Matière</span><span class="row-value">{{ $versement->grille->professeur->matiere?->nom_matiere ?? '—' }}</span></div>
            <div class="row"><span class="row-label">Année scolaire</span><span class="row-value">{{ $versement->grille->anneeScolaire->libelle }}</span></div>

            <div class="section-title" style="margin-top:10px;">Éléments de salaire</div>
            <div class="row"><span class="row-label">Salaire brut mensuel</span><span class="row-value">{{ number_format($versement->grille->salaire_mensuel, 0, ',', ' ') }} FCFA</span></div>
            <div class="row"><span class="row-label">Indemnités</span><span class="row-value blue">+ {{ number_format($versement->grille->indemnites, 0, ',', ' ') }} FCFA</span></div>
            <div class="row" style="border-top:1px solid #e2e8f0; padding-top:3px; margin-top:3px;">
                <span class="row-label" style="font-weight:bold">Total brut</span>
                <span class="row-value">{{ number_format((float)$versement->grille->salaire_mensuel + (float)$versement->grille->indemnites, 0, ',', ' ') }} FCFA</span>
            </div>
        </div>

        {{-- Détail paiement --}}
        <div class="body-right">
            <div class="section-title">Détail du versement</div>
            <div class="row"><span class="row-label">Montant versé</span><span class="row-value">{{ number_format($versement->montant_verse, 0, ',', ' ') }} FCFA</span></div>
            @if($versement->avance > 0)
                <div class="row"><span class="row-label">— Avance déduite</span><span class="row-value orange">- {{ number_format($versement->avance, 0, ',', ' ') }} FCFA</span></div>
            @endif
            @if($versement->retenue > 0)
                <div class="row"><span class="row-label">— Retenue</span><span class="row-value red">- {{ number_format($versement->retenue, 0, ',', ' ') }} FCFA</span></div>
            @endif

            <div class="net-box">
                <div class="net-label">Net à percevoir</div>
                <div class="net-value">{{ number_format($versement->net, 0, ',', ' ') }} FCFA</div>
            </div>

            <div class="row"><span class="row-label">Mode de paiement</span><span class="row-value">{{ $versement->mode_paiement }}</span></div>
            <div class="row"><span class="row-label">Date de versement</span><span class="row-value">{{ $versement->date_versement->format('d/m/Y') }}</span></div>
            <div class="row"><span class="row-label">Ordonnateur</span><span class="row-value">{{ $versement->ordonnateur ?? '—' }}</span></div>

            @if($versement->observations)
                <div style="margin-top:6px; background:#f8fafc; border-radius:3px; padding:5px 8px; font-size:9px; color:#475569;">
                    <strong>Note :</strong> {{ $versement->observations }}
                </div>
            @endif
        </div>
    </div>

    {{-- Pied --}}
    <div class="footer">
        <div class="footer-left">
            <div style="color:#64748b;">Émis le {{ now()->format('d/m/Y à H:i') }}</div>
            <div style="color:#94a3b8; font-size:8px; margin-top:2px;">Ce document est une fiche de paie officielle.</div>
        </div>
        <div class="footer-right" style="display:table-cell">
            <div style="display:inline-block; text-align:center; margin-right:30px;">
                <div class="sig-line"></div>
                <div style="color:#64748b; font-size:8px;">Signature du Directeur</div>
            </div>
            <div style="display:inline-block; text-align:center;">
                <div class="sig-line"></div>
                <div style="color:#64748b; font-size:8px;">Signature du Bénéficiaire</div>
            </div>
        </div>
    </div>
</div>
</body>
</html>