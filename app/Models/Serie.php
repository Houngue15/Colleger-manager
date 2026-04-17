<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Serie extends Model
{
    protected $table      = 'series';
    protected $primaryKey = 'serie_id';

    protected $fillable = [
        'nom_serie',
        'description_serie',
    ];

    // ── Relations ────────────────────────────────────────────────────────────

    public function inscriptions(): HasMany
    {
        return $this->hasMany(Inscription::class, 'serie_id', 'serie_id');
    }

    public function emploisTemps(): HasMany
    {
        return $this->hasMany(EmploiTemps::class, 'serie_id', 'serie_id');
    }

    public function evaluations(): HasMany
    {
        return $this->hasMany(Evaluation::class, 'serie_id', 'serie_id');
    }

    public function getRouteKeyName(): string
    {
        return 'serie_id';
    }
}
