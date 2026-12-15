@extends('layouts.app')

@section('title', 'Settings')

@section('content')
<main>
    <header class="cf-page-heading">
        <div>
            <p class="cf-eyebrow">Account</p>
            <h1 class="cf-page-title">Settings</h1>
            <p class="cf-page-subtitle">Manage your profile and secure your CampusFix account.</p>
        </div>
    </header>

    @if($errors->has('email_delivery'))
        <div class="cf-form-errors" role="alert">{{ $errors->first('email_delivery') }}</div>
    @endif

    <div class="cf-settings-grid">
        <section class="cf-panel cf-settings-panel">
            <div class="cf-form-heading">
                <p class="cf-eyebrow">Profile</p>
                <h2 class="cf-form-title">Your name</h2>
                <p class="cf-form-intro">This name appears with your reports and account.</p>
            </div>

            <form action="{{ route('settings.profile.update') }}" method="POST">
                @csrf
                @method('PATCH')
                <div class="cf-field">
                    <label for="name" class="cf-label">Full name</label>
                    <input class="cf-control" id="name" name="name" type="text" maxlength="120" value="{{ old('name', auth()->user()->name) }}" autocomplete="name" required>
                    @error('name')<p class="cf-help cf-settings-error">{{ $message }}</p>@enderror
                </div>
                <div class="cf-form-actions">
                    <button class="cf-button cf-button-primary" type="submit">Save name</button>
                </div>
            </form>
        </section>

        <section class="cf-panel cf-settings-panel">
            <div class="cf-form-heading">
                <p class="cf-eyebrow">Email address</p>
                <h2 class="cf-form-title">Change email</h2>
                <p class="cf-form-intro">Current address: <strong>{{ auth()->user()->email }}</strong>. We’ll send a code to your new address.</p>
            </div>

            <form action="{{ route('settings.email.code') }}" method="POST">
                @csrf
                <div class="cf-settings-fields">
                    <div class="cf-field">
                        <label for="email" class="cf-label">New email address</label>
                        <input class="cf-control" id="email" name="email" type="email" maxlength="255" value="{{ old('email') }}" autocomplete="email" required>
                        @error('email')<p class="cf-help cf-settings-error">{{ $message }}</p>@enderror
                    </div>
                    <div class="cf-field">
                        <label for="current_password_email" class="cf-label">Current password</label>
                        <input class="cf-control" id="current_password_email" name="current_password_email" type="password" autocomplete="current-password" required>
                        @error('current_password_email')<p class="cf-help cf-settings-error">{{ $message }}</p>@enderror
                    </div>
                </div>
                <div class="cf-form-actions">
                    <button class="cf-button cf-button-outline" type="submit">Send verification code</button>
                </div>
            </form>

            @if($pendingEmail || $errors->has('email_verification_code'))
                <div class="cf-settings-pending">
                    @if($pendingEmail)
                        <p>A code was sent to <strong>{{ $pendingEmail }}</strong>. It expires in 10 minutes.</p>
                    @else
                        <p>Request a fresh verification code to continue changing your email address.</p>
                    @endif
                    <form action="{{ route('settings.email.update') }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="cf-field">
                            <label for="email_verification_code" class="cf-label">Email verification code</label>
                            <input class="cf-control" id="email_verification_code" name="email_verification_code" type="text" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" autocomplete="one-time-code" required>
                            @error('email_verification_code')<p class="cf-help cf-settings-error">{{ $message }}</p>@enderror
                        </div>
                        <button class="cf-button cf-button-primary" type="submit">Confirm new email</button>
                    </form>
                </div>
            @endif
        </section>

        <section class="cf-panel cf-settings-panel">
            <div class="cf-form-heading">
                <p class="cf-eyebrow">Security</p>
                <h2 class="cf-form-title">Change password</h2>
                <p class="cf-form-intro">We’ll send a one-time code to your current email address before updating your password.</p>
            </div>

            <form action="{{ route('settings.password.code') }}" method="POST">
                @csrf
                <div class="cf-field">
                    <label for="current_password" class="cf-label">Current password</label>
                    <input class="cf-control" id="current_password" name="current_password" type="password" autocomplete="current-password" required>
                    @error('current_password')<p class="cf-help cf-settings-error">{{ $message }}</p>@enderror
                </div>
                <div class="cf-form-actions">
                    <button class="cf-button cf-button-outline" type="submit">Send verification code</button>
                </div>
            </form>

            @if($passwordCodePending || $errors->has('password_verification_code'))
                <div class="cf-settings-pending">
                    @if($passwordCodePending)
                        <p>A code was sent to <strong>{{ auth()->user()->email }}</strong>. It expires in 10 minutes.</p>
                    @else
                        <p>Request a fresh verification code to continue changing your password.</p>
                    @endif
                    <form action="{{ route('settings.password.update') }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="cf-settings-fields">
                            <div class="cf-field">
                                <label for="password_verification_code" class="cf-label">Verification code</label>
                                <input class="cf-control" id="password_verification_code" name="password_verification_code" type="text" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" autocomplete="one-time-code" required>
                                @error('password_verification_code')<p class="cf-help cf-settings-error">{{ $message }}</p>@enderror
                            </div>
                            <div class="cf-field">
                                <label for="password" class="cf-label">New password</label>
                                <input class="cf-control" id="password" name="password" type="password" minlength="8" autocomplete="new-password" required>
                                @error('password')<p class="cf-help cf-settings-error">{{ $message }}</p>@enderror
                            </div>
                            <div class="cf-field">
                                <label for="password_confirmation" class="cf-label">Confirm new password</label>
                                <input class="cf-control" id="password_confirmation" name="password_confirmation" type="password" minlength="8" autocomplete="new-password" required>
                            </div>
                        </div>
                        <div class="cf-form-actions">
                            <button class="cf-button cf-button-primary" type="submit">Update password</button>
                        </div>
                    </form>
                </div>
            @endif
        </section>
    </div>
</main>
@endsection
