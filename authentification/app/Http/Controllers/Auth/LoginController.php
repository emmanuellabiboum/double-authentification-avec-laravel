<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Mail\TwoFactorCode;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }
    public function login()
    {
        $attributes = request()->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $email = $attributes['email'];
        /** @var User $user */
        $user = User::where(['email' => $email])->first();

        if (!($user && Hash::check($attributes['password'], $user->password))) {

            return redirect()->back()->with('error', 'Désolé cette combinaison est inéxistante');
        }

        Auth::login($user);
        $code = rand(100000, 999999);
        $user->two_factor_code = $code;
        $user->two_factor_expires_at = now()->addMinutes(10);
        $user->save();
        Mail::to($user->email)->send(new TwoFactorCode($user));
        return redirect()->route('two-factor.index');
    }
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        $request->session()->forget('two_factor_authenticated');
        return redirect('/');
    }
}
