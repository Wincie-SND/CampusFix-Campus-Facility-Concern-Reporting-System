@extends('layouts.app')

@section('title', 'Settings')

@section('content')
@php
    $activeSection = request()->query('section', 'profile');

    if ($errors->has('name')) {
        $activeSection = 'profile';
    } elseif ($errors->has('email') || $errors->has('current_password_email') || $errors->has('email_verification_code')) {
        $activeSection = 'account';
    } elseif ($errors->has('current_password') || $errors->has('password') || $errors->has('password_verification_code')) {
        $activeSection = 'security';
    }

    if (! in_array($activeSection, ['profile', 'account', 'security'], true)) {
        $activeSection = 'profile';
    }
@endphp
<main class="cf-account-settings">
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

    <div class="cf-settings-layout">
        <nav class="cf-settings-nav" aria-label="Settings categories">
            <p class="cf-settings-nav-heading">Categories</p>
            <div class="cf-settings-nav-items">
                <a class="cf-settings-nav-link{{ $activeSection === 'profile' ? ' is-active' : '' }}" href="{{ route('settings.index', ['section' => 'profile']) }}" @if($activeSection === 'profile') aria-current="page" @endif>Edit profile</a>
                <a class="cf-settings-nav-link{{ $activeSection === 'account' ? ' is-active' : '' }}" href="{{ route('settings.index', ['section' => 'account']) }}" @if($activeSection === 'account') aria-current="page" @endif>Account settings</a>
                <a class="cf-settings-nav-link{{ $activeSection === 'security' ? ' is-active' : '' }}" href="{{ route('settings.index', ['section' => 'security']) }}" @if($activeSection === 'security') aria-current="page" @endif>Security</a>
            </div>
        </nav>

        <div class="cf-settings-content">
        @if($activeSection === 'profile')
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
        @endif

        @if($activeSection === 'account')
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
                        <div class="cf-password-input-wrap">
                            <input class="cf-control" id="current_password_email" name="current_password_email" type="password" autocomplete="current-password" required>
                            @include('partials.password-toggle', ['inputId' => 'current_password_email'])
                        </div>
                        @error('current_password_email')<p class="cf-help cf-settings-error">{{ $message }}</p>@enderror
                    </div>
                </div>
                <div class="cf-form-actions">
                    <button class="cf-button cf-button-primary" type="submit">Send verification code</button>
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
        @endif

        @if($activeSection === 'security')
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
                    <div class="cf-password-input-wrap">
                        <input class="cf-control" id="current_password" name="current_password" type="password" autocomplete="current-password" required>
                        @include('partials.password-toggle', ['inputId' => 'current_password'])
                    </div>
                    @error('current_password')<p class="cf-help cf-settings-error">{{ $message }}</p>@enderror
                </div>
                <div class="cf-form-actions">
                    <button class="cf-button cf-button-primary" type="submit">Send verification code</button>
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
                                <div class="cf-password-input-wrap">
                                    <input class="cf-control" id="password" name="password" type="password" minlength="8" autocomplete="new-password" required>
                                    @include('partials.password-toggle', ['inputId' => 'password'])
                                </div>
                                @error('password')<p class="cf-help cf-settings-error">{{ $message }}</p>@enderror
                            </div>
                            <div class="cf-field">
                                <label for="password_confirmation" class="cf-label">Confirm new password</label>
                                <div class="cf-password-input-wrap">
                                    <input class="cf-control" id="password_confirmation" name="password_confirmation" type="password" minlength="8" autocomplete="new-password" required>
                                    @include('partials.password-toggle', ['inputId' => 'password_confirmation'])
                                </div>
                            </div>
                        </div>
                        <div class="cf-form-actions">
                            <button class="cf-button cf-button-primary" type="submit">Update password</button>
                        </div>
                    </form>
                </div>
            @endif
        </section>
        @endif
        </div>
    </div>
</main>
@endsection
