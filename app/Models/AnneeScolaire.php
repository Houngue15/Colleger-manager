<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AnneeScolaire extends Model
{
    protected $table      = 'annees_scolaires';
    protected $primaryKey = 'annee_id';

    protected $fillable = [
        'libelle',
        'date_debut',
        'date_fin',
        'active',
    ];

    protected $casts = [
        'date_debut' => 'date',
        'date_fin'   => 'date',
        'active'     => 'boolean',
    ];

    // ── Relations ────────────────────────────────────────────────────────────

    public function inscriptions(): HasMany
    {
        return $this->hasMany(Inscription::class, 'annee_id', 'annee_id');
    }

    public function trimestres(): HasMany
    {
        return $this->hasMany(Trimestre::class, 'annee_id', 'annee_id');
    }

    // ── Scopes ───────────────────────────────────────────────────────────────

    /**
     * Récupère uniquement l'année scolaire en cours.
     */
    public function scopeActive($query)
    {
        return $query->where('active', true);
    }

    // ── Helpers ──────────────────────────────────────────────────────────────

    /**
     * Retourne l'année scolaire actuellement active.
     */
    public static function current(): ?self
    {
        return static::where('active', true)->first();
    }

    public function getRouteKeyName(): string
    {
        return 'annee_id';
    }
}
