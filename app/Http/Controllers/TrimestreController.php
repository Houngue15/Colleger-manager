<?php

namespace App\Http\Controllers;

use App\Models\AnneeScolaire;
use App\Models\Classe;
use App\Models\Trimestre;
use App\Models\Inscription;
use App\Models\Note;
use App\Models\Matiere;
use Illuminate\Http\Request;

class TrimestreController extends Controller
{
    /**
     * Vue notes + performances d'un trimestre.
     */
    public function notes(Request $request)
    {
        $annees  = AnneeScolaire::orderByDesc('date_debut')->get();
        $anneeId = $request->annee_id ?? AnneeScolaire::current()?->annee_id;
        $annee   = AnneeScolaire::find($anneeId);

        if (! $annee) {
            return view('trimestres.notes', [
                'annees'            => $annees,
                'annee'             => null,
                'trimestre'         => null,
                'trimestres'        => collect(),
                'classes'           => collect(),
                'classement'        => [],
                'matieres'          => collect(),
                'moyennesParMatiere'=> [],
                'stats'             => ['total_eleves' => 0, 'total_admis' => 0, 'taux_reussite' => 0, 'moyenne_generale' => 0],
            ]);
        }

        $trimestres  = Trimestre::where('annee_id', $anneeId)->orderBy('numero')->get();
        $trimestreId = $request->trimestre_id ?? $trimestres->first()?->trimestre_id;
        $trimestre   = Trimestre::find($trimestreId);
        $classes     = Classe::orderBy('ordre')->get();
        $classeId    = $request->classe_id;

        if (! $trimestre) {
            return view('trimestres.notes', compact('annees', 'annee', 'trimestres', 'classes') + [
                'trimestre'         => null,
                'classement'        => [],
                'matieres'          => collect(),
                'moyennesParMatiere'=> [],
                'stats'             => ['total_eleves' => 0, 'total_admis' => 0, 'taux_reussite' => 0, 'moyenne_generale' => 0],
            ]);
        }

        // Récupérer les inscriptions (filtrées par classe si besoin)
        $inscQuery = Inscription::with(['eleve', 'classe'])
            ->where('annee_id', $anneeId);
        if ($classeId) $inscQuery->where('classe_id', $classeId);
        $inscriptions = $inscQuery->get();

        // Matières évaluées ce trimestre
        $matieres = Matiere::whereHas('evaluations', fn($q) =>
            $q->where('trimestre_id', $trimestreId)
        )->orderBy('nom_matiere')->get();

        // Calculer la moyenne par élève + notes par matière
        $classement = [];
        foreach ($inscriptions as $inscription) {
            $eleve       = $inscription->eleve;
            $notesEleve  = [];
            $sommePond   = 0;
            $sommeCoeff  = 0;

            foreach ($matieres as $matiere) {
                $moyenne = Note::where('eleve_id', $eleve->eleve_id)
                    ->whereHas('evaluation', fn($q) =>
                        $q->where('trimestre_id', $trimestreId)
                          ->where('matiere_id', $matiere->matiere_id)
                    )->avg('sur_20');

                if ($moyenne !== null) {
                    $notesEleve[$matiere->matiere_id] = round((float) $moyenne, 2);
                    $sommePond  += $moyenne * $matiere->coefficient;
                    $sommeCoeff += $matiere->coefficient;
                }
            }

            if ($sommeCoeff > 0) {
                $classement[] = [
                    'eleve'   => $eleve,
                    'classe'  => $inscription->classe->nom_classe,
                    'notes'   => $notesEleve,
                    'moyenne' => round($sommePond / $sommeCoeff, 2),
                ];
            }
        }

        // Trier par moyenne décroissante
        usort($classement, fn($a, $b) => $b['moyenne'] <=> $a['moyenne']);

        // Stats globales
        $totalEleves  = count($classement);
        $totalAdmis   = count(array_filter($classement, fn($i) => $i['moyenne'] >= 10));
        $moyGlobale   = $totalEleves > 0
            ? round(array_sum(array_column($classement, 'moyenne')) / $totalEleves, 2)
            : 0;

        $stats = [
            'total_eleves'    => $totalEleves,
            'total_admis'     => $totalAdmis,
            'taux_reussite'   => $totalEleves > 0 ? round(($totalAdmis / $totalEleves) * 100, 1) : 0,
            'moyenne_generale'=> $moyGlobale,
        ];

        // Moyennes par matière
        $moyennesParMatiere = $matieres->map(function ($matiere) use ($trimestreId) {
            $moyenne = Note::whereHas('evaluation', fn($q) =>
                $q->where('trimestre_id', $trimestreId)
                  ->where('matiere_id', $matiere->matiere_id)
            )->avg('sur_20');

            $nbNotes = Note::whereHas('evaluation', fn($q) =>
                $q->where('trimestre_id', $trimestreId)
                  ->where('matiere_id', $matiere->matiere_id)
            )->count();

            return [
                'matiere'  => $matiere->nom_matiere,
                'moyenne'  => round((float) $moyenne, 2),
                'nb_notes' => $nbNotes,
            ];
        })->sortByDesc('moyenne')->values()->toArray();

        return view('trimestres.notes', compact(
            'annees', 'annee', 'trimestres', 'trimestre',
            'classes', 'classement', 'matieres',
            'moyennesParMatiere', 'stats'
        ));
    }
}