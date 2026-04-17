<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Professeur extends Model
{
    protected $table      = 'professeurs';
    protected $primaryKey = 'professeur_id';

    protected $fillable = [
        'nom_prof',
        'prenom_prof',
        'sexe',
        'email',
        'telephone',
        'matiere_id',
    ];

    // ── Relations ────────────────────────────────────────────────────────────

    /**
     * Un professeur enseigne une matière principale.
     */
    public function matiere(): BelongsTo
    {
        return $this->belongsTo(Matiere::class, 'matiere_id', 'matiere_id');
    }

    public function emploisTemps(): HasMany
    {
        return $this->hasMany(EmploiTemps::class, 'professeur_id', 'professeur_id');
    }

    // ── Accesseurs ───────────────────────────────────────────────────────────

    /**
     * Retourne le nom complet du professeur.
     */
    public function getNomCompletAttribute(): string
    {
        return "{$this->prenom_prof} {$this->nom_prof}";
    }

    public function getRouteKeyName(): string
    {
        return 'professeur_id';
    }
}
