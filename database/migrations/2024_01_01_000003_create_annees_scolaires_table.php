<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('annees_scolaires', function (Blueprint $table) {
            $table->id('annee_id');
            $table->string('libelle');          // Ex: "2024-2025"
            $table->date('date_debut');
            $table->date('date_fin');
            $table->boolean('active')->default(false); // ✅ Amélioration : année en cours
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('annees_scolaires');
    }
};
