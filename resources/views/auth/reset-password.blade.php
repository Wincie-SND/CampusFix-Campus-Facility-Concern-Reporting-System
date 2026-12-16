@extends('layouts.app')

@section('title', 'Reset password')

@section('content')
<main class="cf-auth-wrap cf-recovery-wrap">
    <section class="cf-auth-card cf-recovery-card">
        <p class="cf-eyebrow">Account recovery</p>
        <h1 class="cf-recovery-title">Choose a new password</h1>
        <p>Use at least 8 characters for your new password.</p>

        @if($errors->any())
            <div class="cf-form-errors" role="alert">{{ $errors->first() }}</div>
        @endif

        <form action="{{ route('password.update') }}" method="POST" class="cf-auth-form">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <div class="cf-field">
                <label for="email" class="cf-label">Email address</label>
                <input class="cf-control" id="email" name="email" type="email" value="{{ old('email', $email) }}" required autocomplete="email">
                @error('email')<p class="cf-help">{{ $message }}</p>@enderror
            </div>
            <div class="cf-field">
                <label for="password" class="cf-label">New password</label>
                <div class="cf-password-input-wrap">
                    <input class="cf-control" id="password" name="password" type="password" minlength="8" required autocomplete="new-password">
                    @include('partials.password-toggle', ['inputId' => 'password'])
                </div>
                @error('password')<p class="cf-help">{{ $message }}</p>@enderror
            </div>
            <div class="cf-field">
                <label for="password_confirmation" class="cf-label">Confirm new password</label>
                <div class="cf-password-input-wrap">
                    <input class="cf-control" id="password_confirmation" name="password_confirmation" type="password" minlength="8" required autocomplete="new-password">
                    @include('partials.password-toggle', ['inputId' => 'password_confirmation'])
                </div>
            </div>
            <button class="cf-button cf-button-primary" type="submit">Reset password</button>
        </form>
    </section>
</main>
@endsection
