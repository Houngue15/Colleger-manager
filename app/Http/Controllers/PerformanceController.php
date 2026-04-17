<?php

namespace App\Http\Controllers;

use App\Models\AnneeScolaire;
use App\Models\Classe;
use App\Models\Inscription;
use App\Models\Note;
use App\Models\Evaluation;
use App\Models\Trimestre;
use Illuminate\Http\Request;

class PerformanceController extends Controller
{
    /**
     * Vue générale : tableau de bord des performances
     * Comparaison de toutes les classes pour une année donnée.
     */
    public function index(Request $request)
    {
        $annees      = AnneeScolaire::orderByDesc('date_debut')->get();
        $anneeId     = $request->annee_id ?? AnneeScolaire::current()?->annee_id;
        $annee       = AnneeScolaire::find($anneeId);

        if (! $annee) {
            return view('performances.index', [
                'annees'           => $annees,
                'annee'            => null,
                'performancesParClasse' => collect(),
            ]);
        }

        // Pour chaque classe, calculer les stats
        $classes = Classe::orderBy('ordre')->get();
        $performancesParClasse = $classes->map(function ($classe) use ($annee) {
            return $this->statsClasse($classe, $annee);
        })->filter(fn($s) => $s['total_eleves'] > 0);

        return view('performances.index', compact('annees', 'annee', 'performancesParClasse'));
    }

    /**
     * Performances détaillées d'une classe pour une année.
     */
    public function parClasse(Request $request, Classe $classe)
    {
        $annees    = AnneeScolaire::orderByDesc('date_debut')->get();
        $anneeId   = $request->annee_id ?? AnneeScolaire::current()?->annee_id;
        $annee     = AnneeScolaire::find($anneeId);
        $trimestres = $annee ? Trimestre::where('annee_id', $anneeId)->orderBy('numero')->get() : collect();

        // Élèves inscrits dans cette classe
        $inscriptions = Inscription::with('eleve')
            ->where('classe_id', $classe->classe_id)
            ->where('annee_id', $anneeId)
            ->get();

        // Calcul des moyennes par élève et par trimestre
        $eleveStats = $inscriptions->map(function ($inscription) use ($trimestres) {
            $eleve   = $inscription->eleve;
            $moyennes = [];

            foreach ($trimestres as $trimestre) {
                $moyennes[$trimestre->trimestre_id] = $eleve->moyenneParTrimestre($trimestre->trimestre_id);
            }

            $moyenneGenerale = count($moyennes) > 0
                ? round(array_sum($moyennes) / max(count(array_filter($moyennes)), 1), 2)
                : 0;

            return [
                'eleve'           => $eleve,
                'moyennes'        => $moyennes,
                'moyenne_generale'=> $moyenneGenerale,
                'est_recu'        => $moyenneGenerale >= 10,
                'mention'         => $this->getMention($moyenneGenerale),
            ];
        })->sortByDesc('moyenne_generale')->values();

        // Stats globales de la classe
        $statsClasse = $this->statsClasse($classe, $annee);

        // Moyennes par matière
        $moyennesParMatiere = $this->moyennesParMatiere($classe, $annee);

        return view('performances.par-classe', compact(
            'classe', 'annee', 'annees', 'trimestres',
            'eleveStats', 'statsClasse', 'moyennesParMatiere'
        ));
    }

    /**
     * Performances d'une année scolaire complète (toutes classes).
     */
    public function parAnnee(Request $request)
    {
        $annees  = AnneeScolaire::orderByDesc('date_debut')->get();
        $anneeId = $request->annee_id ?? AnneeScolaire::current()?->annee_id;
        $annee   = AnneeScolaire::find($anneeId);

        $classes = Classe::orderBy('ordre')->get();

        // Stats par classe
        $statsParClasse = $classes->map(function ($classe) use ($annee) {
            return $this->statsClasse($classe, $annee);
        })->filter(fn($s) => $s['total_eleves'] > 0);

        // Stats globales de l'année
        $statsAnnee = [
            'total_inscrits'  => $statsParClasse->sum('total_eleves'),
            'total_recus'     => $statsParClasse->sum('total_recus'),
            'taux_reussite'   => $statsParClasse->sum('total_eleves') > 0
                ? round(($statsParClasse->sum('total_recus') / $statsParClasse->sum('total_eleves')) * 100, 1)
                : 0,
            'moyenne_generale'=> $statsParClasse->avg('moyenne_generale'),
        ];

        // Évolution des moyennes par trimestre
        $trimestres = $annee
            ? Trimestre::where('annee_id', $anneeId)->orderBy('numero')->get()
            : collect();

        $evolutionParTrimestre = $trimestres->map(function ($trimestre) use ($annee) {
            $notes = Note::whereHas('evaluation', fn($q) =>
                $q->where('trimestre_id', $trimestre->trimestre_id)
            )->avg('sur_20');

            return [
                'trimestre' => $trimestre->nom,
                'moyenne'   => round((float) $notes, 2),
            ];
        });

        return view('performances.par-annee', compact(
            'annees', 'annee', 'statsParClasse', 'statsAnnee', 'evolutionParTrimestre'
        ));
    }

