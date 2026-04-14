<?php

namespace App\Http\Controllers;

use App\Models\Offre;
use App\Models\Categorie;
use Illuminate\Http\Request;

class JobController extends Controller
{
    /**
     * Liste des offres avec filtres avancés
     */
    public function index(Request $request)
    {
        $query = Offre::with([
                'recruteur',
                'recruteur.recruteur', // Profil entreprise (Recruteur model)
                'categorie',
                'specialite',
            ])
            ->actives(); // scope : statut='active' + date_expiration >= now()

        // ── Recherche par mot-clé ──────────────────────────────────────────
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('titre', 'like', "%{$q}%")
                    ->orWhere('description', 'like', "%{$q}%")
                    ->orWhereHas('recruteur.recruteur', fn($r) =>
                        $r->where('raison_sociale', 'like', "%{$q}%")
                    );
            });
        }

        // ── Filtre localisation ────────────────────────────────────────────
        if ($request->filled('ville')) {
            $query->where('localisation', 'like', '%' . $request->ville . '%');
        }

        // ── Filtre catégorie (multi) ───────────────────────────────────────
        if ($request->filled('categorie')) {
            $query->whereIn('categorie_id', (array) $request->categorie);
        }

        // ── Filtre type de contrat (multi) ────────────────────────────────
        if ($request->filled('type_contrat')) {
            $query->whereIn('type_contrat', (array) $request->type_contrat);
        }

        // ── Filtre expérience (multi) ─────────────────────────────────────
        if ($request->filled('experience')) {
            $query->whereIn('experience_requise', (array) $request->experience);
        }

        // ── Filtre date de publication ────────────────────────────────────
        if ($request->filled('date_filtre')) {
            $hours = (int) $request->date_filtre;
            $query->where('created_at', '>=', now()->subHours($hours));
        }

        // ── Filtre salaire maximum ─────────────────────────────────────────
        if ($request->filled('salaire_max') && $request->salaire_max < 10000) {
            $query->where(function ($sub) use ($request) {
                $sub->whereNull('salaire_min')
                    ->orWhere('salaire_min', '<=', $request->salaire_max);
            });
        }

        // ── Filtre tag ─────────────────────────────────────────────────────
        if ($request->filled('tag')) {
            $query->whereJsonContains('tags', $request->tag);
        }

        // ── Tri ───────────────────────────────────────────────────────────
        match ($request->get('sort', 'latest')) {
            'oldest'  => $query->oldest(),
            'salaire' => $query->orderByDesc('salaire_max'),
            default   => $query->latest(),
        };

        $offres = $query->paginate(6)->withQueryString();

        // ── Sidebar : catégories avec comptage ────────────────────────────
        $categories = Categorie::withCount([
                'offres as offres_count' => fn($q) =>
                    $q->where('statut', 'active')
                      ->where('date_expiration', '>=', now()),
            ])
           
            ->get();

        // ── Sidebar : comptage par type de contrat ────────────────────────
        $typeContratCounts = Offre::actives()
            ->selectRaw('type_contrat, count(*) as total')
            ->groupBy('type_contrat')
            ->pluck('total', 'type_contrat')
            ->toArray();

        return view('jobs.index', compact('offres', 'categories', 'typeContratCounts'));
    }

    /**
     * Détail d'une offre
     */
    public function show(Offre $offre)
    {
        // Charger les relations nécessaires
        $offre->load([
            'recruteur',
            'recruteur.recruteur',
            'categorie',
            'specialite',
        ]);

        // Incrémenter le compteur de vues
        $offre->incrementerVues();

        // Offres similaires (même catégorie, hors offre courante)
        $offresSimiliaires = Offre::with(['recruteur.recruteur', 'categorie'])
            ->actives()
            ->where('categorie_id', $offre->categorie_id)
            ->where('id', '!=', $offre->id)
            ->latest()
            ->take(3)
            ->get();

        // Vérifier si l'utilisateur a déjà postulé
        $dejaPostule = false;
        if (auth()->check() && auth()->user()->isCandidat()) {
            $dejaPostule = auth()->user()
                ->candidatures()
                ->where('offre_id', $offre->id)
                ->exists();
        }

        return view('jobs.show', compact('offre', 'offresSimiliaires', 'dejaPostule'));
    }
}