@extends('layouts.app')

@section('title', 'Sign in')

@section('content')
<main class="cf-auth-wrap cf-login">
    <div class="cf-login-grid">
        <section class="cf-auth-promo">
            <p class="cf-hero-label">CampusFix workspace</p>
            <p class="cf-login-promo-title">Your campus reports, all in one place.</p>
            <p>Follow the concerns you have submitted or review campus reports if your account has staff or faculty access.</p>
            <div class="cf-hero-points">
                <div class="cf-hero-point"><span>✓</span><span>Reports stay connected to your account for easy follow-up.</span></div>
                <div class="cf-hero-point"><span>✓</span><span>Campus staff and faculty keep report statuses current.</span></div>
            </div>
        </section>
        <section class="cf-auth-card">
            <p class="cf-eyebrow">Welcome back</p>
            <h1>Sign in to CampusFix</h1>
            <p>Use the credentials for your student, guest, faculty, or staff account.</p>

            @if($errors->any())
                <div class="cf-form-errors" role="alert">{{ $errors->first() }}</div>
            @endif

            <form action="{{ route('login.store') }}" method="POST" class="cf-auth-form">
                @csrf
                <div class="cf-field">
                    <label for="email" class="cf-label">Email address</label>
                    <input class="cf-control" id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" autofocus placeholder="you@university.edu">
                    @error('email')<p class="cf-help">{{ $message }}</p>@enderror
                </div>
                <div class="cf-field">
                    <label for="password" class="cf-label">Password</label>
                    <div class="cf-password-input-wrap">
                        <input class="cf-control" id="password" name="password" type="password" required autocomplete="current-password" placeholder="Enter your password">
                        @include('partials.password-toggle', ['inputId' => 'password'])
                    </div>
                    @error('password')<p class="cf-help">{{ $message }}</p>@enderror
                </div>
                <div class="cf-login-auth-options">
                    <label class="cf-auth-check"><input type="checkbox" name="remember" value="1" @checked(old('remember'))> Keep me signed in</label>
                    <a href="{{ route('password.request') }}">Forgot password?</a>
                </div>
                <button class="cf-button cf-button-primary" type="submit">Sign in</button>
            </form>
            <p class="cf-auth-switch">New to CampusFix? <a href="{{ route('register') }}">Create a student or guest account</a></p>
        </section>
    </div>
</main>
@endsection
