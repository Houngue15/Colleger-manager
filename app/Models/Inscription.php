<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Inscription extends Model
{
    protected $table      = 'inscriptions';
    protected $primaryKey = 'inscription_id';

    protected $fillable = [
        'eleve_id',
        'classe_id',
        'serie_id',
        'annee_id',
        'statut',
        'frais_inscription',
    ];

    protected $casts = [
        'frais_inscription' => 'decimal:2',
    ];

    // ── Relations ────────────────────────────────────────────────────────────

    public function eleve(): BelongsTo
    {
        return $this->belongsTo(Eleve::class, 'eleve_id', 'eleve_id');
    }

    public function classe(): BelongsTo
    {
        return $this->belongsTo(Classe::class, 'classe_id', 'classe_id');
    }

    public function serie(): BelongsTo
    {
        return $this->belongsTo(Serie::class, 'serie_id', 'serie_id');
    }

    public function anneeScolaire(): BelongsTo
    {
        return $this->belongsTo(AnneeScolaire::class, 'annee_id', 'annee_id');
    }

    // ── Scopes ───────────────────────────────────────────────────────────────

    public function scopeAnneeActive($query)
    {
        $annee = AnneeScolaire::current();
        return $annee
            ? $query->where('annee_id', $annee->annee_id)
            : $query;
    }

    public function scopeParClasse($query, int $classeId)
    {
        return $query->where('classe_id', $classeId);
    }

    public function scopeParSerie($query, int $serieId)
    {
        return $query->where('serie_id', $serieId);
    }

    // ── Helpers ──────────────────────────────────────────────────────────────

    public function isActif(): bool
    {
        return $this->statut === 'Inscrit';
    }

    public function getRouteKeyName(): string
    {
        return 'inscription_id';
    }
}
