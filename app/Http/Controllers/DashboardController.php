<?php

namespace App\Http\Controllers;

use App\Models\Eleve;
use App\Models\Professeur;
use App\Models\Inscription;
use App\Models\Evaluation;
use App\Models\AnneeScolaire;
use App\Models\Classe;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $anneeActive = AnneeScolaire::current();

        // ── Statistiques générales ────────────────────────────────────────────
        $stats = [
            'total_eleves'      => Eleve::count(),
            'total_professeurs' => Professeur::count(),
            'total_inscrits'    => $anneeActive
                ? Inscription::where('annee_id', $anneeActive->annee_id)->where('statut', 'Inscrit')->count()
                : 0,
            'total_evaluations' => Evaluation::count(),
        ];

        // ── Répartition élèves par classe (année active) ──────────────────────
        $repartitionClasses = [];
        if ($anneeActive) {
            $repartitionClasses = Inscription::with('classe')
                ->where('annee_id', $anneeActive->annee_id)
                ->selectRaw('classe_id, COUNT(*) as total')
                ->groupBy('classe_id')
                ->get()
                ->map(fn($i) => [
                    'classe' => $i->classe->nom_classe,
                    'total'  => $i->total,
                ]);
        }

        // ── Répartition filles / garçons ──────────────────────────────────────
        $repartitionSexe = Eleve::selectRaw('sexe, COUNT(*) as total')
            ->groupBy('sexe')
            ->pluck('total', 'sexe');

        // ── Dernières inscriptions ────────────────────────────────────────────
        $dernieresInscriptions = Inscription::with(['eleve', 'classe', 'serie'])
            ->when($anneeActive, fn($q) => $q->where('annee_id', $anneeActive->annee_id))
            ->latest()
            ->take(5)
            ->get();

        // ── Prochaines évaluations ────────────────────────────────────────────
        $prochainesEvaluations = Evaluation::with(['matiere', 'classe'])
            ->where('date_evaluation', '>=', now())
            ->orderBy('date_evaluation')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'anneeActive',
            'stats',
            'repartitionClasses',
            'repartitionSexe',
            'dernieresInscriptions',
            'prochainesEvaluations'
        ));
    }
}
