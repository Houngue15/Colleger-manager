<?php
namespace App\Http\Controllers;

use App\Models\Contribution;
use App\Models\Paiement;
use App\Models\TypeContribution;
use App\Models\Eleve;
use App\Models\Professeur;
use App\Models\AnneeScolaire;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ComptabiliteController extends Controller
{
    // ── Tableau de bord ───────────────────────────────────────────────────────
    public function index(Request $request)
    {
        $annees  = AnneeScolaire::orderByDesc('date_debut')->get();
        $anneeId = $request->annee_id ?? AnneeScolaire::current()?->annee_id;
        $annee   = AnneeScolaire::find($anneeId);
        $types   = TypeContribution::all();

        $query = Contribution::with(['type','eleve','professeur','paiements','anneeScolaire'])
            ->when($anneeId,          fn($q) => $q->where('annee_id', $anneeId))
            ->when($request->type_id, fn($q) => $q->where('type_id', $request->type_id))
            ->when($request->search,  fn($q) =>
                $q->whereHas('eleve', fn($e) =>
                    $e->where('nom_eleve','like',"%{$request->search}%")
                      ->orWhere('prenom_eleve','like',"%{$request->search}%")
                )->orWhereHas('professeur', fn($p) =>
                    $p->where('nom_prof','like',"%{$request->search}%")
                )
            )
            ->when($request->statut, function ($q) use ($request) {
                $sub = 'SELECT COALESCE(SUM(montant),0) FROM paiements WHERE paiements.contribution_id = contributions.contribution_id';
                match($request->statut) {
                    'solde'    => $q->whereRaw("($sub) >= contributions.montant_total"),
                    'partiel'  => $q->whereRaw("($sub) > 0 AND ($sub) < contributions.montant_total"),
                    'non_paye' => $q->whereRaw("($sub) = 0"),
                    default    => null,
                };
            });

        $contributions = $query->orderByDesc('created_at')->paginate(20)->withQueryString();
        $stats         = $this->statsComptables($anneeId);

        return view('paiements.index', compact('contributions','annees','annee','stats','types'));
    }

    // ── Créer une contribution ─────────────────────────────────────────────────
    public function createContribution()
    {
        $types       = TypeContribution::all();
        $annees      = AnneeScolaire::orderByDesc('date_debut')->get();
        $eleves      = Eleve::orderBy('nom_eleve')->get();

        return view('paiements.create-contribution', compact('types','annees','eleves',));
    }

    public function storeContribution(Request $request)
    {
        $data = $request->validate([
            'type_id'       => 'required|exists:type_contributions,type_id',
            'annee_id'      => 'required|exists:annees_scolaires,annee_id',
            'concerne'      => 'required|in:eleve',
            'personne_id'   => 'required|integer',
            'montant_total' => 'required|numeric|min:1',
            'nb_tranches'   => 'required|integer|min:1|max:12',
            'observations'  => 'nullable|string',
        ]);

        $payload = [
            'type_id'       => $data['type_id'],
            'annee_id'      => $data['annee_id'],
            'montant_total' => $data['montant_total'],
            'nb_tranches'   => $data['nb_tranches'],
            'observations'  => $data['observations'] ?? null,
        ];

        $data['concerne'] === 'eleve'
            ? $payload['eleve_id']      = $data['personne_id']
            : $payload['professeur_id'] = $data['personne_id'];

        $contribution = Contribution::create($payload);

        return redirect()->route('compta.show', $contribution)
            ->with('success', 'Contribution créée. Enregistrez maintenant les paiements.');
    }

    // ── Détail d'une contribution ──────────────────────────────────────────────
    public function show(Contribution $contribution)
    {
        $contribution->load(['type','eleve','professeur','paiements','anneeScolaire']);

        $montantParTranche = round((float)$contribution->montant_total / $contribution->nb_tranches, 2);
        $tranches = collect(range(1, $contribution->nb_tranches))->map(fn($i) => [
            'numero'          => $i,
            'montant_attendu' => $montantParTranche,
            'paiement'        => $contribution->paiements->firstWhere('numero_tranche', $i),
        ]);

        return view('paiements.show', compact('contribution','tranches'));
    }

    // ── Enregistrer un paiement (tranche) ─────────────────────────────────────
    public function storePaiement(Request $request, Contribution $contribution)
    {
        $data = $request->validate([
            'numero_tranche' => 'required|integer|min:1',
            'montant'        => 'required|numeric|min:1',
            'date_paiement'  => 'required|date',
            'mode_paiement'  => 'required|in:Espèces,Mobile Money,Virement,Chèque',
            'observations'   => 'nullable|string',
        ]);

        if ($contribution->paiements()->where('numero_tranche', $data['numero_tranche'])->exists()) {
            return back()->with('error', "La tranche {$data['numero_tranche']} a déjà été enregistrée.");
        }

        if ($data['montant'] > $contribution->montant_restant + 0.01) {
            return back()->withInput()->with('error',
                "Montant saisi (" . number_format($data['montant'],0,',',' ') . " FCFA) supérieur au restant dû (" .
                number_format($contribution->montant_restant,0,',',' ') . " FCFA)."
            );
        }

        $data['contribution_id'] = $contribution->contribution_id;
        $data['caissier']        = auth()->user()->name;
        $paiement                = Paiement::create($data);

        return redirect()->route('compta.show', $contribution)
            ->with('success', "Tranche {$data['numero_tranche']} enregistrée — Reçu N° {$paiement->reference}");
    }

    public function destroyPaiement(Paiement $paiement)
    {
        $contribution = $paiement->contribution;
        $ref = $paiement->reference;
        $paiement->delete();

        return redirect()->route('compta.show', $contribution)
            ->with('success', "Paiement {$ref} annulé.");
    }

    // ── Reçu PDF ──────────────────────────────────────────────────────────────
    public function recu(Paiement $paiement)
    {
        $paiement->load(['contribution.type','contribution.eleve','contribution.professeur','contribution.anneeScolaire','contribution.paiements']);

        $pdf = Pdf::loadView('recus.template', compact('paiement'))
            ->setPaper([0, 0, 595, 300], 'portrait')
            ->setOptions(['defaultFont' => 'DejaVu Sans', 'dpi' => 96]);

        return $pdf->download("recu_{$paiement->reference}.pdf");
    }

    // ── Types de contribution ──────────────────────────────────────────────────
    public function types()
    {
        $types = TypeContribution::withCount('contributions')->get();
        return view('paiements.types', compact('types'));
    }

    public function storeType(Request $request)
    {
        $data = $request->validate([
            'libelle'     => 'required|string|max:100|unique:type_contributions,libelle',
            'description' => 'nullable|string',
            'concerne'    => 'required|in:eleve,professeur,les deux',
        ]);

        TypeContribution::create($data);
        return back()->with('success', "Type \"{$data['libelle']}\" créé.");
    }

    public function destroyType(TypeContribution $type)
    {
        if ($type->contributions()->exists()) {
            return back()->with('error', "Impossible : des contributions utilisent ce type.");
        }
        $type->delete();
        return back()->with('success', "Type supprimé.");
    }

    // ── Stats ──────────────────────────────────────────────────────────────────
    private function statsComptables(?int $anneeId): array
    {
        $base         = Contribution::when($anneeId, fn($q) => $q->where('annee_id', $anneeId));
        $totalAttendu = (float)(clone $base)->sum('montant_total');
        $totalPercu   = (float)Paiement::whereHas('contribution',
            fn($q) => $q->when($anneeId, fn($q2) => $q2->where('annee_id', $anneeId))
        )->sum('montant');

        $all          = (clone $base)->with('paiements')->get();
        $totalSoldes  = $all->filter(fn($c) => $c->est_solde)->count();

        return [
            'total_attendu'      => $totalAttendu,
            'total_percu'        => $totalPercu,
            'total_restant'      => $totalAttendu - $totalPercu,
            'taux_recouvrement'  => $totalAttendu > 0 ? round(($totalPercu / $totalAttendu) * 100, 1) : 0,
            'total_soldes'       => $totalSoldes,
            'total_dossiers'     => $all->count(),
        ];
    }
}