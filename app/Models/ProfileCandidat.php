<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProfileCandidat extends Model
{
    use HasFactory;

    // Laravel cherche par défaut une table 'profile_candidats'
    // On lui dit explicitement le vrai nom de ta table
    protected $table = 'profiles_candidat';

    protected $fillable = [
        'user_id',
        'specialite',
        'diplome',
        'niveau_etude',
        'experience',
        'competences',
        'cv_path',
        'photo_path',
        'adresse',
        'ville',
        'linkedin',
        'bio',
    ];

    protected function casts(): array
    {
        return [
            // 'competences' est stocké en JSON dans la DB
            // Le cast le convertit automatiquement en array PHP à la lecture
            // et en JSON à l'écriture — tu peux faire $profile->competences[0]
            'competences' => 'array',
        ];
    }

    // ── Relations ──────────────────────────────────────────────────────

    // Ce profil appartient à UN utilisateur
    // belongsTo = "j'ai une clé étrangère qui pointe vers l'autre table"
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // ── Accessors ──────────────────────────────────────────────────────

    // Retourne le nom complet depuis le user lié
    // Usage : $profile->nom_complet
    public function getNomCompletAttribute(): string
    {
        return $this->user->name ?? '';
    }

    // Retourne l'URL complète de la photo de profil
    // Si pas de photo → retourne un avatar par défaut
    public function getPhotoUrlAttribute(): string
    {
        if ($this->photo_path) {
            return asset('storage/' . $this->photo_path);
        }

        // Avatar par défaut (initiales générées)
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->user->name ?? 'User') . '&background=1B7A6B&color=fff';
    }

    // Retourne l'URL du CV si disponible
    public function getCvUrlAttribute(): ?string
    {
        return $this->cv_path ? asset('storage/' . $this->cv_path) : null;
    }
}