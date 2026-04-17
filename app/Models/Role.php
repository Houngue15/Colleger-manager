<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    protected $primaryKey = 'role_id';

    protected $fillable = [
        'nom_role',
        'description_role',
    ];

    // ── Relations ────────────────────────────────────────────────────────────

    /**
     * Un rôle peut être attribué à plusieurs utilisateurs.
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'role_id', 'role_id');
    }

    // ── Helpers ──────────────────────────────────────────────────────────────

    public function isAdmin(): bool
    {
        return $this->nom_role === 'Admin';
    }

    public function isDirecteur(): bool
    {
        return $this->nom_role === 'Directeur';
    }
}
