@extends('layouts.app')

@section('title', 'Forgot password')

@section('content')
<main class="cf-auth-wrap cf-recovery-wrap">
    <section class="cf-auth-card cf-recovery-card">
        <p class="cf-eyebrow">Account recovery</p>
        <h1 class="cf-recovery-title">Forgot your password?</h1>
        <p>Enter your account email and we’ll send a secure link to reset your password.</p>

        @if($errors->any())
            <div class="cf-form-errors" role="alert">{{ $errors->first() }}</div>
        @endif

        <form action="{{ route('password.email') }}" method="POST" class="cf-auth-form">
            @csrf
            <div class="cf-field">
                <label for="email" class="cf-label">Email address</label>
                <input class="cf-control" id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" autofocus placeholder="you@university.edu">
                @error('email')<p class="cf-help">{{ $message }}</p>@enderror
            </div>
            <button class="cf-button cf-button-primary" type="submit">Send reset link</button>
        </form>
        <p class="cf-auth-switch"><a href="{{ route('login') }}">Back to sign in</a></p>
    </section>
</main>
@endsection
