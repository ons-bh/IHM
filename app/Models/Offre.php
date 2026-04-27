<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Candidature;


class Offre extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'categorie_id',
        'specialite_id',
        'titre',
        'description',
        'exigences',
        'type_contrat',
        'niveau_etude',
        'experience_requise',
        'localisation',
        'salaire_min',
        'salaire_max',
        'statut',
        'date_expiration',
        'vues',
    ];

    protected function casts(): array
    {
        return [
            // tags stocké en JSON → array PHP automatiquement
            'tags'            => 'array',
            // date_expiration → objet Carbon (permet $offre->date_expiration->diffForHumans())
            'date_expiration' => 'date',
            'salaire_min'     => 'decimal:2',
            'salaire_max'     => 'decimal:2',
            'vues'            => 'integer',
        ];
    }

    // ── Relations ──────────────────────────────────────────────────────

    // L'offre a été publiée par un user (recruteur)
    public function recruteur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function categorie(): BelongsTo
    {
        return $this->belongsTo(Categorie::class);
    }

    public function specialite(): BelongsTo
    {
        return $this->belongsTo(Specialite::class);
    }

    // Une offre reçoit plusieurs candidatures
    public function candidatures(): HasMany
    {
        return $this->hasMany(Candidature::class);
    }

    // ── Scopes ────────────────────────────────────────────────────────

    // Offres visibles par les candidats (actives + non expirées)
    // Usage : Offre::actives()->get()
    public function scopeActives($query)
    {
        return $query->where('statut', 'active')
                     ->where('date_expiration', '>=', now());
    }

    // Filtrer par type de contrat
    // Usage : Offre::actives()->typeContrat('CDI')->get()
    public function scopeTypeContrat($query, string $type)
    {
        return $query->where('type_contrat', $type);
    }

    // Filtrer par localisation
    public function scopeLocalisation($query, string $ville)
    {
        return $query->where('localisation', 'like', '%' . $ville . '%');
    }

    // Recherche simple titre + description (SQLite compatible)
    // Usage : Offre::actives()->recherche('développeur Laravel')->get()
    public function scopeRecherche($query, string $terme)
    {
        return $query->where(function($q) use ($terme) {
            $q->where('titre', 'like', '%' . $terme . '%')
              ->orWhere('description', 'like', '%' . $terme . '%');
        });
    }

    // ── Accessors & Helpers ───────────────────────────────────────────

    // "Il y a 2 jours", "il y a 1 semaine"...
    // Usage : $offre->publiee_depuis
    public function getPublieDepuisAttribute(): string
    {
        return $this->created_at->diffForHumans();
    }

    // Vérifie si l'offre est encore valide (non expirée)
    public function estValide(): bool
    {
        return $this->date_expiration >= now() && $this->statut === 'active';
    }

    // Formate la fourchette salariale pour l'affichage
    // Usage : $offre->salaire_formate → "2 000 – 3 500 DT"
    public function getSalaireFormateAttribute(): string
    {
        if (!$this->salaire_min && !$this->salaire_max) {
            return 'Non précisé';
        }

        if ($this->salaire_min && $this->salaire_max) {
            return number_format($this->salaire_min, 0, ',', ' ')
                 . ' – '
                 . number_format($this->salaire_max, 0, ',', ' ')
                 . ' DT';
        }

        return 'À partir de ' . number_format($this->salaire_min ?? $this->salaire_max, 0, ',', ' ') . ' DT';
    }

    // Incrémente le compteur de vues (appelé dans le controller)
    public function incrementerVues(): void
    {
        $this->increment('vues');
    }
}