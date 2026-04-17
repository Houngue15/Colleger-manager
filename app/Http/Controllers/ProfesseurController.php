<?php

namespace App\Http\Controllers;

use App\Models\Professeur;
use App\Models\Matiere;
use Illuminate\Http\Request;

class ProfesseurController extends Controller
{
    public function index(Request $request)
    {
        $query = Professeur::with('matiere');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('nom_prof', 'like', "%{$request->search}%")
                  ->orWhere('prenom_prof', 'like', "%{$request->search}%")
                  ->orWhere('email', 'like', "%{$request->search}%");
            });
        }

        if ($request->filled('matiere_id')) {
            $query->where('matiere_id', $request->matiere_id);
        }

        $professeurs = $query->orderBy('nom_prof')->paginate(20)->withQueryString();
        $matieres    = Matiere::orderBy('nom_matiere')->get();

        return view('professeurs.index', compact('professeurs', 'matieres'));
    }

    public function create()
    {
        $matieres = Matiere::orderBy('nom_matiere')->get();
        return view('professeurs.create', compact('matieres'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nom_prof'    => 'required|string|max:255',
            'prenom_prof' => 'required|string|max:255',
            'sexe'        => 'required|in:Masculin,Féminin',
            'email'       => 'required|email|unique:professeurs,email',
            'telephone'   => 'required|string|max:20',
            'matiere_id'  => 'required|exists:matieres,matiere_id',
        ]);

        $professeur = Professeur::create($data);

        return redirect()->route('professeurs.show', $professeur)
            ->with('success', "Le professeur {$professeur->nom_complet} a été ajouté.");
    }

    public function show(Professeur $professeur)
    {
        $professeur->load(['matiere', 'emploisTemps.classe', 'emploisTemps.serie']);

        return view('professeurs.show', compact('professeur'));
    }

    public function edit(Professeur $professeur)
    {
        $matieres = Matiere::orderBy('nom_matiere')->get();
        return view('professeurs.edit', compact('professeur', 'matieres'));
    }

    public function update(Request $request, Professeur $professeur)
    {
        $data = $request->validate([
            'nom_prof'    => 'required|string|max:255',
            'prenom_prof' => 'required|string|max:255',
            'sexe'        => 'required|in:Masculin,Féminin',
            'email'       => "required|email|unique:professeurs,email,{$professeur->professeur_id},professeur_id",
            'telephone'   => 'required|string|max:20',
            'matiere_id'  => 'required|exists:matieres,matiere_id',
        ]);

        $professeur->update($data);

        return redirect()->route('professeurs.show', $professeur)
            ->with('success', "Les informations de {$professeur->nom_complet} ont été mises à jour.");
    }

    public function destroy(Professeur $professeur)
    {
        if ($professeur->emploisTemps()->exists()) {
            return back()->with('error', "Impossible de supprimer ce professeur : il a des créneaux dans l'emploi du temps.");
        }

        $nom = $professeur->nom_complet;
        $professeur->delete();

        return redirect()->route('professeurs.index')
            ->with('success', "Le professeur {$nom} a été supprimé.");
    }
}
