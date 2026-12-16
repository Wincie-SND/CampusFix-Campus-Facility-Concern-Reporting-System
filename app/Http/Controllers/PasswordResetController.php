<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

class PasswordResetController extends Controller
{
    public function create(): View
    {
        return view('auth.forgot-password');
    }

    public function send(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'string', 'email', 'max:255'],
        ]);

        try {
            $status = Password::sendResetLink(['email' => strtolower($data['email'])]);
        } catch (Throwable $exception) {
            report($exception);

            return back()->with('success', 'If an account exists for that email, a password reset link has been sent. Check your inbox and spam folder.');
        }

        if ($status === Password::RESET_THROTTLED) {
            return back()->withErrors([
                'email' => 'Please wait before requesting another reset link.',
            ])->onlyInput('email');
        }

        return back()->with('success', 'If an account exists for that email, a password reset link has been sent. Check your inbox and spam folder.');
    }

    public function edit(Request $request, string $token): View
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => (string) $request->query('email', ''),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $status = Password::reset(
            [
                'email' => strtolower($data['email']),
                'password' => $data['password'],
                'password_confirmation' => $request->input('password_confirmation'),
                'token' => $data['token'],
            ],
            function (User $user, string $password): void {
                $user->forceFill([
                    'password' => $password,
                    'remember_token' => Str::random(60),
                    'email_verified_at' => $user->role === 'faculty' && ! $user->hasVerifiedEmail()
                        ? now()
                        : $user->email_verified_at,
                ])->save();

                event(new PasswordReset($user));
            },
        );

        if ($status === Password::PASSWORD_RESET) {
            if ($request->user()) {
                return redirect()->route('dashboard')->with('success', 'The password has been set. Sign out before signing in with the updated faculty account.');
            }

            return redirect()->route('login')->with('success', 'Your password has been reset. Sign in with your new password.');
        }

        return back()->withErrors([
            'email' => 'This password reset link is invalid or expired. Request a new one and try again.',
        ])->onlyInput('email');
    }
}