    // ── Helpers privés ───────────────────────────────────────────────────────

    private function statsClasse(Classe $classe, ?AnneeScolaire $annee): array
    {
        if (! $annee) {
            return ['classe' => $classe, 'total_eleves' => 0, 'total_recus' => 0,
                    'taux_reussite' => 0, 'moyenne_generale' => 0];
        }

        $inscriptions = Inscription::with('eleve')
            ->where('classe_id', $classe->classe_id)
            ->where('annee_id', $annee->annee_id)
            ->get();

        if ($inscriptions->isEmpty()) {
            return ['classe' => $classe, 'total_eleves' => 0, 'total_recus' => 0,
                    'taux_reussite' => 0, 'moyenne_generale' => 0];
        }

        $trimestres   = Trimestre::where('annee_id', $annee->annee_id)->pluck('trimestre_id');
        $totalEleves  = $inscriptions->count();
        $totalRecus   = 0;
        $sommeMoyennes = 0;
        $elevesAvecNotes = 0;

        foreach ($inscriptions as $inscription) {
            $moyenne = 0;
            $nbTrimestres = 0;

            foreach ($trimestres as $trimestreId) {
                $moy = $inscription->eleve->moyenneParTrimestre($trimestreId);
                if ($moy > 0) {
                    $moyenne += $moy;
                    $nbTrimestres++;
                }
            }

            if ($nbTrimestres > 0) {
                $moyenne = round($moyenne / $nbTrimestres, 2);
                $sommeMoyennes += $moyenne;
                $elevesAvecNotes++;
                if ($moyenne >= 10) $totalRecus++;
            }
        }

        $moyenneGenerale = $elevesAvecNotes > 0 ? round($sommeMoyennes / $elevesAvecNotes, 2) : 0;

        return [
            'classe'          => $classe,
            'total_eleves'    => $totalEleves,
            'total_recus'     => $totalRecus,
            'taux_reussite'   => $totalEleves > 0 ? round(($totalRecus / $totalEleves) * 100, 1) : 0,
            'moyenne_generale'=> $moyenneGenerale,
            'meilleure_classe'=> $moyenneGenerale >= 14,
        ];
    }

    private function moyennesParMatiere(Classe $classe, ?AnneeScolaire $annee): array
    {
        if (! $annee) return [];

        $evaluations = Evaluation::with('matiere')
            ->where('classe_id', $classe->classe_id)
            ->whereHas('trimestre', fn($q) => $q->where('annee_id', $annee->annee_id))
            ->get()
            ->groupBy('matiere.nom_matiere');

        $result = [];
        foreach ($evaluations as $matiere => $evals) {
            $evalIds = $evals->pluck('evaluation_id');
            $moyenne = Note::whereIn('evaluation_id', $evalIds)->avg('sur_20');
            $result[] = [
                'matiere'    => $matiere,
                'moyenne'    => round((float) $moyenne, 2),
                'nb_evals'   => $evals->count(),
                'coefficient'=> $evals->first()->matiere->coefficient,
            ];
        }

        usort($result, fn($a, $b) => $b['moyenne'] <=> $a['moyenne']);
        return $result;
    }

    private function getMention(float $moyenne): string
    {
        return match(true) {
            $moyenne >= 16 => 'Très Bien',
            $moyenne >= 14 => 'Bien',
            $moyenne >= 12 => 'Assez Bien',
            $moyenne >= 10 => 'Passable',
            default        => 'Insuffisant',
        };
    }
}