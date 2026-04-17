<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('matieres', function (Blueprint $table) {
            $table->id('matiere_id');
            $table->string('nom_matiere');
            $table->string('description_matiere')->nullable();
            $table->decimal('coefficient', 4, 2)->default(1); // ✅ Amélioration : coefficient pour les moyennes
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('matieres');
    }
};
