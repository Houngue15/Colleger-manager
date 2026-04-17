<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('emplois_temps', function (Blueprint $table) {
            $table->id('emploi_id');
            $table->enum('jour', ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi']);
            $table->time('heure_debut');    // ✅ Correction : utiliser time() au lieu de varchar
            $table->time('heure_fin');
            $table->foreignId('classe_id')->constrained('classes', 'classe_id')->restrictOnDelete();
            $table->foreignId('serie_id')->constrained('series', 'serie_id')->restrictOnDelete();
            $table->foreignId('professeur_id')->constrained('professeurs', 'professeur_id')->restrictOnDelete();
            $table->foreignId('matiere_id')->constrained('matieres', 'matiere_id')->restrictOnDelete(); // ✅ Amélioration : liaison directe à la matière
            $table->string('salle')->nullable(); // ✅ Amélioration : salle de cours
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('emplois_temps');
    }
};
