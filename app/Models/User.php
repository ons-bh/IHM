<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\ProfileCandidat;
use App\Models\Recruteur;
use App\Models\Offre;
use App\Models\Candidature;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // ─── Colonnes autorisées en mass assignment ────────────────────────────
    // Mass assignment = quand tu fais User::create([...]) ou $user->fill([...])
    // Seules ces colonnes peuvent être remplies en masse (sécurité Laravel)
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_active',
    ];

    // ─── Colonnes cachées lors de la sérialisation JSON ───────────────────
    // Ex: quand tu fais $user->toArray() ou return $user en API
    protected $hidden = [
        'password',
        'remember_token',
    ];

    // ─── Casts : conversion automatique des types ──────────────────────────
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime', // string DB → Carbon object
            'password'          => 'hashed',   // hashage auto à l'assignation
            'is_active'         => 'boolean',  // 0/1 DB → true/false PHP
        ];
    }

    // ══════════════════════════════════════════════════════════════════
    // RELATIONS
    // ══════════════════════════════════════════════════════════════════

    // Un user candidat a UN profil candidat
    // hasOne = "je possède une seule occurrence dans l'autre table"
    public function profileCandidat(): HasOne
    {
        return $this->hasOne(ProfileCandidat::class);
    }

    // Un user recruteur a UN profil recruteur (infos entreprise)
    public function recruteur(): HasOne
    {
        return $this->hasOne(Recruteur::class);
    }

    // Un user recruteur a PLUSIEURS offres publiées
    public function offres(): HasMany
    {
        return $this->hasMany(Offre::class);
    }

    // Un user candidat a PLUSIEURS candidatures soumises
    public function candidatures(): HasMany
    {
        return $this->hasMany(Candidature::class);
    }

    // ══════════════════════════════════════════════════════════════════
    // HELPERS DE RÔLE — évite de répéter $user->role === 'xxx' partout
    // ══════════════════════════════════════════════════════════════════

    // Usage : if ($user->isCandidat()) { ... }
    public function isCandidat(): bool
    {
        return $this->role === 'candidat';
    }

    public function isRecruteur(): bool
    {
        return $this->role === 'recruteur';
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    // Usage : if ($user->isActive()) { ... }
    public function isActive(): bool
    {
        return $this->is_active === true;
    }

    // ══════════════════════════════════════════════════════════════════
    // SCOPES — filtres réutilisables pour les requêtes Eloquent
    // ══════════════════════════════════════════════════════════════════

    // Usage : User::candidats()->get()
    public function scopeCandidats($query)
    {
        return $query->where('role', 'candidat');
    }

    // Usage : User::recruteurs()->where('is_active', true)->get()
    public function scopeRecruteurs($query)
    {
        return $query->where('role', 'recruteur');
    }

    // Usage : User::actifs()->get()
    public function scopeActifs($query)
    {
        return $query->where('is_active', true);
    }
}