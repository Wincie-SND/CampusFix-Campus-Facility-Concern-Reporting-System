<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Throwable;

class AuthController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $request->merge(['email' => strtolower(trim((string) $request->input('email')))]);
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);
        $remember = $request->boolean('remember');

        if (! Auth::attempt($credentials, $remember)) {
            return back()->withErrors([
                'email' => 'Those sign-in details did not match an account.',
            ])->onlyInput('email', 'remember');
        }

        $request->session()->regenerate();
        $request->session()->put('keep_signed_in', $remember);
        $request->session()->flash('tab_session_fresh', true);

        if (! $request->user()->hasVerifiedEmail()) {
            return redirect()->route('verification.notice');
        }

        return redirect()->intended(route('dashboard'));
    }

    public function showRegister(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $request->merge(['email' => strtolower(trim((string) $request->input('email')))]);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', 'in:student,guest'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::create([
            'name' => trim($data['name']),
            'email' => strtolower($data['email']),
            'password' => $data['password'],
            'role' => $data['role'],
        ]);

        try {
            $user->sendEmailVerificationNotification();
            $verificationSent = true;
        } catch (Throwable $exception) {
            report($exception);
            $verificationSent = false;
        }

        Auth::login($user);
        $request->session()->regenerate();
        $request->session()->put('keep_signed_in', false);
        $request->session()->flash('tab_session_fresh', true);

        $redirect = redirect()->route('verification.notice');

        return $verificationSent
            ? $redirect->with('success', 'Account created. Check your email for a link to verify your address.')
            : $redirect->withErrors(['email_delivery' => 'Your account was created, but we could not send the verification link right now. Please try again later.']);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
