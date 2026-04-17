<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Rôles ────────────────────────────────────────────────────────────
        DB::table('roles')->insert([
            ['role_id' => 1, 'nom_role' => 'Admin',       'description_role' => 'Gestion avancée (performance, récupération, logiciel matériel)', 'created_at' => now(), 'updated_at' => now()],
            ['role_id' => 2, 'nom_role' => 'Manager',     'description_role' => 'Gestion simple', 'created_at' => now(), 'updated_at' => now()],
            ['role_id' => 3, 'nom_role' => 'Censeur',     'description_role' => 'Gestion simple + privilège modification emploi et professeur', 'created_at' => now(), 'updated_at' => now()],
            ['role_id' => 4, 'nom_role' => 'Directeur',   'description_role' => 'Accès lecture', 'created_at' => now(), 'updated_at' => now()],
            ['role_id' => 5, 'nom_role' => 'Surveillant', 'description_role' => 'Accès lecture', 'created_at' => now(), 'updated_at' => now()],
        ]);

        // ── Utilisateur Admin par défaut ──────────────────────────────────────
        DB::table('users')->insert([
            'name'       => 'Admin',
            'email'      => 'admin@ecole.bj',
            'role_id'    => 1,
            'password'   => Hash::make('password'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // ── Années scolaires ──────────────────────────────────────────────────
        DB::table('annees_scolaires')->insert([
            ['annee_id' => 1, 'libelle' => '2022-2023', 'date_debut' => '2022-09-08', 'date_fin' => '2023-06-07', 'active' => false, 'created_at' => now(), 'updated_at' => now()],
            ['annee_id' => 2, 'libelle' => '2023-2024', 'date_debut' => '2023-09-25', 'date_fin' => '2024-06-17', 'active' => false, 'created_at' => now(), 'updated_at' => now()],
            ['annee_id' => 3, 'libelle' => '2024-2025', 'date_debut' => '2024-09-23', 'date_fin' => '2025-06-09', 'active' => false, 'created_at' => now(), 'updated_at' => now()],
            ['annee_id' => 4, 'libelle' => '2025-2026', 'date_debut' => '2025-09-22', 'date_fin' => '2026-06-01', 'active' => true,  'created_at' => now(), 'updated_at' => now()],
        ]);

        // ── Classes ───────────────────────────────────────────────────────────
        DB::table('classes')->insert([
            ['classe_id' => 1, 'nom_classe' => '6ème',  'cycle' => 'Premier', 'ordre' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['classe_id' => 2, 'nom_classe' => '5ème',  'cycle' => 'Premier', 'ordre' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['classe_id' => 3, 'nom_classe' => '4ème',  'cycle' => 'Premier', 'ordre' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['classe_id' => 4, 'nom_classe' => '3ème',  'cycle' => 'Premier', 'ordre' => 4, 'created_at' => now(), 'updated_at' => now()],
            ['classe_id' => 5, 'nom_classe' => '2nde',  'cycle' => 'Second',  'ordre' => 5, 'created_at' => now(), 'updated_at' => now()],
            ['classe_id' => 6, 'nom_classe' => '1ère',  'cycle' => 'Second',  'ordre' => 6, 'created_at' => now(), 'updated_at' => now()],
            ['classe_id' => 7, 'nom_classe' => 'Tle',   'cycle' => 'Second',  'ordre' => 7, 'created_at' => now(), 'updated_at' => now()],
        ]);

        // ── Séries ────────────────────────────────────────────────────────────
        DB::table('series')->insert([
            ['serie_id' => 1, 'nom_serie' => 'Aucune série', 'description_serie' => '6ème en 3ème sans série', 'created_at' => now(), 'updated_at' => now()],
            ['serie_id' => 2, 'nom_serie' => 'A2',           'description_serie' => 'Littérature - Français, Histoire-Géographie Anglais', 'created_at' => now(), 'updated_at' => now()],
            ['serie_id' => 3, 'nom_serie' => 'B',            'description_serie' => 'Économie', 'created_at' => now(), 'updated_at' => now()],
            ['serie_id' => 4, 'nom_serie' => 'C',            'description_serie' => 'Sciences - Mathématiques, Physiques-Chimie', 'created_at' => now(), 'updated_at' => now()],
            ['serie_id' => 5, 'nom_serie' => 'D',            'description_serie' => 'Sciences - Science de la Vie et de la Terre, Mathématiques, Physique-Chimie', 'created_at' => now(), 'updated_at' => now()],
            ['serie_id' => 6, 'nom_serie' => 'E',            'description_serie' => 'Techniques', 'created_at' => now(), 'updated_at' => now()],
            ['serie_id' => 7, 'nom_serie' => 'F',            'description_serie' => 'Techniques', 'created_at' => now(), 'updated_at' => now()],
            ['serie_id' => 8, 'nom_serie' => 'G',            'description_serie' => 'Gestion', 'created_at' => now(), 'updated_at' => now()],
            ['serie_id' => 9, 'nom_serie' => 'A1',           'description_serie' => 'Littérature - Français, Histoire-Géographie Anglais', 'created_at' => now(), 'updated_at' => now()],
        ]);

        // ── Matières ──────────────────────────────────────────────────────────
        DB::table('matieres')->insert([
            ['matiere_id' => 1, 'nom_matiere' => 'Français',                       'description_matiere' => null, 'coefficient' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['matiere_id' => 2, 'nom_matiere' => 'Anglais',                        'description_matiere' => null, 'coefficient' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['matiere_id' => 3, 'nom_matiere' => 'Histoire-Géographie',            'description_matiere' => null, 'coefficient' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['matiere_id' => 4, 'nom_matiere' => 'Science de la vie et de la terre','description_matiere' => null, 'coefficient' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['matiere_id' => 5, 'nom_matiere' => 'Mathématiques',                  'description_matiere' => null, 'coefficient' => 4, 'created_at' => now(), 'updated_at' => now()],
            ['matiere_id' => 6, 'nom_matiere' => 'Physique-Chimie',                'description_matiere' => null, 'coefficient' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['matiere_id' => 7, 'nom_matiere' => 'Philosophie',                    'description_matiere' => null, 'coefficient' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['matiere_id' => 8, 'nom_matiere' => 'Allemand',                       'description_matiere' => null, 'coefficient' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['matiere_id' => 9, 'nom_matiere' => 'Espagnol',                       'description_matiere' => null, 'coefficient' => 1, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
