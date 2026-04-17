<?php

namespace App\Http\Controllers;

use App\Models\Eleve;
use App\Models\Inscription;
use App\Models\Trimestre;
use App\Models\AnneeScolaire;
use App\Models\Note;
use App\Models\Classe;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class BulletinController extends Controller
{
    /**
     * Aperçu HTML du bulletin (pour vérifier avant impression).
     */
    public function apercu(Eleve $eleve, Trimestre $trimestre)
    {
        $data = $this->preparerDonnees($eleve, $trimestre);
        return view('bulletins.template', $data);
    }

    /**
     * Télécharger le bulletin en PDF.
     */
    public function telecharger(Eleve $eleve, Trimestre $trimestre)
    {
        $data = $this->preparerDonnees($eleve, $trimestre);

        $pdf = Pdf::loadView('bulletins.template', $data)
            ->setPaper('a4', 'portrait')
            ->setOptions([
                'defaultFont'     => 'DejaVu Sans',
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled' => false,
                'dpi'             => 96,
            ]);

        $filename = "bulletin_{$eleve->matricule}_T{$trimestre->numero}.pdf";

        return $pdf->download($filename);
    }

    /**
     * Télécharger tous les bulletins d'une classe pour un trimestre (ZIP).
     */
    public function telechargerClasse(Classe $classe, Trimestre $trimestre)
    {
        $inscriptions = Inscription::with('eleve')
            ->where('classe_id', $classe->classe_id)
            ->where('annee_id', $trimestre->annee_id)
            ->get();

        if ($inscriptions->isEmpty()) {
            return back()->with('error', "Aucun élève inscrit dans cette classe.");
        }

        // Créer un ZIP temporaire
        $zipPath = storage_path("app/temp/bulletins_{$classe->nom_classe}_T{$trimestre->numero}.zip");
        @mkdir(dirname($zipPath), 0755, true);

        $zip = new \ZipArchive();
        $zip->open($zipPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE);

        foreach ($inscriptions as $inscription) {
            $eleve = $inscription->eleve;
            $data  = $this->preparerDonnees($eleve, $trimestre);

            $pdf = Pdf::loadView('bulletins.template', $data)
                ->setPaper('a4', 'portrait');

            $filename = "bulletin_{$eleve->matricule}_T{$trimestre->numero}.pdf";
            $zip->addFromString($filename, $pdf->output());
        }

        $zip->close();

        return response()->download($zipPath)->deleteFileAfterSend(true);
    }

    /**
     * Page de sélection pour générer les bulletins.
     */
    public function index()
    {
        $anneeActive = AnneeScolaire::current();
        $trimestres  = $anneeActive
            ? Trimestre::where('annee_id', $anneeActive->annee_id)->orderBy('numero')->get()
            : collect();
        $classes     = Classe::orderBy('ordre')->get();

        return view('bulletins.index', compact('anneeActive', 'trimestres', 'classes'));
    }

    // ── Données du bulletin ──────────────────────────────────────────────────

    private function preparerDonnees(Eleve $eleve, Trimestre $trimestre): array
    {
        $annee       = $trimestre->anneeScolaire;
        $inscription = Inscription::with(['classe', 'serie'])
            ->where('eleve_id', $eleve->eleve_id)
            ->where('annee_id', $annee->annee_id)
            ->first();

        // Notes groupées par matière
        $notes = Note::with(['evaluation.matiere'])
            ->where('eleve_id', $eleve->eleve_id)
            ->whereHas('evaluation', fn($q) =>
                $q->where('trimestre_id', $trimestre->trimestre_id)
            )
            ->get()
            ->groupBy('evaluation.matiere.nom_matiere');

        // Calcul des moyennes par matière avec coefficient
        $lignes          = [];
        $sommePonderee   = 0;
        $sommeCoefficients = 0;

        foreach ($notes as $nomMatiere => $notesMatiere) {
            $coefficient = $notesMatiere->first()->evaluation->matiere->coefficient ?? 1;
            $moyenne     = round($notesMatiere->avg('sur_20'), 2);

            $sommePonderee   += $moyenne * $coefficient;
            $sommeCoefficients += $coefficient;

            $lignes[] = [
                'matiere'     => $nomMatiere,
                'coefficient' => $coefficient,
                'moyenne'     => $moyenne,
                'mention'     => $this->getMention($moyenne),
                'nb_notes'    => $notesMatiere->count(),
            ];
        }

        // Trier par matière alphabétiquement
        usort($lignes, fn($a, $b) => strcmp($a['matiere'], $b['matiere']));

        $moyenneGenerale = $sommeCoefficients > 0
            ? round($sommePonderee / $sommeCoefficients, 2)
            : 0;

        // Rang dans la classe
        $rang = $this->calculerRang($eleve, $trimestre);

        // Appréciation générale
        $appreciation = match(true) {
            $moyenneGenerale >= 16 => 'Excellent travail ! Félicitations.',
            $moyenneGenerale >= 14 => 'Très bon trimestre. Continuez ainsi.',
            $moyenneGenerale >= 12 => 'Bon trimestre. Des efforts à poursuivre.',
            $moyenneGenerale >= 10 => 'Résultats satisfaisants. Peut mieux faire.',
            $moyenneGenerale >= 7  => 'Résultats insuffisants. Des efforts sont nécessaires.',
            default                => 'Résultats très insuffisants. Travail urgent à fournir.',
        };

        return compact(
            'eleve', 'trimestre', 'annee', 'inscription',
            'lignes', 'moyenneGenerale', 'rang', 'appreciation'
        );
    }

    private function calculerRang(Eleve $eleve, Trimestre $trimestre): string
    {
        $inscription = Inscription::where('eleve_id', $eleve->eleve_id)
            ->where('annee_id', $trimestre->annee_id)
            ->first();

        if (! $inscription) return 'N/A';

        // Récupérer tous les élèves de la classe
        $eleves = Inscription::where('classe_id', $inscription->classe_id)
            ->where('annee_id', $trimestre->annee_id)
            ->pluck('eleve_id');

        // Calculer la moyenne de chaque élève
        $moyennes = [];
        foreach ($eleves as $eleveId) {
            $notes = Note::whereHas('evaluation', fn($q) =>
                $q->where('trimestre_id', $trimestre->trimestre_id)
            )->where('eleve_id', $eleveId)->avg('sur_20');

            $moyennes[$eleveId] = round((float) $notes, 2);
        }

        arsort($moyennes);
        $rang = array_search($eleve->eleve_id, array_keys($moyennes));

        return ($rang !== false ? ($rang + 1) : 'N/A') . '/' . count($moyennes);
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