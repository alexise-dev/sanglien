<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

class ConnexionController extends Controller
{
    private const MAX_TENTATIVES = 5;

    public function create()
    {
        return view('auth.connexion');
    }

    public function store(Request $request)
    {
        // Le téléphone est stocké sans espaces : on nettoie la saisie avant tout.
        $request->merge([
            'telephone' => preg_replace('/[\s\-\.]/', '', (string) $request->input('telephone')),
        ]);

        $donnees = $request->validate([
            'telephone' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'telephone.required' => 'Indique ton numéro de téléphone.',
            'password.required' => 'Indique ton mot de passe.',
        ]);

        $cle = 'connexion|' . $donnees['telephone'] . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($cle, self::MAX_TENTATIVES)) {
            $secondes = RateLimiter::availableIn($cle);

            throw ValidationException::withMessages([
                'telephone' => 'Trop de tentatives. Réessaie dans ' . $secondes . ' seconde(s).',
            ]);
        }

        $ok = Auth::attempt([
            'telephone' => $donnees['telephone'],
            'password' => $donnees['password'],
            'actif' => true,
        ], $request->boolean('souvenir'));

        if (! $ok) {
            RateLimiter::hit($cle, 60);

            throw ValidationException::withMessages([
                'password' => 'Numéro ou mot de passe incorrect.',
            ]);
        }

        RateLimiter::clear($cle);
        $request->session()->regenerate();

        return redirect()->intended(route('espace'))
            ->with('succes', 'Content de te revoir, ' . Auth::user()->name . '.');
    }

    public function destroy(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('inscription')->with('succes', 'Tu es déconnecté.');
    }
}
