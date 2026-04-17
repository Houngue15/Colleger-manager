<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('evaluations', function (Blueprint $table) {
            $table->id('evaluation_id');
            $table->enum('type', ['Interrogation', 'Devoir', 'Composition', 'Examen blanc']); // ✅ Enum au lieu de varchar libre
            $table->date('date_evaluation');
            $table->foreignId('matiere_id')->constrained('matieres', 'matiere_id')->restrictOnDelete();
            $table->foreignId('classe_id')->constrained('classes', 'classe_id')->restrictOnDelete();
            $table->foreignId('serie_id')->constrained('series', 'serie_id')->restrictOnDelete();
            $table->foreignId('trimestre_id')->constrained('trimestres', 'trimestre_id')->restrictOnDelete(); // ✅ Liaison au trimestre
            $table->decimal('bareme', 5, 2)->default(20); // ✅ Amélioration : note maximale (sur 20 par défaut)
            $table->text('observations')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evaluations');
    }
};
