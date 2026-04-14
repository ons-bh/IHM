<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;
class RoleMiddleware
{
    /**
     * Handle an incoming request.
     */
     public function handle(Request $request, Closure $next, string $role): Response
    {
       
        if (!Auth::check()) {
            return redirect()->route('login');
        }
 
        /** @var \App\Models\User $user */
        $user = Auth::user();
 
        if ($user->role !== $role) {
            abort(403, 'Accès non autorisé.');
        }
 
        if (!$user->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect()->route('login')
                ->withErrors(['email' => 'Votre compte a été désactivé.']);
        }
 
        return $next($request);
    }
}
