<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    /**
     * Affiche le formulaire de connexion.
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Gère la tentative de connexion.
     */
   public function login(Request $request)
{
    $credentials = $request->validate([
        'login_utilisateur' => 'required|string',
        'password'          => 'required|string',
    ]);

    if (Auth::attempt([
        'login_utilisateur' => $credentials['login_utilisateur'], 
        'password'          => $credentials['password'],
        'etat'              => 1
    ], $request->remember)) {
        
        $request->session()->regenerate();

        // Si la requête est AJAX, on renvoie du JSON
        if ($request->ajax()) {
            return response()->json(['status' => 'success', 'redirect' => route('dashboard')]);
        }

        return redirect()->intended(route('dashboard'));
    }

    // En cas d'échec
    if ($request->ajax()) {
        return response()->json([
            'errors' => ['login_utilisateur' => ['Identifiants incorrects ou compte inactif.']]
        ], 422);
    }

    return back()->withErrors(['login_utilisateur' => 'Identifiants incorrects.'])->onlyInput('login_utilisateur');
}

    /**
     * Gère la déconnexion de l'utilisateur.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('info', 'Vous avez été déconnecté.');
    }
}