<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('eleves', function (Blueprint $table) {
            $table->id('eleve_id');
            $table->string('matricule')->unique();   // ✅ Correction : string (peut avoir des lettres/zéros)
            $table->string('nom_eleve');
            $table->string('prenom_eleve');
            $table->enum('sexe', ['Masculin', 'Féminin']);
            $table->date('date_naissance');
            $table->string('lieu_naissance');
            $table->string('adresse');
            $table->string('tuteur')->nullable();
            $table->string('telephone_tuteur', 20)->nullable(); // ✅ Amélioration : contact du tuteur
            $table->string('photo')->nullable();                // ✅ Amélioration : photo de l'élève
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('eleves');
    }
};
