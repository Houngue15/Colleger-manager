<?php

namespace App\Http\Controllers;

use App\Models\Inscription;
use App\Models\Eleve;
use App\Models\Classe;
use App\Models\Serie;
use App\Models\AnneeScolaire;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InscriptionController extends Controller
{
    public function index(Request $request)
    {
        $anneeActive = AnneeScolaire::current();

        $query = Inscription::with(['eleve', 'classe', 'serie', 'anneeScolaire'])
            ->when($anneeActive, fn($q) => $q->where('annee_id', $anneeActive->annee_id));

        if ($request->filled('classe_id')) $query->where('classe_id', $request->classe_id);
        if ($request->filled('serie_id'))  $query->where('serie_id', $request->serie_id);
        if ($request->filled('annee_id'))  $query->where('annee_id', $request->annee_id);
        if ($request->filled('search'))    $query->whereHas('eleve', fn($q) => $q->search($request->search));

        $inscriptions = $query->paginate(20)->withQueryString();
        $classes      = Classe::orderBy('ordre')->get();
        $series       = Serie::all();
        $annees       = AnneeScolaire::orderByDesc('date_debut')->get();

        return view('inscriptions.index', compact('inscriptions', 'classes', 'series', 'annees', 'anneeActive'));
    }

    public function create()
    {
        // Exclure les élèves déjà inscrits cette année
        $anneeActive = AnneeScolaire::current();
        $dejInscrits = $anneeActive
            ? Inscription::where('annee_id', $anneeActive->annee_id)->pluck('eleve_id')
            : collect();

        $eleves  = Eleve::orderBy('nom_eleve')->whereNotIn('eleve_id', $dejInscrits)->get();
        $classes = Classe::orderBy('ordre')->get();
        $series  = Serie::all();
        $annees  = AnneeScolaire::orderByDesc('date_debut')->get();

        return view('inscriptions.create', compact('eleves', 'classes', 'series', 'annees'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'eleve_id'          => 'required|exists:eleves,eleve_id',
            'classe_id'         => 'required|exists:classes,classe_id',
            'serie_id'          => 'required|exists:series,serie_id',
            'annee_id'          => 'required|exists:annees_scolaires,annee_id',
            'statut'            => 'required|in:Inscrit,Transféré,Abandonné,Diplômé',
            'frais_inscription' => 'nullable|numeric|min:0',
        ]);

        $existe = Inscription::where('eleve_id', $data['eleve_id'])
            ->where('annee_id', $data['annee_id'])
            ->exists();

        if ($existe) {
            return back()->withInput()
                ->with('error', "Cet élève est déjà inscrit pour cette année scolaire.");
        }

        $inscription = Inscription::create($data);
        $inscription->load('eleve', 'classe');

        return redirect()->route('inscriptions.index')
            ->with('success', "{$inscription->eleve->nom_complet} a été inscrit en {$inscription->classe->nom_classe}.");
    }

    /**
     * Inscription en masse de plusieurs élèves d'un coup.
     */
    public function storeMasse(Request $request)
    {
        $request->validate([
            'eleves_ids'        => 'required|array|min:1',
            'eleves_ids.*'      => 'exists:eleves,eleve_id',
            'classe_id'         => 'required|exists:classes,classe_id',
            'serie_id'          => 'required|exists:series,serie_id',
            'annee_id'          => 'required|exists:annees_scolaires,annee_id',
            'frais_inscription' => 'nullable|numeric|min:0',
        ]);

        $succes   = 0;
        $doublons = 0;

        DB::transaction(function () use ($request, &$succes, &$doublons) {
            foreach ($request->eleves_ids as $eleveId) {
                // Vérifier doublon
                $existe = Inscription::where('eleve_id', $eleveId)
                    ->where('annee_id', $request->annee_id)
                    ->exists();

                if ($existe) {
                    $doublons++;
                    continue;
                }

                Inscription::create([
                    'eleve_id'          => $eleveId,
                    'classe_id'         => $request->classe_id,
                    'serie_id'          => $request->serie_id,
                    'annee_id'          => $request->annee_id,
                    'statut'            => 'Inscrit',
                    'frais_inscription' => $request->frais_inscription,
                ]);

                $succes++;
            }
        });

        $message = "{$succes} élève(s) inscrit(s) avec succès.";
        if ($doublons > 0) {
            $message .= " {$doublons} déjà inscrit(s) ignoré(s).";
        }

        return redirect()->route('inscriptions.index')->with('success', $message);
    }

    public function show(Inscription $inscription)
    {
        $inscription->load(['eleve', 'classe', 'serie', 'anneeScolaire']);
        return view('inscriptions.show', compact('inscription'));
    }

    public function edit(Inscription $inscription)
    {
        $classes = Classe::orderBy('ordre')->get();
        $series  = Serie::all();
        $annees  = AnneeScolaire::orderByDesc('date_debut')->get();

        return view('inscriptions.edit', compact('inscription', 'classes', 'series', 'annees'));
    }

    public function update(Request $request, Inscription $inscription)
    {
        $data = $request->validate([
            'classe_id'         => 'required|exists:classes,classe_id',
            'serie_id'          => 'required|exists:series,serie_id',
            'annee_id'          => 'required|exists:annees_scolaires,annee_id',
            'statut'            => 'required|in:Inscrit,Transféré,Abandonné,Diplômé',
            'frais_inscription' => 'nullable|numeric|min:0',
        ]);

        $inscription->update($data);

        return redirect()->route('inscriptions.show', $inscription)
            ->with('success', "L'inscription a été mise à jour.");
    }

    public function destroy(Inscription $inscription)
    {
        $nom = $inscription->eleve->nom_complet;
        $inscription->delete();

        return redirect()->route('inscriptions.index')
            ->with('success', "L'inscription de {$nom} a été supprimée.");
    }
}