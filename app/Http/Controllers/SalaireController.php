<?php
namespace App\Http\Controllers;

use App\Models\GrilleSalaire;
use App\Models\VersementSalaire;
use App\Models\Professeur;
use App\Models\AnneeScolaire;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class SalaireController extends Controller
{
    // ── Liste des grilles de salaire ──────────────────────────────────────────
    public function index(Request $request)
    {
        $annees  = AnneeScolaire::orderByDesc('date_debut')->get();
        $anneeId = $request->annee_id ?? AnneeScolaire::current()?->annee_id;
        $annee   = AnneeScolaire::find($anneeId);

        $grilles = GrilleSalaire::with(['professeur.matiere', 'versements'])
            ->when($anneeId, fn($q) => $q->where('annee_id', $anneeId))
            ->when($request->search, fn($q) =>
                $q->whereHas('professeur', fn($p) =>
                    $p->where('nom_prof','like',"%{$request->search}%")
                      ->orWhere('prenom_prof','like',"%{$request->search}%")
                )
            )
            ->orderByDesc('created_at')
            ->paginate(20)->withQueryString();

        // Stats globales
        $tousGrilles   = GrilleSalaire::with('versements')->when($anneeId, fn($q) => $q->where('annee_id', $anneeId))->get();
        $totalBrut     = $tousGrilles->sum(fn($g) => (float)$g->salaire_mensuel + (float)$g->indemnites);
        $totalVerse    = $tousGrilles->sum(fn($g) => $g->total_verse);
        $nbProfesseurs = $tousGrilles->count();

        return view('salaires.index', compact('grilles','annees','annee','totalBrut','totalVerse','nbProfesseurs'));
    }

    // ── Créer une grille ──────────────────────────────────────────────────────
    public function create()
    {
        $annees      = AnneeScolaire::orderByDesc('date_debut')->get();
        $professeurs = Professeur::with('matiere')->orderBy('nom_prof')->get();

        // Exclure les profs qui ont déjà une grille pour l'année active
        $anneeActive = AnneeScolaire::current();
        $dejConfigs  = $anneeActive
            ? GrilleSalaire::where('annee_id', $anneeActive->annee_id)->pluck('professeur_id')
            : collect();

        return view('salaires.create', compact('annees','professeurs','dejConfigs','anneeActive'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'professeur_id'   => 'required|exists:professeurs,professeur_id',
            'annee_id'        => 'required|exists:annees_scolaires,annee_id',
            'salaire_mensuel' => 'required|numeric|min:1',
            'indemnites'      => 'nullable|numeric|min:0',
            'observations'    => 'nullable|string',
        ]);

        // Vérifier doublon
        $existe = GrilleSalaire::where('professeur_id', $data['professeur_id'])
            ->where('annee_id', $data['annee_id'])->exists();

        if ($existe) {
            return back()->withInput()
                ->with('error', "Ce professeur a déjà une grille de salaire pour cette année.");
        }

        $data['indemnites'] = $data['indemnites'] ?? 0;
        $grille = GrilleSalaire::create($data);

        return redirect()->route('salaires.show', $grille)
            ->with('success', "Grille de salaire créée pour {$grille->professeur->nom_complet}.");
    }

    // ── Détail d'une grille + versements ──────────────────────────────────────
    public function show(GrilleSalaire $salaire)
    {
        $salaire->load(['professeur.matiere','anneeScolaire','versements']);

        // Générer les 9 mois scolaires (sept → juin)
        $debut  = \Carbon\Carbon::parse($salaire->anneeScolaire->date_debut);
        $moisScolaires = collect();
        for ($i = 0; $i < 9; $i++) {
            $date = $debut->copy()->addMonths($i);
            $key  = $date->format('Y-m');
            $moisScolaires->push([
                'key'      => $key,
                'libelle'  => $date->translatedFormat('F Y'),
                'versement'=> $salaire->versements->firstWhere('mois', $key),
            ]);
        }

        $montantMensuelNet = (float)$salaire->salaire_mensuel + (float)$salaire->indemnites;

        return view('salaires.show', compact('salaire','moisScolaires','montantMensuelNet'));
    }

    // ── Enregistrer un versement mensuel ──────────────────────────────────────
    public function storeVersement(Request $request, GrilleSalaire $salaire)
    {
        $data = $request->validate([
            'mois'           => 'required|date_format:Y-m',
            'montant_verse'  => 'required|numeric|min:1',
            'avance'         => 'nullable|numeric|min:0',
            'retenue'        => 'nullable|numeric|min:0',
            'date_versement' => 'required|date',
            'mode_paiement'  => 'required|in:Espèces,Mobile Money,Virement,Chèque',
            'observations'   => 'nullable|string',
        ]);

        if ($salaire->versements()->where('mois', $data['mois'])->exists()) {
            return back()->with('error', "Le salaire de ce mois a déjà été versé.");
        }

        $data['grille_id']   = $salaire->grille_id;
        $data['avance']      = $data['avance'] ?? 0;
        $data['retenue']     = $data['retenue'] ?? 0;
        $data['ordonnateur'] = auth()->user()->name;

        $versement = VersementSalaire::create($data);

        return redirect()->route('salaires.show', $salaire)
            ->with('success', "Salaire de {$versement->mois_libelle} versé — Fiche N° {$versement->reference}");
    }

    public function destroyVersement(VersementSalaire $versement)
    {
        $grille = $versement->grille;
        $mois   = $versement->mois_libelle;
        $versement->delete();

        return redirect()->route('salaires.show', $grille)
            ->with('success', "Versement de {$mois} annulé.");
    }

    // ── Fiche de paie PDF ─────────────────────────────────────────────────────
    public function fichePaie(VersementSalaire $versement)
    {
        $versement->load(['grille.professeur.matiere','grille.anneeScolaire']);

        $pdf = Pdf::loadView('salaires.fiche-paie', compact('versement'))
            ->setPaper([0, 0, 595, 350], 'portrait')
            ->setOptions(['defaultFont' => 'DejaVu Sans', 'dpi' => 96]);

        return $pdf->download("fiche_paie_{$versement->reference}.pdf");
    }

    // ── Éditer une grille ─────────────────────────────────────────────────────
    public function edit(GrilleSalaire $salaire)
    {
        $salaire->load('professeur','anneeScolaire');
        return view('salaires.edit', compact('salaire'));
    }

    public function update(Request $request, GrilleSalaire $salaire)
    {
        $data = $request->validate([
            'salaire_mensuel' => 'required|numeric|min:1',
            'indemnites'      => 'nullable|numeric|min:0',
            'observations'    => 'nullable|string',
        ]);

        $data['indemnites'] = $data['indemnites'] ?? 0;
        $salaire->update($data);

        return redirect()->route('salaires.show', $salaire)
            ->with('success', "Grille de salaire mise à jour.");
    }
}