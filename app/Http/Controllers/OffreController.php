<?php

namespace App\Http\Controllers;

use App\Models\Offre;
use App\Models\Categorie;
use App\Models\Specialite;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;

class OffreController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $offres = Auth::user()->offres()->with(['categorie', 'specialite'])->latest()->paginate(10);
        return view('recruteur.offres.index', compact('offres'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $categories = Categorie::with('specialites')->get();
        return view('recruteur.offres.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'titre'              => ['required', 'string', 'max:255'],
            'description'        => ['required', 'string'],
            'exigences'          => ['nullable', 'string'],
            'categorie_id'       => ['required', 'exists:categories,id'],
            'specialite_id'      => ['nullable', 'exists:specialites,id'],
            'type_contrat'       => ['required', 'in:CDI,CDD,Stage,Freelance,Alternance'],
            'niveau_etude'       => ['nullable', 'string', 'max:255'],
            'experience_requise' => ['nullable', 'string', 'max:255'],
            'localisation'       => ['required', 'string', 'max:255'],
            'salaire_min'        => ['nullable', 'numeric', 'min:0'],
            'salaire_max'        => ['nullable', 'numeric', 'min:0', 'gt:salaire_min'],
            'tags'               => ['nullable', 'string'],
            'date_expiration'    => ['required', 'date', 'after:today'],
        ]);

        $data['user_id'] = Auth::id();
        $data['statut'] = 'active'; // Default status

        if (isset($data['tags'])) {
            $data['tags'] = array_filter(array_map('trim', explode(',', $data['tags'])));
        }

        Offre::create($data);

        return redirect()->route('recruteur.offres')
            ->with('success', 'Offre d\'emploi publiée avec succès !');
    }

    /**
     * Display the specified resource.
     */
    public function show(Offre $offre): View
    {
        // This show method is for the recruiter to view their own offer details
        // The public show method is in JobController
        if ($offre->user_id !== Auth::id()) {
            abort(403);
        }
        $offre->load(['categorie', 'specialite', 'candidatures.candidat']);
        return view('recruteur.offres.show', compact('offre'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Offre $offre): View
    {
        if ($offre->user_id !== Auth::id()) {
            abort(403);
        }
        $categories = Categorie::with('specialites')->get();
        return view('recruteur.offres.edit', compact('offre', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Offre $offre): RedirectResponse
    {
        if ($offre->user_id !== Auth::id()) {
            abort(403);
        }

        $data = $request->validate([
            'titre'              => ['required', 'string', 'max:255'],
            'description'        => ['required', 'string'],
            'exigences'          => ['nullable', 'string'],
            'categorie_id'       => ['required', 'exists:categories,id'],
            'specialite_id'      => ['nullable', 'exists:specialites,id'],
            'type_contrat'       => ['required', 'in:CDI,CDD,Stage,Freelance,Alternance'],
            'niveau_etude'       => ['nullable', 'string', 'max:255'],
            'experience_requise' => ['nullable', 'string', 'max:255'],
            'localisation'       => ['required', 'string', 'max:255'],
            'salaire_min'        => ['nullable', 'numeric', 'min:0'],
            'salaire_max'        => ['nullable', 'numeric', 'min:0', 'gt:salaire_min'],
            'tags'               => ['nullable', 'string'],
            'date_expiration'    => ['required', 'date', 'after:today'],
            'statut'             => ['required', 'in:active,archivee,expiree,en_attente_approbation'],
        ]);

        if (isset($data['tags'])) {
            $data['tags'] = array_filter(array_map('trim', explode(',', $data['tags'])));
        }

        $offre->update($data);

        return redirect()->route('recruteur.offres')
            ->with('success', 'Offre d\'emploi mise à jour avec succès !');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Offre $offre): RedirectResponse
    {
        if ($offre->user_id !== Auth::id()) {
            abort(403);
        }

        $offre->delete();

        return redirect()->route('recruteur.offres')
            ->with('success', 'Offre d\'emploi supprimée avec succès.');
    }
}
