<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('classes', function (Blueprint $table) {
            $table->id('classe_id');
            $table->string('nom_classe');       // Ex: "6ème", "5ème", "Tle"
            $table->string('cycle');            // "Premier" ou "Second"
            $table->integer('ordre')->default(0); // ✅ Amélioration : pour trier les classes
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('classes');
    }
};
