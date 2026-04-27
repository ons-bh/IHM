<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\CandidatureController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\EntretienController;
use App\Http\Controllers\OffreController;

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::post('/recruteurs/{recruteur}/valider', [AdminController::class, 'validerRecruteur'])->name('valider-recruteur');
    Route::post('/recruteurs/{recruteur}/rejeter', [AdminController::class, 'rejeterRecruteur'])->name('rejeter-recruteur');
    Route::post('/users/{user}/bloquer', [AdminController::class, 'bloquerUser'])->name('bloquer-user');
    Route::post('/users/{user}/debloquer', [AdminController::class, 'debloquerUser'])->name('debloquer-user');
    Route::get('/reports', [AdminController::class, 'voirReports'])->name('reports');
});

/*
|--------------------------------------------------------------------------
| Recruiter Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:recruteur'])->prefix('recruteur')->name('recruteur.')->group(function () {

    Route::get('/dashboard', function () {
        $user = auth()->user();
        $stats = [
            'offres_actives'      => $user->offres()->where('statut', 'active')->count(),
            'total_candidatures'  => \App\Models\Candidature::whereHas('offre', fn($q) => $q->where('user_id', $user->id))->count(),
            'candidatures_attente' => \App\Models\Candidature::whereHas('offre', fn($q) => $q->where('user_id', $user->id))
                                        ->where('statut', 'en_attente')->count(),
            'entretiens_planifies' => \App\Models\Entretien::whereHas('candidature.offre', fn($q) => $q->where('user_id', $user->id))
                                        ->where('statut', 'planifie')->count(),
        ];
        $offresRecentes = $user->offres()->withCount('candidatures')->latest()->take(5)->get();
        $candidaturesRecentes = \App\Models\Candidature::whereHas('offre', fn($q) => $q->where('user_id', $user->id))
                                ->with(['candidat', 'offre'])
                                ->latest()
                                ->take(5)
                                ->get();
        return view('recruteur.dashboard', compact('stats', 'offresRecentes', 'candidaturesRecentes'));
    })->name('dashboard');

    Route::get('/offres', [OffreController::class, 'index'])->name('offres');
    Route::get('/offres/create', [OffreController::class, 'create'])->name('offres.create');
    Route::post('/offres', [OffreController::class, 'store'])->name('offres.store');
    Route::get('/offres/{offre}', [OffreController::class, 'show'])->name('offres.show');
    Route::get('/offres/{offre}/edit', [OffreController::class, 'edit'])->name('offres.edit');
    Route::put('/offres/{offre}', [OffreController::class, 'update'])->name('offres.update');
    Route::delete('/offres/{offre}', [OffreController::class, 'destroy'])->name('offres.destroy');

    Route::get('/profile', function () {
        $profile = auth()->user()->recruteur;
        return view('recruteur.profile', compact('profile'));
    })->name('profile');

    Route::put('/profile', function (\Illuminate\Http\Request $request) {
        $data = $request->validate([
            'raison_sociale'    => 'required|string|max:255',
            'poste'             => 'nullable|string|max:255',
            'specialite'        => 'nullable|string|max:255',
            'matricule_fiscal'  => 'required|string|max:100|unique:recruteurs,matricule_fiscal,' . auth()->user()->recruteur->id,
            'secteur_activite'  => 'nullable|string|max:255',
            'description_entreprise' => 'nullable|string|max:1000',
            'site_web'          => 'nullable|url|max:255',
            'adresse'           => 'nullable|string|max:255',
            'ville'             => 'nullable|string|max:100',
            'taille_entreprise' => 'nullable|integer',
            'logo'              => 'nullable|image|max:2048',
        ]);

        $profile = auth()->user()->recruteur;

        if ($request->hasFile('logo')) {
            $data['logo_path'] = $request->file('logo')->store('logos', 'public');
        }

        $profile->update($data);

        return back()->with('success', 'Company profile updated successfully.');
    })->name('profile.update');
    Route::get('/candidatures', [CandidatureController::class, 'recruiterIndex'])->name('candidatures');
    Route::get('/candidatures/{candidature}', [CandidatureController::class, 'show'])->name('candidatures.show');
    Route::post('/candidatures/{candidature}/accept', [CandidatureController::class, 'accept'])->name('candidatures.accept');
    Route::post('/candidatures/{candidature}/reject', [CandidatureController::class, 'reject'])->name('candidatures.reject');
    Route::post('/candidatures/{candidature}/block', [CandidatureController::class, 'block'])->name('candidatures.block');
    Route::get('/entretiens', [EntretienController::class, 'recruiterIndex'])->name('entretiens');
    Route::get('/candidatures/{candidature}/entretiens/create', [EntretienController::class, 'create'])->name('entretiens.create');
    Route::post('/candidatures/{candidature}/entretiens', [EntretienController::class, 'store'])->name('entretiens.store');
    Route::get('/entretiens/{entretien}', [EntretienController::class, 'show'])->name('entretiens.show');
    Route::get('/entretiens/{entretien}/edit', [EntretienController::class, 'edit'])->name('entretiens.edit');
    Route::put('/entretiens/{entretien}', [EntretienController::class, 'update'])->name('entretiens.update');
    Route::delete('/entretiens/{entretien}', [EntretienController::class, 'destroy'])->name('entretiens.destroy');
});

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

// Home
Route::get('/', [HomeController::class, 'index'])->name('home');

// About Us
Route::get('/about', fn() => view('about'))->name('about');

// Contact Us
Route::get('/contact', fn() => view('contact'))->name('contact');

// Jobs
Route::prefix('jobs')->name('jobs.')->group(function () {
    Route::get('/', [JobController::class, 'index'])->name('index');
    Route::get('/{offre}', [JobController::class, 'show'])->name('show');
});

/*
|--------------------------------------------------------------------------
| Authentication Routes 
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    // Login
    Route::get('/login', fn() => view('auth.login'))->name('login');
    Route::post('/login', function (\Illuminate\Http\Request $request) {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (\Illuminate\Support\Facades\Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            $user = \Illuminate\Support\Facades\Auth::user();

            // Redirect by role
            return match($user->role) {
                'recruteur' => redirect()->intended(route('recruteur.dashboard')),
                'admin'     => redirect()->intended(route('admin.dashboard')),
                default     => redirect()->intended(route('home')),
            };
        }

        return back()->withErrors([
            'email' => 'These credentials do not match our records.',
        ])->onlyInput('email');
    });

    // Register
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store']);
});

// Logout
Route::post('/logout', function (\Illuminate\Http\Request $request) {
    \Illuminate\Support\Facades\Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect()->route('home')->with('success', 'You have been logged out successfully.');
})->middleware('auth')->name('logout');

/*
|--------------------------------------------------------------------------
| Candidate Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->prefix('candidat')->name('candidat.')->group(function () {

    // Profile
    Route::get('/profile', function () {
        $profile = auth()->user()->profileCandidat;
        return view('candidat.profile', compact('profile'));
    })->name('profile');

    Route::put('/profile', function (\Illuminate\Http\Request $request) {
        $data = $request->validate([
            'specialite'   => 'nullable|string|max:255',
            'diplome'      => 'nullable|string|max:255',
            'niveau_etude' => 'nullable|string|max:100',
            'experience'   => 'nullable|string|max:100',
            'competences'  => 'nullable|string',
            'adresse'      => 'nullable|string|max:255',
            'ville'        => 'nullable|string|max:100',
            'linkedin'     => 'nullable|url|max:255',
            'bio'          => 'nullable|string|max:1000',
            'cv'           => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:20480',
            'photo'        => 'nullable|image|max:2048',
        ]);

        $profile = auth()->user()->profileCandidat ?? new \App\Models\ProfileCandidat();
        $profile->user_id = auth()->id();

        // Handle competences
        if (isset($data['competences'])) {
            $data['competences'] = array_filter(array_map('trim', explode(',', $data['competences'])));
        }

        // Handle CV upload
        if ($request->hasFile('cv')) {
            $data['cv_path'] = $request->file('cv')->store('cvs', 'public');
        }

        // Handle photo upload
        if ($request->hasFile('photo')) {
            $data['photo_path'] = $request->file('photo')->store('photos', 'public');
        }

        $profile->fill($data)->save();

        return back()->with('success', 'Profile updated successfully.');
    })->name('profile.update');

    // Applications
    Route::get('/applications', [CandidatureController::class, 'index'])->name('candidatures');
    Route::get('/applications/{candidature}', [CandidatureController::class, 'show'])->name('candidature.show');
    Route::delete('/applications/{candidature}', [CandidatureController::class, 'destroy'])->name('candidature.destroy');

    // Entretiens
    Route::get('/entretiens', [EntretienController::class, 'candidateIndex'])->name('entretiens');
    Route::get('/entretiens/{entretien}', [EntretienController::class, 'show'])->name('entretiens.show');
});

// Apply to a job (candidat only)
Route::middleware(['auth'])->group(function () {
    Route::get('/jobs/{offre}/apply', [CandidatureController::class, 'create'])->name('candidatures.create');
    Route::post('/jobs/{offre}/apply', [CandidatureController::class, 'store'])->name('candidatures.store');
});

/*
|--------------------------------------------------------------------------
| Default Profile Routes (Breeze fallback)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile/edit', [ProfileController::class, 'update'])->name('profile.update_breeze');
    Route::delete('/profile/edit', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
