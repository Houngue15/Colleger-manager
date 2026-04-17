<?php
// database/migrations/2025_01_01_000002_create_salaires_tables.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Grille de salaire : montant mensuel brut attendu par professeur
        Schema::create('grilles_salaire', function (Blueprint $table) {
            $table->id('grille_id');
            $table->unsignedBigInteger('professeur_id');
            $table->foreign('professeur_id')->references('professeur_id')->on('professeurs')->onDelete('cascade');
            $table->unsignedBigInteger('annee_id');
            $table->foreign('annee_id')->references('annee_id')->on('annees_scolaires')->onDelete('cascade');
            $table->decimal('salaire_mensuel', 10, 2);    // Salaire brut mensuel
            $table->decimal('indemnites', 10, 2)->default(0); // Primes/indemnités
            $table->text('observations')->nullable();
            $table->timestamps();

            $table->unique(['professeur_id', 'annee_id']); // Un seul contrat par an
        });

        // Versements de salaire (chaque paiement mensuel effectué)
        Schema::create('versements_salaire', function (Blueprint $table) {
            $table->id('versement_id');
            $table->unsignedBigInteger('grille_id');
            $table->foreign('grille_id')->references('grille_id')->on('grilles_salaire')->onDelete('cascade');
            $table->string('mois', 7);                    // Format YYYY-MM ex: 2025-09
            $table->decimal('montant_verse', 10, 2);
            $table->decimal('avance', 10, 2)->default(0); // Éventuelle avance déduite
            $table->decimal('retenue', 10, 2)->default(0);// Retenue (absence, etc.)
            $table->date('date_versement');
            $table->enum('mode_paiement', ['Espèces', 'Mobile Money', 'Virement', 'Chèque'])->default('Espèces');
            $table->string('reference', 50)->nullable()->unique(); // N° fiche de paie
            $table->string('ordonnateur', 100)->nullable();        // Qui a signé
            $table->text('observations')->nullable();
            $table->timestamps();

            $table->unique(['grille_id', 'mois']); // Un seul versement par mois
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('versements_salaire');
        Schema::dropIfExists('grilles_salaire');
    }
};