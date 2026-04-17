<?php

namespace App\Http\Controllers;

use App\Models\Eleve;
use App\Models\Professeur;
use App\Models\Matiere;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx as XlsxReader;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;

class ImportExportController extends Controller
{
    // =========================================================================
    // EXPORTS
    // =========================================================================

    /**
     * Exporter tous les élèves en Excel.
     */
    public function exporterEleves()
    {
        $eleves = Eleve::with(['inscriptions.classe', 'inscriptions.anneeScolaire'])
            ->orderBy('nom_eleve')
            ->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Élèves');

        // En-têtes
        $headers = ['Matricule', 'Nom', 'Prénom', 'Sexe', 'Date Naissance',
                    'Lieu Naissance', 'Adresse', 'Tuteur', 'Téléphone Tuteur',
                    'Classe Actuelle', 'Année Scolaire'];

        $this->appliquerEnTetes($sheet, $headers);

        // Données
        foreach ($eleves as $i => $eleve) {
            $row = $i + 2;
            $inscription = $eleve->inscriptionCourante();

            $sheet->setCellValue("A{$row}", $eleve->matricule);
            $sheet->setCellValue("B{$row}", $eleve->nom_eleve);
            $sheet->setCellValue("C{$row}", $eleve->prenom_eleve);
            $sheet->setCellValue("D{$row}", $eleve->sexe);
            $sheet->setCellValue("E{$row}", $eleve->date_naissance->format('d/m/Y'));
            $sheet->setCellValue("F{$row}", $eleve->lieu_naissance);
            $sheet->setCellValue("G{$row}", $eleve->adresse);
            $sheet->setCellValue("H{$row}", $eleve->tuteur ?? '');
            $sheet->setCellValue("I{$row}", $eleve->telephone_tuteur ?? '');
            $sheet->setCellValue("J{$row}", $inscription?->classe->nom_classe ?? '');
            $sheet->setCellValue("K{$row}", $inscription?->anneeScolaire->libelle ?? '');

            // Alterner couleur lignes
            if ($i % 2 === 0) {
                $sheet->getStyle("A{$row}:K{$row}")
                    ->getFill()->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()->setRGB('F8FAFC');
            }
        }

        // Auto-largeur colonnes
        foreach (range('A', 'K') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        return $this->telechargerExcel($spreadsheet, 'eleves_export_' . date('Y-m-d') . '.xlsx');
    }

    /**
     * Exporter tous les professeurs en Excel.
     */
    public function exporterProfesseurs()
    {
        $professeurs = Professeur::with('matiere')->orderBy('nom_prof')->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Professeurs');

        $headers = ['Nom', 'Prénom', 'Sexe', 'Email', 'Téléphone', 'Matière', 'Coefficient'];
        $this->appliquerEnTetes($sheet, $headers);

        foreach ($professeurs as $i => $prof) {
            $row = $i + 2;
            $sheet->setCellValue("A{$row}", $prof->nom_prof);
            $sheet->setCellValue("B{$row}", $prof->prenom_prof);
            $sheet->setCellValue("C{$row}", $prof->sexe);
            $sheet->setCellValue("D{$row}", $prof->email);
            $sheet->setCellValue("E{$row}", $prof->telephone);
            $sheet->setCellValue("F{$row}", $prof->matiere->nom_matiere ?? '');
            $sheet->setCellValue("G{$row}", $prof->matiere->coefficient ?? '');

            if ($i % 2 === 0) {
                $sheet->getStyle("A{$row}:G{$row}")
                    ->getFill()->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()->setRGB('F8FAFC');
            }
        }

        foreach (range('A', 'G') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        return $this->telechargerExcel($spreadsheet, 'professeurs_export_' . date('Y-m-d') . '.xlsx');
    }

    /**
     * Télécharger le modèle vide pour l'import des élèves.
     */
    public function modeleEleves()
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Modèle Import Élèves');

        $headers = ['Nom *', 'Prénom *', 'Sexe * (Masculin/Féminin)',
                    'Date Naissance * (JJ/MM/AAAA)', 'Lieu Naissance *',
                    'Adresse *', 'Tuteur', 'Téléphone Tuteur'];

        $this->appliquerEnTetes($sheet, $headers);

        // Ligne exemple
        $sheet->setCellValue('A2', 'HOUNKPE');
        $sheet->setCellValue('B2', 'Kokou');
        $sheet->setCellValue('C2', 'Masculin');
        $sheet->setCellValue('D2', '15/03/2008');
        $sheet->setCellValue('E2', 'Cotonou');
        $sheet->setCellValue('F2', 'Agla / Pylônes');
        $sheet->setCellValue('G2', 'M. HOUNKPE Jean');
        $sheet->setCellValue('H2', '+229 97 00 00 00');

        $sheet->getStyle('A2:H2')
            ->getFill()->setFillType(Fill::FILL_SOLID)
            ->getStartColor()->setRGB('FFFBEB');

        foreach (range('A', 'H') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        return $this->telechargerExcel($spreadsheet, 'modele_import_eleves.xlsx');
    }

    /**
     * Télécharger le modèle vide pour l'import des professeurs.
     */
    public function modeleProfesseurs()
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Modèle Import Professeurs');

        $headers = ['Nom *', 'Prénom *', 'Sexe * (Masculin/Féminin)',
                    'Email *', 'Téléphone *', 'Matière * (nom exact)'];

        $this->appliquerEnTetes($sheet, $headers);

        $sheet->setCellValue('A2', 'AGOSSOU');
        $sheet->setCellValue('B2', 'Kofi');
        $sheet->setCellValue('C2', 'Masculin');
        $sheet->setCellValue('D2', 'k.agossou@ecole.bj');
        $sheet->setCellValue('E2', '+229 96 00 00 00');
        $sheet->setCellValue('F2', 'Mathématiques');

        $sheet->getStyle('A2:F2')
            ->getFill()->setFillType(Fill::FILL_SOLID)
            ->getStartColor()->setRGB('FFFBEB');

        foreach (range('A', 'F') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        return $this->telechargerExcel($spreadsheet, 'modele_import_professeurs.xlsx');
    }

    // =========================================================================
    // IMPORTS
    // =========================================================================

    /**
     * Importer des élèves depuis un fichier Excel.
     */
    public function importerEleves(Request $request)
    {
        $request->validate([
            'fichier' => 'required|file|mimes:xlsx,xls|max:5120',
        ]);

        $reader      = new XlsxReader();
        $spreadsheet = $reader->load($request->file('fichier')->getPathname());
        $rows        = $spreadsheet->getActiveSheet()->toArray();

        // Ignorer la ligne d'en-tête
        array_shift($rows);

        $succes  = 0;
        $erreurs = [];

        DB::beginTransaction();
        try {
            foreach ($rows as $index => $row) {
                $ligne = $index + 2;

                // Ignorer les lignes vides
                if (empty(array_filter($row))) continue;

                $validator = Validator::make([
                    'nom_eleve'    => $row[0] ?? null,
                    'prenom_eleve' => $row[1] ?? null,
                    'sexe'         => $row[2] ?? null,
                    'date_naissance' => $row[3] ?? null,
                    'lieu_naissance' => $row[4] ?? null,
                    'adresse'      => $row[5] ?? null,
                ], [
                    'nom_eleve'      => 'required|string|max:255',
                    'prenom_eleve'   => 'required|string|max:255',
                    'sexe'           => 'required|in:Masculin,Féminin',
                    'date_naissance' => 'required',
                    'lieu_naissance' => 'required|string',
                    'adresse'        => 'required|string',
                ]);

                if ($validator->fails()) {
                    $erreurs[] = "Ligne {$ligne} : " . implode(', ', $validator->errors()->all());
                    continue;
                }

                // Parser la date
                try {
                    $date = \Carbon\Carbon::createFromFormat('d/m/Y', $row[3]);
                } catch (\Exception $e) {
                    $erreurs[] = "Ligne {$ligne} : Format de date invalide (attendu JJ/MM/AAAA)";
                    continue;
                }

                // Générer matricule
                $annee    = date('Y');
                $derniere = Eleve::where('matricule', 'like', "{$annee}%")->max('matricule');
                $numero   = $derniere ? (intval(substr($derniere, 4)) + 1) : ($succes + 1);
                $matricule = $annee . str_pad($numero, 4, '0', STR_PAD_LEFT);

                Eleve::create([
                    'matricule'        => $matricule,
                    'nom_eleve'        => strtoupper(trim($row[0])),
                    'prenom_eleve'     => ucwords(strtolower(trim($row[1]))),
                    'sexe'             => trim($row[2]),
                    'date_naissance'   => $date,
                    'lieu_naissance'   => trim($row[4]),
                    'adresse'          => trim($row[5]),
                    'tuteur'           => trim($row[6] ?? ''),
                    'telephone_tuteur' => trim($row[7] ?? ''),
                ]);

                $succes++;
            }

            DB::commit();

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', "Erreur lors de l'import : " . $e->getMessage());
        }

        $message = "{$succes} élève(s) importé(s) avec succès.";
        if (! empty($erreurs)) {
            $message .= " " . count($erreurs) . " ligne(s) ignorée(s).";
        }

        return back()
            ->with('success', $message)
            ->with('erreurs_import', $erreurs);
    }

    /**
     * Importer des professeurs depuis un fichier Excel.
     */
    public function importerProfesseurs(Request $request)
    {
        $request->validate([
            'fichier' => 'required|file|mimes:xlsx,xls|max:5120',
        ]);

        $reader      = new XlsxReader();
        $spreadsheet = $reader->load($request->file('fichier')->getPathname());
        $rows        = $spreadsheet->getActiveSheet()->toArray();

        array_shift($rows); // Supprimer l'en-tête

        $succes  = 0;
        $erreurs = [];
        $matieres = Matiere::pluck('matiere_id', 'nom_matiere')->toArray();

        DB::beginTransaction();
        try {
            foreach ($rows as $index => $row) {
                $ligne = $index + 2;

                if (empty(array_filter($row))) continue;

                // Vérifier que la matière existe
                $nomMatiere = trim($row[5] ?? '');
                if (! isset($matieres[$nomMatiere])) {
                    $erreurs[] = "Ligne {$ligne} : Matière '{$nomMatiere}' introuvable en base.";
                    continue;
                }

                $validator = Validator::make([
                    'nom_prof'    => $row[0] ?? null,
                    'prenom_prof' => $row[1] ?? null,
                    'sexe'        => $row[2] ?? null,
                    'email'       => $row[3] ?? null,
                    'telephone'   => $row[4] ?? null,
                ], [
                    'nom_prof'    => 'required|string|max:255',
                    'prenom_prof' => 'required|string|max:255',
                    'sexe'        => 'required|in:Masculin,Féminin',
                    'email'       => 'required|email|unique:professeurs,email',
                    'telephone'   => 'required|string',
                ]);

                if ($validator->fails()) {
                    $erreurs[] = "Ligne {$ligne} : " . implode(', ', $validator->errors()->all());
                    continue;
                }

                Professeur::create([
                    'nom_prof'    => strtoupper(trim($row[0])),
                    'prenom_prof' => ucwords(strtolower(trim($row[1]))),
                    'sexe'        => trim($row[2]),
                    'email'       => strtolower(trim($row[3])),
                    'telephone'   => trim($row[4]),
                    'matiere_id'  => $matieres[$nomMatiere],
                ]);

                $succes++;
            }

            DB::commit();

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', "Erreur lors de l'import : " . $e->getMessage());
        }

        $message = "{$succes} professeur(s) importé(s) avec succès.";
        if (! empty($erreurs)) {
            $message .= " " . count($erreurs) . " ligne(s) ignorée(s).";
        }

        return back()
            ->with('success', $message)
            ->with('erreurs_import', $erreurs);
    }

    // =========================================================================
    // HELPERS
    // =========================================================================

    private function appliquerEnTetes($sheet, array $headers): void
    {
        foreach ($headers as $i => $header) {
            $col = chr(65 + $i);
            $sheet->setCellValue("{$col}1", $header);
        }

        $lastCol = chr(65 + count($headers) - 1);
        $sheet->getStyle("A1:{$lastCol}1")->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 11],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1D4ED8']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'BFDBFE']]],
        ]);

        $sheet->getRowDimension(1)->setRowHeight(22);
    }

    private function telechargerExcel(Spreadsheet $spreadsheet, string $filename)
    {
        $writer = new Xlsx($spreadsheet);
        $path   = storage_path("app/temp/{$filename}");
        @mkdir(dirname($path), 0755, true);
        $writer->save($path);

        return response()->download($path, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }
}