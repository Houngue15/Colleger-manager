<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TrimestreSeeder extends Seeder
{
    public function run(): void
    {
        // Récupérer toutes les années scolaires existantes
        $annees = DB::table('annees_scolaires')->orderBy('annee_id')->get();

        if ($annees->isEmpty()) {
            $this->command->warn('Aucune année scolaire trouvée. Créez-en une d\'abord.');
            return;
        }

        foreach ($annees as $annee) {
            // Vérifier si des trimestres existent déjà pour cette année
            $existe = DB::table('trimestres')
                ->where('annee_id', $annee->annee_id)
                ->exists();

            if ($existe) {
                $this->command->line("  → Trimestres déjà présents pour {$annee->libelle}, ignoré.");
                continue;
            }

            $trimestres = [
                ['numero' => 1, 'nom' => '1er Trimestre'],
                ['numero' => 2, 'nom' => '2ème Trimestre'],
                ['numero' => 3, 'nom' => '3ème Trimestre'],
            ];

            foreach ($trimestres as $t) {
                DB::table('trimestres')->insert([
                    'annee_id'   => $annee->annee_id,
                    'numero'     => $t['numero'],
                    'nom'        => $t['nom'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            $this->command->info("  ✅ 3 trimestres créés pour {$annee->libelle}");
        }
    }
}