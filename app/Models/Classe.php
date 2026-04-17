<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Classe extends Model
{
    protected $table      = 'classes';
    protected $primaryKey = 'classe_id';

    protected $fillable = [
        'nom_classe',
        'cycle',
        'ordre',
    ];

    // ── Relations ────────────────────────────────────────────────────────────

    public function inscriptions(): HasMany
    {
        return $this->hasMany(Inscription::class, 'classe_id', 'classe_id');
    }

    public function emploisTemps(): HasMany
    {
        return $this->hasMany(EmploiTemps::class, 'classe_id', 'classe_id');
    }

    public function evaluations(): HasMany
    {
        return $this->hasMany(Evaluation::class, 'classe_id', 'classe_id');
    }

    // ── Scopes ───────────────────────────────────────────────────────────────

    public function scopePremierCycle($query)
    {
        return $query->where('cycle', 'Premier')->orderBy('ordre');
    }

    public function scopeSecondCycle($query)
    {
        return $query->where('cycle', 'Second')->orderBy('ordre');
    }

    // ── Helpers ──────────────────────────────────────────────────────────────

    /**
     * Retourne les élèves inscrits dans cette classe pour une année donnée.
     */
    public function elevesParAnnee(int $anneeId)
    {
        return $this->inscriptions()
            ->where('annee_id', $anneeId)
            ->with('eleve')
            ->get()
            ->pluck('eleve');
    }

    public function getRouteKeyName(): string
    {
        return 'classe_id';
    }
}
