<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Trimestre extends Model
{
    protected $table      = 'trimestres';
    protected $primaryKey = 'trimestre_id';

    protected $fillable = [
        'nom',
        'numero',
        'date_debut',
        'date_fin',
        'annee_id',
    ];

    protected $casts = [
        'date_debut' => 'date',
        'date_fin'   => 'date',
        'numero'     => 'integer',
    ];

    // ── Relations ────────────────────────────────────────────────────────────

    public function anneeScolaire(): BelongsTo
    {
        return $this->belongsTo(AnneeScolaire::class, 'annee_id', 'annee_id');
    }

    public function evaluations(): HasMany
    {
        return $this->hasMany(Evaluation::class, 'trimestre_id', 'trimestre_id');
    }

    // ── Scopes ───────────────────────────────────────────────────────────────

    /**
     * Récupère les trimestres de l'année scolaire active.
     */
    public function scopeAnneeActive($query)
    {
        $annee = AnneeScolaire::current();
        return $annee
            ? $query->where('annee_id', $annee->annee_id)->orderBy('numero')
            : $query->whereNull('annee_id');
    }

    public function getRouteKeyName(): string
    {
        return 'trimestre_id';
    }
}
