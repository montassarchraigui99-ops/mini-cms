<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        $credentials = $request->only('email', 'password');

        if (! Auth::attempt($credentials)) {
            return back()->withErrors([
                'email' => 'Ces identifiants ne correspondent pas à nos enregistrements.',
            ])->onlyInput('email');
        }

        /** @var User $user */
        $user = Auth::user();

        if ($user->account_status === User::STATUS_BANNED) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()->withErrors([
                'email' => 'Ce compte est banni.',
            ])->onlyInput('email');
        }

        $request->session()->regenerate();

        $destination = match (true) {
            $user->isAdmin() => route('admin.dashboard'),
            $user->isSupplier() => route('supplier.dashboard'),
            default => route('client.dashboard'),
        };

        return redirect()->intended($destination)
            ->with('success', 'Vous êtes connecté.');
    }

    public function destroy(): RedirectResponse
    {
        Auth::logout();

        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Vous êtes déconnecté.');
    }
}
