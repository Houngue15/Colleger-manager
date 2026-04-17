<?php

namespace App\Http\Controllers;

use App\Models\AnneeScolaire;
use App\Models\Trimestre;
use Illuminate\Http\Request;

class AnneeScolaireController extends Controller
{
    public function index()
    {
        $annees = AnneeScolaire::withCount('inscriptions')
            ->orderByDesc('date_debut')
            ->get();

        return view('annees-scolaires.index', compact('annees'));
    }

    public function create()
    {
        return view('annees-scolaires.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'libelle'    => 'required|string|max:20|unique:annees_scolaires,libelle',
            'date_debut' => 'required|date',
            'date_fin'   => 'required|date|after:date_debut',
            'active'     => 'boolean',
        ]);

        // Si on active cette année, désactiver toutes les autres
        if (! empty($data['active'])) {
            AnneeScolaire::where('active', true)->update(['active' => false]);
        }

        $data['active'] = ! empty($data['active']);

        // Créer l'année
        $annee = AnneeScolaire::create($data);

        // Créer automatiquement les 3 trimestres
        $this->creerTrimestres($annee);

        return redirect()->route('annees-scolaires.index')
            ->with('success', "L'année {$annee->libelle} a été créée avec ses 3 trimestres.");
    }

    public function edit(AnneeScolaire $anneesScolaire)
    {
        $trimestres = Trimestre::where('annee_id', $anneesScolaire->annee_id)
            ->orderBy('numero')
            ->get();

        return view('annees-scolaires.edit', compact('anneesScolaire', 'trimestres'));
    }

    public function update(Request $request, AnneeScolaire $anneesScolaire)
    {
        $data = $request->validate([
            'libelle'    => "required|string|max:20|unique:annees_scolaires,libelle,{$anneesScolaire->annee_id},annee_id",
            'date_debut' => 'required|date',
            'date_fin'   => 'required|date|after:date_debut',
            'active'     => 'boolean',
        ]);

        if (! empty($data['active'])) {
            AnneeScolaire::where('active', true)
                ->where('annee_id', '!=', $anneesScolaire->annee_id)
                ->update(['active' => false]);
        }

        $data['active'] = ! empty($data['active']);
        $anneesScolaire->update($data);

        return redirect()->route('annees-scolaires.index')
            ->with('success', "L'année {$anneesScolaire->libelle} a été mise à jour.");
    }

    /**
     * Active une année scolaire et désactive toutes les autres.
     */
    public function activer(AnneeScolaire $anneesScolaire)
    {
        AnneeScolaire::where('active', true)->update(['active' => false]);
        $anneesScolaire->update(['active' => true]);

        return back()->with('success', "L'année {$anneesScolaire->libelle} est maintenant l'année active.");
    }

    public function destroy(AnneeScolaire $anneesScolaire)
    {
        if ($anneesScolaire->inscriptions()->exists()) {
            return back()->with('error', "Impossible de supprimer : des inscriptions existent pour cette année.");
        }

        if ($anneesScolaire->active) {
            return back()->with('error', "Impossible de supprimer l'année active. Activez une autre année d'abord.");
        }

        $libelle = $anneesScolaire->libelle;
        $anneesScolaire->trimestres()->delete();
        $anneesScolaire->delete();

        return redirect()->route('annees-scolaires.index')
            ->with('success', "L'année {$libelle} a été supprimée.");
    }

    // ── Helper ───────────────────────────────────────────────────────────────

    private function creerTrimestres(AnneeScolaire $annee): void
    {
        $debut = \Carbon\Carbon::parse($annee->date_debut);
        $fin   = \Carbon\Carbon::parse($annee->date_fin);

        // Diviser l'année en 3 trimestres égaux
        $dureeJours = $debut->diffInDays($fin);
        $parTrimestre = intdiv($dureeJours, 3);

        $trimestres = [
            ['numero' => 1, 'nom' => '1er Trimestre'],
            ['numero' => 2, 'nom' => '2ème Trimestre'],
            ['numero' => 3, 'nom' => '3ème Trimestre'],
        ];

        foreach ($trimestres as $i => $t) {
            $dateDebut = $debut->copy()->addDays($i * $parTrimestre);
            $dateFin   = $i < 2
                ? $debut->copy()->addDays(($i + 1) * $parTrimestre - 1)
                : $fin->copy();

            Trimestre::create([
                'annee_id'   => $annee->annee_id,
                'numero'     => $t['numero'],
                'nom'        => $t['nom'],
            ]);
        }
    }
}