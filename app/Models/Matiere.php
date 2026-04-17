<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Matiere extends Model
{
    protected $table      = 'matieres';
    protected $primaryKey = 'matiere_id';

    protected $fillable = [
        'nom_matiere',
        'description_matiere',
        'coefficient',
    ];

    protected $casts = [
        'coefficient' => 'decimal:2',
    ];

    // ── Relations ────────────────────────────────────────────────────────────

    public function professeurs(): HasMany
    {
        return $this->hasMany(Professeur::class, 'matiere_id', 'matiere_id');
    }

    public function evaluations(): HasMany
    {
        return $this->hasMany(Evaluation::class, 'matiere_id', 'matiere_id');
    }

    public function emploisTemps(): HasMany
    {
        return $this->hasMany(EmploiTemps::class, 'matiere_id', 'matiere_id');
    }

    public function getRouteKeyName(): string
    {
        return 'matiere_id';
    }
}
