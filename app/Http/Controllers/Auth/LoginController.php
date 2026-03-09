<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

/**
 * Contrôleur de connexion (login) et déconnexion (logout).
 */
class LoginController extends Controller
{
    /** Affiche le formulaire de connexion (ou redirige si déjà connecté). */
    public function create()
    {
        if (Auth::check()) {
            return Auth::user()->isAdmin()
                ? redirect()->route('admin.dashboard')
                : redirect()->route('employe.dashboard');
        }

        return view('auth.login');
    }

    /** Traite la connexion : vérifie email/mot de passe puis redirige selon le rôle. */
    public function store(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            throw ValidationException::withMessages([
                'email' => __('auth.failed'),
            ]);
        }

        $request->session()->regenerate();

        return $this->redirectByRole();
    }

    /** Déconnexion : détruit la session et redirige vers la page login. */
    public function destroy(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    /** Redirige l'utilisateur vers le bon tableau de bord (admin ou employé). */
    private function redirectByRole()
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            return redirect()->intended(route('admin.dashboard'));
        }

        return redirect()->intended(route('employe.dashboard'));
    }
}
