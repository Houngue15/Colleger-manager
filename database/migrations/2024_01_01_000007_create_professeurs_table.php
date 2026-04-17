<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('professeurs', function (Blueprint $table) {
            $table->id('professeur_id');
            $table->string('nom_prof');
            $table->string('prenom_prof');
            $table->enum('sexe', ['Masculin', 'Féminin']);
            $table->string('email')->unique();
            $table->string('telephone', 20);    // ✅ Correction : varchar pour les numéros béninois (+229...)
            $table->foreignId('matiere_id')->constrained('matieres', 'matiere_id')->restrictOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('professeurs');
    }
};
