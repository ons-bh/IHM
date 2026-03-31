<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Offre;
class Specialite extends Model
{
    use HasFactory;

    protected $fillable = [
        'categorie_id',
        'nom',
        'slug',
    ];

    // ── Relations ──────────────────────────────────────────────────────

    // Une spécialité appartient à une catégorie
    public function categorie(): BelongsTo
    {
        return $this->belongsTo(Categorie::class);
    }

    // Une spécialité est associée à plusieurs offres
    public function offres(): HasMany
    {
        return $this->hasMany(Offre::class);
    }
}