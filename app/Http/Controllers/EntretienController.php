<?php

namespace App\Http\Controllers;

use App\Models\Entretien;
use App\Models\Candidature;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class EntretienController extends Controller
{
    /**
     * Display a listing of the resource (for recruiter).
     */
    public function recruiterIndex(): View
    {
        $entretiens = Entretien::whereHas('candidature.offre', function ($query) {
                $query->where('user_id', Auth::id());
            })
            ->with(['candidature.candidat', 'candidature.offre'])
            ->latest()
            ->paginate(10);

        return view('recruteur.entretiens.index', compact('entretiens'));
    }

    /**
     * Display a listing of the resource (for candidate).
     */
    public function candidateIndex(): View
    {
        $entretiens = Auth::user()->candidatures()
            ->with(['entretiens', 'offre'])
            ->get()
            ->pluck('entretiens')
            ->flatten()
            ->sortByDesc('date_heure');

        return view('candidat.entretiens.index', compact('entretiens'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Candidature $candidature): View|RedirectResponse
    {
        // Only recruiter who owns the offer can schedule an interview
        if ($candidature->offre->user_id !== Auth::id()) {
            abort(403);
        }

        // Only for accepted applications
        if (!$candidature->estAcceptee()) {
            return back()->with('error', 'Vous ne pouvez planifier un entretien que pour une candidature acceptée.');
        }

        return view('recruteur.entretiens.create', compact('candidature'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Candidature $candidature): RedirectResponse
    {
        if ($candidature->offre->user_id !== Auth::id()) {
            abort(403);
        }

        if (!$candidature->estAcceptee()) {
            return back()->with('error', 'Vous ne pouvez planifier un entretien que pour une candidature acceptée.');
        }

        $request->validate([
            'date_heure' => ['required', 'date', 'after:now'],
            'type'       => ['required', 'in:presentiel,visioconference,telephonique'],
            'lieu'       => ['nullable', 'required_if:type,presentiel', 'string', 'max:255'],
            'lien_meet'  => ['nullable', 'required_if:type,visioconference', 'url', 'max:255'],
            'notes'      => ['nullable', 'string'],
        ]);

        Entretien::create([
            'candidature_id' => $candidature->id,
            'date_heure'     => $request->date_heure,
            'type'           => $request->type,
            'lieu'           => $request->lieu,
            'lien_meet'      => $request->lien_meet,
            'notes'          => $request->notes,
            'statut'         => 'planifie',
        ]);

        return redirect()->route('recruteur.candidatures.show', $candidature)
            ->with('success', 'Entretien planifié avec succès !');
    }

    /**
     * Display the specified resource.
     */
    public function show(Entretien $entretien): View|RedirectResponse
    {
        $user = Auth::user();

        // Security check: must be the candidate or the recruiter of the offer
        $isCandidate = $entretien->candidature->user_id === $user->id;
        $isRecruiter = $entretien->candidature->offre->user_id === $user->id;

        if (!$isCandidate && !$isRecruiter) {
            abort(403);
        }

        $entretien->load(['candidature.candidat', 'candidature.offre']);

        if ($isRecruiter) {
            return view('recruteur.entretiens.show', compact('entretien'));
        }
        return view('candidat.entretiens.show', compact('entretien'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Entretien $entretien): View|RedirectResponse
    {
        if ($entretien->candidature->offre->user_id !== Auth::id()) {
            abort(403);
        }
        return view('recruteur.entretiens.edit', compact('entretien'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Entretien $entretien): RedirectResponse
    {
        if ($entretien->candidature->offre->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'date_heure' => ['required', 'date', 'after:now'],
            'type'       => ['required', 'in:presentiel,visioconference,telephonique'],
            'lieu'       => ['nullable', 'required_if:type,presentiel', 'string', 'max:255'],
            'lien_meet'  => ['nullable', 'required_if:type,visioconference', 'url', 'max:255'],
            'notes'      => ['nullable', 'string'],
            'statut'     => ['required', 'in:planifie,confirme,annule,termine'],
        ]);

        $entretien->update([
            'date_heure' => $request->date_heure,
            'type'       => $request->type,
            'lieu'       => $request->lieu,
            'lien_meet'  => $request->lien_meet,
            'notes'      => $request->notes,
            'statut'     => $request->statut,
        ]);

        return redirect()->route('recruteur.entretiens.index')
            ->with('success', 'Entretien mis à jour avec succès !');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Entretien $entretien): RedirectResponse
    {
        if ($entretien->candidature->offre->user_id !== Auth::id()) {
            abort(403);
        }

        $entretien->delete();

        return redirect()->route('recruteur.entretiens.index')
            ->with('success', 'Entretien annulé avec succès.');
    }
}
