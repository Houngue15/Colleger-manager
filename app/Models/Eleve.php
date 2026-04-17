<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Eleve extends Model
{
    protected $table      = 'eleves';
    protected $primaryKey = 'eleve_id';

    protected $fillable = [
        'matricule',
        'nom_eleve',
        'prenom_eleve',
        'sexe',
        'date_naissance',
        'lieu_naissance',
        'adresse',
        'tuteur',
        'telephone_tuteur',
        'photo',
    ];

    protected $casts = [
        'date_naissance' => 'date',
    ];

    // ── Relations ────────────────────────────────────────────────────────────

    public function inscriptions(): HasMany
    {
        return $this->hasMany(Inscription::class, 'eleve_id', 'eleve_id');
    }

    public function notes(): HasMany
    {
        return $this->hasMany(Note::class, 'eleve_id', 'eleve_id');
    }

    // ── Accesseurs ───────────────────────────────────────────────────────────

    public function getNomCompletAttribute(): string
    {
        return "{$this->prenom_eleve} {$this->nom_eleve}";
    }

    public function getAgeAttribute(): int
    {
        return $this->date_naissance->age;
    }

    public function getPhotoUrlAttribute(): string
    {
        return $this->photo
            ? asset('storage/' . $this->photo)
            : asset('images/avatar-default.png');
    }

    // ── Scopes ───────────────────────────────────────────────────────────────

    public function scopeSearch($query, string $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('nom_eleve', 'like', "%{$search}%")
              ->orWhere('prenom_eleve', 'like', "%{$search}%")
              ->orWhere('matricule', 'like', "%{$search}%");
        });
    }

    // ── Helpers ──────────────────────────────────────────────────────────────

    /**
     * Retourne l'inscription de l'élève pour l'année scolaire en cours.
     */
    public function inscriptionCourante(): ?Inscription
    {
        $annee = AnneeScolaire::current();
        if (! $annee) return null;

        return $this->inscriptions()
            ->where('annee_id', $annee->annee_id)
            ->with(['classe', 'serie'])
            ->first();
    }

    /**
     * Calcule la moyenne générale de l'élève pour un trimestre donné.
     */
    public function moyenneParTrimestre(int $trimestreId): float
    {
        $notes = $this->notes()
            ->whereHas('evaluation', fn($q) => $q->where('trimestre_id', $trimestreId))
            ->with('evaluation.matiere')
            ->get();

        if ($notes->isEmpty()) return 0;

        $totalPoints      = 0;
        $totalCoefficients = 0;

        foreach ($notes as $note) {
            $coeff             = $note->evaluation->matiere->coefficient ?? 1;
            $totalPoints      += $note->sur_20 * $coeff;
            $totalCoefficients += $coeff;
        }

        return $totalCoefficients > 0
            ? round($totalPoints / $totalCoefficients, 2)
            : 0;
    }

    public function getRouteKeyName(): string
    {
        return 'eleve_id';
    }
}
