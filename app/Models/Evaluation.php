<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Evaluation extends Model
{
    protected $table      = 'evaluations';
    protected $primaryKey = 'evaluation_id';

    protected $fillable = [
        'type',
        'date_evaluation',
        'matiere_id',
        'classe_id',
        'serie_id',
        'trimestre_id',
        'bareme',
        'observations',
    ];

    protected $casts = [
        'date_evaluation' => 'date',
        'bareme'          => 'decimal:2',
    ];

    // ── Relations ────────────────────────────────────────────────────────────

    public function matiere(): BelongsTo
    {
        return $this->belongsTo(Matiere::class, 'matiere_id', 'matiere_id');
    }

    public function classe(): BelongsTo
    {
        return $this->belongsTo(Classe::class, 'classe_id', 'classe_id');
    }

    public function serie(): BelongsTo
    {
        return $this->belongsTo(Serie::class, 'serie_id', 'serie_id');
    }

    public function trimestre(): BelongsTo
    {
        return $this->belongsTo(Trimestre::class, 'trimestre_id', 'trimestre_id');
    }

    public function notes(): HasMany
    {
        return $this->hasMany(Note::class, 'evaluation_id', 'evaluation_id');
    }

    // ── Scopes ───────────────────────────────────────────────────────────────

    public function scopeParTrimestre($query, int $trimestreId)
    {
        return $query->where('trimestre_id', $trimestreId);
    }

    public function scopeParClasse($query, int $classeId)
    {
        return $query->where('classe_id', $classeId);
    }

    // ── Helpers ──────────────────────────────────────────────────────────────

    /**
     * Retourne la moyenne de toutes les notes de cette évaluation.
     */
    public function getMoyenneClasseAttribute(): float
    {
        $moyenne = $this->notes()->avg('sur_20');
        return round((float) $moyenne, 2);
    }

    /**
     * Retourne le nombre d'élèves ayant été notés.
     */
    public function getNombreNotesAttribute(): int
    {
        return $this->notes()->count();
    }

    public function getRouteKeyName(): string
    {
        return 'evaluation_id';
    }
}
