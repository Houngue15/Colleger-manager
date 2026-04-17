{{-- resources/views/recus/template.blade.php --}}
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<style>
* { margin:0; padding:0; box-sizing:border-box; }
body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #1e293b; padding: 20px; }

.recu { border: 2px solid #1d4ed8; border-radius: 6px; padding: 16px; position: relative; }

/* Filigrane PAYÉ */
.watermark {
    position: absolute; top: 50%; left: 50%;
    transform: translate(-50%, -50%) rotate(-30deg);
    font-size: 60px; font-weight: bold; color: rgba(16,185,129,0.12);
    white-space: nowrap; pointer-events: none;
    {{ $paiement->contribution->est_solde ? '' : 'display:none;' }}
}

/* En-tête */
.header { display: table; width: 100%; margin-bottom: 12px; border-bottom: 2px solid #1d4ed8; padding-bottom: 10px; }
.header-left  { display: table-cell; vertical-align: middle; }
.header-right { display: table-cell; text-align: right; vertical-align: middle; }
.school-name  { font-size: 14px; font-weight: bold; color: #1d4ed8; }
.school-sub   { font-size: 8px; color: #64748b; margin-top: 2px; }
.recu-title   { font-size: 13px; font-weight: bold; }
.recu-ref     { font-size: 9px; color: #64748b; font-family: monospace; margin-top: 2px; }

/* Corps */
.body { display: table; width: 100%; margin: 10px 0; }
.body-left  { display: table-cell; width: 50%; padding-right: 10px; vertical-align: top; }
.body-right { display: table-cell; width: 50%; padding-left: 10px; vertical-align: top; }

.section-title { font-weight: bold; color: #475569; font-size: 8px; text-transform: uppercase;
                  letter-spacing: 0.5px; margin-bottom: 4px; }
.field { margin-bottom: 3px; }
.field-label { color: #64748b; }
.field-value { font-weight: bold; }

/* Montant mise en valeur */
.montant-box { background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 4px;
               padding: 8px 12px; margin: 10px 0; text-align: center; }
.montant-value { font-size: 20px; font-weight: bold; color: #1d4ed8; }
.montant-label { font-size: 8px; color: #64748b; margin-top: 2px; }

/* Barre progression */
.progress-bar { background: #e2e8f0; border-radius: 10px; height: 8px; margin: 6px 0; }
.progress-fill { height: 8px; border-radius: 10px; background: #22c55e; }

/* Pied */
.footer { border-top: 1px dashed #cbd5e1; margin-top: 12px; padding-top: 8px;
          display: table; width: 100%; }
.footer-left  { display: table-cell; width: 60%; vertical-align: middle; }
.footer-right { display: table-cell; text-align: right; vertical-align: middle; }
.signature-line { border-top: 1px solid #94a3b8; width: 120px; margin: 18px 0 3px auto; }

.badge-solde   { display: inline-block; background: #dcfce7; color: #166534; padding: 2px 8px; border-radius: 20px; font-size: 9px; font-weight: bold; }
.badge-partiel { display: inline-block; background: #fef9c3; color: #92400e; padding: 2px 8px; border-radius: 20px; font-size: 9px; font-weight: bold; }
</style>
</head>
<body>
<div class="recu">
    <div class="watermark">SOLDÉ</div>

    {{-- En-tête --}}
    <div class="header">
        <div class="header-left">
            <div class="school-name">🏫 {{ config('app.name', 'Collège Privé') }}</div>
            <div class="school-sub">République du Bénin — Enseignement Secondaire Privé</div>
        </div>
        <div class="header-right">
            <div class="recu-title">REÇU DE PAIEMENT</div>
            <div class="recu-ref">N° {{ $paiement->reference }}</div>
        </div>
    </div>

    {{-- Corps --}}
    <div class="body">
        <div class="body-left">
            <div class="section-title">Bénéficiaire</div>
            <div class="field"><span class="field-label">Nom : </span><span class="field-value">{{ $paiement->contribution->nom_payeur }}</span></div>
            <div class="field"><span class="field-label">Qualité : </span>
                <span class="field-value">{{ $paiement->contribution->eleve_id ? 'Élève' : 'Professeur' }}</span>
            </div>
            <div class="field"><span class="field-label">Année : </span>
                <span class="field-value">{{ $paiement->contribution->anneeScolaire->libelle }}</span>
            </div>

            <div style="margin-top: 10px;">
                <div class="section-title">Contribution</div>
                <div class="field"><span class="field-label">Type : </span>
                    <span class="field-value">{{ $paiement->contribution->type->libelle }}</span>
                </div>
                <div class="field"><span class="field-label">Tranche : </span>
                    <span class="field-value">{{ $paiement->numero_tranche }} / {{ $paiement->contribution->nb_tranches }}</span>
                </div>
            </div>
        </div>

        <div class="body-right">
            <div class="section-title">Paiement</div>

            <div class="montant-box">
                <div class="montant-value">{{ number_format($paiement->montant, 0, ',', ' ') }} FCFA</div>
                <div class="montant-label">Montant encaissé</div>
            </div>

            <div class="field"><span class="field-label">Date : </span>
                <span class="field-value">{{ $paiement->date_paiement->format('d/m/Y') }}</span>
            </div>
            <div class="field"><span class="field-label">Mode : </span>
                <span class="field-value">{{ $paiement->mode_paiement }}</span>
            </div>
            <div class="field"><span class="field-label">Caissier : </span>
                <span class="field-value">{{ $paiement->caissier ?? '—' }}</span>
            </div>

            {{-- Progression --}}
            <div style="margin-top: 8px;">
                <div class="field" style="display: flex; justify-content: space-between; margin-bottom:2px;">
                    <span class="field-label">Total payé</span>
                    <span class="field-value" style="color:#16a34a">
                        {{ number_format($paiement->contribution->montant_paye, 0, ',', ' ') }} FCFA
                    </span>
                </div>
                <div class="field" style="display: flex; justify-content: space-between; margin-bottom:4px;">
                    <span class="field-label">Restant dû</span>
                    <span class="field-value" style="{{ $paiement->contribution->montant_restant > 0 ? 'color:#dc2626' : 'color:#94a3b8' }}">
                        {{ number_format($paiement->contribution->montant_restant, 0, ',', ' ') }} FCFA
                    </span>
                </div>
                <div class="progress-bar">
                    <div class="progress-fill" style="width:{{ $paiement->contribution->pourcentage_paie }}%"></div>
                </div>
                <div style="text-align:right; color:#64748b;">{{ $paiement->contribution->pourcentage_paie }}%</div>
            </div>

            @if($paiement->contribution->est_solde)
                <div style="text-align:center; margin-top:6px;">
                    <span class="badge-solde">✅ CONTRIBUTION SOLDÉE</span>
                </div>
            @else
                <div style="text-align:center; margin-top:6px;">
                    <span class="badge-partiel">🔶 PAIEMENT PARTIEL</span>
                </div>
            @endif
        </div>
    </div>

    @if($paiement->observations)
        <div style="background:#f8fafc; border-radius:4px; padding:6px 10px; margin-top:8px; font-size:9px; color:#475569;">
            <span style="font-weight:bold;">Note : </span>{{ $paiement->observations }}
        </div>
    @endif

    {{-- Pied --}}
    <div class="footer">
        <div class="footer-left">
            <div style="color:#64748b;">Émis le {{ now()->format('d/m/Y à H:i') }}</div>
            <div style="color:#94a3b8; font-size:8px; margin-top:2px;">Ce reçu est un justificatif officiel de paiement.</div>
        </div>
        <div class="footer-right">
            <div class="signature-line"></div>
            <div style="color:#64748b; font-size:8px;">Signature & Cachet</div>
        </div>
    </div>
</div>
</body>
</html>