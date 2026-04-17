<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notes', function (Blueprint $table) {
            $table->id('note_id');
            $table->decimal('sur_20', 5, 2);        // Note sur 20
            $table->foreignId('eleve_id')->constrained('eleves', 'eleve_id')->restrictOnDelete();
            $table->foreignId('evaluation_id')->constrained('evaluations', 'evaluation_id')->restrictOnDelete();
            $table->text('appreciation')->nullable(); // ✅ Amélioration : commentaire du professeur
            $table->timestamps();

            // ✅ Correction : un élève ne peut avoir qu'une note par évaluation
            $table->unique(['eleve_id', 'evaluation_id'], 'unique_note_par_evaluation');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notes');
    }
};
