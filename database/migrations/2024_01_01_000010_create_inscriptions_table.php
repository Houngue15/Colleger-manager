<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inscriptions', function (Blueprint $table) {
            $table->id('inscription_id');
            $table->foreignId('eleve_id')->constrained('eleves', 'eleve_id')->restrictOnDelete();
            $table->foreignId('classe_id')->constrained('classes', 'classe_id')->restrictOnDelete();
            $table->foreignId('serie_id')->constrained('series', 'serie_id')->restrictOnDelete();
            $table->foreignId('annee_id')->constrained('annees_scolaires', 'annee_id')->restrictOnDelete();
            $table->enum('statut', ['Inscrit', 'Transféré', 'Abandonné', 'Diplômé'])->default('Inscrit'); // ✅ Amélioration
            $table->decimal('frais_inscription', 10, 2)->nullable(); // ✅ Amélioration : suivi des frais
            $table->timestamps();

            // Un élève ne peut être inscrit qu'une fois par classe et par année
            $table->unique(['eleve_id', 'classe_id', 'annee_id'], 'unique_inscription');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inscriptions');
    }
};
