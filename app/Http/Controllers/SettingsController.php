<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\AccountVerificationCodeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class SettingsController extends Controller
{
    public function index(Request $request, AccountVerificationCodeService $codes): View
    {
        return view('settings.index', [
            'pendingEmail' => $codes->pendingDestination($request->user(), AccountVerificationCodeService::EMAIL_CHANGE),
            'passwordCodePending' => $codes->hasPendingCode($request->user(), AccountVerificationCodeService::PASSWORD_CHANGE),
        ]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
        ]);

        $request->user()->update(['name' => trim($data['name'])]);

        return back()->with('success', 'Your name has been updated.');
    }

    public function sendEmailChangeCode(Request $request, AccountVerificationCodeService $codes): RedirectResponse
    {
        $user = $request->user();
        $request->merge(['email' => strtolower(trim((string) $request->input('email')))]);

        $data = $request->validate([
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'current_password_email' => ['required', 'current_password:web'],
        ], [
            'current_password_email.current_password' => 'The current password is incorrect.',
        ]);

        if (strcasecmp($data['email'], $user->email) === 0) {
            throw ValidationException::withMessages([
                'email' => 'Enter an email address different from your current one.',
            ]);
        }

        try {
            $codes->send(
                $user,
                AccountVerificationCodeService::EMAIL_CHANGE,
                $data['email'],
                $data['email'],
            );
        } catch (Throwable $exception) {
            report($exception);

            return back()->withInput()->withErrors([
                'email_delivery' => 'We could not send the verification code right now. Please try again later.',
            ]);
        }

        return back()->with('success', 'A verification code was sent to '.$data['email'].'. It expires in 10 minutes.');
    }

    public function updateEmail(Request $request, AccountVerificationCodeService $codes): RedirectResponse
    {
        $data = $request->validate([
            'email_verification_code' => ['required', 'digits:6'],
        ]);

        $user = $request->user();
        $newEmail = $codes->verify($user, AccountVerificationCodeService::EMAIL_CHANGE, $data['email_verification_code']);

        if (! is_string($newEmail)) {
            throw ValidationException::withMessages([
                'email_verification_code' => 'Request a new email verification code and try again.',
            ]);
        }

        if (User::query()->where('email', $newEmail)->whereKeyNot($user->getKey())->exists()) {
            throw ValidationException::withMessages([
                'email_verification_code' => 'That email is already in use. Request a new code for another address.',
            ]);
        }

        $user->email = $newEmail;
        $user->email_verified_at = now();
        $user->save();

        return back()->with('success', 'Your email address has been changed and verified.');
    }

    public function sendPasswordChangeCode(Request $request, AccountVerificationCodeService $codes): RedirectResponse
    {
        $request->validate([
            'current_password' => ['required', 'current_password:web'],
        ], [
            'current_password.current_password' => 'The current password is incorrect.',
        ]);

        $user = $request->user();

        try {
            $codes->send($user, AccountVerificationCodeService::PASSWORD_CHANGE, $user->email);
        } catch (Throwable $exception) {
            report($exception);

            return back()->withErrors([
                'email_delivery' => 'We could not send the verification code right now. Please try again later.',
            ]);
        }

        return back()->with('success', 'A verification code was sent to '.$user->email.'. It expires in 10 minutes.');
    }

    public function updatePassword(Request $request, AccountVerificationCodeService $codes): RedirectResponse
    {
        $data = $request->validate([
            'password_verification_code' => ['required', 'digits:6'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = $request->user();
        $codes->verify($user, AccountVerificationCodeService::PASSWORD_CHANGE, $data['password_verification_code']);

        $user->forceFill([
            'password' => $data['password'],
            'remember_token' => Str::random(60),
        ])->save();
        $request->session()->regenerate();

        return back()->with('success', 'Your password has been changed.');
    }
}
