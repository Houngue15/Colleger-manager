<?php

namespace App\Http\Controllers;

use App\Models\Evaluation;
use App\Models\Matiere;
use App\Models\Classe;
use App\Models\Serie;
use App\Models\Trimestre;
use Illuminate\Http\Request;

class EvaluationController extends Controller
{
    public function index(Request $request)
    {
        $query = Evaluation::with(['matiere', 'classe', 'serie', 'trimestre']);

        if ($request->filled('classe_id')) {
            $query->where('classe_id', $request->classe_id);
        }

        if ($request->filled('matiere_id')) {
            $query->where('matiere_id', $request->matiere_id);
        }

        if ($request->filled('trimestre_id')) {
            $query->where('trimestre_id', $request->trimestre_id);
        }

        $evaluations = $query->orderByDesc('date_evaluation')->paginate(20)->withQueryString();
        $classes     = Classe::orderBy('ordre')->get();
        $matieres    = Matiere::orderBy('nom_matiere')->get();
        $trimestres  = Trimestre::anneeActive()->get();

        return view('evaluations.index', compact('evaluations', 'classes', 'matieres', 'trimestres'));
    }

    public function create()
    {
        $matieres   = Matiere::orderBy('nom_matiere')->get();
        $classes    = Classe::orderBy('ordre')->get();
        $series     = Serie::all();
        $trimestres = Trimestre::anneeActive()->get();

        return view('evaluations.create', compact('matieres', 'classes', 'series', 'trimestres'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'type'             => 'required|in:Interrogation,Devoir,Composition,Examen blanc',
            'date_evaluation'  => 'required|date',
            'matiere_id'       => 'required|exists:matieres,matiere_id',
            'classe_id'        => 'required|exists:classes,classe_id',
            'serie_id'         => 'required|exists:series,serie_id',
            'trimestre_id'     => 'required|exists:trimestres,trimestre_id',
            'bareme'           => 'required|numeric|min:1|max:20',
            'observations'     => 'nullable|string',
        ]);

        $evaluation = Evaluation::create($data);
        $evaluation->load('matiere', 'classe');

        return redirect()->route('notes.saisie', $evaluation)
            ->with('success', "L'évaluation a été créée. Vous pouvez maintenant saisir les notes.");
    }

    public function show(Evaluation $evaluation)
    {
        $evaluation->load(['matiere', 'classe', 'serie', 'trimestre', 'notes.eleve']);

        return view('evaluations.show', compact('evaluation'));
    }

    public function edit(Evaluation $evaluation)
    {
        $matieres   = Matiere::orderBy('nom_matiere')->get();
        $classes    = Classe::orderBy('ordre')->get();
        $series     = Serie::all();
        $trimestres = Trimestre::anneeActive()->get();

        return view('evaluations.edit', compact('evaluation', 'matieres', 'classes', 'series', 'trimestres'));
    }

    public function update(Request $request, Evaluation $evaluation)
    {
        $data = $request->validate([
            'type'            => 'required|in:Interrogation,Devoir,Composition,Examen blanc',
            'date_evaluation' => 'required|date',
            'matiere_id'      => 'required|exists:matieres,matiere_id',
            'classe_id'       => 'required|exists:classes,classe_id',
            'serie_id'        => 'required|exists:series,serie_id',
            'trimestre_id'    => 'required|exists:trimestres,trimestre_id',
            'bareme'          => 'required|numeric|min:1|max:20',
            'observations'    => 'nullable|string',
        ]);

        $evaluation->update($data);

        return redirect()->route('evaluations.show', $evaluation)
            ->with('success', "L'évaluation a été mise à jour.");
    }

    public function destroy(Evaluation $evaluation)
    {
        if ($evaluation->notes()->exists()) {
            return back()->with('error', "Impossible de supprimer : des notes sont déjà saisies pour cette évaluation.");
        }

        $evaluation->delete();

        return redirect()->route('evaluations.index')
            ->with('success', "L'évaluation a été supprimée.");
    }
}
