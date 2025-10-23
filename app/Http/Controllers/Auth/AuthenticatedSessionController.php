<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $credentials = $request->validate([
            'no_kad_pengenalan' => ['required', 'string'], // Changed from 'email' to 'no_kad_pengenalan'
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $request->session()->flash('success', 'Selamat datang, ' . Auth::user()->name . '!');

            return redirect()->intended('dashboard');
        }

        return back()->withErrors([
            'no_kad_pengenalan' => 'The provided credentials do not match our records.', // Changed from 'email' to 'no_kad_pengenalan'
        ])->onlyInput('no_kad_pengenalan'); // Changed from 'email' to 'no_kad_pengenalan'
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }


}
