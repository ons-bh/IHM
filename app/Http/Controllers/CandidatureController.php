<?php

namespace App\Http\Controllers;

use App\Models\Candidature;
use App\Models\Offre;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;

class CandidatureController extends Controller
{
    /**
     * Liste des candidatures du candidat connecté.
     */
    public function index(): View
    {
        $candidatures = Auth::user()
            ->candidatures()
            ->with([
                'offre',
                'offre.recruteur',
                'offre.recruteur.recruteur',
                'offre.categorie',
                'dernierEntretien',
            ])
            ->latest()
            ->paginate(10);

        return view('candidatures.index', compact('candidatures'));
    }

    /**
     * Liste des candidatures reçues par le recruteur connecté.
     */
    public function recruiterIndex(): View
    {
        $candidatures = Candidature::whereHas('offre', function ($query) {
                $query->where('user_id', Auth::id());
            })
            ->with([
                'candidat',
                'offre',
                'offre.categorie',
                'offre.specialite',
                'dernierEntretien',
            ])
            ->latest()
            ->paginate(10);

        return view('recruteur.candidatures.index', compact('candidatures'));
    }

    /**
     * Formulaire de candidature pour une offre.
     */
    public function create(Offre $offre): View|RedirectResponse
    {
        if (!Auth::check() || !Auth::user()->isCandidat()) {
            return redirect()->route('login')
                ->with('error', 'Connectez-vous en tant que candidat pour postuler.');
        }

        // ✅ FIX #6 : vérification que l'offre est active AVANT d'afficher le formulaire
        if (!$offre->estValide()) {
            return redirect()->route('jobs.show', $offre)
                ->with('error', 'Cette offre est expirée ou n\'est plus disponible.');
        }

        $alreadyApplied = Auth::user()
            ->candidatures()
            ->where('offre_id', $offre->id)
            ->exists();

        if ($alreadyApplied) {
            return redirect()->route('jobs.show', $offre)
                ->with('error', 'Vous avez déjà postulé à cette offre.');
        }

        $offre->load(['recruteur.recruteur', 'categorie', 'specialite']);

        return view('candidatures.create', compact('offre'));
    }

    /**
     * Enregistrer une nouvelle candidature.
     */
    public function store(Request $request, Offre $offre): RedirectResponse
    {
        if (!Auth::check() || !Auth::user()->isCandidat()) {
            return redirect()->route('login');
        }

        // ✅ Double vérification offre active au moment du POST
        if (!$offre->estValide()) {
            return redirect()->route('jobs.show', $offre)
                ->with('error', 'Cette offre n\'est plus disponible.');
        }

        // Anti-doublon
        if (Auth::user()->candidatures()->where('offre_id', $offre->id)->exists()) {
            return redirect()->route('jobs.show', $offre)
                ->with('error', 'Vous avez déjà postulé à cette offre.');
        }

        $request->validate([
            'lettre_motivation'      => ['nullable', 'string', 'min:100'],
            'lettre_motivation_file' => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:10240'],
            // ✅ CV max 10MB
            'cv'                     => ['nullable', 'file', 'mimes:pdf,doc,docx', 'max:10240'],
            'use_profile_cv'         => ['nullable', 'boolean'],
        ]);

        $cvPath = null;
        if ($request->hasFile('cv')) {
            $cvPath = $request->file('cv')->store('cvs', 'public');
        } elseif ($request->boolean('use_profile_cv') && Auth::user()->profileCandidat?->cv_path) {
            $cvPath = Auth::user()->profileCandidat->cv_path;
        }

        if (!$cvPath) {
            return back()
                ->withErrors(['cv' => 'Veuillez uploader un CV ou cocher "Utiliser mon CV de profil".'])
                ->withInput();
        }

        $lettreMotivation = $request->lettre_motivation;
        // Si un fichier est uploadé pour la lettre de motivation, on stocke son chemin
        if ($request->hasFile('lettre_motivation_file')) {
            $lettreMotivation = 'FILE:' . $request->file('lettre_motivation_file')->store('lettres_motivation', 'public');
        }

        if (!$lettreMotivation && !$request->hasFile('lettre_motivation_file')) {
            return back()
                ->withErrors(['lettre_motivation' => 'Veuillez saisir une lettre de motivation ou uploader un fichier.'])
                ->withInput();
        }

        Candidature::create([
            'user_id'           => Auth::id(),
            'offre_id'          => $offre->id,
            'cv_path'           => $cvPath,
            'lettre_motivation' => $lettreMotivation,
            'statut'            => 'en_attente',
            'date_soumission'   => now(),
        ]);

        return redirect()->route('candidat.candidatures')
            ->with('success', 'Votre candidature a été soumise avec succès !');
    }

    /**
     * Détail d'une candidature (candidat OU recruteur concerné).
     */
    public function show(Candidature $candidature): View|RedirectResponse
    {
        $user = Auth::user();

        $isOwner    = $candidature->user_id === $user->id;
        $isRecruiter = $user->isRecruteur() && $candidature->offre->user_id === $user->id;

        if (!$isOwner && !$isRecruiter) {
            abort(403);
        }

        $candidature->load([
            'offre.recruteur.recruteur',
            'offre.categorie',
            'entretiens',
            'candidat',
        ]);

        if ($isRecruiter) {
            return view('recruteur.candidatures.show', compact('candidature'));
        }

        return view('candidatures.show', compact('candidature'));
    }

    /**
     * Accept a candidate's application.
     */
    public function accept(Candidature $candidature): RedirectResponse
    {
        if ($candidature->offre->user_id !== Auth::id()) {
            abort(403);
        }

        $candidature->update(['statut' => 'accepte']);
        return back()->with('success', 'Candidature acceptée avec succès.');
    }

    /**
     * Reject a candidate's application.
     */
    public function reject(Candidature $candidature): RedirectResponse
    {
        if ($candidature->offre->user_id !== Auth::id()) {
            abort(403);
        }

        $candidature->update(['statut' => 'refuse']);
        return back()->with('success', 'Candidature rejetée.');
    }

    /**
     * Block a candidate's application.
     */
    public function block(Candidature $candidature): RedirectResponse
    {
        if ($candidature->offre->user_id !== Auth::id()) {
            abort(403);
        }

        $candidature->update(['statut' => 'bloque']);
        return back()->with('success', 'Candidature bloquée.');
    }

    /**
     * Retirer une candidature (seulement si en_attente).
     */
    public function destroy(Candidature $candidature): RedirectResponse
    {
        if ($candidature->user_id !== Auth::id()) {
            abort(403);
        }

        if (!$candidature->estEnAttente()) {
            return back()->with('error', 'Vous ne pouvez retirer qu\'une candidature en attente.');
        }

        // ✅ Ne pas supprimer le CV s'il provient du profil (cv_path partagé)
        $profileCvPath = Auth::user()->profileCandidat?->cv_path;
        if ($candidature->cv_path && $candidature->cv_path !== $profileCvPath) {
            Storage::disk('public')->delete($candidature->cv_path);
        }

        $candidature->delete();

        return redirect()->route('candidat.candidatures')
            ->with('success', 'Candidature retirée avec succès.');
    }
}