<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Offre;


class Recruteur extends Model
{
    use HasFactory;

    // Nom de table explicite (Laravel aurait cherché 'recruteurs' — OK ici,
    // mais on le précise pour la clarté)
    protected $table = 'recruteurs';

    protected $fillable = [
        'user_id',
        'raison_sociale',
        'poste',
        'specialite',
        'matricule_fiscal',
        'secteur_activite',
        'description_entreprise',
        'logo_path',
        'site_web',
        'adresse',
        'ville',
        'taille_entreprise',
        'statut_validation',
    ];

    protected function casts(): array
    {
        return [
            'taille_entreprise' => 'integer',
        ];
    }

    // ── Relations ──────────────────────────────────────────────────────

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Un recruteur publie plusieurs offres (via son user_id)
    // Relation indirecte : on passe par le user
    public function offres(): HasMany
    {
        return $this->hasMany(Offre::class, 'user_id', 'user_id');
    }

    // ── Helpers de statut ──────────────────────────────────────────────

    public function estValide(): bool
    {
        return $this->statut_validation === 'valide';
    }

    public function estEnAttente(): bool
    {
        return $this->statut_validation === 'en_attente';
    }

    public function estRejete(): bool
    {
        return $this->statut_validation === 'rejete';
    }

    // ── Accessors ──────────────────────────────────────────────────────

    public function getLogoUrlAttribute(): string
    {
        if ($this->logo_path) {
            return asset('storage/' . $this->logo_path);
        }

        // Logo par défaut avec les initiales de l'entreprise
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->raison_sociale) . '&background=1B7A6B&color=fff&size=128';
    }

    // ── Scopes ────────────────────────────────────────────────────────

    // Usage : Recruteur::valides()->get()
    public function scopeValides($query)
    {
        return $query->where('statut_validation', 'valide');
    }

    public function scopeEnAttente($query)
    {
        return $query->where('statut_validation', 'en_attente');
    }
}