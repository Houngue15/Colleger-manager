<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    // ── Relations ────────────────────────────────────────────────────────────

    /**
     * Un utilisateur appartient à un rôle.
     */
    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'role_id', 'role_id');
    }

    // ── Helpers de rôles ─────────────────────────────────────────────────────

    public function hasRole(string $roleName): bool
    {
        return $this->role?->nom_role === $roleName;
    }

    public function isAdmin(): bool
    {
        return $this->hasRole('Admin');
    }

    public function isManager(): bool
    {
        return $this->hasRole('Manager');
    }

    public function isCenseur(): bool
    {
        return $this->hasRole('Censeur');
    }

    public function isDirecteur(): bool
    {
        return $this->hasRole('Directeur');
    }

    public function isSurveillant(): bool
    {
        return $this->hasRole('Surveillant');
    }

    /**
     * Vérifie si l'utilisateur a au moins l'un des rôles donnés.
     */
    public function hasAnyRole(array $roles): bool
    {
        return in_array($this->role?->nom_role, $roles);
    }

    /**
     * Vérifie si l'utilisateur peut modifier des données
     * (Admin, Manager ou Censeur).
     */
    public function canEdit(): bool
    {
        return $this->hasAnyRole(['Admin', 'Manager', 'Censeur']);
    }
}
