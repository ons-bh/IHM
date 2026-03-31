<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use App\Models\Offre;
use App\Models\Entretien;

class Candidature extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'offre_id',
        'cv_path',
        'lettre_motivation',
        'statut',
        'date_soumission',
        'commentaire_recruteur',
    ];

    protected function casts(): array
    {
        return [
            'date_soumission' => 'datetime',
        ];
    }

    // ── Relations ──────────────────────────────────────────────────────

    // Le candidat qui a soumis cette candidature
    public function candidat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // L'offre concernée
    public function offre(): BelongsTo
    {
        return $this->belongsTo(Offre::class);
    }

    // Une candidature peut générer plusieurs entretiens
    public function entretiens(): HasMany
    {
        return $this->hasMany(Entretien::class);
    }

    // Le dernier entretien planifié (pratique pour l'affichage)
    public function dernierEntretien(): HasOne
    {
        return $this->hasOne(Entretien::class)->latestOfMany();
    }

    // ── Scopes ────────────────────────────────────────────────────────

    // Usage : $offre->candidatures()->enAttente()->count()
    public function scopeEnAttente($query)
    {
        return $query->where('statut', 'en_attente');
    }

    public function scopeAcceptees($query)
    {
        return $query->where('statut', 'accepte');
    }

    public function scopeRefusees($query)
    {
        return $query->where('statut', 'refuse');
    }

    // ── Helpers ───────────────────────────────────────────────────────

    public function estEnAttente(): bool { return $this->statut === 'en_attente'; }
    public function estAcceptee(): bool  { return $this->statut === 'accepte'; }
    public function estRefusee(): bool   { return $this->statut === 'refuse'; }
    public function estBloquee(): bool   { return $this->statut === 'bloque'; }

    // Badge couleur CSS selon le statut (pour les vues Blade)
    // Usage : <span class="{{ $candidature->badge_classe }}">{{ $candidature->statut }}</span>
    public function getBadgeClasseAttribute(): string
    {
        return match($this->statut) {
            'en_attente' => 'badge-warning',
            'en_cours'   => 'badge-info',
            'accepte'    => 'badge-success',
            'refuse'     => 'badge-danger',
            'bloque'     => 'badge-dark',
            default      => 'badge-secondary',
        };
    }

    // Libellé lisible du statut
    public function getStatutLabelAttribute(): string
    {
        return match($this->statut) {
            'en_attente' => 'En attente',
            'en_cours'   => 'En cours',
            'accepte'    => 'Acceptée',
            'refuse'     => 'Refusée',
            'bloque'     => 'Bloquée',
            default      => $this->statut,
        };
    }

    // URL du CV de cette candidature
    public function getCvUrlAttribute(): string
    {
        return asset('storage/' . $this->cv_path);
    }
}