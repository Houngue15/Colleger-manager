<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Note extends Model
{
    protected $table      = 'notes';
    protected $primaryKey = 'note_id';

    protected $fillable = [
        'sur_20',
        'eleve_id',
        'evaluation_id',
        'appreciation',
    ];

    protected $casts = [
        'sur_20' => 'decimal:2',
    ];

    // ── Relations ────────────────────────────────────────────────────────────

    public function eleve(): BelongsTo
    {
        return $this->belongsTo(Eleve::class, 'eleve_id', 'eleve_id');
    }

    public function evaluation(): BelongsTo
    {
        return $this->belongsTo(Evaluation::class, 'evaluation_id', 'evaluation_id');
    }

    // ── Accesseurs ───────────────────────────────────────────────────────────

    /**
     * Retourne la mention selon la note.
     */
    public function getMentionAttribute(): string
    {
        return match(true) {
            $this->sur_20 >= 16 => 'Très Bien',
            $this->sur_20 >= 14 => 'Bien',
            $this->sur_20 >= 12 => 'Assez Bien',
            $this->sur_20 >= 10 => 'Passable',
            default             => 'Insuffisant',
        };
    }

    /**
     * Indique si l'élève a la moyenne.
     */
    public function getEstReçuAttribute(): bool
    {
        return $this->sur_20 >= 10;
    }

    // ── Scopes ───────────────────────────────────────────────────────────────

    public function scopeParEleve($query, int $eleveId)
    {
        return $query->where('eleve_id', $eleveId);
    }

    public function scopeParEvaluation($query, int $evaluationId)
    {
        return $query->where('evaluation_id', $evaluationId);
    }

    public function getRouteKeyName(): string
    {
        return 'note_id';
    }
}
