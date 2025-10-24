<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Models\User;
use App\Mail\TwoFactorCodeMail;
use Carbon\Carbon;

class TwoFactorController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Affiche la vue de saisie du code et génère/envoie le code si nécessaire.
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        if (is_null($user->two_factor_code) || Carbon::parse($user->two_factor_expires_at)->isPast()) {
            $this->sendCode($user);
            $request->session()->flash('status', 'Un nouveau code de vérification a été envoyé à votre e-mail.');
        }

        return view('auth.two-factor');
    }

    /**
     * Vérifie le code 2FA saisi par l'utilisateur.
     */
    public function verify(Request $request)
    {
        $request->validate([
            'code' => 'required|digits:6',
        ]);

        $user = Auth::user();

        if (
            $user instanceof User &&
            $user->two_factor_code === $request->input('code') &&
            Carbon::parse($user->two_factor_expires_at)->isFuture()
        ) {

            $request->session()->put('two_factor_authenticated', true);

            $user->two_factor_code = null;
            $user->two_factor_expires_at = null;
            $user->save();

            return redirect()->intended('/dashboard')->with('success', 'Double authentification réussie.');
        }

        return back()->withErrors(['code' => 'Le code est invalide ou expiré.']);
    }

    /**
     * Permet de renvoyer le code sans attendre l'expiration du temps.
     */
    public function resend(Request $request)
    {
        $this->sendCode(Auth::user());
        return redirect()->back()->with('status', 'Un nouveau code de vérification a été envoyé !');
    }

    /**
     * Logique interne pour générer et envoyer l'e-mail.
     */
    protected function sendCode($user): void
    {
        $code = strval(rand(100000, 999999));

        $user->two_factor_code = $code;
        $user->two_factor_expires_at = Carbon::now()->addMinutes(10);
        $user->save();

        Mail::to($user->email)->send(new TwoFactorCodeMail($code));
    }
}
