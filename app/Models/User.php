<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * Modèle Utilisateur (authentification + rôle admin/employé).
 * Un utilisateur appartient à une équipe (optionnel) et peut avoir plusieurs plannings.
 */
class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /** Rôles possibles dans l'application */
    public const ROLE_ADMIN = 'admin';
    public const ROLE_EMPLOYE = 'employe';

    /** Champs que l'on peut remplir en masse (create/update) */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'team_id',
    ];

    /** Champs cachés (non renvoyés en JSON par exemple) */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /** Conversion automatique des champs (dates, hash du mot de passe) */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /** Vérifie si l'utilisateur est administrateur */
    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    /** Vérifie si l'utilisateur est employé */
    public function isEmploye(): bool
    {
        return $this->role === self::ROLE_EMPLOYE;
    }

    /**
     * L'équipe de l'utilisateur.
     */
    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }

    /**
     * Les plannings de l'utilisateur.
     */
    public function plannings(): HasMany
    {
        return $this->hasMany(Planning::class);
    }
}
