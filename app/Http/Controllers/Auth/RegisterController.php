<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Recruteur;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class RegisterController extends Controller
{
    /**
     * Show the registration form.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name'          => ['required', 'string', 'max:255'],
            'email'         => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password'      => ['required', 'confirmed', Password::defaults()],
            'role'          => ['required', 'in:candidat,recruteur'],
            'raison_sociale'=> ['nullable', 'required_if:role,recruteur', 'string', 'max:255'],
            'matricule_fiscal'=> ['nullable', 'required_if:role,recruteur', 'string', 'max:100', 'unique:recruteurs,matricule_fiscal'],
            'terms'         => ['required', 'accepted'],
        ]);

        // Create the user account
        $user = User::create([
            'name'      => $request->name,
            'email'     => $request->email,
            'password'  => Hash::make($request->password),
            'role'      => $request->role,
            'is_active' => true,
        ]);

        // If recruiter → create recruiter profile (pending validation)
        if ($request->role === 'recruteur' && $request->raison_sociale) {
            Recruteur::create([
                'user_id'            => $user->id,
                'raison_sociale'     => $request->raison_sociale,
                'matricule_fiscal'   => $request->matricule_fiscal,
                'statut_validation'  => 'en_attente',
            ]);
        }

        event(new Registered($user));

        Auth::login($user);

        // Redirect based on role
        return match($user->role) {
            'recruteur' => redirect()->route('recruteur.dashboard')
                ->with('success', 'Account created! Your recruiter profile is pending admin validation.'),
            default     => redirect()->route('home')
                ->with('success', 'Welcome, ' . $user->name . '! Your account is ready.'),
        };
    }
}
