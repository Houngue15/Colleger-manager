<?php

namespace App\Http\Controllers;

use App\Models\EmploiTemps;
use App\Models\Classe;
use App\Models\Serie;
use App\Models\Professeur;
use App\Models\Matiere;
use Illuminate\Http\Request;

class EmploiTempsController extends Controller
{
    public function index(Request $request)
    {
        $classeId = $request->classe_id;
        $serieId  = $request->serie_id;

        $query = EmploiTemps::with(['classe', 'serie', 'professeur', 'matiere']);

        if ($classeId) $query->where('classe_id', $classeId);
        if ($serieId)  $query->where('serie_id', $serieId);

        // Grouper par jour pour l'affichage en tableau
        $emplois = $query->get()->groupBy('jour');

        $jours   = ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi'];
        $classes = Classe::orderBy('ordre')->get();
        $series  = Serie::all();

        return view('emplois-temps.index', compact('emplois', 'jours', 'classes', 'series', 'classeId', 'serieId'));
    }

    public function create()
    {
        $classes     = Classe::orderBy('ordre')->get();
        $series      = Serie::all();
        $professeurs = Professeur::with('matiere')->orderBy('nom_prof')->get();
        $matieres    = Matiere::orderBy('nom_matiere')->get();
        $jours       = ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi'];

        return view('emplois-temps.create', compact('classes', 'series', 'professeurs', 'matieres', 'jours'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'jour'          => 'required|in:Lundi,Mardi,Mercredi,Jeudi,Vendredi,Samedi',
            'heure_debut'   => 'required|date_format:H:i',
            'heure_fin'     => 'required|date_format:H:i|after:heure_debut',
            'classe_id'     => 'required|exists:classes,classe_id',
            'serie_id'      => 'required|exists:series,serie_id',
            'professeur_id' => 'required|exists:professeurs,professeur_id',
            'matiere_id'    => 'required|exists:matieres,matiere_id',
            'salle'         => 'nullable|string|max:50',
        ]);

        // Vérifier les conflits d'horaire pour le professeur
        $conflit = EmploiTemps::where('professeur_id', $data['professeur_id'])
            ->where('jour', $data['jour'])
            ->where(function ($q) use ($data) {
                $q->whereBetween('heure_debut', [$data['heure_debut'], $data['heure_fin']])
                  ->orWhereBetween('heure_fin', [$data['heure_debut'], $data['heure_fin']]);
            })->exists();

        if ($conflit) {
            return back()->withInput()
                ->with('error', "Ce professeur a déjà un cours sur ce créneau horaire.");
        }

        EmploiTemps::create($data);

        return redirect()->route('emplois-temps.index', [
                'classe_id' => $data['classe_id'],
                'serie_id'  => $data['serie_id'],
            ])->with('success', "Le créneau a été ajouté à l'emploi du temps.");
    }

    public function edit(EmploiTemps $emploisTemp)
    {
        $classes     = Classe::orderBy('ordre')->get();
        $series      = Serie::all();
        $professeurs = Professeur::with('matiere')->orderBy('nom_prof')->get();
        $matieres    = Matiere::orderBy('nom_matiere')->get();
        $jours       = ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi'];

        return view('emplois-temps.edit', compact('emploisTemp', 'classes', 'series', 'professeurs', 'matieres', 'jours'));
    }

    public function update(Request $request, EmploiTemps $emploisTemp)
    {
        $data = $request->validate([
            'jour'          => 'required|in:Lundi,Mardi,Mercredi,Jeudi,Vendredi,Samedi',
            'heure_debut'   => 'required|date_format:H:i',
            'heure_fin'     => 'required|date_format:H:i|after:heure_debut',
            'classe_id'     => 'required|exists:classes,classe_id',
            'serie_id'      => 'required|exists:series,serie_id',
            'professeur_id' => 'required|exists:professeurs,professeur_id',
            'matiere_id'    => 'required|exists:matieres,matiere_id',
            'salle'         => 'nullable|string|max:50',
        ]);

        $emploisTemp->update($data);

        return redirect()->route('emplois-temps.index')
            ->with('success', "Le créneau a été mis à jour.");
    }

    public function destroy(EmploiTemps $emploisTemp)
    {
        $emploisTemp->delete();

        return redirect()->route('emplois-temps.index')
            ->with('success', "Le créneau a été supprimé de l'emploi du temps.");
    }
}
