<?php

namespace App\Models;

use App\Models\Specialite;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Categorie extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',   
      
    ];



    // ── Relations ──────────────────────────────────────────────────────

    // Une catégorie contient plusieurs spécialités
    public function specialites(): HasMany
    {
        return $this->hasMany(Specialite::class);
    }

    // Une catégorie a plusieurs offres (via ses spécialités)
    // hasManyThrough = relation "à travers" une table intermédiaire
    // Lecture : "j'ai plusieurs Offres, à travers Specialite,
    //            en joignant specialites.categorie_id = categories.id
    //            puis offres.specialite_id = specialites.id"
    public function offres(): HasMany
    {
        return $this->hasMany(Offre::class);
    }


}