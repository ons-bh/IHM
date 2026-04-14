<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Recruteur;
use App\Models\Offre;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_users'      => User::count(),
            'pending_recruters'=> Recruteur::where('statut_validation', 'en_attente')->count(),
            'total_offres'     => Offre::count(),
        ];

        $pendingRecruters = Recruteur::with('user')->where('statut_validation', 'en_attente')->latest()->get();

        return view('admin.dashboard', compact('stats', 'pendingRecruters'));
    }

    public function validerRecruteur(Recruteur $recruteur)
    {
        $recruteur->update(['statut_validation' => 'valide']);
        return back()->with('success', 'Recruteur validé avec succès.');
    }

    public function rejeterRecruteur(Recruteur $recruteur)
    {
        $recruteur->update(['statut_validation' => 'rejete']);
        return back()->with('success', 'Recruteur rejeté.');
    }

    public function bloquerUser(User $user)
    {
        $user->update(['is_active' => false]);
        return back()->with('success', 'Utilisateur bloqué.');
    }

    public function debloquerUser(User $user)
    {
        $user->update(['is_active' => true]);
        return back()->with('success', 'Utilisateur débloqué.');
    }

    public function voirReports()
    {
        // Implementation for reports (if needed)
        return view('admin.reports');
    }
}
