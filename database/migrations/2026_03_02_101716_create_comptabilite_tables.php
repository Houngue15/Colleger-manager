<?php


use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Types de contribution : frais scolarité, examen, APE...
        Schema::create('type_contributions', function (Blueprint $table) {
            $table->id('type_id');
            $table->string('libelle', 100);
            $table->text('description')->nullable();
            $table->enum('concerne', ['eleve', 'professeur', 'les deux'])->default('eleve');
            $table->timestamps();
        });

        // Contribution attendue d'un élève ou professeur pour une année
        Schema::create('contributions', function (Blueprint $table) {
            $table->id('contribution_id');
            $table->unsignedBigInteger('type_id');
            $table->foreign('type_id')->references('type_id')->on('type_contributions')->onDelete('cascade');
            $table->unsignedBigInteger('annee_id');
            $table->foreign('annee_id')->references('annee_id')->on('annees_scolaires')->onDelete('cascade');
            $table->unsignedBigInteger('eleve_id')->nullable();
            $table->foreign('eleve_id')->references('eleve_id')->on('eleves')->onDelete('cascade');
            $table->decimal('montant_total', 10, 2);
            $table->integer('nb_tranches')->default(1);
            $table->text('observations')->nullable();
            $table->timestamps();
        });

        // Paiements effectués (chaque tranche versée)
        Schema::create('paiements', function (Blueprint $table) {
            $table->id('paiement_id');
            $table->unsignedBigInteger('contribution_id');
            $table->foreign('contribution_id')->references('contribution_id')->on('contributions')->onDelete('cascade');
            $table->integer('numero_tranche');
            $table->decimal('montant', 10, 2);
            $table->date('date_paiement');
            $table->enum('mode_paiement', ['Espèces', 'Mobile Money', 'Virement', 'Chèque'])->default('Espèces');
            $table->string('reference', 50)->nullable()->unique(); // N° reçu auto
            $table->string('caissier', 100)->nullable();
            $table->text('observations')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('paiements');
        Schema::dropIfExists('contributions');
        Schema::dropIfExists('type_contributions');
    }
};