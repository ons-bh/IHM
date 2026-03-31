<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Entretien extends Model
{
    use HasFactory;

    protected $fillable = [
        'candidature_id',
        'type',
        'date_heure',
        'lieu',
        'lien_meet',
        'duree_minutes',
        'notes',
        'statut',
    ];

    protected function casts(): array
    {
        return [
            // date_heure → Carbon object
            // Permet : $entretien->date_heure->format('d/m/Y à H:i')
            'date_heure'     => 'datetime',
            'duree_minutes'  => 'integer',
        ];
    }

    // ── Relations ──────────────────────────────────────────────────────

    // Un entretien appartient à une candidature
    public function candidature(): BelongsTo
    {
        return $this->belongsTo(Candidature::class);
    }

    // Accès rapide au candidat via la candidature (relation chaînée)
    // Usage : $entretien->candidat->name
    public function getCandidatAttribute(): User
    {
        return $this->candidature->candidat;
    }

    // Accès rapide à l'offre
    public function getOffreAttribute(): Offre
    {
        return $this->candidature->offre;
    }

    // ── Helpers ───────────────────────────────────────────────────────

    public function estEnLigne(): bool
    {
        return $this->type === 'visioconference';
    }

    public function estPresentiel(): bool
    {
        return $this->type === 'presentiel';
    }

    // Retourne l'emplacement selon le type d'entretien
    // Usage : $entretien->lieu_ou_lien → "Salle B, 3ème étage" OU "https://meet.google.com/..."
    public function getLieuOuLienAttribute(): ?string
    {
        return $this->estEnLigne() ? $this->lien_meet : $this->lieu;
    }

    // Libellé du type d'entretien
    public function getTypeLabelAttribute(): string
    {
        return match($this->type) {
            'presentiel'     => 'Présentiel',
            'visioconference'=> 'Visioconférence',
            'telephonique'   => 'Téléphonique',
            default          => $this->type,
        };
    }

    // Badge couleur selon le statut
    public function getBadgeClasseAttribute(): string
    {
        return match($this->statut) {
            'planifie'  => 'badge-primary',
            'confirme'  => 'badge-success',
            'annule'    => 'badge-danger',
            'termine'   => 'badge-secondary',
            default     => 'badge-secondary',
        };
    }
}
