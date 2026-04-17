<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * ✅ Nouvelle table : indispensable pour regrouper les évaluations
     * par période et générer les bulletins trimestriels.
     */
    public function up(): void
    {
        Schema::create('trimestres', function (Blueprint $table) {
            $table->id('trimestre_id');
            $table->string('nom');                  // Ex: "1er Trimestre", "2ème Trimestre"
            $table->integer('numero');              // 1, 2 ou 3
            $table->date('date_debut');
            $table->date('date_fin');
            $table->foreignId('annee_id')->constrained('annees_scolaires', 'annee_id')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trimestres');
    }
};
