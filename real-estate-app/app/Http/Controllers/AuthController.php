<?php

namespace App\Http\Controllers;

use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Display the registration page for new users.
     */
    public function showRegister(): View
    {
        return view('auth.register');
    }

    /**
     * Handle new user registration with input validation and Bcrypt password hashing.
     */
    public function register(RegisterRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()
            ->route('properties.index')
            ->with('status', 'Welcome to CeylonNest, ' . $user->name . '! Your account has been created.');
    }

    /**
     * Display the login page for registered users.
     */
    public function showLogin(): View
    {
        return view('auth.login');
    }

    /**
     * Validate credentials and establish an authenticated session.
     */
    public function login(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        return redirect()
            ->intended(route('properties.index'))
            ->with('status', 'Welcome back, ' . $request->user()->name . '!');
    }

    /**
     * Terminate the current authentication session and invalidate CSRF token.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('status', 'You have been securely logged out.');
    }
}
