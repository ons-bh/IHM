<?php

namespace App\Http\Controllers;

use App\Models\Offre;
use App\Models\Categorie;
use App\Models\User;
use App\Models\Recruteur;

class HomeController extends Controller
{
    public function index()
    {
        // 5 dernières offres actives avec leurs relations
        // with() = eager loading = évite les N+1 queries
        $offres = Offre::with([
                'recruteur',          // User (le recruteur)
                'recruteur.recruteur', // Profil entreprise du recruteur
                'categorie',
                'specialite',
            ])
            ->actives()
            ->latest()
            ->take(5)
            ->get();

        // Catégories avec le nombre d'offres actives
        // withCount + closure = compte seulement les offres actives
        $categories = Categorie::withCount([
                'offres as offres_count' => fn($q) =>
                    $q->where('statut', 'active')
                      ->where('date_expiration', '>=', now()),
            ])
            ->ordonnes()
            ->get();

        // Statistiques globales pour le hero
        $stats = [
            'offres'      => Offre::where('statut', 'active')->count(),
            'candidats'   => User::where('role', 'candidat')->count(),
            'entreprises' => Recruteur::where('statut_validation', 'valide')->count(),
        ];

        return view('home', compact('offres', 'categories', 'stats'));
    }
}