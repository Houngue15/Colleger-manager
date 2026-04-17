<?php

namespace App\Http\Controllers;

use App\Models\Note;
use App\Models\Evaluation;
use App\Models\Inscription;
use App\Models\Eleve;
use Illuminate\Http\Request;

class NoteController extends Controller
{
    /**
     * Affiche la saisie de notes pour une évaluation donnée.
     * Liste tous les élèves inscrits dans la classe/série concernée.
     */
    public function index(Request $request)
    {
        $evaluations = Evaluation::with(['matiere', 'classe', 'serie', 'trimestre'])
            ->orderByDesc('date_evaluation')
            ->paginate(20);

        return view('notes.index', compact('evaluations'));
    }

    /**
     * Formulaire de saisie des notes pour une évaluation.
     */
    public function saisie(Evaluation $evaluation)
    {
        $evaluation->load(['matiere', 'classe', 'serie', 'trimestre']);

        // Récupérer tous les élèves inscrits dans la classe/série/année
        $inscriptions = Inscription::with('eleve')
            ->where('classe_id', $evaluation->classe_id)
            ->where('serie_id', $evaluation->serie_id)
            ->anneeActive()
            ->orderBy('eleve_id')
            ->get();

        // Récupérer les notes déjà saisies pour pré-remplir le formulaire
        $notesExistantes = Note::where('evaluation_id', $evaluation->evaluation_id)
            ->pluck('sur_20', 'eleve_id');

        return view('notes.saisie', compact('evaluation', 'inscriptions', 'notesExistantes'));
    }

    /**
     * Enregistre ou met à jour les notes de tous les élèves d'une évaluation.
     */
    public function enregistrer(Request $request, Evaluation $evaluation)
    {
        $request->validate([
            'notes'                => 'required|array',
            'notes.*.sur_20'       => "nullable|numeric|min:0|max:{$evaluation->bareme}",
            'notes.*.appreciation' => 'nullable|string|max:255',
        ]);

        foreach ($request->notes as $eleveId => $data) {
            if (isset($data['sur_20']) && $data['sur_20'] !== '') {
                Note::updateOrCreate(
                    [
                        'eleve_id'      => $eleveId,
                        'evaluation_id' => $evaluation->evaluation_id,
                    ],
                    [
                        'sur_20'       => $data['sur_20'],
                        'appreciation' => $data['appreciation'] ?? null,
                    ]
                );
            }
        }

        return redirect()->route('notes.saisie', $evaluation)
            ->with('success', "Les notes ont été enregistrées avec succès.");
    }

    /**
     * Affiche le relevé de notes d'un élève pour un trimestre.
     */
    public function releve(Request $request, Eleve $eleve)
    {
        $trimestreId = $request->trimestre_id;

        $notes = Note::with(['evaluation.matiere', 'evaluation.trimestre'])
            ->where('eleve_id', $eleve->eleve_id)
            ->when($trimestreId, fn($q) => $q->whereHas(
                'evaluation', fn($q2) => $q2->where('trimestre_id', $trimestreId)
            ))
            ->get()
            ->groupBy('evaluation.matiere.nom_matiere');

        $moyenne = $eleve->moyenneParTrimestre($trimestreId);

        return view('notes.releve', compact('eleve', 'notes', 'moyenne', 'trimestreId'));
    }

    public function destroy(Note $note)
    {
        $note->delete();

        return back()->with('success', "La note a été supprimée.");
    }
}
