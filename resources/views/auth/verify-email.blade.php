@extends('layouts.app')

@section('title', 'Verify your email')

@section('content')
<main class="cf-verify-page">
    <section class="cf-panel cf-verify-card">
        <span class="cf-verify-icon" aria-hidden="true">✉</span>
        <p class="cf-eyebrow">One more step</p>
        <h1 class="cf-page-title">Verify your email</h1>
        <p class="cf-page-subtitle">Verify <strong>{{ auth()->user()->email }}</strong> to finish setting up your account and access the CampusFix workspace. The verification link expires in 60 minutes.</p>

        @if($errors->has('email_delivery'))
            <div class="cf-form-errors" role="alert">{{ $errors->first('email_delivery') }}</div>
        @endif

        <form action="{{ route('verification.send') }}" method="POST" class="cf-verify-actions">
            @csrf
            <button class="cf-button cf-button-primary" type="submit">Send a new verification link</button>
        </form>
        <form action="{{ route('logout') }}" method="POST" class="cf-verify-signout">
            @csrf
            <button class="cf-button cf-button-outline" type="submit">Sign out</button>
        </form>
    </section>
</main>
@endsection
