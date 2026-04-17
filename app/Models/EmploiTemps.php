<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmploiTemps extends Model
{
    protected $table      = 'emplois_temps';
    protected $primaryKey = 'emploi_id';

    protected $fillable = [
        'jour',
        'heure_debut',
        'heure_fin',
        'classe_id',
        'serie_id',
        'professeur_id',
        'matiere_id',
        'salle',
    ];

    // Ordre logique des jours pour le tri
    const ORDRE_JOURS = [
        'Lundi'    => 1,
        'Mardi'    => 2,
        'Mercredi' => 3,
        'Jeudi'    => 4,
        'Vendredi' => 5,
        'Samedi'   => 6,
    ];

    // ── Relations ────────────────────────────────────────────────────────────

    public function classe(): BelongsTo
    {
        return $this->belongsTo(Classe::class, 'classe_id', 'classe_id');
    }

    public function serie(): BelongsTo
    {
        return $this->belongsTo(Serie::class, 'serie_id', 'serie_id');
    }

    public function professeur(): BelongsTo
    {
        return $this->belongsTo(Professeur::class, 'professeur_id', 'professeur_id');
    }

    public function matiere(): BelongsTo
    {
        return $this->belongsTo(Matiere::class, 'matiere_id', 'matiere_id');
    }

    // ── Scopes ───────────────────────────────────────────────────────────────

    public function scopeParClasse($query, int $classeId)
    {
        return $query->where('classe_id', $classeId);
    }

    public function scopeParJour($query, string $jour)
    {
        return $query->where('jour', $jour);
    }

    // ── Helpers ──────────────────────────────────────────────────────────────

    /**
     * Retourne la durée du cours en heures.
     */
    public function getDureeAttribute(): float
    {
        $debut = \Carbon\Carbon::parse($this->heure_debut);
        $fin   = \Carbon\Carbon::parse($this->heure_fin);
        return $debut->diffInMinutes($fin) / 60;
    }

    public function getRouteKeyName(): string
    {
        return 'emploi_id';
    }
}
